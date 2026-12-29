<?php
/**
 * Hidden claims (approved exception to rule 2, client 27 Nov 2026): on a
 * page of the map, the EXACT sentences of the list are not shown (only
 * them; every other sentence and word stays, 0.9.23). The headings of the
 * list are hidden, and a heading left with nothing under it too. EN + TH
 * (the Thai page shows the same cleaned text).
 *
 * Undo: remove a row (or the page) from mcrb_hidden_claims().
 * Every hidden sentence is logged word for word ($GLOBALS
 * ['mcrb_hidden_claims_log']): Tools → MCRB tools → Page word check lists
 * them as "Hidden claims (approved)" and counts their words as approved.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page slug => EXACT sentences and headings to hide (0.9.23, developer from the
 * page's stored text, client 27 Nov 2026). Only these: every other sentence
 * stays, even next to a hidden one. Compared without case, spaces, quotes
 * or punctuation (mcrb_claim_key()).
 *
 * @return array<string,array{sentences:string[],headings:string[]}>
 */
function mcrb_hidden_claims() {
	return array(
		// /best-motorcycle-rental-2/top-motorcycle/ (stays published and in the menu).
		'top-motorcycle' => array(
			'sentences' => array(
				'We ensure our scooters are cleaned daily and maintained regularly, guaranteeing a safe and enjoyable ride.',
				'We also offer the latest keyless models, providing you with modern and convenient scooter options.',
				'We offer 24/7 reliable customer service, ensuring that help is always available when you need it.',
				'We offer third-party insurance coverage, similar to some competitors.',
				'This coverage provides an additional layer of protection, ensuring that you are covered in the event of an accident.', // client, 30 Nov 2026.
				'We are committed to positively impacting the community and the environment through our corporate social responsibility initiatives.',
				'Our dedication to CSR reflects our belief in giving back to the community and preserving the environment.',
				'We integrate sustainable practices into our operations and support local initiatives to make a meaningful difference.',
				'We have a robust tree planting initiative, contributing to reforestation efforts and helping to combat climate change.',
				'This commitment to the environment is a core part of our CSR strategy and sets us apart from competitors who do not engage in such initiatives.',
				'Our eco-friendly scooters reduce carbon emissions, promoting a greener mode of transportation.',
				'By choosing our services, you are contributing to a more sustainable future.',
				'This eco-friendly option is not something competitors provide, making us a leader in environmentally conscious transportation.',
				'We actively support community projects and make regular charity donations, particularly to the “Bkk Help Foundation.”',
				'Our involvement in these projects demonstrates our commitment to social responsibility and community development.',
				'Competitors often lack this level of community engagement, making our efforts unique and impactful.',
				'We promote environmental awareness through various campaigns, educating our customers and the community about sustainable practices.',
				'Our efforts to raise awareness about environmental issues are part of our broader CSR strategy, aimed at creating a positive impact beyond our business operations.',
				'We adopt sustainable practices in all our operations, from using eco-friendly materials to implementing energy-efficient processes.',
				'These practices reduce our environmental footprint and contribute to a more sustainable business model.',
				'Competitors often do not prioritize sustainability to the same extent, making our approach distinct and responsible.',
				'We offer tour guides to enhance your exploration, providing you with insights and local knowledge that enrich your journey.',
				'By choosing our services, you opt for an unparalleled scooter top motorcycle rental experience focused on comfort, safety, convenience, and a commitment to the community and the environment.', // Closing sentence, client, 30 Nov 2026.
			),
			// Headings hidden as such; other headings of the CSR section are
			// hidden only when nothing is left under them.
			'headings'  => array( 'CSR (Corporate Social Responsibility)' ),
		),
	);
}

/**
 * Comparison key of a sentence: lower case, letters and digits only.
 *
 * @param string $text Text.
 * @return string
 */
function mcrb_claim_key( $text ) {
	$text = html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' );
	return (string) preg_replace( '/[^\p{L}\p{N}]+/u', '', mb_strtolower( $text, 'UTF-8' ) );
}

/**
 * Keys of the current page's hidden sentences / headings.
 *
 * @param string $kind sentences|headings.
 * @param string $page Page slug ('' = current, mcrb_price_page()).
 * @return array<string,string> key => text.
 */
function mcrb_hidden_claim_keys( $kind, $page = '' ) {
	$page = '' !== $page ? $page : ( function_exists( 'mcrb_price_page' ) ? mcrb_price_page() : '' );
	$keys = array();
	foreach ( (array) ( mcrb_hidden_claims()[ $page ][ $kind ] ?? array() ) as $text ) {
		$keys[ mcrb_claim_key( $text ) ] = $text;
	}
	return $keys;
}

