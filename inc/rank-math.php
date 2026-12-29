<?php
/**
 * Rank Math compatibility.
 *
 * Rank Math does the SEO: <title>, meta description, canonical, Open Graph,
 * schema and sitemaps. The theme only has to:
 * - call wp_head() / wp_footer() (header.php / footer.php),
 * - let WordPress build the title (add_theme_support( 'title-tag' )),
 * - never print its own meta description, canonical or schema.
 *
 * This file adds Rank Math breadcrumbs support (for its schema) and the
 * theme's visible breadcrumb trail.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		// Enables Rank Math > General Settings > Breadcrumbs for this theme.
		add_theme_support( 'rank-math-breadcrumbs' );
	}
);

/**
 * Prints the breadcrumb of the design: "Home · Automatic scooters · Honda
 * Click 125". Rank Math still prints its own BreadcrumbList schema (when
 * enabled in its settings); this is only the visible trail.
 *
 * 0.6.9: an item [label, url, true] is never translated (data-no-translation):
 * bike names stay English on /th/ like the H1 (client, 24 Nov 2026).
 *
 * @param array<int,array{0:string,1:string,2?:bool}> $trail Items after "Home": [label, url, no-translate]. The last one is the current page (no link).
 * @param string                               $class Extra CSS class (e.g. "breadcrumbs--dark").
 */
function mcrb_breadcrumbs( $trail = array(), $class = '' ) {
	$items = array( array( __( 'Home', 'mcrb' ), home_url( '/' ) ) );
	foreach ( $trail as $item ) {
		$items[] = $item;
	}
	$last  = count( $items ) - 1;
	$parts = array();
	foreach ( $items as $i => $item ) {
		$nt      = empty( $item[2] ) ? '' : ' data-no-translation';
		$parts[] = ( $i < $last && ! empty( $item[1] ) )
			? sprintf( '<a href="%s"%s>%s</a>', esc_url( $item[1] ), $nt, esc_html( $item[0] ) )
			: sprintf( '<span aria-current="page"%s>%s</span>', $nt, esc_html( $item[0] ) );
	}
	printf(
		'<nav class="breadcrumbs %1$s" aria-label="%2$s">%3$s</nav>',
		esc_attr( $class ),
		esc_attr__( 'Breadcrumb', 'mcrb' ),
		implode( ' <span aria-hidden="true">·</span> ', $parts ) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	);
}
