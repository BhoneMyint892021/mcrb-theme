<?php
/**
 * Homepage "old page text": every word of the old Elementor homepage
 * (post_content of the front page) shown on the new homepage (the project rules
 * rule 2, the client's checkpoint 1 note: the homepage is a top Google page).
 *
 * Light cleaning only, NOT the MRB content cleaner (which hides short
 * lines, old hero lines and button words):
 * - removed: shortcodes (old slider, review widgets), scripts, styles,
 *   iframes (the old map), forms, inline SVG icons; empty wrappers;
 * - old price figures ("350THB/Day", "300 THB") are hidden, the rest of
 *   their line stays (client, 23 Nov 2026), unless Customizer → MCRB contact
 *   & shop → "Homepage: show old prices" is on; the word check lists them;
 * - H1 → H2 (one H1 per page: the hero title);
 * - photos are kept, moved under the text as a small gallery.
 *
 * Tools → MCRB tools → "Homepage word check" compares the words of the old
 * text with the words shown and lists every word that is not shown.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Words of a text (letters / numbers, Thai included), in order.
 *
 * @param string $text Plain text.
 * @return string[]
 */
function mcrb_old_text_words( $text ) {
	$text = html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' );
	preg_match_all( "/[\\p{L}\\p{N}][\\p{L}\\p{N}\\p{M}'\u{2019}.,-]*[\\p{L}\\p{N}]|[\\p{L}\\p{N}]/u", $text, $m );
	return $m[0];
}

/**
 * One word count for every check (0.7.1, client: "one consistent word
 * count"). Each old word is counted once, in this order:
 * 1. approved: words of lines removed / replaced with the client's OK (homepage
 *    bike list; old counter start numbers, carousel "Previous" / "Next");
 * 2. price: words of the hidden price figures, counted like the Hidden
 *    prices list ("350THB/Day" = 2 words);
 * 3. shown: on the new page;
 * 4. other: not shown (must be 0).
 * So old words = shown + price + approved + other, always.
 *
 * Glued words: the old stripped text sometimes glues two element texts
 * ("Working hours" + "Mon…" = "hoursMon"). A word not shown that is two
 * words shown on the new page (each shown more often than the old text
 * has it) counts as shown, and is listed in "glued".
 *
 * @param string[] $in       Old words.
 * @param string[] $out      Words shown.
 * @param string[] $price    Words of the hidden price figures.
 * @param string[] $approved Words removed with the client's OK.
 * @return array{in:int,shown:int,price:int,approved:int,other:int,other_words:array<string,int>,glued:array<int,array{0:string,1:string,2:string}>}
 */
function mcrb_word_partition( $in, $out, $price = array(), $approved = array() ) {
	$count = static function ( $words ) {
		$c = array();
		foreach ( $words as $w ) {
			$w       = mb_strtolower( (string) $w, 'UTF-8' );
			$c[ $w ] = ( $c[ $w ] ?? 0 ) + 1;
		}
		return $c;
	};
	$cin  = $count( $in );
	$cout = $count( $out );
	$cp   = $count( $price );
	$ca   = $count( $approved );
	$sum  = array(
		'in'          => count( $in ),
		'shown'       => 0,
		'price'       => 0,
		'approved'    => 0,
		'other'       => 0,
		'other_words' => array(),
		'glued'       => array(),
	);
	$used = array(); // Shown words used, per word.
	foreach ( $cin as $w => $n ) {
		$a = min( $n, $ca[ $w ] ?? 0 );
		$p = min( $n - $a, $cp[ $w ] ?? 0 );
		$s = min( $n - $a - $p, $cout[ $w ] ?? 0 );
		$o = $n - $a - $p - $s;
		$sum['approved'] += $a;
		$sum['price']    += $p;
		$sum['shown']    += $s;
		$used[ $w ]       = $s;
		if ( $o ) {
			$sum['other_words'][ $w ] = $o;
		}
	}
	// Glued words: split into two words with spare shown copies.
	$spare = static function ( $x ) use ( &$cout, &$used ) {
		return ( $cout[ $x ] ?? 0 ) - ( $used[ $x ] ?? 0 );
	};
	foreach ( $sum['other_words'] as $w => $o ) {
		$len = mb_strlen( $w, 'UTF-8' );
		for ( $i = 1; $i < $len && $o > 0; $i++ ) {
			$a = mb_substr( $w, 0, $i, 'UTF-8' );
			$b = mb_substr( $w, $i, null, 'UTF-8' );
			while ( $o > 0 && $spare( $a ) > 0 && $spare( $b ) > 0 && ( $a !== $b || $spare( $a ) > 1 ) ) {
				$used[ $a ] = ( $used[ $a ] ?? 0 ) + 1;
				$used[ $b ] = ( $used[ $b ] ?? 0 ) + 1;
				--$o;
				++$sum['shown'];
				$sum['glued'][] = array( $w, $a, $b );
			}
		}
		if ( $o ) {
			$sum['other_words'][ $w ] = $o;
		} else {
			unset( $sum['other_words'][ $w ] );
		}
	}
	$sum['other'] = (int) array_sum( $sum['other_words'] );
	return $sum;
}

/**
 * Plain text of an HTML string (block tags become spaces).
 *
 * @param string $html HTML.
 * @return string
 */
function mcrb_old_text_plain( $html ) {
	$html = preg_replace( '#<(script|style|noscript)[^>]*>.*?</\1>#is', ' ', (string) $html );
	$html = str_replace( '<', ' <', $html );
	return trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $html ) ) );
}

/**
 * The old homepage text, lightly cleaned.
 *
 * @param WP_Post|null $post Front page (default: Settings → Reading).
 * @return array{html:string,images:array,removed:array,words_in:int,words_out:int,missing:array,moved:array,bike_types:array,counters:array,approved:string[],words_ok:int}
 */
