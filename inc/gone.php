<?php
/**
 * Old shop URLs answer "410 Gone": product and product category pages in
 * any language of the old WooCommerce shop (/product/, /prodotto/,
 * /produkt/, /producto/, /produit/, /produktkategorie/,
 * /product-category/), also with a language folder in front (/de/produkt/…,
 * /th/product/…). Google drops a 410 page faster than a 404. The 410 rule
 * set up in the Redirection plugin (/product/…) still works; this covers
 * the other words and folders. The page shows the theme's 404 page.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this path an old shop URL?
 *
 * @param string $path URL path.
 * @return bool
 */
function mcrb_is_gone_path( $path ) {
	return (bool) preg_match( '#^/(?:[a-z]{2}(?:[-_][a-z]{2})?/)?(?:product|products|prodotto|produkt|producto|produit|produktkategorie|product-category)(?:/|$)#i', (string) $path );
}

add_action( 'template_redirect', 'mcrb_gone_old_shop', 1 );
/**
 * Sends 410 for old shop URLs, with the theme's 404 page.
 */
function mcrb_gone_old_shop() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only matched against a pattern.
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $home && '/' !== $home && 0 === strpos( $path, rtrim( $home, '/' ) ) ) {
		$path = substr( $path, strlen( rtrim( $home, '/' ) ) ); // WordPress in a sub-folder.
	}
	if ( ! mcrb_is_gone_path( $path ) ) {
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 410 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex' );
	$template = get_404_template();
	if ( $template ) {
		include $template;
	}
	exit;
}