/**
 * Logs a hidden claim (sentence or heading) for the word check.
 *
 * @param string $text  Hidden text.
 * @param string $label Claim.
 */
function mcrb_hidden_claims_log( $text, $label ) {
	$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	if ( '' !== $text ) {
		$GLOBALS['mcrb_hidden_claims_log'][] = array( $text, $label );
	}
}

/**
 * Hides the claim sentences of the current page (mcrb_price_page(), set by
 * the content filter and the word check) in a DOM.
 *
 * @param DOMDocument $dom  Document.
 * @param DOMNode     $root Root.
 */
function mcrb_hide_claims( $dom, $root ) {
	$rules    = mcrb_hidden_claim_keys( 'sentences' );
	$heads    = mcrb_hidden_claim_keys( 'headings' );
	if ( ! $rules && ! $heads ) {
		return;
	}
	$xp       = new DOMXPath( $dom );
	$headings = static function () use ( $xp, $root ) {
		$empty = array();
		foreach ( $xp->query( './/h2|.//h3|.//h4|.//h5|.//h6', $root ) as $h ) {
			$empty[ spl_object_id( $h ) ] = mcrb_hidden_claims_heading_empty( $h, $root );
		}
		return $empty;
	};
	$before = $headings();
	// Leaf text blocks (no block inside).
	$blocks = './/p|.//li|.//td|.//th|.//figcaption|.//blockquote|.//dd|.//dt|.//div[not(.//p|.//li|.//div|.//ul|.//ol|.//table|.//h2|.//h3|.//h4|.//h5|.//h6|.//blockquote)]';
	foreach ( iterator_to_array( $xp->query( $blocks, $root ) ) as $block ) {
		if ( ! $block->parentNode || $xp->query( './/p|.//li|.//ul|.//ol|.//table|.//blockquote', $block )->length ) {
			continue;
		}
		mcrb_hide_claims_block( $block, $rules );
	}
	// Headings of the list (the CSR heading), then headings left with
	// nothing under them (sub-headings of the CSR section).
	foreach ( iterator_to_array( $xp->query( './/h1|.//h2|.//h3|.//h4|.//h5|.//h6', $root ) ) as $h ) {
		if ( $h->parentNode && isset( $heads[ mcrb_claim_key( $h->textContent ) ] ) ) {
			mcrb_hidden_claims_log( $h->textContent, 'Heading (CSR section)' );
			$h->parentNode->removeChild( $h );
		}
	}
	foreach ( iterator_to_array( $xp->query( './/h2|.//h3|.//h4|.//h5|.//h6', $root ) ) as $h ) {
		$id = spl_object_id( $h );
		if ( isset( $before[ $id ] ) && ! $before[ $id ] && $h->parentNode && mcrb_hidden_claims_heading_empty( $h, $root ) ) {
			mcrb_hidden_claims_log( $h->textContent, 'Heading left empty' );
			$h->parentNode->removeChild( $h );
		}
	}
}

/**
 * Removes the claim sentences from one text block (across its inline
 * tags); the block goes when nothing is left.
 *
 * @param DOMElement $block Block.
 * @param array      $rules Claims.
 */