function mcrb_old_text( $post = null ) {
	static $cache = array();
	$post = $post ? $post : get_post( (int) get_option( 'page_on_front' ) );
	$empty = array(
		'html'       => '',
		'images'     => array(),
		'removed'    => array(),
		'words_in'   => 0,
		'words_out'  => 0,
		'missing'    => array(),
		'moved'      => array(),
		'bike_types' => array(),
		'counters'   => array(),
		'approved'   => array(),
		'words_ok'   => 0,
		'cp1'        => array( 'count' => 0, 'split' => array(), 'shortcodes' => 0 ),
		'count'      => array(
			'in'          => 0,
			'shown'       => 0,
			'price'       => 0,
			'approved'    => 0,
			'other'       => 0,
			'other_words' => array(),
			'glued'       => array(),
		),
	);
	if ( ! $post ) {
		return $empty;
	}
	$show_prices = (bool) get_theme_mod( 'mcrb_old_text_prices', false );
	$key         = $post->ID . ':' . (int) $show_prices . ':' . md5( $post->post_content );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	$source = strip_shortcodes( (string) $post->post_content );
	// 0.7.2: the count of checkpoint 1 (the Elementor check of 0.1.0: tags
	// and registered shortcodes out, its own word rule) to explain 953 → 952.
	$cp1_rule  = "/[\\p{L}\\p{N}][\\p{L}\\p{N}\\p{M}'\u{2019}-]*/u";
	$cp1_text  = html_entity_decode( wp_strip_all_tags( str_replace( '<', ' <', $source ) ), ENT_QUOTES, 'UTF-8' );
	$cp1_count = (int) preg_match_all( $cp1_rule, $cp1_text );
	// Unknown / unregistered shortcodes (plugin off) stay as text: drop them too.
	$source = preg_replace( '/\[\/?[a-zA-Z][\w-]*(?:\s[^\]]*)?\]/', '', $source );
	$cp1_after = (int) preg_match_all( $cp1_rule, html_entity_decode( wp_strip_all_tags( str_replace( '<', ' <', $source ) ), ENT_QUOTES, 'UTF-8' ) );

	$result = $empty;
	if ( '' === trim( $source ) || ! class_exists( 'DOMDocument' ) ) {
		return $result;
	}

	$internal = libxml_use_internal_errors( true );
	$dom      = new DOMDocument();
	$dom->loadHTML( '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="mcrb-old">' . $source . '</div></body></html>', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $internal );
	$xp   = new DOMXPath( $dom );
	$root = $xp->query( '//div[@id="mcrb-old"]' )->item( 0 );
	if ( ! $root ) {
		return $result;
	}

	// Words of the old text (what Google saw), before any change.
	$words_in = mcrb_old_text_words( mcrb_old_text_plain( $dom->saveHTML( $root ) ) );

	// 1. Things that cannot work without Elementor.
	foreach ( iterator_to_array( $xp->query( './/script|.//style|.//noscript|.//iframe|.//form|.//svg|.//link|.//meta', $root ) ) as $node ) {
		$text = trim( $node->textContent );
		if ( '' !== $text && ! in_array( $node->nodeName, array( 'script', 'style', 'svg' ), true ) ) {
			$result['removed'][] = array( 'why' => $node->nodeName, 'text' => $text );
		}
		$node->parentNode->removeChild( $node );
	}

	// Elementor counters ("Big Bikes"): the page HTML holds "0", the number
	// counted up with JavaScript to data-to-value. The numbers strip shows
	// the real count instead (word check report).
	$result['counters'] = array();
	foreach ( iterator_to_array( $xp->query( './/*[@data-to-value]', $root ) ) as $node ) {
		$result['counters'][] = array(
			'html_text' => trim( $node->textContent ),
			'to'        => (string) $node->getAttribute( 'data-to-value' ),
		);
	}

	// 2. Photos: collected (no duplicates), no longer shown as a gallery
	// (the word check lists them, and where the homepage uses them).
	$seen = array();
	foreach ( iterator_to_array( $xp->query( './/img', $root ) ) as $img ) {
		$src = (string) $img->getAttribute( 'src' );
		if ( '' === $src && $img->getAttribute( 'data-src' ) ) {
			$src = (string) $img->getAttribute( 'data-src' );
		}
		$src = preg_replace( '/-\d+x\d+(?=\.(?:jpe?g|png|webp|gif)$)/i', '', strtok( $src, '?' ) );
		if ( '' !== $src && ! isset( $seen[ $src ] ) && ! preg_match( '/\.svg$/i', $src ) ) {
			$seen[ $src ]       = true;
			$result['images'][] = array(
				'src' => $src,
				'id'  => attachment_url_to_postid( $src ),
				'alt' => trim( (string) $img->getAttribute( 'alt' ) ),
			);
		}
		$box = $img->parentNode;
		$img->parentNode->removeChild( $img );
		// A figure / link left with only a caption keeps the caption text.
		while ( $box && $box !== $root && 'a' === $box->nodeName && '' === trim( $box->textContent ) ) {
			$parent = $box->parentNode;
			$parent->removeChild( $box );
			$box = $parent;
		}
	}

	// 3. Old price figures (client, 23 Nov 2026): only the figures go ("350THB/Day",
	// "300 THB"), the rest of each line stays; each is listed (word check,
	// "Hidden prices").
	if ( ! $show_prices && function_exists( 'mcrb_dom_hide_price_figures' ) ) {
		foreach ( mcrb_dom_hide_price_figures( $xp, $root ) as $fig ) {
			$result['removed'][] = array(
				'why'    => 'price',
				'text'   => $fig[0],
				'figure' => $fig[1],
			);
		}
	}

	// 4. One H1 per page: H1 → H2 (same words).
	foreach ( iterator_to_array( $xp->query( './/h1', $root ) ) as $h1 ) {
		$h2 = $dom->createElement( 'h2' );
		while ( $h1->firstChild ) {
			$h2->appendChild( $h1->firstChild );
		}
		$h1->parentNode->replaceChild( $h2, $h1 );
	}

	// 5. Plain markup: keep href on links, drop Elementor attributes.
	foreach ( iterator_to_array( $xp->query( './/*', $root ) ) as $el ) {
		$keep = 'a' === $el->nodeName ? array( 'href' ) : array();
		foreach ( iterator_to_array( $el->attributes ) as $attr ) {
			if ( ! in_array( $attr->nodeName, $keep, true ) ) {
				$el->removeAttribute( $attr->nodeName );
			}
		}
	}
	// Empty blocks go (a <br> or a space only).
	for ( $pass = 0; $pass < 4; $pass++ ) {
		foreach ( iterator_to_array( $xp->query( './/p|.//div|.//span|.//li|.//ul|.//ol|.//a|.//h2|.//h3|.//h4|.//h5|.//h6|.//figure|.//section|.//strong|.//em|.//b|.//i|.//tr|.//table|.//tbody', $root ) ) as $el ) {
			if ( '' === trim( str_replace( "\xC2\xA0", ' ', $el->textContent ) ) && $el->parentNode ) {
				$el->parentNode->removeChild( $el );
			}
		}
	}

	$html = '';
	foreach ( $root->childNodes as $child ) {
		$html .= $dom->saveHTML( $child );
	}
	// div / section / span wrappers carry no meaning once Elementor is off.
	// Wrappers: a <div> boundary becomes a line break (texts of separate old
	// blocks stay separate strings: readable, and TranslatePress finds their
	// old Thai); <span> and other wrappers are just removed. No break next
	// to a paragraph, heading or list.
	$html = preg_replace( '#</?(?:section|span|article|header|footer)>#i', '', $html );
	$html = preg_replace( '#<div>#i', '', $html );
	$html = preg_replace( '#</div>#i', '<br>', $html );
	$html = preg_replace( '#(?:<br>\s*)+#i', '<br>', $html );
	$html = preg_replace( '#(</(?:p|h[1-6]|ul|ol|li|figure|figcaption|table|blockquote|a)>|^)\s*<br>#i', '$1', $html );
	$html = preg_replace( '#<br>\s*(<(?:p|h[1-6]|ul|ol|figure|table|blockquote)\b|$)#i', '$1', $html );
	$html = preg_replace( '#<br>\s*(<a\b)#i', ' $1', $html );
	$html = preg_replace( '/\n\s*\n+/', "\n", $html );

	// Lines the approved design shows in its own sections (hero title,
	// Bike types cards, Services, Why choose us…): taken out here, shown
	// there word for word, and still counted as shown by the word check.
	// The text is cut into blocks (heading, paragraph, list item, a line
	// between two old <div>s, a "Learn More" button); a move takes whole
	// blocks. A line that is not found stays in "About our shop" below:
	// no word can be lost.
	$tokens               = mcrb_old_text_tokens( $html );
	$result['bike_types'] = mcrb_old_text_take_bike_types( $tokens );
	$result['moved']      = mcrb_old_text_take_moves( $tokens );
	mcrb_old_text_take_visit_info( $tokens, $result['moved'] );
	// The old bike list (Bike types) is taken out but not shown: removed
	// with the client's written OK (rule 2 exception, 23 Nov 2026). Its words are
	// counted apart ("Removed (client OK…)"), never as missing, and never fall
	// back into "About our shop".
	$moved_plain    = '';
	$approved_plain = '';
	foreach ( $tokens as $token ) {
		if ( 'bike_types' === $token['used'] ) {
			$approved_plain      .= ' ' . $token['text'];
			$result['approved'][] = $token['text'];
		} elseif ( in_array( $token['used'], array( 'stats_line', 'stat_big', 'stat_auto', 'stat_manual', 'stat_central' ), true ) ) {
			// 0.8.4: the old counter lines are no longer shown (the client's approved
			// exception, "homepage stats band replaced", 24 Nov 2026).
			$approved_plain          .= ' ' . $token['text'];
			$result['approved_stats'] = trim( ( $result['approved_stats'] ?? '' ) . ' ' . $token['text'] );
		} elseif ( $token['used'] ) {
			$moved_plain .= ' ' . $token['text'];
		}
	}

	$result['html'] = mcrb_old_text_rebuild( $tokens );
	// 0.8.0: the same old text layouts as every page ("700 reviews and
	// rolling!" never alone); same words.
	if ( function_exists( 'mcrb_layouts_html' ) ) {
		$result['html'] = mcrb_layouts_html( $result['html'] );
	}
	// 0.8.5: approved replacements (old e-mails, Nob's title) here too.
	$result['replaced'] = array();
	if ( function_exists( 'mcrb_approved_replace' ) ) {
		$result['html'] = mcrb_approved_replace( $result['html'], $result['replaced'] );
		// 0.9.38: the lines moved into the design's sections ("Phone &
		// Email" of the map band, story, lessons…) get the same replacements
		// (the former shop e-mail → today's, data-no-translation in HTML).
		// Listed once, from the moved words as shown.
		$moved_plain = mcrb_approved_replace( $moved_plain, $result['replaced'], false );
		foreach ( $result['moved'] as $key => $move ) {
			$skip = array();
			foreach ( array( 'title', 'text' ) as $part ) {
				if ( isset( $move[ $part ] ) && is_string( $move[ $part ] ) ) {
					$result['moved'][ $key ][ $part ] = mcrb_approved_replace( $move[ $part ], $skip, false );
				}
			}
			if ( isset( $move['title_html'] ) && is_string( $move['title_html'] ) ) {
				$result['moved'][ $key ]['title_html'] = mcrb_approved_replace( $move['title_html'], $skip );
			}
			foreach ( (array) ( $move['body'] ?? array() ) as $i => $block ) {
				if ( isset( $block['html'] ) ) {
					$result['moved'][ $key ]['body'][ $i ]['html'] = mcrb_approved_replace( (string) $block['html'], $skip );
				}
				if ( isset( $block['text'] ) ) {
					$result['moved'][ $key ]['body'][ $i ]['text'] = mcrb_approved_replace( (string) $block['text'], $skip, false );
				}
				if ( ! empty( $block['href'] ) ) {
					$result['moved'][ $key ]['body'][ $i ]['href'] = mcrb_approved_replace( (string) $block['href'], $skip, false );
				}
			}
		}
	}

	// Word check: every old word must be shown.
	$words_out = mcrb_old_text_words( mcrb_old_text_plain( $result['html'] ) . ' ' . $moved_plain );
	$count     = static function ( $words ) {
		$c = array();
		foreach ( $words as $w ) {
			$w       = mb_strtolower( $w, 'UTF-8' );
			$c[ $w ] = ( $c[ $w ] ?? 0 ) + 1;
		}
		return $c;
	};
	$words_ok = mcrb_old_text_words( $approved_plain );
	$in       = $count( $words_in );
	$out      = $count( $words_out );
	$ok       = $count( $words_ok );
	foreach ( $in as $w => $n ) {
		$shown = ( $out[ $w ] ?? 0 ) + ( $ok[ $w ] ?? 0 );
		if ( $shown < $n ) {
			$result['missing'][ $w ] = $n - $shown;
		}
	}
	$result['words_in']  = count( $words_in );
	$result['words_out'] = count( $words_out );
	$result['words_ok']  = count( $words_ok );
	$result['words_ok_stats'] = count( mcrb_old_text_words( $result['approved_stats'] ?? '' ) );
	// 0.7.1: the one word count (mcrb_word_partition()): old words = shown +
	// old price words hidden + removed (client OK) + other (must be 0).
	$price_words = array();
	foreach ( $result['removed'] as $line ) {
		if ( 'price' === $line['why'] ) {
			$price_words = array_merge( $price_words, mcrb_old_text_words( $line['figure'] ?? $line['text'] ) );
		}
	}
	$result['count']   = mcrb_word_partition( $words_in, $words_out, $price_words, array_merge( $words_ok, mcrb_old_text_words( implode( ' ', array_map( 'wp_strip_all_tags', array_column( $result['replaced'], 0 ) ) ) ) ) );
	// Why the checkpoint 1 count differs: its rule split words at "." and ","
	// ("rentascooterbangkok.com" = 2 words then, 1 now; "1,500" = 2 then, 1
	// now), and it counted the names of unregistered shortcodes.
	$diff = array();
	foreach ( $words_in as $w ) {
		$n = (int) preg_match_all( $cp1_rule, $w );
		if ( $n > 1 ) {
			$diff[] = array( $w, $n );
		}
	}
	$result['cp1'] = array(
		'count'      => $cp1_count,
		'split'      => $diff, // [word now, words then].
		'shortcodes' => $cp1_count - $cp1_after,
	);
	$result['missing'] = $result['count']['other_words']; // Words not shown that are not price figures (must be none).

	$cache[ $key ] = $result;
	return $result;
}

