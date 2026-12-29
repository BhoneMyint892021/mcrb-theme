<?php
/**
 * Theme supports, menus and front-end clean-up.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'mcrb_setup' );
/**
 * Registers theme features.
 */
function mcrb_setup() {
	load_theme_textdomain( 'mcrb', MCRB_DIR . '/languages' );

	// WordPress (and Rank Math) build the <title> tag. Never hard-code it.
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array( 'height' => 310, 'width' => 1085, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Main menu (header)', 'mcrb' ),
			'footer'  => __( 'Footer menu', 'mcrb' ),
		)
	);
}

/*
 * Front-end clean-up: things WordPress prints by default that this site
 * does not use. Removing them saves requests and bytes on every page.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Adds a "js" class to <html> as early as possible, so CSS can hide
 * JS-only controls (tabs, price switch) when scripts are off.
 */
add_action(
	'wp_head',
	static function () {
		echo "<script>document.documentElement.classList.add('js');</script>\n";
	},
	1
);

/**
 * Body classes used by the CSS.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
add_filter(
	'body_class',
	static function ( $classes ) {
		if ( is_page_template( MCRB_BIKE_TEMPLATE ) ) {
			$classes[] = 'is-bike-page';
		}
		return $classes;
	}
);

/**
 * Menu shown until a "Main menu" is assigned in Appearance > Menus: the
 * items of the approved design (Home, Our Motorcycles, Big Bike Rental,
 * Riding Lessons, About ▾, FAQ, Blog, Contact). A page that does not exist
 * is left out.
 */
