<?php
/**
 * SEO titles: OFF on MCRB (0.5.6).
 *
 * MRB's tool wrote new Rank Math titles, descriptions and focus keywords
 * (MRB's texts). On MCRB, page titles, slugs and SEO plugin meta are never
 * changed (the project rules rule 3), so the tool is emptied: nothing here reads or
 * writes Rank Math meta. The two functions stay only because MRB's old
 * tools page (inc/admin-import.php, menu switched off) calls them.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Former "Apply / Undo" handler: does nothing on MCRB.
 *
 * @return string[]
 */
function mcrb_seo_handle() {
	return array();
}

/**
 * Former section: a note only.
 *
 * @param string[] $lines Unused.
 */
function mcrb_seo_section( $lines = array() ) {
	unset( $lines );
	echo '<hr><h2>' . esc_html__( 'SEO titles', 'mcrb' ) . '</h2><p>' . esc_html__( 'Off on MCRB: page titles, slugs and SEO meta are never changed (the project rules rule 3).', 'mcrb' ) . '</p>';
}