/**
 * Plain text of an old HTML fragment: tags out, entities decoded, spaces
 * collapsed.
 *
 * @param string $html HTML.
 * @return string
 */
function mcrb_old_text_clean( $html ) {
	$text = html_entity_decode( wp_strip_all_tags( str_replace( '<', ' <', (string) $html ) ), ENT_QUOTES, 'UTF-8' );
	return trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) );
}

/**
 * One block of the old text.
 *
 * @param string $tag   'h2'…'h6', 'p', 'li', 'bare' (a line between two old
 *                      <div>s), 'a' (a block that is only a link)…
 * @param string $inner Inner HTML.
 * @return array{tag:string,html:string,text:string,href:string,used:string}
 */
function mcrb_old_text_token( $tag, $inner ) {
	$inner = trim( (string) $inner );
	$href  = '';
	if ( preg_match( '#^<a\b([^>]*)>(.*)</a>$#is', $inner, $m ) && false === stripos( $m[2], '<a' ) ) {
		if ( preg_match( '/\bhref\s*=\s*"([^"]*)"/i', $m[1], $h ) ) {
			$href = html_entity_decode( $h[1], ENT_QUOTES, 'UTF-8' );
		}
		if ( 'bare' === $tag ) {
			$tag = 'a';
		}
	}
	return array(
		'tag'  => $tag,
		'html' => $inner,
		'text' => mcrb_old_text_clean( $inner ),
		'href' => $href,
		'used' => '',
	);
}

/**
 * Adds the blocks of a run of inline HTML: a "Learn More" / "View All"
 * button is a block of its own.
 *
 * @param string $tag    Tag of the run ('bare' or 'p').
 * @param string $html   HTML.
 * @param array  $tokens Blocks (by reference).
 */