function mcrb_menu_fallback() {
	$items = mcrb_menu_fallback_items();
	$here  = untrailingslashit( (string) strtok( home_url( add_query_arg( array() ) ), '?' ) );
	$link = static function ( $url, $label ) use ( $here ) {
		$current = untrailingslashit( $url ) === $here ? ' aria-current="page"' : '';
		return sprintf( '<a href="%s"%s>%s</a>', esc_url( $url ), $current, esc_html( $label ) );
	};
	echo '<ul class="site-nav__list">';
	foreach ( $items as $item ) {
		$subs = isset( $item[2] ) ? array_filter( $item[2], static function ( $sub ) { return '' !== $sub[0]; } ) : array();
		if ( '' === $item[0] && $subs ) {
			$item[0] = reset( $subs )[0];
		}
		if ( '' === $item[0] ) {
			continue;
		}
		if ( $subs ) {
			echo '<li class="menu-item menu-item-has-children">' . $link( $item[0], $item[1] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $link.
			printf(
				'<button class="sub-toggle js-only" type="button" aria-expanded="false" aria-label="%1$s">%2$s</button><ul class="sub-menu">',
				/* translators: %s: menu item, e.g. "About". */
				esc_attr( sprintf( __( '%s: show sub-menu', 'mcrb' ), $item[1] ) ),
				mcrb_icon( 'chevron' ) // phpcs:ignore WordPress.Security.EscapeOutput -- fixed SVG.
			);
			foreach ( $subs as $sub ) {
				echo '<li class="menu-item">' . $link( $sub[0], $sub[1] ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul></li>';
		} else {
			echo '<li class="menu-item">' . $link( $item[0], $item[1] ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	echo '</ul>';
}

/**
 * Items of the fallback menu (the approved design): [url, label, subs].
 *
 * @return array<int,array>
 */
function mcrb_menu_fallback_items() {
	$blog_id = function_exists( 'mcrb_blog_page_id' ) ? mcrb_blog_page_id() : 0;
	return array(
		array( home_url( '/' ), __( 'Home', 'mcrb' ) ),
		array( mcrb_fleet_page_url(), __( 'Our Motorcycles', 'mcrb' ) ),
		array( mcrb_page_url( 'bangkok-big-bike-rental' ), __( 'Big Bike Rental', 'mcrb' ) ),
		array( mcrb_page_url( MCRB_LESSON_SLUG ), __( 'Riding Lessons', 'mcrb' ) ),
		array(
			mcrb_page_url( MCRB_ABOUT_SLUG ),
			__( 'About', 'mcrb' ),
			array(
				array( mcrb_page_url( MCRB_ABOUT_SLUG ), __( 'About us', 'mcrb' ) ),
				array( mcrb_page_url( MCRB_WHY_SLUG ), __( 'Why choose us', 'mcrb' ) ),
				array( mcrb_page_url( 'secondhand-motorcycles' ), __( 'Secondhand motorcycles', 'mcrb' ) ),
			),
		),
		array( mcrb_page_url( MCRB_FAQ_SLUG ), __( 'FAQ', 'mcrb' ) ),
		array( $blog_id ? (string) get_permalink( $blog_id ) : '', __( 'Blog', 'mcrb' ) ),
		array( mcrb_contact_page_url(), __( 'Contact', 'mcrb' ) ),
	);
}

/**
 * The menu's label of a page ("Riding Lessons", "About us", "Why choose
 * us"…), for the breadcrumb (client, 23 Nov 2026: the breadcrumb matches the
 * menu): from the "Main menu" when one is assigned, else from the design's
 * menu (mcrb_menu_fallback_items()). A sub-menu item wins over its parent
 * with the same link ("About us" over "About").
 *
 * @param int    $post_id  Page ID.
 * @param string $fallback Label when the page is not in the menu.
 * @return string
 */
function mcrb_menu_label( $post_id, $fallback = '' ) {
	static $map = null;
	if ( null === $map ) {
		$map       = array();
		$locations = get_nav_menu_locations();
		$items     = ! empty( $locations['primary'] ) ? wp_get_nav_menu_items( $locations['primary'] ) : false;
		if ( $items ) {
			foreach ( $items as $item ) {
				$key = untrailingslashit( (string) $item->url );
				if ( '' !== $key && ( ! isset( $map[ $key ] ) || (int) $item->menu_item_parent ) ) {
					$map[ $key ] = wp_strip_all_tags( (string) $item->title );
				}
			}
		} else {
			foreach ( mcrb_menu_fallback_items() as $item ) {
				if ( '' !== $item[0] && ! isset( $map[ untrailingslashit( $item[0] ) ] ) ) {
					$map[ untrailingslashit( $item[0] ) ] = $item[1];
				}
				foreach ( $item[2] ?? array() as $sub ) {
					if ( '' !== $sub[0] ) {
						$map[ untrailingslashit( $sub[0] ) ] = $sub[1];
					}
				}
			}
		}
	}
	$url = untrailingslashit( (string) get_permalink( $post_id ) );
	return $map[ $url ] ?? $fallback;
}

/**
 * Breadcrumb trail of a page (after "Home"): its parent pages, then the
 * page, each with the menu's label when it is in the menu.
 *
 * @param int    $post_id  Page ID.
 * @param string $fallback Label of the page when it is not in the menu.
 * @return array<int,array{0:string,1:string}>
 */
function mcrb_page_crumbs( $post_id, $fallback = '' ) {
	$crumbs = array();
	foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $parent ) {
		$crumbs[] = array( mcrb_menu_label( $parent, get_the_title( $parent ) ), (string) get_permalink( $parent ) );
	}
	$crumbs[] = array( mcrb_menu_label( $post_id, '' !== $fallback ? $fallback : get_the_title( $post_id ) ), '' );
	return $crumbs;
}

/*
 * Menu: the "Blog" item is active on every blog page (the blog, a post, a
 * category, a tag, a date archive), wherever it points: the Posts page
 * (/blogs/), the old /blog-2/ page or a custom link. WordPress gives it
 * current_page_parent / current-menu-parent there, not current-menu-item;
 * the CSS styles them all the same. On blog pages no other item is active
 * (e.g. "Contact" on a blog post). The menu itself is not changed.
 */

/**
 * Is this a blog page?
 *
 * @return bool
 */
function mcrb_is_blog_context() {
	return is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_date();
}

/**
 * Is this menu item the blog?
 *
 * @param WP_Post $item Menu item.
 * @return bool
 */
function mcrb_is_blog_menu_item( $item ) {
	static $ids = null;
	if ( null === $ids ) {
		$old = get_page_by_path( 'blog-2' );
		$ids = array_values( array_filter( array( function_exists( 'mcrb_blog_page_id' ) ? mcrb_blog_page_id() : 0, (int) get_option( 'page_for_posts' ), $old ? (int) $old->ID : 0 ) ) );
	}
	if ( 'post_type' === $item->type && in_array( (int) $item->object_id, $ids, true ) ) {
		return true;
	}
	if ( 'post_type_archive' === $item->type && 'post' === $item->object ) {
		return true;
	}
	$path = trim( (string) wp_parse_url( (string) $item->url, PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	return in_array( $path, array( 'blogs', 'blog-2', 'blog' ), true ) || ( 'custom' === $item->type && 'blog' === strtolower( trim( wp_strip_all_tags( $item->title ) ) ) );
}

add_filter( 'nav_menu_css_class', 'mcrb_blog_menu_classes', 10, 2 );
/**
 * Classes of a menu item on blog pages.
 *
 * @param string[] $classes Classes.
 * @param WP_Post  $item    Menu item.
 * @return string[]
 */
function mcrb_blog_menu_classes( $classes, $item ) {
	if ( ! mcrb_is_blog_context() ) {
		return $classes;
	}
	$current = array( 'current-menu-item', 'current_page_item', 'current_page_parent', 'current-menu-parent', 'current-menu-ancestor', 'current_page_ancestor', 'is-blog-current' );
	$classes = array_diff( (array) $classes, $current );
	if ( mcrb_is_blog_menu_item( $item ) ) {
		$classes[] = is_home() ? 'current-menu-item' : 'current_page_parent';
		$classes[] = 'is-blog-current';
	}
	return array_values( $classes );
}

add_filter( 'nav_menu_link_attributes', 'mcrb_blog_menu_link', 10, 2 );
/**
 * aria-current on blog pages: only on the Blog item, and only on the blog
 * page itself (a post is inside the blog, not the blog).
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function mcrb_blog_menu_link( $atts, $item ) {
	if ( ! mcrb_is_blog_context() ) {
		return $atts;
	}
	unset( $atts['aria-current'] );
	if ( is_home() && mcrb_is_blog_menu_item( $item ) ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}

/*
 * Sub-menus of the header menu (items with sub-items in Appearance →
 * Menus): the parent stays a normal link; a small arrow button after it
 * opens the sub-list. Desktop: the dropdown also opens on hover and when
 * the parent link has keyboard focus; Escape closes it (main.js). Phone
 * menu: the arrow expands the sub-list under its parent. Without JS the
 * sub-lists are always open on phones.
 */
add_filter( 'walker_nav_menu_start_el', 'mcrb_sub_menu_toggle', 10, 4 );
/**
 * Adds the arrow button after a header menu item that has sub-items.
 *
 * @param string   $output HTML of the item's link.
 * @param WP_Post  $item   Menu item.
 * @param int      $depth  Depth.
 * @param stdClass $args   wp_nav_menu() arguments.
 * @return string
 */
function mcrb_sub_menu_toggle( $output, $item, $depth, $args ) {
	if ( 0 !== (int) $depth || 'primary' !== ( $args->theme_location ?? '' ) || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $output;
	}
	$label = wp_strip_all_tags( apply_filters( 'the_title', $item->title, $item->ID ) );
	return $output . sprintf(
		'<button class="sub-toggle js-only" type="button" aria-expanded="false" aria-label="%1$s">%2$s</button>',
		/* translators: %s: menu item, e.g. "About". */
		esc_attr( sprintf( __( '%s: show sub-menu', 'mcrb' ), $label ) ),
		mcrb_icon( 'chevron' )
	);
}

/*
 * Footer "Company" column: a "Why choose us" link right after the About us
 * link (else at the end), when the page with slug MCRB_WHY_SLUG is
 * published and the footer menu does not link to it already.
 */
add_filter( 'wp_nav_menu_objects', 'mcrb_footer_why_item', 10, 2 );
/**
 * Adds the "Why choose us" item to the footer menu.
 *
 * @param WP_Post[] $items Sorted menu items.
 * @param stdClass  $args  wp_nav_menu() arguments.
 * @return WP_Post[]
 */
function mcrb_footer_why_item( $items, $args ) {
	$page = 'footer' === ( $args->theme_location ?? '' ) ? mcrb_page_by_slug( MCRB_WHY_SLUG ) : null;
	if ( ! $page ) {
		return $items;
	}
	$items = array_values( $items );
	$url   = untrailingslashit( get_permalink( $page ) );
	$pos   = count( $items ); // At the end, unless there is an About us link.
	$about = mcrb_page_by_slug( MCRB_ABOUT_SLUG );
	foreach ( $items as $i => $item ) {
		if ( (int) $item->object_id === (int) $page->ID || untrailingslashit( (string) $item->url ) === $url ) {
			return $items; // Already in the menu.
		}
		if ( $about && ( (int) $item->object_id === (int) $about->ID || untrailingslashit( (string) $item->url ) === untrailingslashit( get_permalink( $about ) ) ) ) {
			$pos = $i + 1;
		}
	}
	$new                   = wp_setup_nav_menu_item( clone $page );
	$new->title            = __( 'Why choose us', 'mcrb' );
	$new->menu_item_parent = 0;
	$new->classes          = array( 'menu-item', 'menu-item-type-post_type', 'menu-item-object-page', 'menu-item-why' );
	if ( is_page( $page->ID ) ) {
		$new->current   = true;
		$new->classes[] = 'current-menu-item';
	}
	array_splice( $items, $pos, 0, array( $new ) );
	return $items;
}

/**
 * The "Why choose us" link for the footer without a footer menu.
 *
 * @return string <li> HTML, or '' when the page does not exist.
 */
function mcrb_footer_why_link() {
	$page   = mcrb_page_by_slug( MCRB_WHY_SLUG );
	$html   = $page ? sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $page ) ), esc_html__( 'Why choose us', 'mcrb' ) ) : '';
	$intern = function_exists( 'mcrb_intern_page' ) ? mcrb_intern_page() : null;
	if ( $intern ) {
		$html .= sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $intern ) ), esc_html( wp_strip_all_tags( get_the_title( $intern ) ) ) );
	}
	return $html;
}

add_filter( 'nav_menu_item_title', 'mcrb_footer_blog_label', 10, 3 );
/**
 * Footer menu: the blog link reads "Blog", not the page title "Blogs".
 *
 * @param string   $title Item title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @return string
 */
function mcrb_footer_blog_label( $title, $item, $args ) {
	if ( 'footer' === ( $args->theme_location ?? '' ) && 'blogs' === strtolower( trim( wp_strip_all_tags( $title ) ) ) && mcrb_is_blog_menu_item( $item ) ) {
		return __( 'Blog', 'mcrb' );
	}
	return $title;
}

add_filter( 'nav_menu_link_attributes', 'mcrb_blog_menu_href', 20, 2 );
/**
 * A menu item that points to the blog (the old /blog-2/ page, "Blog"
 * custom link…) links to the Posts page (/blogs/). TranslatePress then
 * gives it the current language (/th/blogs/), where /th/blog-2/ was the
 * empty old page.
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function mcrb_blog_menu_href( $atts, $item ) {
	$blog = function_exists( 'mcrb_blog_page_id' ) ? mcrb_blog_page_id() : 0;
	if ( $blog && mcrb_is_blog_menu_item( $item ) && (int) $item->object_id !== (int) $blog ) {
		$atts['href'] = get_permalink( $blog );
	}
	return $atts;
}

add_filter( 'wp_nav_menu_objects', 'mcrb_footer_intern_item', 11, 2 );
/**
 * Footer "Company" column: the Scooter intern page (mcrb_intern_page())
 * right after "Why choose us" (else after About us, else at the end), when
 * it is published and the footer menu does not link to it already.
 *
 * @param WP_Post[] $items Sorted menu items.
 * @param stdClass  $args  wp_nav_menu() arguments.
 * @return WP_Post[]
 */
function mcrb_footer_intern_item( $items, $args ) {
	$page = 'footer' === ( $args->theme_location ?? '' ) && function_exists( 'mcrb_intern_page' ) ? mcrb_intern_page() : null;
	if ( ! $page ) {
		return $items;
	}
	$items = array_values( $items );
	$url   = untrailingslashit( get_permalink( $page ) );
	$about = mcrb_page_by_slug( MCRB_ABOUT_SLUG );
	$pos   = count( $items );
	foreach ( $items as $i => $item ) {
		if ( (int) $item->object_id === (int) $page->ID || untrailingslashit( (string) $item->url ) === $url ) {
			return $items; // Already in the menu.
		}
		if ( in_array( 'menu-item-why', (array) $item->classes, true ) || ( $about && (int) $item->object_id === (int) $about->ID ) ) {
			$pos = $i + 1;
		}
	}
	$new                   = wp_setup_nav_menu_item( clone $page );
	$new->title            = wp_strip_all_tags( get_the_title( $page ) );
	$new->menu_item_parent = 0;
	$new->classes          = array( 'menu-item', 'menu-item-type-post_type', 'menu-item-object-page', 'menu-item-intern' );
	if ( is_page( $page->ID ) ) {
		$new->current   = true;
		$new->classes[] = 'current-menu-item';
	}
	array_splice( $items, $pos, 0, array( $new ) );
	return $items;
}
