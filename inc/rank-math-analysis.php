<?php
/**
 * Rank Math content analysis in the page editor: Rank Math scores the raw
 * editor text, which still starts with old lines the theme hides ("#1
 * motorbike rental…", "From 200THB…", "BOOK NOW"). On the edit screen of a
 * saved page or post, Rank Math is given the text visitors see instead
 * (wp.hooks filter "rank_math_content"): the H1, the intro / hero lead,
 * the cleaned text (mcrb_clean_content()) and, on bike pages, a line with
 * the prices and specs (category pages: the bikes and their day prices).
 *
 * 0.9.28 (MCRB): also the Elementor-only texts and gallery, the page-bound
 * rules (hidden claims not counted, KSR hours, lesson prices), the FAQ
 * page's MRB answers, and the notice (no prices) on "not available" bike
 * pages: the same text as the site.
 *
 * 0.9.29: + the main column's links (breadcrumb, notice link, category,
 * similar bikes, bike cards) and photos (bike gallery or the greyed retired
 * photo, category bike photos, hero / featured or a post's first photo),
 * with the alt text visitors get. Header, footer and sidebar are not added.
 *
 * Only the analysis in the editor changes; nothing is saved. The text is
 * the saved version: after editing, Update and reload to score the change.
 * The homepage is left alone (its text is not shown; it is built from the
 * homepage fields).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Version of the inline analysis script. */
define( 'MCRB_VERSION_ANALYSIS', '1' );

add_action( 'admin_enqueue_scripts', 'mcrb_rank_math_analysis_script' );
/**
 * Adds the filter script on the edit screen of a saved page or post.
 *
 * @param string $hook Admin page.
 */
function mcrb_rank_math_analysis_script( $hook ) {
	if ( 'post.php' !== $hook || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$post = get_post();
	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) || (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return;
	}
	$content = mcrb_analysis_html( $post );
	if ( '' === trim( wp_strip_all_tags( $content ) ) ) {
		return;
	}
	wp_register_script( 'mcrb-rank-math', false, array( 'wp-hooks' ), MCRB_VERSION_ANALYSIS, true );
	wp_enqueue_script( 'mcrb-rank-math' );
	wp_add_inline_script( 'mcrb-rank-math', 'window.mcrbRankMath = ' . wp_json_encode( array( 'content' => $content ) ) . ';', 'before' );
	wp_add_inline_script(
		'mcrb-rank-math',
		"(function () {
	var data = window.mcrbRankMath;
	if (!data || !window.wp || !wp.hooks) { return; }
	// Rank Math analyses the text visitors see (theme-cleaned), not the raw editor text.
	wp.hooks.addFilter('rank_math_content', 'mcrb', function () { return data.content; });
	var refresh = function () {
		if (window.rankMathEditor && typeof window.rankMathEditor.refresh === 'function') {
			window.rankMathEditor.refresh('content');
		}
	};
	window.addEventListener('load', function () { setTimeout(refresh, 1500); });
})();"
	);
}

/**
 * The page as visitors see it, for the analysis: H1, intro, cleaned text,
 * prices / specs (bike pages) or bikes (category pages).
 *
 * @param WP_Post $post Page or post.
 * @return string HTML.
 */
