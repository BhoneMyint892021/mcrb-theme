<?php
/**
 * Second-hand motorbikes page (template "Second-hand",
 * templates/template-second-hand.php, /second-hand-motorbikes/).
 *
 * The shop does not list bikes for sale or help with the paperwork: the
 * page asks visitors to message or email what they want. The old page text
 * is shown without its lines about ownership transfer, the Land Transport
 * Office, the green book or documents (mcrb_second_hand_clean()).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Words of the old text's lines that are taken out (the shop does not do
 * that): ownership transfer, Land Transport Office, green book, documents…
 *
 * @return string Regular expression.
 */
function mcrb_second_hand_drop_pattern() {
	return '/\b(?:ownership|transfer of|land transport|department of land|DLT|green book|registration book|paperwork|documents?|power of attorney|tax sticker|roadworthiness|ID card|residence certificate|working and driving license)\b/iu';
}

/**
 * The cleaned old text of the page without the lines about ownership
 * transfer / Land Transport Office / documents, and without a heading left
 * with nothing under it ("How to buy second-hand motorbikes in Bangkok?").
 *
 * @param string $html Cleaned page text.
 * @return string
 */
function mcrb_second_hand_clean( $html ) {
	// MCRB (rule 2, step 5): every old word stays, so MRB's extra clean-up
	// of the second-hand page (dropped lines and headings) is off.
	if ( apply_filters( 'mcrb_second_hand_keep_all', true ) ) {
		return $html;
	}
	if ( '' === trim( (string) $html ) || ! class_exists( 'DOMDocument' ) ) {
		return $html;
	}
	$internal = libxml_use_internal_errors( true );
	$dom      = new DOMDocument();
	$dom->loadHTML( '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="mcrb-root">' . $html . '</div></body></html>', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $internal );
	$xp   = new DOMXPath( $dom );
	$root = $xp->query( '//div[@id="mcrb-root"]' )->item( 0 );
	if ( ! $root ) {
		return $html;
	}
	foreach ( iterator_to_array( $xp->query( './/p|.//li', $root ) ) as $el ) {
		if ( $el->parentNode && preg_match( mcrb_second_hand_drop_pattern(), $el->textContent ) ) {
			$el->parentNode->removeChild( $el );
		}
	}
	// Lists and headings left empty.
	foreach ( iterator_to_array( $xp->query( './/ul|.//ol', $root ) ) as $list ) {
		if ( $list->parentNode && '' === trim( $list->textContent ) ) {
			$list->parentNode->removeChild( $list );
		}
	}
	foreach ( iterator_to_array( $xp->query( './/h2|.//h3|.//h4|.//h5|.//h6', $root ) ) as $heading ) {
		$block = mcrb_dom_heading_block( $heading, $root );
		$next  = mcrb_dom_next_content( $block );
		$first = $next ? mcrb_dom_first_heading( $xp, $next ) : null;
		if ( ! $next || ( $first && (int) substr( $first->nodeName, 1 ) <= (int) substr( $heading->nodeName, 1 ) ) ) {
			$block->parentNode->removeChild( $block );
		}
	}
	mcrb_dom_remove_empty( $xp, $root );
	$out = '';
	foreach ( $root->childNodes as $child ) {
		$out .= $dom->saveHTML( $child );
	}
	return $out;
}