function mcrb_old_text_add_run( $tag, $html, &$tokens ) {
	$parts = preg_split( '#(<a\b[^>]*>\s*(?:learn\s+more|view\s+all)\s*</a>)#i', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( (array) $parts as $i => $part ) {
		if ( '' === mcrb_old_text_clean( $part ) ) {
			continue;
		}
		$tokens[] = mcrb_old_text_token( $i % 2 ? 'bare' : $tag, $part );
	}
}

/**
 * The cleaned old text cut into blocks, in order.
 *
 * @param string $html Cleaned old text.
 * @return array[] Blocks (mcrb_old_text_token()).
 */
function mcrb_old_text_tokens( $html ) {
	$tokens = array();
	$pos    = 0;
	$re     = '#<(h[1-6]|p|li|figure|blockquote|table)\b[^>]*>(.*?)</\1>|</?(?:ul|ol)\b[^>]*>|<br\s*/?>#is';
	if ( preg_match_all( $re, (string) $html, $all, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		foreach ( $all as $m ) {
			mcrb_old_text_add_run( 'bare', substr( $html, $pos, $m[0][1] - $pos ), $tokens );
			if ( isset( $m[1] ) && $m[1][1] >= 0 && '' !== $m[1][0] ) {
				$tag = strtolower( $m[1][0] );
				if ( 'p' === $tag ) {
					mcrb_old_text_add_run( 'p', $m[2][0], $tokens );
				} elseif ( '' !== mcrb_old_text_clean( $m[2][0] ) ) {
					$tokens[] = mcrb_old_text_token( $tag, $m[2][0] );
				}
			}
			$pos = $m[0][1] + strlen( $m[0][0] );
		}
	}
	mcrb_old_text_add_run( 'bare', substr( (string) $html, $pos ), $tokens );
	return $tokens;
}

/**
 * The blocks not moved, back to HTML ("About our shop").
 *
 * @param array[] $tokens Blocks.
 * @return string
 */
function mcrb_old_text_rebuild( $tokens ) {
	$html = '';
	$list = false;
	foreach ( $tokens as $t ) {
		if ( $t['used'] ) {
			continue;
		}
		if ( 'li' === $t['tag'] ) {
			$html .= ( $list ? '' : '<ul>' ) . '<li>' . $t['html'] . '</li>';
			$list  = true;
			continue;
		}
		if ( $list ) {
			$html .= "</ul>\n";
			$list  = false;
		}
		$tag   = in_array( $t['tag'], array( 'bare', 'a' ), true ) ? 'p' : $t['tag'];
		$html .= '<' . $tag . '>' . $t['html'] . '</' . $tag . ">\n";
	}
	return trim( $html . ( $list ? '</ul>' : '' ) );
}

/**
 * Is the block a button "Learn More" / "View All"?
 *
 * @param array|null $t     Block.
 * @param string     $label 'learn' or 'view'.
 * @return bool
 */
function mcrb_old_text_is_button( $t, $label = 'learn' ) {
	if ( ! $t ) {
		return false;
	}
	$re = 'view' === $label ? '/^view\s+all\s*(?:→|>|»)?$/iu' : '/^learn\s+more\s*(?:→|>|»)?$/iu';
	return (bool) preg_match( $re, $t['text'] );
}

/**
 * Is the block a heading?
 *
 * @param array $t Block.
 * @return bool
 */
function mcrb_old_text_is_heading( $t ) {
	return (bool) preg_match( '/^h[1-6]$/', $t['tag'] );
}

/**
 * Old homepage lines shown in a section of the new homepage instead of
 * "About our shop": key => [
 *   'match' => regex of the whole line (case and spaces free),
 *   'body'  => 0 (the line only), 1 (+ the next text block), 'multi' (+ the
 *              next text blocks, up to 'max', until a heading, a button or
 *              another line of this list),
 *   'more'  => true: + the "Learn More" button after it (its link is kept),
 *   'num'   => true: an old counter label, with its number next to it.
 * ]. Order matters: the first match wins.
 *
 * @return array<string,array>
 */
function mcrb_old_text_moves() {
	$card = array( 'body' => 1, 'more' => true );
	$text = array( 'body' => 'multi', 'max' => 4, 'more' => true );
	return array(
		// Hero, fleet, reviews.
		'hero_pill'      => array( 'match' => '\#1\s+motorcycle\s+rental\s+in\s+bangkok\s+since\s+\d{4}' ),
		'hero_title'     => array( 'match' => 'bangkok\s+motorcycle\s+rental' ),
		'fleet_eyebrow'  => array( 'match' => 'our\s+motorcycles' ),
		'reviews_title'  => array( 'match' => 'what\s+our\s+customers\s+have\s+to\s+say' ),
		'reviews_banner' => array( 'match' => '700\s+reviews\s+and\s+rolling.*' ),
		// Numbers strip (old counters): one line on the real homepage, or
		// one block per counter.
		'stats_line'     => array( 'match' => 'big\s+bikes\s+[\d.,+]+\s+automatic\s+scooters\s+[\d.,+]+\s+manual\s+city\s+bikes\s+[\d.,+]+\s+central\s+location\s+[\d.,+]+' ),
		'stat_big'       => array( 'match' => '(?:[\d.,+]+\s+)?big\s+bikes(?:\s+[\d.,+]+)?', 'num' => true ),
		'stat_auto'      => array( 'match' => '(?:[\d.,+]+\s+)?automatic\s+scooters(?:\s+[\d.,+]+)?', 'num' => true ),
		'stat_manual'    => array( 'match' => '(?:[\d.,+]+\s+)?manual\s+city\s+bikes(?:\s+[\d.,+]+)?', 'num' => true ),
		'stat_central'   => array( 'match' => '(?:[\d.,+]+\s+)?central\s+location(?:\s+[\d.,+]+)?', 'num' => true ),
		// Lessons band, Services (the old h3 "Services" is the eyebrow).
		'svc_eyebrow'    => array( 'match' => 'services' ),
		'lessons'        => array_merge( $text, array( 'match' => 'driving\s+lessons?' ) ),
		'svc_rental'     => array_merge( $text, array( 'match' => 'motorcycle\s+rentals?' ) ),
		'svc_bigbike'    => array_merge( $text, array( 'match' => 'big\s+bike\s+rentals?' ) ),
		'svc_licence'    => array_merge( $text, array( 'match' => 'driving\s+licen[cs]es?', 'max' => 8 ) ),
		'secondhand'     => array_merge( $text, array( 'match' => 'second\s*-?\s*hand\s+motorcycles' ) ),
		// Accessories, Payment Methods.
		'acc_title'      => array( 'match' => 'accessories' ),
		'acc_1'          => array( 'match' => 'motorbike\s+helmets?' ),
		'acc_2'          => array( 'match' => 'motorbike\s+gloves' ),
		'acc_3'          => array( 'match' => 'gps\s*/\s*cell\s*phone\s+holders?' ),
		'acc_4'          => array( 'match' => 'battery\s+chargers?' ),
		'pay_title'      => array( 'match' => 'payment\s+methods?', 'body' => 'multi', 'max' => 8 ),
		// About: Who are we / Why choose us?
		'why_eyebrow'    => array( 'match' => 'who\s+are\s+we\s*\??' ),
		'why_title'      => array( 'match' => 'why\s+choose\s+us\s*\?' ),
		'story_1'        => array( 'match' => 'after\s+only\s+a\s+few\s+days\s+in\s+bangkok.*' ),
		'story_2'        => array( 'match' => 'our\s+main\s+goal\s+is.*' ),
		'why_1'          => array_merge( $card, array( 'match' => 'modern\s+fleet' ) ),
		'why_2'          => array_merge( $card, array( 'match' => 'quality\s+standard' ) ),
		'why_3'          => array_merge( $card, array( 'match' => 'safety\s+is\s+our\s+\#1\s+priority' ) ),
		'why_4'          => array_merge( $card, array( 'match' => 'insurance' ) ),
		// Visit the shop.
		'visit_hours'    => array( 'match' => 'working\s+hours', 'body' => 'multi', 'max' => 2 ),
		'visit_address'  => array( 'match' => 'address', 'body' => 'multi', 'max' => 2 ),
		'visit_contact'  => array( 'match' => 'phone\s*(?:&|and)\s*e-?mail', 'body' => 'multi', 'max' => 3 ),
		// Last band.
		'cta_title'      => array( 'match' => 'best\s+bangkok\s+motorcycle\s+rental' ),
		'cta_1'          => array( 'match' => 'if\s+you\s+are\s+wondering.*' ),
		'cta_2'          => array( 'match' => 'what\s+are\s+you\s+waiting.*' ),
	);
}

/**
 * Takes the lines of mcrb_old_text_moves() out of the blocks.
 *
 * @param array[] $tokens Blocks (by reference: moved blocks get 'used').
 * @return array<string,array{title:string,title_html:string,text:string,body:array,more:array|null,more_href:string,num:string}>
 */
function mcrb_old_text_take_moves( &$tokens ) {
	$moves = mcrb_old_text_moves();
	$res   = array();
	foreach ( $moves as $key => $move ) {
		$res[ $key ] = '#^(?:' . $move['match'] . ')$#isu';
	}
	$is_line = static function ( $t ) use ( $res ) {
		foreach ( $res as $re ) {
			if ( preg_match( $re, $t['text'] ) ) {
				return true;
			}
		}
		return false;
	};
	$free = static function ( $i ) use ( &$tokens ) {
		return isset( $tokens[ $i ] ) && '' === $tokens[ $i ]['used'];
	};

	$out = array();
	$n   = count( $tokens );
	foreach ( $moves as $key => $move ) {
		for ( $i = 0; $i < $n; $i++ ) {
			if ( ! $free( $i ) || ! preg_match( $res[ $key ], $tokens[ $i ]['text'] ) ) {
				continue;
			}
			$num = -1;
			if ( ! empty( $move['num'] ) && ! preg_match( '/\d/', $tokens[ $i ]['text'] ) ) {
				foreach ( array( $i + 1, $i - 1 ) as $j ) {
					if ( $free( $j ) && preg_match( '/^[\d.,+%]+$/u', $tokens[ $j ]['text'] ) ) {
						$num = $j;
						break;
					}
				}
				if ( $num < 0 ) {
					continue; // A counter label always has its number next to it.
				}
			}
			$entry = array(
				'title'      => $tokens[ $i ]['text'],
				'title_html' => $tokens[ $i ]['html'],
				'text'       => '',
				'body'       => array(),
				'more'       => null,
				'more_href'  => '',
				'num'        => '',
			);
			$tokens[ $i ]['used'] = $key;
			if ( $num >= 0 ) {
				$entry['num']           = $tokens[ $num ]['text'];
				$tokens[ $num ]['used'] = $key;
			}
			$body = $move['body'] ?? 0;
			$max  = 1 === $body ? 1 : (int) ( $move['max'] ?? 0 );
			$j    = $i + 1;
			while ( $body && count( $entry['body'] ) < $max && $free( $j ) ) {
				$t = $tokens[ $j ];
				if ( mcrb_old_text_is_heading( $t ) || mcrb_old_text_is_button( $t ) || mcrb_old_text_is_button( $t, 'view' ) || $is_line( $t ) ) {
					break;
				}
				$entry['body'][]      = $t;
				$tokens[ $j ]['used'] = $key;
				++$j;
			}
			if ( ! empty( $move['more'] ) && $free( $j ) && mcrb_old_text_is_button( $tokens[ $j ] ) ) {
				$entry['more']        = $tokens[ $j ];
				$entry['more_href']   = $tokens[ $j ]['href'];
				$tokens[ $j ]['used'] = $key;
			}
			$entry['text'] = trim( implode( ' ', wp_list_pluck( $entry['body'], 'text' ) ) );
			$out[ $key ]   = $entry;
			break;
		}
	}
	return $out;
}

/**
 * The old "bike types" cards: per card a type name, models (name, an
 * optional tagline, a "Learn More" button), the sentence "We offer
 * professional motor rental services…" and a "View All" button. Taken out
 * of the blocks only when every card reads well; otherwise nothing is
 * taken (the text stays in "About our shop").
 *
 * @param array[] $tokens Blocks (by reference).
 * @return array[] Cards: type, models[ name, tagline, href ], foot, view, view_href, extra.
 */
function mcrb_old_text_take_bike_types( &$tokens ) {
	$n    = count( $tokens );
	$feet = array();
	for ( $i = 0; $i < $n; $i++ ) {
		if ( preg_match( '/^we\s+offer\s+professional\s+motor\w*\s+rental\s+services\b/iu', $tokens[ $i ]['text'] ) ) {
			$feet[] = $i;
		}
	}
	if ( ! $feet ) {
		return array();
	}
	// The real MCRB layout: type, sentence, View All, then the models.
	$cards = mcrb_old_text_bike_types_head_first( $tokens, $feet );
	if ( $cards ) {
		return $cards;
	}

	// Other layout: type, the models, then the sentence and View All.
	// One card: blocks [from, foot) = type, then models ending with "Learn More".
	$parse = static function ( $from, $foot ) use ( &$tokens ) {
		if ( $from < 0 || $from >= $foot ) {
			return null;
		}
		$card  = array(
			'type'   => $tokens[ $from ],
			'models' => array(),
			'extra'  => array(),
			'from'   => $from,
		);
		$group = array();
		for ( $i = $from + 1; $i < $foot; $i++ ) {
			$t = $tokens[ $i ];
			if ( $t['used'] || mcrb_old_text_is_button( $t, 'view' ) ) {
				return null;
			}
			if ( mcrb_old_text_is_button( $t ) ) {
				if ( ! $group ) {
					return null;
				}
				$name              = array_shift( $group );
				$card['models'][] = array(
					'name'    => $name['text'],
					'tagline' => trim( implode( ' ', wp_list_pluck( $group, 'text' ) ) ),
					'href'    => '' !== $t['href'] ? $t['href'] : $name['href'],
					'size'    => count( $group ) + 1,
				);
				$group = array();
				continue;
			}
			$group[] = $t;
		}
		$card['extra'] = $group; // Text after the last button (none expected).
		if ( ! $card['models'] || count( mcrb_old_text_words( $card['type']['text'] ) ) > 6 || mcrb_old_text_is_button( $card['type'] ) ) {
			return null;
		}
		return $card;
	};

	$ends  = array();
	$cards = array();
	foreach ( $feet as $c => $foot ) {
		$ends[ $c ] = mcrb_old_text_is_button( $tokens[ $foot + 1 ] ?? null, 'view' ) ? $foot + 1 : $foot;
	}
	// Cards 2…n start right after the card before.
	foreach ( $feet as $c => $foot ) {
		if ( $c > 0 ) {
			$cards[ $c ] = $parse( $ends[ $c - 1 ] + 1, $foot );
			if ( ! $cards[ $c ] ) {
				return array();
			}
		}
	}
	// Card 1: walk back over its models ("Learn More" every 1–3 blocks).
	$first = -1;
	for ( $i = $feet[0] - 1; $i >= 0 && $i >= $feet[0] - 4; $i-- ) {
		if ( mcrb_old_text_is_button( $tokens[ $i ] ) ) {
			$first = $i;
			break;
		}
	}
	if ( $first < 0 ) {
		return array();
	}
	// A model is 1–2 blocks: the button before is at most 3 blocks back.
	for ( $k = $first - 1; $k >= 0 && $k >= $first - 3; $k-- ) {
		if ( $tokens[ $k ]['used'] || mcrb_old_text_is_button( $tokens[ $k ], 'view' ) ) {
			break;
		}
		if ( mcrb_old_text_is_button( $tokens[ $k ] ) ) {
			$first = $k;
		}
	}
	// Before its first button: [type, model] or [type, model, tagline].
	// The type looks like the other cards' type (same tag); else the
	// models look like the card's other models (with or without tagline).
	$type_tags = array();
	$sizes     = array();
	foreach ( $cards as $card ) {
		$type_tags[] = $card['type']['tag'];
		foreach ( $card['models'] as $model ) {
			$sizes[] = $model['size'];
		}
	}
	$start = -1;
	if ( $type_tags ) {
		$tag = array_search( max( array_count_values( $type_tags ) ), array_count_values( $type_tags ), true );
		foreach ( array( $first - 2, $first - 3 ) as $s ) {
			if ( $s >= 0 && $tokens[ $s ]['tag'] === $tag && ( $tokens[ $s + 1 ]['tag'] !== $tag ) ) {
				$start = $s;
				break;
			}
		}
	}
	if ( $start < 0 ) {
		$own = array();
		for ( $i = $first + 1, $size = 0; $i < $feet[0]; $i++ ) {
			++$size;
			if ( mcrb_old_text_is_button( $tokens[ $i ] ) ) {
				$own[] = $size - 1;
				$size  = 0;
			}
		}
		$all   = $own ? $own : $sizes;
		$size  = $all ? (int) round( array_sum( $all ) / count( $all ) ) : 1;
		$start = $first - 1 - max( 1, min( 2, $size ) );
	}
	$cards[0] = $parse( $start, $feet[0] );
	if ( ! $cards[0] ) {
		return array();
	}
	ksort( $cards );

	// Every card reads well: take the blocks out.
	$out = array();
	foreach ( $cards as $c => $card ) {
		for ( $i = $card['from']; $i <= $ends[ $c ]; $i++ ) {
			$tokens[ $i ]['used'] = 'bike_types';
		}
		$view  = $ends[ $c ] > $feet[ $c ] ? $tokens[ $ends[ $c ] ] : null;
		$out[] = array(
			'type'      => $card['type']['text'],
			'models'    => $card['models'],
			'extra'     => trim( implode( ' ', wp_list_pluck( $card['extra'], 'text' ) ) ),
			'foot'      => $tokens[ $feet[ $c ] ]['text'],
			'view'      => $view ? $view['text'] : '',
			'view_href' => $view ? $view['href'] : '',
		);
	}
	return $out;
}

/**
 * Bike types cards, layout of the real MCRB homepage: per group the type
 * (h4 "Automatic Scooters"), the sentence (h5 "We offer professional…"),
 * "View All", then each model: name (h2 "Honda Click"), an optional tagline
 * (a paragraph, any inline tags), "Learn More". Taken only when every
 * group reads well.
 *
 * @param array[] $tokens Blocks (by reference).
 * @param int[]   $feet   Indexes of the sentences.
 * @return array[] Cards (see mcrb_old_text_take_bike_types()), or none.
 */
function mcrb_old_text_bike_types_head_first( &$tokens, $feet ) {
	$n     = count( $tokens );
	$cards = array();
	foreach ( $feet as $c => $foot ) {
		$type = $foot - 1;
		if ( $type < 0 || $tokens[ $type ]['used'] || mcrb_old_text_is_button( $tokens[ $type ] ) || mcrb_old_text_is_button( $tokens[ $type ], 'view' ) || count( mcrb_old_text_words( $tokens[ $type ]['text'] ) ) > 6 ) {
			return array();
		}
		$i    = $foot + 1;
		$view = null;
		if ( mcrb_old_text_is_button( $tokens[ $i ] ?? null, 'view' ) ) {
			$view = $tokens[ $i ];
			++$i;
		}
		$limit  = isset( $feet[ $c + 1 ] ) ? $feet[ $c + 1 ] - 1 : $n;
		$models = array();
		while ( $i < $limit ) {
			$name = $tokens[ $i ];
			if ( $name['used'] || mcrb_old_text_is_button( $name ) || mcrb_old_text_is_button( $name, 'view' ) ) {
				break;
			}
			if ( $i + 1 < $limit && mcrb_old_text_is_button( $tokens[ $i + 1 ] ) ) {
				$size = 1; // No tagline (TMAX 560, XMAX 300, Forza 350).
			} elseif ( $i + 2 < $limit && mcrb_old_text_is_button( $tokens[ $i + 2 ] ) && ! mcrb_old_text_is_heading( $tokens[ $i + 1 ] ) && ! mcrb_old_text_is_button( $tokens[ $i + 1 ], 'view' ) && ! $tokens[ $i + 1 ]['used'] ) {
				$size = 2;
			} else {
				break;
			}
			$more     = $tokens[ $i + $size ];
			$models[] = array(
				'name'    => $name['text'],
				'tagline' => 2 === $size ? $tokens[ $i + 1 ]['text'] : '',
				'href'    => '' !== $more['href'] ? $more['href'] : $name['href'],
				'size'    => $size,
			);
			$i += $size + 1;
		}
		if ( ! $models || $tokens[ $i - 1 ]['used'] ) {
			return array();
		}
		$cards[] = array(
			'from'      => $type,
			'to'        => $i - 1,
			'type'      => $tokens[ $type ]['text'],
			'models'    => $models,
			'extra'     => '',
			'foot'      => $tokens[ $foot ]['text'],
			'view'      => $view ? $view['text'] : '',
			'view_href' => $view ? $view['href'] : '',
		);
	}
	foreach ( $cards as $k => $card ) {
		for ( $i = $card['from']; $i <= $card['to']; $i++ ) {
			$tokens[ $i ]['used'] = 'bike_types';
		}
		unset( $cards[ $k ]['from'], $cards[ $k ]['to'] );
	}
	return array_values( $cards );
}

/**
 * The real MCRB homepage has the shop info as one paragraph ("working
 * hours Mon - Sun … Address Sukhumvit 26 Road … Phone & Email contact@…
 * +66…"): split into the three Visit the shop blocks (visit_hours,
 * visit_address, visit_contact), word for word.
 *
 * @param array[] $tokens Blocks (by reference).
 * @param array   $moved  Moved lines (by reference).
 */
function mcrb_old_text_take_visit_info( &$tokens, &$moved ) {
	if ( isset( $moved['visit_hours'] ) || isset( $moved['visit_address'] ) || isset( $moved['visit_contact'] ) ) {
		return;
	}
	$re = '/^(working\s*hours)\s*(.*?)\s*(address)\s*(.*?)\s*(phone\s*(?:&|and)\s*e-?mail)\s*(.*)$/isu';
	foreach ( $tokens as $i => $t ) {
		if ( $t['used'] || ! preg_match( $re, $t['text'], $m ) ) {
			continue;
		}
		$contact = $m[6];
		// "contact@…com+66905423035": the e-mail and the phone on two lines.
		$lines = preg_match( '/^(\S+@\S+?\.[a-z]{2,})\s*(\+?\d[\d\s-]{6,})$/iu', $contact, $c ) ? array( $c[1], $c[2] ) : array( $contact );
		$parts = array(
			'visit_hours'   => array( $m[1], array( $m[2] ) ),
			'visit_address' => array( $m[3], array( $m[4] ) ),
			'visit_contact' => array( $m[5], $lines ),
		);
		foreach ( $parts as $key => $part ) {
			$body = array();
			foreach ( array_filter( $part[1], 'strlen' ) as $line ) {
				$body[] = array(
					'tag'  => 'p',
					'html' => esc_html( $line ),
					'text' => $line,
					'href' => '',
					'used' => $key,
				);
			}
			$moved[ $key ] = array(
				'title'      => $part[0],
				'title_html' => esc_html( $part[0] ),
				'text'       => trim( implode( ' ', $part[1] ) ),
				'body'       => $body,
				'more'       => null,
				'more_href'  => '',
				'num'        => '',
			);
		}
		$tokens[ $i ]['used'] = 'visit_info';
		// The words as shown (the old inline tags glued "hours" to "Mon").
		$tokens[ $i ]['text'] = implode( ' ', array( $m[1], $m[2], $m[3], $m[4], $m[5], implode( ' ', $lines ) ) );
		return;
	}
}

/**
 * One moved line of the old homepage text (mcrb_old_text_moves()), or the
 * fallback when the old text does not have it (or on other pages).
 *
 * @param string $key      Key.
 * @param string $part     'title', 'text' or 'num'.
 * @param string $fallback Text when missing.
 * @return string
 */
function mcrb_old_text_moved( $key, $part = 'title', $fallback = '' ) {
	$move = mcrb_old_text_move( $key );
	$val  = $move && isset( $move[ $part ] ) && is_string( $move[ $part ] ) ? $move[ $part ] : '';
	return '' !== $val ? $val : $fallback;
}

/**
 * A whole moved line (title, body blocks, "Learn More" link), or null
 * (not found, or not the homepage).
 *
 * @param string $key Key of mcrb_old_text_moves().
 * @return array|null
 */
function mcrb_old_text_move( $key ) {
	if ( ! is_front_page() ) {
		return null;
	}
	$old = mcrb_old_text();
	return $old['moved'][ $key ] ?? null;
}

/**
 * Prints the body blocks of a moved line as paragraphs (their old links
 * kept).
 *
 * @param array  $move  Moved line.
 * @param string $class Class of each paragraph.
 */
function mcrb_old_text_print_body( $move, $class = '' ) {
	foreach ( (array) ( $move['body'] ?? array() ) as $block ) {
		printf( '<p%s>%s</p>', $class ? ' class="' . esc_attr( $class ) . '"' : '', wp_kses_post( $block['html'] ) );
	}
}

add_action( 'customize_register', 'mcrb_old_text_customize', 25 );
/**
 * Customizer switch: show the old prices in the homepage old text.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function mcrb_old_text_customize( $wp_customize ) {
	$wp_customize->add_setting(
		'mcrb_old_text_prices',
		array(
			'default'           => false,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'mcrb_old_text_prices',
		array(
			'label'       => __( 'Homepage: show old prices', 'mcrb' ),
			'description' => __( 'Off: the old price lines of the old homepage text (e.g. "350THB/Day") are hidden; Tools → MCRB tools → Homepage word check lists them. On: shown as they were.', 'mcrb' ),
			'section'     => 'mcrb_contact',
			'type'        => 'checkbox',
		)
	);
}

/**
 * Where each removed homepage bike line is kept (rule 2 exception: every
 * bike name and tagline kept on its page or listed): line => where.
 *
 * @param array[] $cards Bike types cards (mcrb_old_text()).
 * @return array<string,string>
 */
function mcrb_old_text_kept_on( $cards ) {
	$kept = array();
	foreach ( $cards as $card ) {
		foreach ( $card['models'] as $model ) {
			$page = function_exists( 'mcrb_homepage_model_page' ) ? mcrb_homepage_model_page( $model['name'] ) : null;
			if ( ! $page ) {
				continue;
			}
			$where = '/' . $page[0] . '/' . ( $page[1] ? '' : ' (' . __( 'old page kept as it is: listed here only', 'mcrb' ) . ')' );
			if ( '' !== $model['tagline'] ) {
				$kept[ $model['tagline'] ] = $where . ( $page[1] ? ' · ' . __( 'line above the intro', 'mcrb' ) : '' );
			}
			$kept[ $model['name'] ] = $where . ( $page[1] ? ' · ' . __( 'the page is about this bike (H1)', 'mcrb' ) : '' );
		}
	}
	return $kept;
}

/**
 * Label of the old lines removed with the client's written OK (rule 2 exception).
 *
 * @return string
 */
function mcrb_old_text_approved_label() {
	return __( 'Removed (client OK, 23 Nov 2026)', 'mcrb' );
}

/**
 * Prints the "Homepage word check" section on Tools → MCRB tools.
 */
function mcrb_old_text_check_section() {
	$front = get_post( (int) get_option( 'page_on_front' ) );
	?>
	<hr>
	<h2 id="mcrb-old-text-check"><?php esc_html_e( 'Homepage word check', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'Compares the words of the old homepage text (the front page editor, what Google indexed) with the words shown on the new homepage: the lines shown in their sections (hero, numbers strip, Bike types cards, Driving Lessons, Services, Accessories, Payment Methods, About, reviews banner, Visit the shop, last band), plus whatever is left in the "About our shop" section. Shortcodes (old slider, review widgets) hold no page text and are not counted. Nothing is changed.', 'mcrb' ); ?></p>
	<?php
	if ( ! $front ) {
		echo '<p>' . esc_html__( 'No front page set in Settings → Reading.', 'mcrb' ) . '</p>';
		return;
	}
	$r = mcrb_old_text( $front );
	?>
	<?php $c = $r['count']; ?>
	<p>
		<strong><?php echo esc_html( get_the_title( $front ) ); ?></strong> ·
		<?php echo esc_html( sprintf( /* translators: %d: photos */ __( '%d old photos', 'mcrb' ), count( $r['images'] ) ) ); ?>
	</p>
	<p class="mcrb-home-count" style="font-size:14px">
		<strong>
			<?php
			printf(
				/* translators: 1: old words, 2: shown, 3: old price words hidden, 4: removed with the client's OK, 5: other words not shown. */
				esc_html__( 'Homepage: %1$d old words = %2$d shown + %3$d old price words hidden + %4$d removed with client\'s OK (homepage bike list, 23 Nov 2026; homepage stats band replaced, 24 Nov 2026) + %5$d other not shown (must be 0)', 'mcrb' ),
				(int) $c['in'],
				(int) $c['shown'],
				(int) $c['price'],
				(int) $c['approved'],
				(int) $c['other']
			);
			?>
		</strong>
		<?php echo $c['other'] ? ' <strong style="color:#b32d2e">✘</strong>' : ' <strong style="color:#0B6E6B">✔</strong>'; ?>
	</p>
	<?php if ( $r['cp1']['count'] ) : ?>
		<p class="description mcrb-cp1">
			<?php
			$mcrb_parts = array();
			foreach ( $r['cp1']['split'] as $mcrb_s ) {
				/* translators: 1: word, 2: words at checkpoint 1. */
				$mcrb_parts[] = sprintf( __( '"%1$s" (1 word now, %2$d then)', 'mcrb' ), $mcrb_s[0], $mcrb_s[1] );
			}
			if ( $r['cp1']['shortcodes'] ) {
				/* translators: %d: words. */
				$mcrb_parts[] = sprintf( __( 'unregistered shortcode names: %d words then, 0 now', 'mcrb' ), $r['cp1']['shortcodes'] );
			}
			printf(
				/* translators: 1: checkpoint 1 count, 2: count now, 3: explanation. */
				esc_html__( 'Checkpoint 1 count (Elementor check of 0.1.0, its own word rule): %1$d old words; now %2$d. The difference: %3$s.', 'mcrb' ),
				(int) $r['cp1']['count'],
				(int) $c['in'],
				esc_html( $mcrb_parts ? implode( ' · ', $mcrb_parts ) : __( 'none', 'mcrb' ) )
			);
			?>
		</p>
	<?php endif; ?>
	<?php if ( ! empty( $r['approved_stats'] ) ) : ?>
		<p class="description">
			<?php
			/* translators: 1: words, 2: old lines. */
			echo esc_html( sprintf( __( 'Of the removed words, %1$d are the old counter lines "%2$s": homepage stats band replaced by the 5 strength cards (client\'s approved exception, 24 Nov 2026).', 'mcrb' ), (int) $r['words_ok_stats'], $r['approved_stats'] ) );
			?>
		</p>
	<?php endif; ?>
	<?php if ( $c['glued'] ) : ?>
		<p class="description">
			<?php
			$mcrb_parts = array();
			foreach ( $c['glued'] as $mcrb_g ) {
				$mcrb_parts[] = $mcrb_g[0] . ' = ' . $mcrb_g[1] . ' + ' . $mcrb_g[2];
			}
			/* translators: %s: list of glued words. */
			echo esc_html( sprintf( __( 'Counted as shown: old words glued by the stripped old text (two element texts without a space), each part shown on the new page: %s', 'mcrb' ), implode( ' · ', $mcrb_parts ) ) );
			?>
		</p>
	<?php endif; ?>
	<?php
	$mcrb_prices = array_filter(
		$r['removed'],
		static function ( $line ) {
			return 'price' === $line['why'];
		}
	);
	$mcrb_others = array_filter(
		$r['removed'],
		static function ( $line ) {
			return 'price' !== $line['why'];
		}
	);
	?>
	<?php if ( $mcrb_prices ) : ?>
		<details>
			<summary>
				<?php
				/* translators: 1: lines, 2: words. */
				echo esc_html( sprintf( __( 'Old price figures hidden: %1$d lines = %2$d words (same count as the Hidden prices list)', 'mcrb' ), count( $mcrb_prices ), (int) $c['price'] ) );
				?>
			</summary>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Figure', 'mcrb' ); ?></th><th><?php esc_html_e( 'Old line', 'mcrb' ); ?></th><th><?php esc_html_e( 'Words', 'mcrb' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( $mcrb_prices as $line ) : ?>
						<tr><td><strong><?php echo esc_html( $line['figure'] ?? '' ); ?></strong></td><td><?php echo esc_html( $line['text'] ); ?></td><td><?php echo (int) count( mcrb_old_text_words( $line['figure'] ?? $line['text'] ) ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</details>
	<?php endif; ?>
	<?php if ( $mcrb_others ) : ?>
		<h3><?php esc_html_e( 'Old parts that cannot work without Elementor (forms, maps…)', 'mcrb' ); ?></h3>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Why', 'mcrb' ); ?></th><th><?php esc_html_e( 'Text', 'mcrb' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $mcrb_others as $line ) : ?>
					<tr><td><?php echo esc_html( $line['why'] ); ?></td><td><?php echo esc_html( $line['text'] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php if ( $r['missing'] ) : ?>
		<h3 style="color:#b32d2e"><?php esc_html_e( 'Other words not shown (must come back: rule 2)', 'mcrb' ); ?></h3>
		<p>
			<?php
			$mcrb_parts = array();
			foreach ( $r['missing'] as $mcrb_w => $mcrb_n ) {
				$mcrb_parts[] = $mcrb_w . ( $mcrb_n > 1 ? ' ×' . $mcrb_n : '' );
			}
			echo esc_html( implode( ' · ', $mcrb_parts ) );
			?>
		</p>
	<?php endif; ?>
	<p class="description"><?php esc_html_e( 'Old prices are hidden because they are wrong today. To show them anyway: Customizer → MCRB contact & shop → "Homepage: show old prices".', 'mcrb' ); ?></p>
	<?php if ( $r['approved'] ) : ?>
		<h3><?php echo esc_html( mcrb_old_text_approved_label() ); ?></h3>
		<p><?php esc_html_e( 'The old bike list (Bike types: 5 groups with their models, taglines, Learn More / View All and the line "We offer professional motor rental services with a variety of motorcycles."). client decided on 23 Nov 2026 to remove it from the homepage (written exception to rule 2). These lines are not shown on purpose and are not counted as missing; they never fall back into "About our shop".', 'mcrb' ); ?></p>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Why', 'mcrb' ); ?></th><th><?php esc_html_e( 'Text', 'mcrb' ); ?></th><th><?php esc_html_e( 'Kept on', 'mcrb' ); ?></th></tr></thead>
			<tbody>
				<?php $mcrb_kept = mcrb_old_text_kept_on( $r['bike_types'] ); ?>
				<?php foreach ( $r['approved'] as $mcrb_line ) : ?>
					<tr><td><?php echo esc_html( mcrb_old_text_approved_label() ); ?></td><td><?php echo esc_html( $mcrb_line ); ?></td><td><?php echo esc_html( $mcrb_kept[ $mcrb_line ] ?? __( 'listed here only', 'mcrb' ) ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php
	mcrb_old_text_moves_report( $r );
}

/**
 * Word check, part 2: where each old line is shown (found / not found),
 * the Bike types cards, the old counters, what is left in "About our
 * shop", and the old photos with where the homepage uses them.
 *
 * @param array $r Result of mcrb_old_text().
 */
function mcrb_old_text_moves_report( $r ) {
	$sections = array(
		'hero_'    => __( 'Hero', 'mcrb' ),
		'stat_'    => __( 'Numbers strip', 'mcrb' ),
		'stats_'   => __( 'Numbers strip', 'mcrb' ),
		'fleet_'   => __( 'Fleet', 'mcrb' ),
		'lessons'  => __( 'Driving Lessons band', 'mcrb' ),
		'svc_'     => __( 'Services', 'mcrb' ),
		'second'   => __( 'Services', 'mcrb' ),
		'acc_'     => __( 'Accessories', 'mcrb' ),
		'pay_'     => __( 'Payment Methods', 'mcrb' ),
		'why_'     => __( 'About', 'mcrb' ),
		'story_'   => __( 'About', 'mcrb' ),
		'reviews_' => __( 'Reviews', 'mcrb' ),
		'visit_'   => __( 'Visit the shop', 'mcrb' ),
		'cta_'     => __( 'Last band', 'mcrb' ),
	);
	$where = static function ( $key ) use ( $sections ) {
		foreach ( $sections as $prefix => $label ) {
			if ( 0 === strpos( $key, $prefix ) ) {
				return $label;
			}
		}
		return $key;
	};
	$left = count( mcrb_old_text_words( mcrb_old_text_plain( $r['html'] ) ) );
	?>
	<h3><?php esc_html_e( 'Where the old lines are shown', 'mcrb' ); ?></h3>
	<p>
		<?php
		printf(
			/* translators: %d: words. */
			esc_html__( 'Left in the "About our shop" section: %d words.', 'mcrb' ),
			(int) $left
		);
		echo ' ';
		echo $left ? esc_html__( 'They are shown there (no word is lost); a line below marked "not found" is the reason.', 'mcrb' ) : esc_html__( 'The section is not printed.', 'mcrb' );
		?>
	</p>
	<table class="widefat striped">
		<thead><tr><th><?php esc_html_e( 'Section', 'mcrb' ); ?></th><th><?php esc_html_e( 'Line', 'mcrb' ); ?></th><th><?php esc_html_e( 'Found', 'mcrb' ); ?></th><th><?php esc_html_e( 'Old text', 'mcrb' ); ?></th></tr></thead>
		<tbody>
			<tr>
				<td><?php esc_html_e( 'Fleet', 'mcrb' ); ?></td>
				<td>bike_types</td>
				<td><?php echo $r['bike_types'] ? esc_html( mcrb_old_text_approved_label() ) : '✘ ' . esc_html__( 'not found', 'mcrb' ); ?></td>
				<td>
					<?php
					foreach ( $r['bike_types'] as $mcrb_card ) {
						echo '<b>' . esc_html( $mcrb_card['type'] ) . '</b>: ' . esc_html( implode( ' · ', wp_list_pluck( $mcrb_card['models'], 'name' ) ) ) . '<br>';
					}
					?>
				</td>
			</tr>
			<?php foreach ( array_keys( mcrb_old_text_moves() ) as $mcrb_key ) : ?>
				<?php $mcrb_m = $r['moved'][ $mcrb_key ] ?? null; ?>
				<tr>
					<td><?php echo esc_html( $where( $mcrb_key ) ); ?></td>
					<td><?php echo esc_html( $mcrb_key ); ?></td>
					<?php
					// The numbers strip is one line on the real homepage (stats_line)
					// or one block per counter (stat_*): one of the two forms only.
					$mcrb_alt = ! $mcrb_m && ( ( 0 === strpos( $mcrb_key, 'stat_' ) && isset( $r['moved']['stats_line'] ) ) || ( 'stats_line' === $mcrb_key && array_intersect_key( $r['moved'], array_flip( array( 'stat_big', 'stat_auto', 'stat_manual', 'stat_central' ) ) ) ) );
					?>
					<td><?php echo $mcrb_m ? '✔' : ( $mcrb_alt ? '— ' . esc_html__( 'other form used (one-line numbers strip / one block per counter)', 'mcrb' ) : '✘ ' . esc_html__( 'not found', 'mcrb' ) ); ?></td>
					<td>
						<?php
						if ( $mcrb_m ) {
							echo '<b>' . esc_html( $mcrb_m['title'] ) . '</b>';
							if ( '' !== $mcrb_m['num'] ) {
								echo ' · ' . esc_html( sprintf( /* translators: %s: old number. */ __( 'old counter "%s"', 'mcrb' ), $mcrb_m['num'] ) );
							}
							if ( '' !== $mcrb_m['text'] ) {
								echo ' ' . esc_html( wp_trim_words( $mcrb_m['text'], 18 ) );
							}
							if ( $mcrb_m['more'] ) {
								echo ' · Learn More → <code>' . esc_html( $mcrb_m['more_href'] ) . '</code>';
							}
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $r['counters'] ) : ?>
		<p>
			<?php esc_html_e( 'Old Elementor counters (the page HTML said "0", the counter then counted up to the number): the numbers strip now shows the real count of bikes instead.', 'mcrb' ); ?>
			<?php
			$mcrb_parts = array();
			foreach ( $r['counters'] as $mcrb_c ) {
				$mcrb_parts[] = $mcrb_c['html_text'] . ' → ' . $mcrb_c['to'];
			}
			echo esc_html( implode( ' · ', $mcrb_parts ) );
			?>
		</p>
	<?php endif; ?>

	<h3><?php esc_html_e( 'Old homepage photos', 'mcrb' ); ?></h3>
	<p><?php esc_html_e( 'The old right-hand photo column is no longer shown: the fleet shows the bikes, and these photos are used in the sections (from the Media Library, never copied into the theme).', 'mcrb' ); ?></p>
	<table class="widefat striped">
		<thead><tr><th><?php esc_html_e( 'Photo', 'mcrb' ); ?></th><th><?php esc_html_e( 'In the Media Library', 'mcrb' ); ?></th><th><?php esc_html_e( 'Used in', 'mcrb' ); ?></th></tr></thead>
		<tbody>
			<?php
			$mcrb_used = array();
			foreach ( mcrb_home_photos() as $mcrb_key => $mcrb_photo ) {
				$mcrb_id = mcrb_home_photo_id( $mcrb_key );
				if ( $mcrb_id && '' !== $mcrb_photo[1] ) {
					$mcrb_used[ $mcrb_id ][] = $mcrb_photo[1];
				}
			}
			$mcrb_rows = $r['images'];
			foreach ( mcrb_home_photos() as $mcrb_key => $mcrb_photo ) {
				$mcrb_id = mcrb_home_photo_id( $mcrb_key );
				if ( $mcrb_id && ! in_array( $mcrb_id, wp_list_pluck( $mcrb_rows, 'id' ), true ) ) {
					$mcrb_rows[] = array(
						'src' => (string) wp_get_attachment_url( $mcrb_id ),
						'id'  => $mcrb_id,
						'alt' => '',
					);
				} elseif ( ! $mcrb_id && ! preg_match( '/^(?:find|old):/', $mcrb_photo[0] ) ) {
					$mcrb_rows[] = array(
						'src' => $mcrb_photo[0],
						'id'  => 0,
						'alt' => '',
					);
				}
			}
			foreach ( $mcrb_rows as $mcrb_img ) :
				?>
				<tr>
					<td><code><?php echo esc_html( wp_basename( $mcrb_img['src'] ) ); ?></code></td>
					<td><?php echo $mcrb_img['id'] ? '✔ #' . (int) $mcrb_img['id'] : '✘'; ?></td>
					<td><?php echo esc_html( isset( $mcrb_used[ $mcrb_img['id'] ] ) && $mcrb_img['id'] ? implode( ' · ', array_unique( $mcrb_used[ $mcrb_img['id'] ] ) ) : __( 'not shown', 'mcrb' ) ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}