function mcrb_analysis_html( $post ) {
	$template  = get_page_template_slug( $post );
	$show_text = true;
	$extra     = array();
	// 0.9.29: the main column's links and photos as visitors see them
	// (breadcrumb, notice / category / related-bike links, gallery, hero
	// photo): [label, url] and [attachment ID or URL, alt]. Analysis only.
	$links  = array( array( __( 'Home', 'mcrb' ), home_url( '/' ) ) );
	$images = array();

	// Cleaned text, as on the site (the site filter is off in the admin).
	// 0.9.28: the same steps as the site's content filters
	// (mcrb_filter_content() + mcrb_extras_content()): the page slug for the
	// page-bound rules (hidden claims, KSR hours, lesson prices), the glued
	// Elementor widgets apart, then the Elementor-only texts and gallery.
	if ( function_exists( 'mcrb_price_page' ) ) {
		mcrb_price_page( $post );
	}
	$html = apply_filters( 'the_content', (string) $post->post_content );
	if ( function_exists( 'mcrb_extras_prep' ) ) {
		$html = mcrb_extras_prep( $html, $post->ID, true );
	}
	$result = mcrb_clean_content( $html, mcrb_content_clean_args( $post ) );
	if ( function_exists( 'mcrb_extras' ) && function_exists( 'mcrb_extras_place' ) ) {
		$extras = mcrb_extras( $post );
		if ( '' !== $extras['html'] ) {
			$result['html'] = mcrb_extras_place( $result['html'], $extras );
		}
	}

	if ( 'page' === $post->post_type && mcrb_is_bike_page( $post ) ) {
		$bike      = mcrb_get_bike( $post );
		$title     = $bike['name'];
		$lead      = mcrb_bike_intro( $bike );
		$show_text = ! $bike['hide_text'];
		$prices    = array();
		foreach ( array(
			'price_day'   => __( 'per day', 'mcrb' ),
			'price_week'  => __( 'per week', 'mcrb' ),
			'price_month' => __( 'per month', 'mcrb' ),
		) as $key => $label ) {
			if ( $bike[ $key ] > 0 ) {
				$prices[] = mcrb_price( $bike[ $key ] ) . ' ' . $label;
			}
		}
		$off = function_exists( 'mcrb_unavailable_page' ) ? mcrb_unavailable_page( $post ) : null;
		// Breadcrumb, notice link, similar bikes and the gallery (templates/template-bike.php).
		$group   = $off ? $off['class'] : $bike['class'];
		$links[] = array( __( 'Our Motorcycles', 'mcrb' ), mcrb_category_page_url( 'all' ) );
		$links[] = array( mcrb_bike_classes()[ $group ] ?? '', mcrb_category_page_url( $group ) );
		if ( $off ) {
			$links[] = array( $off['link_label'], mcrb_unavailable_link( $off ) );
		} else {
			$n = 0;
			foreach ( mcrb_get_bikes() as $item ) {
				if ( $item['class'] === $bike['class'] && $item['id'] !== $bike['id'] && $n++ < 4 ) {
					$links[] = array( $item['name'], $item['url'] );
				}
			}
		}
		$photos = mcrb_bike_gallery( $bike, $result['images'] );
		if ( $off && function_exists( 'mcrb_off_page_photos' ) ) {
			$photos = mcrb_off_page_photos( $post, $bike, $photos );
		}
		if ( function_exists( 'mcrb_keyword_first_photo' ) ) {
			$photos = mcrb_keyword_first_photo( $photos, $post->ID ); // 0.9.31: same main photo alt as the page.
		}
		foreach ( $photos as $photo ) {
			$images[] = array( $photo['id'] ? $photo['id'] : $photo['src'], $photo['alt'] );
		}
		if ( $off ) {
			// 0.9.28: a "not available" page shows its notice, no prices.
			$extra[] = __( 'Not available right now.', 'mcrb' ) . ' ' . $off['link_label'] . '.';
		} else {
			$line = $bike['name'] . ' ' . __( 'rental in Bangkok', 'mcrb' ) . ( $prices ? ': ' . implode( ', ', $prices ) . '.' : '.' );
			if ( $bike['deposit'] > 0 ) {
				/* translators: %s: deposit. */
				$line .= ' ' . sprintf( __( 'Deposit %s.', 'mcrb' ), mcrb_price( $bike['deposit'] ) );
			}
			$extra[] = $line;
		}
		$specs   = array();
		foreach ( mcrb_bike_specs( $bike, $result['specs'] ) as $spec ) {
			$specs[] = $spec[0] . ': ' . $spec[1];
		}
		if ( $specs ) {
			/* translators: %s: bike name. */
			$extra[] = sprintf( __( '%s specs', 'mcrb' ), $bike['name'] ) . ': ' . implode( '; ', $specs ) . '.';
		}
	} elseif ( MCRB_CATEGORY_TEMPLATE === $template ) {
		$class  = mcrb_category_class( $post->ID );
		$texts  = mcrb_category_page_texts( $post->ID, $class );
		$header = mcrb_page_header(
			$post->ID,
			array(
				'title' => $texts['title'],
				'lead'  => $texts['lead'],
			)
		);
		$title  = $header['title'];
		$lead   = $header['lead'];
		$bikes  = 'all' === $class ? mcrb_get_bikes() : ( mcrb_get_bikes_by_class()[ $class ] ?? array() );
		$names  = array();
		$links[] = array( __( 'Our Motorcycles', 'mcrb' ), mcrb_category_page_url( 'all' ) );
		foreach ( $bikes as $bike ) {
			$names[] = $bike['name'] . ( $bike['price_day'] > 0 ? ' ' . mcrb_price( $bike['price_day'] ) . ' ' . __( 'per day', 'mcrb' ) : '' );
			$links[] = array( $bike['name'], $bike['url'] ); // The bike cards.
			if ( ! empty( $bike['photo_id'] ) ) {
				$images[] = array( (int) $bike['photo_id'], $bike['name'] );
			}
		}
		if ( $names ) {
			$extra[] = implode( ', ', $names ) . '.';
		}
	} elseif ( MCRB_CONTACT_TEMPLATE === $template ) {
		list( $title, $lead ) = mcrb_contact_header( $post->ID );
	} elseif ( in_array( $template, array( MCRB_SERVICES_TEMPLATE, MCRB_SECOND_HAND_TEMPLATE, MCRB_JOBS_TEMPLATE ), true ) ) {
		$header    = mcrb_page_header( $post->ID, mcrb_template_header_defaults( $template ) );
		$title     = $header['title'];
		$lead      = $header['lead'];
		$show_text = MCRB_JOBS_TEMPLATE !== $template; // Work with us: roles and form, no old text.
		if ( MCRB_SERVICES_TEMPLATE === $template ) {
			foreach ( mcrb_home_services_list() as $service ) {
				$extra[] = $service['title'] . ( '' !== $service['text'] ? ': ' . $service['text'] : '' );
			}
		}
	} else {
		// Standard pages and posts: the lead is the first paragraph of the text
		// (already in it) unless the "Hero text" field is filled.
		$header = mcrb_page_header( $post->ID );
		$title  = $header['title'];
		if ( '' === trim( (string) mcrb_field( 'mcrb_page_title', $post->ID ) ) && isset( mcrb_display_titles()[ $post->post_name ] ) ) {
			$title = mcrb_display_titles()[ $post->post_name ]; // "Why choose us?", as on the site.
		}
		$lead   = $header['lead'];
		// 0.9.29: breadcrumb (parents; the blog page for posts) and the hero /
		// card photo (featured image, else the first photo of a post's text).
		if ( 'post' === $post->post_type && function_exists( 'mcrb_blog_page_id' ) && mcrb_blog_page_id() ) {
			$links[] = array( get_the_title( mcrb_blog_page_id() ), get_permalink( mcrb_blog_page_id() ) );
		}
		if ( function_exists( 'mcrb_page_crumbs' ) ) {
			foreach ( mcrb_page_crumbs( $post->ID ) as $crumb ) {
				if ( '' !== $crumb[1] ) {
					$links[] = array( $crumb[0], $crumb[1] );
				}
			}
		}
		$thumb = (int) get_post_thumbnail_id( $post );
		if ( $thumb ) {
			$images[] = array( $thumb, (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) );
		} elseif ( 'post' === $post->post_type && function_exists( 'mcrb_post_content_image' ) && false === stripos( (string) $result['html'], '<img' ) ) {
			// 0.9.31: only when the text has no photo (else that photo is
			// already in the feed, with the alt the page shows).
			$first = mcrb_post_content_image( $post );
			if ( $first['id'] || '' !== $first['url'] ) {
				$images[] = array( $first['id'] ? $first['id'] : $first['url'], $first['id'] ? (string) get_post_meta( $first['id'], '_wp_attachment_image_alt', true ) : '' );
			}
		}
		// 0.9.28: FAQ page: MRB's current answers (shown first in each answer).
		if ( defined( 'MCRB_FAQ_TEMPLATE' ) && MCRB_FAQ_TEMPLATE === $template && function_exists( 'mcrb_faq_new_answers_saved' ) ) {
			foreach ( mcrb_faq_new_answers_saved( $post->ID ) as $answer ) {
				if ( '' !== trim( (string) $answer ) ) {
					$extra[] = function_exists( 'mcrb_faq_hours_fix' ) ? mcrb_faq_hours_fix( (string) $answer ) : (string) $answer;
				}
			}
		}
	}

	$out = '<h1>' . esc_html( wp_strip_all_tags( (string) $title ) ) . '</h1>';
	if ( '' !== trim( (string) $lead ) ) {
		$out .= '<p>' . esc_html( $lead ) . '</p>';
	}
	foreach ( $extra as $line ) {
		$out .= '<p>' . esc_html( $line ) . '</p>';
	}
	if ( $show_text ) {
		$out .= $result['html'];
	}
	// 0.9.29: links and photos of the main column (same site, real alt text).
	$a = array();
	foreach ( $links as $link ) {
		if ( '' !== (string) $link[1] && '' !== trim( (string) $link[0] ) ) {
			$a[ $link[1] ] = '<a href="' . esc_url( $link[1] ) . '">' . esc_html( wp_strip_all_tags( (string) $link[0] ) ) . '</a>';
		}
	}
	if ( $a ) {
		$out .= '<p>' . implode( ' · ', $a ) . '</p>';
	}
	foreach ( $images as $img ) {
		$src = ( is_numeric( $img[0] ) && (int) $img[0] > 0 ) ? (string) wp_get_attachment_image_url( (int) $img[0], 'large' ) : (string) $img[0];
		if ( '' !== $src ) {
			$out .= '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( (string) $img[1] ) . '">';
		}
	}
	return $out;
}