function mcrb_hide_claims_block( $block, $rules ) {
	$texts = array();
	$all   = '';
	$walk  = static function ( $node ) use ( &$walk, &$texts, &$all ) {
		foreach ( $node->childNodes as $c ) {
			if ( $c instanceof DOMText ) {
				$texts[] = array( $c, strlen( $all ) );
				$all    .= $c->nodeValue;
			} elseif ( $c instanceof DOMElement ) {
				if ( 'br' === $c->nodeName ) {
					continue;
				}
				$walk( $c );
			}
		}
	};
	$walk( $block );
	if ( '' === trim( $all ) || ! preg_match_all( '/[^.!?]+(?:[.!?]+["”’)]*|$)\s*/u', $all, $m, PREG_OFFSET_CAPTURE ) ) {
		return;
	}
	$cuts = array();
	foreach ( $m[0] as $s ) {
		$sentence = $s[0];
		if ( '' === trim( $sentence ) ) {
			continue;
		}
		if ( isset( $rules[ mcrb_claim_key( $sentence ) ] ) ) {
			$cuts[] = array( $s[1], $s[1] + strlen( $sentence ) );
			mcrb_hidden_claims_log( $sentence, 'Claim (exact list)' );
		}
	}
	if ( ! $cuts ) {
		return;
	}
	// Cut the ranges out of the text nodes (from the end).
	foreach ( array_reverse( $texts ) as $t ) {
		list( $node, $start ) = $t;
		$value = $node->nodeValue;
		$end   = $start + strlen( $value );
		foreach ( array_reverse( $cuts ) as $cut ) {
			$from = max( $cut[0], $start );
			$to   = min( $cut[1], $end );
			if ( $from < $to ) {
				$value = substr( $value, 0, $from - $start ) . substr( $value, $to - $start );
				$end   = $start + strlen( $value ); // Only this node's later cuts are applied first, so offsets before stay valid.
			}
		}
		$node->nodeValue = $value;
	}
	// Inline tags left empty, then the block when nothing is left.
	$xp = new DOMXPath( $block->ownerDocument );
	foreach ( iterator_to_array( $xp->query( './/*[not(self::img) and not(self::br) and not(.//img)]', $block ) ) as $el ) {
		if ( $el->parentNode && '' === trim( $el->textContent ) ) {
			$el->parentNode->removeChild( $el );
		}
	}
	if ( '' === trim( preg_replace( '/[\s\x{00A0}]+/u', '', $block->textContent ) ) && ! $block->getElementsByTagName( 'img' )->length && $block->parentNode ) {
		$block->parentNode->removeChild( $block );
	}
}

/**
 * Has a heading nothing under it (the next content is another heading of
 * the same or a higher level, or nothing)?
 *
 * @param DOMElement $h    Heading.
 * @param DOMNode    $root Root.
 * @return bool
 */
function mcrb_hidden_claims_heading_empty( $h, $root ) {
	$level = (int) substr( $h->nodeName, 1 );
	for ( $n = $h; $n && $n !== $root; $n = $n->parentNode ) {
		for ( $s = $n->nextSibling; $s; $s = $s->nextSibling ) {
			if ( $s instanceof DOMText ) {
				if ( '' !== trim( $s->nodeValue ) ) {
					return false;
				}
				continue;
			}
			if ( ! $s instanceof DOMElement ) {
				continue;
			}
			if ( preg_match( '/^h([1-6])$/', $s->nodeName, $hm ) ) {
				return (int) $hm[1] <= $level;
			}
			$first = ( new DOMXPath( $s->ownerDocument ) )->query( './/h1|.//h2|.//h3|.//h4|.//h5|.//h6', $s )->item( 0 );
			$text  = trim( $s->textContent );
			if ( $first && '' === trim( mcrb_hidden_claims_text_before( $s, $first ) ) && ! mcrb_hidden_claims_has_media_before( $s, $first ) ) {
				return (int) substr( $first->nodeName, 1 ) <= $level;
			}
			if ( '' !== $text || $s->getElementsByTagName( 'img' )->length || in_array( $s->nodeName, array( 'img', 'iframe', 'table' ), true ) ) {
				return false;
			}
		}
	}
	return true;
}

/**
 * Text of a container before one of its descendants.
 *
 * @param DOMElement $container Container.
 * @param DOMElement $stop      Descendant.
 * @return string
 */
function mcrb_hidden_claims_text_before( $container, $stop ) {
	$out  = '';
	$done = false;
	$walk = static function ( $node ) use ( &$walk, &$out, &$done, $stop ) {
		foreach ( $node->childNodes as $c ) {
			if ( $done || $c === $stop ) {
				$done = true;
				return;
			}
			if ( $c instanceof DOMText ) {
				$out .= $c->nodeValue;
			} elseif ( $c instanceof DOMElement ) {
				$walk( $c );
			}
		}
	};
	$walk( $container );
	return $out;
}

/**
 * Is there an image in a container before one of its descendants?
 *
 * @param DOMElement $container Container.
 * @param DOMElement $stop      Descendant.
 * @return bool
 */
function mcrb_hidden_claims_has_media_before( $container, $stop ) {
	$found = null;
	$walk  = static function ( $node ) use ( &$walk, &$found, $stop ) {
		foreach ( $node->childNodes as $c ) {
			if ( null !== $found ) {
				return;
			}
			if ( $c === $stop ) {
				$found = false;
				return;
			}
			if ( $c instanceof DOMElement ) {
				if ( 'img' === $c->nodeName ) {
					$found = true;
					return;
				}
				$walk( $c );
			}
		}
	};
	$walk( $container );
	return true === $found;
}
