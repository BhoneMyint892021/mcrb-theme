<?php
/**
 * CSS / JS / font loading.
 *
 * Every file is versioned with its modification date (filemtime), so the
 * "?ver=" in the URL changes on each deploy and browsers / CDNs fetch the
 * new file instead of a cached one.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme file: its last-modified timestamp.
 * Falls back to the theme version if the file cannot be read.
 *
 * @param string $relative_path Path inside the theme, e.g. 'assets/css/main.css'.
 * @return string
 */
function mcrb_asset_version( $relative_path ) {
	$file = MCRB_DIR . '/' . ltrim( $relative_path, '/' );
	if ( is_readable( $file ) ) {
		return (string) filemtime( $file );
	}
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

/**
 * Public URL of a theme file.
 *
 * @param string $relative_path Path inside the theme.
 * @return string
 */
function mcrb_asset_url( $relative_path ) {
	return MCRB_URI . '/' . ltrim( $relative_path, '/' );
}

/**
 * The stylesheet to load: assets/css/main.min.css (made by
 * tools/minify-css.php) when it was made from the current main.css (its
 * first line holds the md5 of main.css; without that line: when it is
 * newer), else main.css. A forgotten minify never serves old styles.
 *
 * @return string Path inside the theme.
 */
function mcrb_css_file() {
	static $file = null;
	if ( null !== $file ) {
		return $file;
	}
	$file = 'assets/css/main.css';
	$src  = MCRB_DIR . '/' . $file;
	$min  = MCRB_DIR . '/assets/css/main.min.css';
	if ( ! is_readable( $min ) || ! is_readable( $src ) ) {
		return $file;
	}
	$head = (string) file_get_contents( $min, false, null, 0, 120 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	// md5 of main.css with LF line ends (a Windows checkout has CRLF).
	$hash = static function () use ( $src ) {
		return md5( str_replace( "\r\n", "\n", (string) file_get_contents( $src ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	};
	if ( preg_match( '/mcrb-min source:([a-f0-9]{32})/', $head, $m ) ? hash_equals( $m[1], $hash() ) : filemtime( $min ) >= filemtime( $src ) ) {
		$file = 'assets/css/main.min.css';
	}
	return $file;
}

/**
 * Page data for the tracking events (main.js part 10): the page type
 * (home, bike, category, contact, services, faq, blog, other) and, on a
 * bike page, the bike name. No personal data.
 *
 * @return array{page_type:string,bike:string}
 */
function mcrb_track_page() {
	$type = 'other';
	$bike = '';
	if ( is_front_page() ) {
		$type = 'home';
	} elseif ( is_singular( 'page' ) ) {
		$template = get_page_template_slug( get_queried_object_id() );
		$types    = array(
			MCRB_BIKE_TEMPLATE     => 'bike',
			MCRB_CATEGORY_TEMPLATE => 'category',
			MCRB_CONTACT_TEMPLATE  => 'contact',
			MCRB_SERVICES_TEMPLATE => 'services',
			MCRB_FAQ_TEMPLATE      => 'faq',
		);
		$type = $types[ $template ] ?? 'other';
		if ( 'bike' === $type ) {
			$data = mcrb_get_bike( get_queried_object() );
			$bike = $data ? (string) $data['name'] : '';
		}
	} elseif ( is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
		$type = 'blog';
	}
	return array(
		'page_type' => $type,
		'bike'      => $bike,
	);
}

add_action( 'wp_enqueue_scripts', 'mcrb_enqueue_assets' );
/**
 * Enqueues the one stylesheet and the one script of the theme.
 */
function mcrb_enqueue_assets() {
	$css = mcrb_css_file();
	wp_enqueue_style(
		'mcrb-main',
		mcrb_asset_url( $css ),
		array(),
		mcrb_asset_version( $css )
	);

	// No jQuery. Deferred so it never blocks rendering.
	wp_enqueue_script(
		'mcrb-main',
		mcrb_asset_url( 'assets/js/main.js' ),
		array(),
		mcrb_asset_version( 'assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'mcrb-main',
		'MCRB',
		array(
			'whatsapp' => mcrb_whatsapp_number(),
			'currency' => '฿',
			// Night bot hours (main.js part 9), from mcrb_night_bot_hours().
			'night'    => mcrb_night_bot_hours(),
			// Tracking events for Google Tag Manager (main.js part 10).
			'track'    => mcrb_track_page(),
			// WhatsApp message words only: always English (the team reads
			// English), so plain strings, never __() (TranslatePress would
			// translate them on Thai pages). Words shown on the page are in
			// mcrb_js_words() (footer, translatable).
			'i18n'     => array(
				'hello'    => mcrb_whatsapp_greeting() . "\nI would like to book:",
				'bike'     => 'Bike',
				'from'     => 'From',
				'to'       => 'To',
				'days'     => 'days',
				'day'      => 'day',
				'week'     => 'week',
				'month'    => 'month',
				'place'    => 'Hotel / address',
				'estimate' => 'Estimate',
				'page'     => 'Page',
			),
		)
	);

	// Classic theme: the block "classic-theme-styles" sheet is not needed.
	wp_dequeue_style( 'classic-theme-styles' );
}

/**
 * The homepage hero picture: the front page's "Hero image", else the theme
 * shop photo assets/images/shop/shop-courtyard-bikes.jpg (big bikes in the
 * shop courtyard, 1200×900, with an 800px copy).
 *
 * @return array{jpg:string,webp:string,srcset:string,alt:string} URLs ('' = none).
 */
function mcrb_hero_poster() {
	$front = (int) get_option( 'page_on_front' );
	$id    = $front && function_exists( 'mcrb_image_id' ) ? mcrb_image_id( mcrb_field( 'mcrb_home_hero_image', $front ) ) : 0;
	$url   = $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( '' !== $url ) {
		return array(
			'jpg'    => $url,
			'webp'   => '',
			'srcset' => (string) wp_get_attachment_image_srcset( $id, 'full' ),
			'alt'    => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
		);
	}
	$big   = 'assets/images/shop/shop-courtyard-bikes.jpg';
	$small = 'assets/images/shop/shop-courtyard-bikes-800.jpg';
	$big_u = add_query_arg( 'ver', mcrb_asset_version( $big ), mcrb_asset_url( $big ) );
	return array(
		'jpg'    => $big_u,
		'webp'   => '',
		'srcset' => add_query_arg( 'ver', mcrb_asset_version( $small ), mcrb_asset_url( $small ) ) . ' 800w, ' . $big_u . ' 1200w',
		'alt'    => __( 'Bangkok motorcycle rental: big bikes and scooters in the courtyard of our shop on Sukhumvit 26', 'mcrb' ), // 0.9.31 (client).
	);
}

add_action( 'wp_head', 'mcrb_preload_hero_poster', 1 );
/**
 * Homepage: preloads the hero picture (the LCP image), same URLs as the
 * <img> (srcset), or the video poster.
 */
function mcrb_preload_hero_poster() {
	if ( ! is_front_page() ) {
		return;
	}
	$poster = mcrb_hero_poster();
	if ( '' !== $poster['srcset'] ) {
		printf( '<link rel="preload" as="image" href="%1$s" imagesrcset="%2$s" imagesizes="(max-width: 899px) 92vw, 600px" fetchpriority="high">' . "\n", esc_url( $poster['jpg'] ), esc_attr( $poster['srcset'] ) );
	} else {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( $poster['jpg'] ) );
	}
}

add_action( 'wp_head', 'mcrb_preload_fonts', 2 );
/**
 * Preloads the fonts every page shows above the fold (only if the files are
 * present): Saira Condensed 800 (H1) and Inter 400 (text), and on Thai pages
 * Noto Sans Thai 400 (Thai text) and Kanit 600 (Thai headings). The URL is exactly the one main.css /
 * main.min.css asks for ("../fonts/…", no ?ver), so the browser uses the
 * preloaded file (with ?ver it was a different URL: downloaded twice and
 * "preloaded but not used" in the console).
 */
function mcrb_preload_fonts() {
	$fonts = array(
		'assets/fonts/saira-condensed-latin-800.woff2',
		'assets/fonts/inter-latin-400.woff2',
	);
	// Thai pages: the Thai text font too (English pages never download it:
	// it is only in the font stacks of html[lang^="th"] in main.css).
	if ( function_exists( 'mcrb_is_thai' ) && mcrb_is_thai() ) {
		$fonts[] = 'assets/fonts/noto-sans-thai-400.woff2';
		$fonts[] = 'assets/fonts/kanit-thai-600.woff2';
	}
	foreach ( $fonts as $font ) {
		if ( ! is_readable( MCRB_DIR . '/' . $font ) ) {
			continue;
		}
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( mcrb_asset_url( $font ) )
		);
	}
}

add_action( 'wp_footer', 'mcrb_js_words', 5 );
/**
 * Words main.js shows on the page ("/ day", "Save %s%", "On request"…), as a
 * hidden list, so TranslatePress translates them like any page text. The
 * WhatsApp message stays English (MCRB.i18n in mcrb_enqueue_assets()).
 */
function mcrb_js_words() {
	$words = array(
		'per-day'    => __( '/ day', 'mcrb' ),
		'per-week'   => __( '/ week', 'mcrb' ),
		'per-month'  => __( '/ month', 'mcrb' ),
		'on-request' => __( 'On request', 'mcrb' ),
		/* translators: %s: percent (the % after it is a percent sign). */
		'save-pct'   => __( 'Save %s%', 'mcrb' ),
		'estimate'   => __( 'Estimate', 'mcrb' ),
		'day'        => __( 'day', 'mcrb' ),
		'days'       => __( 'days', 'mcrb' ),
		'bad-dates'  => __( 'The return date must be after the pick-up date.', 'mcrb' ),
	);
	echo '<div id="mcrb-i18n" hidden>';
	foreach ( $words as $key => $word ) {
		printf( '<span data-i18n="%1$s">%2$s</span>', esc_attr( $key ), esc_html( $word ) );
	}
	echo "</div>\n";
}
