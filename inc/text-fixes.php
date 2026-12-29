<?php
/**
 * Tools > "MCRB tools" > "Text fixes": old claims in the text of the
 * published pages and posts that the shop says are wrong (24/7, an old
 * email address, licence help, "#1", French spoken, "Bangkok Best
 * motorbike rental", "rent motorbike Bangkok’ models", "BEST BIG FOR
 * BIKE").
 *
 * "Scan" reads every published page and post as the site shows it (the
 * content cleaner's view, sentence by sentence), then the lines of the
 * saved text the site hides, and lists every sentence a rule matches: page, rule, old sentence, the proposed new sentence in an
 * editable box (empty = the sentence is removed) and a tick box. "Apply
 * selected" writes the ticked sentences into the saved page text with
 * wp_update_post() (WordPress keeps a revision); a page built with
 * Elementor is switched to the saved text, like "Update FAQ answers"; a
 * page template that no longer exists is set to "default" first (else
 * WordPress refuses the save: "Invalid page template").
 * "Undo last apply" puts back the pages of the last apply (text and
 * Elementor mode). Nothing changes until "Apply selected".
 *
 * Admins only, nonce-protected, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Option: the pages before the last "Apply selected" (for Undo). */
define( 'MCRB_TEXT_FIXES_BACKUP', 'mcrb_text_fixes_backup' );

/**
 * The rules, in the order they are checked: key => [label, kind, test,
 * replacement]. Kinds: remove (the sentence goes), sentence (the whole
 * sentence is replaced), phrase (only the matched words are replaced),
 * email (an address that is not the shop's).
 *
 * @return array<string,array{label:string,kind:string,re:string,also:string,new:string,not?:string,slug?:string,posts?:bool}>
 */
function mcrb_text_fix_rules() {
	return array(
		'number1' => array(
			'label' => __( '"#1" / "number one" claims', 'mcrb' ),
			'kind'  => 'remove',
			're'    => '/(?<![\w&])#\s?1(?!\d)|\bnumber\s+one\b|\bno\.\s?1(?!\d)/iu',
			'also'  => '',
			'new'   => '',
		),
		'oldprice' => array(
			'label' => __( 'Old price "From 200 THB"', 'mcrb' ),
			'kind'  => 'remove',
			're'    => '/\bfrom\s+(?:200\s*(?:thb|baht)\b|฿\s*200\b)/iu',
			'also'  => '',
			'new'   => '',
		),
		'z250twin' => array(
			'label' => __( 'Z250 SL: "twin-cylinder" (it is a single-cylinder)', 'mcrb' ),
			'kind'  => 'remove',
			're'    => '/\btwin[\s-]*cylinders?\b|\bparallel[\s-]*twin\b/iu',
			'also'  => '',
			'new'   => '',
			'slug'  => 'kawasaki-z-250', // Only on the Kawasaki Z250 SL page.
		),
		'z250sl'  => array(
			'label' => __( '"Kawasaki Z250" → "Kawasaki Z250 SL"', 'mcrb' ),
			'kind'  => 'phrase',
			're'    => '/\bKawasaki\s+Z\s?250(?!\s*-?\s*SL)\b/iu',
			'also'  => '',
			'new'   => 'Kawasaki Z250 SL',
			'slug'  => 'kawasaki-z-250', // The Z250 page …
			'posts' => true,             // … and blog posts that mention it.
		),
		'hours'   => array(
			'label' => __( '24/7, 24 hours, round the clock', 'mcrb' ),
			'kind'  => 'sentence',
			're'    => '/\b24\s*\/\s*7\b|\b24\s*(?:hours?|hrs?|h)\b|\bround[\s-]+the[\s-]+clock\b/iu',
			'also'  => '',
			/* translators: %s: opening hours. */
			'new'   => sprintf( __( 'We answer on WhatsApp Mon–Sat %s, and our night bot takes bookings evenings and Sundays.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ),
		),
		'licence' => array(
			'label' => __( 'Licence help / applications / documents', 'mcrb' ),
			'kind'  => 'sentence',
			're'    => '/\blicen[cs]es?\b/iu',
			'also'  => '/\b(?:help\w*|assist\w*|service\w*|appl(?:y|ies|ying|ication)\w*|documents?|paperwork|obtain\w*|get\s+(?:a|your|the)|process\w*|arrange\w*)\b/iu',
			// "We don’t handle licence applications" is the right sentence.
			'not'   => '/\b(?:don[’\']?t|do\s+not|doesn[’\']?t|does\s+not|never|no\s+longer)\b/iu',
			'new'   => __( 'We teach you to ride and help you prepare for the practical riding test. We don’t handle licence applications or documents.', 'mcrb' ),
		),
		'french'  => array(
			'label' => __( 'French spoken', 'mcrb' ),
			'kind'  => 'sentence',
			're'    => '/\bfrench\b/iu',
			'also'  => '/\b(?:speak\w*|spoken|language\w*|english|thai)\b/iu',
			'new'   => __( 'Our team speaks English and Thai.', 'mcrb' ),
		),
		'team'    => array(
			'label' => __( '"Bangkok Best motorbike rental Team" heading', 'mcrb' ),
			'kind'  => 'sentence',
			're'    => '/^\s*bangkok\s+best\s+motorbike\s+rental\s+team\s*\.?\s*$/iu',
			'also'  => '',
			'new'   => __( 'Our team', 'mcrb' ),
		),
		'email'   => array(
			'label' => __( 'Old email address', 'mcrb' ),
			'kind'  => 'email',
			're'    => '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/iu',
			'also'  => '',
			'new'   => mcrb_email(),
		),
		'name'    => array(
			'label' => __( '"Bangkok Best motorbike rental"', 'mcrb' ),
			'kind'  => 'phrase',
			're'    => '/\bbangkok\s+best\s+motorbike\s+rental\b/iu',
			'also'  => '',
			'new'   => 'Motorcycle Rental Bangkok',
		),
		'models'  => array(
			'label' => __( '"rent motorbike Bangkok’ models"', 'mcrb' ),
			'kind'  => 'phrase',
			're'    => '/\brent\s+motorbike\s+bangkok\s*[’\'‘`]\s*(?:models?\b)?/iu',
			'also'  => '',
			'new'   => __( 'our bikes', 'mcrb' ),
		),
		'bigbike' => array(
			'label' => __( '"BEST BIG FOR BIKE"', 'mcrb' ),
			'kind'  => 'phrase',
			're'    => '/\bbest\s+big\s+for\s+bike\b/iu',
			'also'  => '',
			'new'   => 'BEST BIG BIKE FOR',
		),
	);
}

/**
 * The emails of the shop (never "old"): the Customizer emails.
 *
 * @return string[] Lower case.
 */
function mcrb_text_fix_own_emails() {
	$own = array( mcrb_email() );
	if ( function_exists( 'mcrb_jobs_email' ) ) {
		$own[] = mcrb_jobs_email();
	}
	return array_map( 'strtolower', array_filter( $own ) );
}

/**
 * Which rules a sentence matches, and the proposed new sentence.
 *
 * @param string $sentence Sentence (plain text).
 * @param string $slug     Slug of the page (rules for one page only).
 * @param string $type     Post type (some page rules also run on posts).
 * @return array{rules:string[],new:string}|null Null when no rule matches.
 */
function mcrb_text_fix_check( $sentence, $slug = '', $type = 'page' ) {
	$rules   = mcrb_text_fix_rules();
	$matched = array();
	$new     = $sentence;
	$whole   = null;
	foreach ( $rules as $key => $rule ) {
		if ( ! empty( $rule['slug'] ) && $rule['slug'] !== $slug && ! ( ! empty( $rule['posts'] ) && 'post' === $type ) ) {
			continue;
		}
		if ( ! preg_match( $rule['re'], $sentence ) || ( '' !== $rule['also'] && ! preg_match( $rule['also'], $sentence ) ) || ( ! empty( $rule['not'] ) && preg_match( $rule['not'], $sentence ) ) ) {
			continue;
		}
		if ( 'email' === $rule['kind'] ) {
			preg_match_all( $rule['re'], $sentence, $m );
			$old = array_diff( array_map( 'strtolower', $m[0] ), mcrb_text_fix_own_emails() );
			if ( ! $old ) {
				continue;
			}
			foreach ( $old as $address ) {
				$new = str_ireplace( $address, $rule['new'], $new );
			}
		} elseif ( 'phrase' === $rule['kind'] ) {
			$new = (string) preg_replace( $rule['re'], $rule['new'], $new );
		} elseif ( null === $whole ) {
			// The first "remove" / "sentence" rule decides the whole sentence.
			if ( mcrb_norm_text( $sentence ) === mcrb_norm_text( $rule['new'] ) ) {
				continue; // Already the new sentence.
			}
			$whole = $rule['new'];
		}
		$matched[] = $key;
	}
	if ( ! $matched ) {
		return null;
	}
	return array(
		'rules' => $matched,
		'new'   => null !== $whole ? $whole : $new,
	);
}

/**
 * Sentences of a post: as the site shows it (the cleaner's view), then the
 * ones of the saved text the site hides now (old lines such as "#1
 * motorbike rental in Bangkok", or the whole text of a bike page with
 * "Hide old page text"): sentence => hidden on the site.
 *
 * @param WP_Post $post Post.
 * @return array<string,bool>
 */
function mcrb_text_fix_sentences( $post ) {
	$raw   = wpautop( (string) $post->post_content );
	$clean = mcrb_clean_content( $raw, mcrb_content_clean_args( $post ) );
	$out   = array_fill_keys( mcrb_text_fix_html_sentences( (string) $clean['html'] ), false );
	foreach ( mcrb_text_fix_html_sentences( $raw ) as $sentence ) {
		if ( ! isset( $out[ $sentence ] ) ) {
			$out[ $sentence ] = true;
		}
	}
	return $out;
}

/**
 * Sentences of some HTML: every paragraph, list item, heading, cell and
 * loose text, split into sentences (headings stay whole).
 *
 * @param string $html HTML.
 * @return string[]
 */
function mcrb_text_fix_html_sentences( $html ) {
	if ( '' === trim( wp_strip_all_tags( $html ) ) || ! class_exists( 'DOMDocument' ) ) {
		return array();
	}
	$internal = libxml_use_internal_errors( true );
	$dom      = new DOMDocument();
	$dom->loadHTML( '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="mcrb-root">' . $html . '</div></body></html>', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $internal );
	$xp    = new DOMXPath( $dom );
	$root  = $xp->query( '//div[@id="mcrb-root"]' )->item( 0 );
	$out   = array();
	$block = './/p|.//li|.//h1|.//h2|.//h3|.//h4|.//h5|.//h6|.//td|.//th|.//dt|.//dd|.//figcaption|.//blockquote|.//summary';
	if ( ! $root ) {
		return array();
	}
	foreach ( $xp->query( $block, $root ) as $el ) {
		if ( $xp->query( $block, $el )->length ) {
			continue; // Its inner blocks are read on their own.
		}
		$text = mcrb_norm_text( $el->textContent );
		if ( '' === $text ) {
			continue;
		}
		$parts = preg_match( '/^h[1-6]$/', $el->nodeName ) ? array( $text ) : preg_split( '/(?<=[.!?])\s+(?=\S)/u', $text );
		foreach ( $parts as $part ) {
			$out[] = trim( $part );
		}
	}
	// Loose text straight in a box (Elementor off).
	foreach ( $xp->query( './/text()[parent::div or parent::section or parent::article or parent::span]', $root ) as $node ) {
		$text = mcrb_norm_text( $node->textContent );
		if ( '' !== $text && ! mcrb_dom_closest( $node, array( 'p', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'td', 'th', 'dt', 'dd', 'figcaption', 'blockquote', 'summary' ), $root ) ) {
			foreach ( preg_split( '/(?<=[.!?])\s+(?=\S)/u', $text ) as $part ) {
				$out[] = trim( $part );
			}
		}
	}
	return array_values( array_unique( array_filter( $out ) ) );
}

/**
 * Every match on the published pages and posts: key => row.
 *
 * @return array<string,array{post:int,old:string,new:string,rules:string[],elementor:bool,hidden:bool}>
 */
function mcrb_text_fix_scan() {
	$rows  = array();
	$posts = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'post_type'  => 'ASC',
				'post_title' => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
	foreach ( $posts as $post ) {
		$elementor = 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true );
		foreach ( mcrb_text_fix_sentences( $post ) as $sentence => $hidden ) {
			$check = mcrb_text_fix_check( (string) $sentence, $post->post_name, $post->post_type );
			if ( ! $check ) {
				continue;
			}
			$key          = substr( md5( $post->ID . '|' . $sentence ), 0, 16 );
			$rows[ $key ] = array(
				'post'      => (int) $post->ID,
				'old'       => (string) $sentence,
				'new'       => $check['new'],
				'rules'     => $check['rules'],
				'elementor' => $elementor,
				'hidden'    => $hidden,
			);
		}
	}
	return $rows;
}

/**
 * Regex that finds a sentence in saved HTML: the words in order, with any
 * spaces / &nbsp; between them, and any apostrophe or "&" spelling.
 *
 * @param string $text Sentence (plain text).
 * @param bool   $html In HTML source (entities) or plain text.
 * @return string
 */
function mcrb_text_fix_pattern( $text, $html ) {
	$words = preg_split( '/\s+/u', trim( (string) $text ) );
	$parts = array();
	foreach ( $words as $word ) {
		$part = '';
		foreach ( preg_split( '//u', $word, -1, PREG_SPLIT_NO_EMPTY ) as $char ) {
			if ( in_array( $char, array( '’', "'", '‘', '`' ), true ) ) {
				$part .= $html ? '(?:’|\'|‘|`|&\#8217;|&rsquo;|&\#039;|&\#39;|&apos;)' : '[’\'‘`]';
			} elseif ( '&' === $char && $html ) {
				$part .= '(?:&|&amp;|&\#038;)';
			} elseif ( '"' === $char && $html ) {
				$part .= '(?:"|&quot;|&\#8220;|&\#8221;|“|”)';
			} else {
				$part .= preg_quote( $char, '/' );
			}
		}
		$parts[] = $part;
	}
	$space = $html ? '(?:\s|&nbsp;|&\#160;|\x{00A0})+' : '\s+';
	return '/' . implode( $space, $parts ) . '/u';
}

/**
 * Puts the new sentence in place of the old one in the saved HTML: first in
 * the source as it is (the sentence has no tags inside), else in the text
 * of the smallest block that holds it (its inline tags go).
 *
 * @param string $html Saved page text.
 * @param string $old  Old sentence.
 * @param string $new  New sentence ('' = remove).
 * @return array{0:string,1:bool} [HTML, found].
 */
function mcrb_text_fix_replace( $html, $old, $new ) {
	$safe = static function ( $text ) {
		return str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $text );
	};
	$re = mcrb_text_fix_pattern( $old, true );
	if ( preg_match( $re, $html ) ) {
		$out = preg_replace( $re, $safe( esc_html( $new ) ), $html, 1 );
		return array( null === $out ? $html : $out, null !== $out );
	}
	if ( ! class_exists( 'DOMDocument' ) ) {
		return array( $html, false );
	}
	$internal = libxml_use_internal_errors( true );
	$dom      = new DOMDocument();
	$dom->loadHTML( '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="mcrb-root">' . $html . '</div></body></html>', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $internal );
	$xp   = new DOMXPath( $dom );
	$root = $xp->query( '//div[@id="mcrb-root"]' )->item( 0 );
	if ( ! $root ) {
		return array( $html, false );
	}
	$plain = mcrb_text_fix_pattern( $old, false );
	$found = false;
	foreach ( $xp->query( './/p|.//li|.//h1|.//h2|.//h3|.//h4|.//h5|.//h6|.//td|.//th|.//figcaption|.//blockquote|.//span|.//div', $root ) as $el ) {
		$text = mcrb_norm_text( $el->textContent );
		if ( ! preg_match( $plain, $text ) ) {
			continue;
		}
		// The smallest block: none of its children holds the whole sentence.
		foreach ( $el->childNodes as $child ) {
			if ( $child instanceof DOMElement && preg_match( $plain, mcrb_norm_text( $child->textContent ) ) ) {
				continue 2;
			}
		}
		$text = trim( preg_replace( '/\s{2,}/u', ' ', (string) preg_replace( $plain, $safe( $new ), $text, 1 ) ) );
		while ( $el->firstChild ) {
			$el->removeChild( $el->firstChild );
		}
		if ( '' === $text ) {
			$el->parentNode->removeChild( $el );
		} else {
			$el->appendChild( $dom->createTextNode( $text ) );
		}
		$found = true;
		break;
	}
	if ( ! $found ) {
		return array( $html, false );
	}
	$out = '';
	foreach ( $root->childNodes as $child ) {
		$out .= $dom->saveHTML( $child );
	}
	return array( $out, true );
}

/**
 * Applies the ticked rows.
 *
 * @param string[]             $keys Ticked keys.
 * @param array<string,string> $news New sentences typed in the boxes.
 * @return string[] Result lines.
 */
function mcrb_text_fix_apply( $keys, $news ) {
	$rows  = mcrb_text_fix_scan();
	$keys  = array_values( array_intersect( $keys, array_keys( $rows ) ) );
	if ( ! $keys ) {
		return array( __( 'No row ticked: nothing was changed.', 'mcrb' ) );
	}
	$by_post = array();
	foreach ( $keys as $key ) {
		$by_post[ $rows[ $key ]['post'] ][] = $key;
	}
	$backup  = array();
	$done    = 0;
	$missing = array();
	foreach ( $by_post as $post_id => $post_keys ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			continue;
		}
		$html    = (string) $post->post_content;
		$changed = 0;
		foreach ( $post_keys as $key ) {
			$row = $rows[ $key ];
			$new = isset( $news[ $key ] ) ? trim( sanitize_text_field( $news[ $key ] ) ) : $row['new'];
			list( $html, $found ) = mcrb_text_fix_replace( $html, $row['old'], $new );
			// Old address: also everywhere else in the page (mailto: links).
			if ( in_array( 'email', $row['rules'], true ) && false !== stripos( $new, mcrb_email() ) ) {
				preg_match_all( mcrb_text_fix_rules()['email']['re'], $row['old'], $m );
				foreach ( array_diff( array_map( 'strtolower', $m[0] ), mcrb_text_fix_own_emails() ) as $address ) {
					$before = $html;
					$html   = str_ireplace( $address, mcrb_email(), $html );
					$found  = $found || $before !== $html;
				}
			}
			if ( $found ) {
				++$changed;
			} else {
				/* translators: 1: page title, 2: sentence. */
				$missing[] = sprintf( __( 'Not found in the saved text of "%1$s" (change it by hand): %2$s', 'mcrb' ), get_the_title( $post ), $row['old'] );
			}
		}
		if ( ! $changed || $html === $post->post_content ) {
			continue;
		}
		$backup[ $post_id ] = array(
			'content'   => $post->post_content,
			'elementor' => (string) get_post_meta( $post_id, '_elementor_edit_mode', true ),
			// An old template that no longer exists made the save fail
			// ("Invalid page template"): it becomes "default", Undo puts it back.
			'template'  => mcrb_reset_bad_page_template( $post_id ),
		);
		$result = wp_update_post(
			wp_slash(
				array(
					'ID'           => $post_id,
					'post_content' => $html,
				)
			),
			true
		);
		if ( is_wp_error( $result ) ) {
			if ( '' !== $backup[ $post_id ]['template'] ) {
				update_post_meta( $post_id, '_wp_page_template', $backup[ $post_id ]['template'] );
			}
			unset( $backup[ $post_id ] );
			$missing[] = get_the_title( $post ) . ': ' . $result->get_error_message();
			continue;
		}
		if ( 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
			delete_post_meta( $post_id, '_elementor_edit_mode' ); // Show the saved text, not the Elementor layout.
		}
		$done += $changed;
	}
	if ( $backup ) {
		update_option( MCRB_TEXT_FIXES_BACKUP, $backup, false );
	}
	/* translators: 1: sentences, 2: pages. */
	$lines = array( sprintf( __( '%1$d sentences changed on %2$d pages (WordPress kept a revision of each page).', 'mcrb' ), $done, count( $backup ) ) );
	return array_merge( $lines, $missing );
}

/**
 * Puts back the pages of the last apply.
 *
 * @return string
 */
function mcrb_text_fix_undo() {
	$backup = get_option( MCRB_TEXT_FIXES_BACKUP, array() );
	if ( ! is_array( $backup ) || ! $backup ) {
		return __( 'Nothing to undo.', 'mcrb' );
	}
	foreach ( $backup as $post_id => $old ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => (int) $post_id,
					'post_content' => (string) $old['content'],
				)
			)
		);
		if ( 'builder' === ( $old['elementor'] ?? '' ) ) {
			update_post_meta( (int) $post_id, '_elementor_edit_mode', 'builder' );
		}
		if ( ! empty( $old['template'] ) ) {
			update_post_meta( (int) $post_id, '_wp_page_template', $old['template'] );
		}
	}
	delete_option( MCRB_TEXT_FIXES_BACKUP );
	/* translators: %d: pages. */
	return sprintf( __( 'The text of %d pages from before the last apply is back.', 'mcrb' ), count( $backup ) );
}

/**
 * Handles the buttons (called by the Tools page).
 *
 * @return string[] Result lines.
 */
function mcrb_text_fix_handle() {
	if ( ! isset( $_POST['mcrb_tf_apply'] ) && ! isset( $_POST['mcrb_tf_undo'] ) ) {
		return array();
	}
	check_admin_referer( 'mcrb_text_fixes', 'mcrb_tf_nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		return array( __( 'Admins only.', 'mcrb' ) );
	}
	if ( isset( $_POST['mcrb_tf_undo'] ) ) {
		return array( mcrb_text_fix_undo() );
	}
	$keys = array_map( 'sanitize_key', (array) wp_unslash( $_POST['mcrb_tf_row'] ?? array() ) );
	$news = array();
	foreach ( (array) wp_unslash( $_POST['mcrb_tf_new'] ?? array() ) as $key => $text ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in mcrb_text_fix_apply().
		$news[ sanitize_key( $key ) ] = (string) $text;
	}
	return mcrb_text_fix_apply( $keys, $news );
}

/**
 * The section on the Tools page.
 *
 * @param string[] $lines Result lines of the last action.
 */
function mcrb_text_fix_section( $lines ) {
	$show = $lines || isset( $_POST['mcrb_tf_scan'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view switch.
	?>
	<hr>
	<h2 id="mcrb-text-fixes"><?php esc_html_e( 'Text fixes', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'Old claims in the text of the published pages and posts (24/7, an old email address, licence help, "#1", French spoken, "Bangkok Best motorbike rental", "rent motorbike Bangkok’ models", "BEST BIG FOR BIKE"), sentence by sentence as the site shows them. Change the proposed sentence if you like (empty = the sentence is removed), tick the rows and click "Apply selected". WordPress keeps a revision of every changed page; "Undo last apply" puts back the pages of the last apply.', 'mcrb' ); ?></p>
	<?php if ( $lines ) : ?>
		<div class="notice notice-info inline">
			<?php foreach ( $lines as $mcrb_line ) : ?>
				<p><?php echo esc_html( $mcrb_line ); ?></p>
			<?php endforeach; ?>
			<p><strong><?php esc_html_e( 'Purge Breeze + Varnish + Object Cache now.', 'mcrb' ); ?></strong></p>
		</div>
	<?php endif; ?>
	<form method="post" action="#mcrb-text-fixes">
		<?php wp_nonce_field( 'mcrb_text_fixes', 'mcrb_tf_nonce' ); ?>
		<?php if ( ! $show ) : ?>
			<?php submit_button( __( 'Scan pages and posts', 'mcrb' ), 'secondary', 'mcrb_tf_scan', false ); ?>
			<?php if ( get_option( MCRB_TEXT_FIXES_BACKUP ) ) : ?>
				<?php submit_button( __( 'Undo last apply', 'mcrb' ), 'secondary', 'mcrb_tf_undo', false ); ?>
			<?php endif; ?>
		</form>
			<?php
			return;
		endif;
		$rows   = mcrb_text_fix_scan();
		$rules  = mcrb_text_fix_rules();
		$counts = array_fill_keys( array_keys( $rules ), 0 );
		foreach ( $rows as $row ) {
			foreach ( $row['rules'] as $rule ) {
				++$counts[ $rule ];
			}
		}
		?>
		<ul class="ul-disc">
			<?php foreach ( $rules as $mcrb_key => $mcrb_rule ) : ?>
				<li><?php echo esc_html( $mcrb_rule['label'] . ': ' . $counts[ $mcrb_key ] ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! $rows ) : ?>
			<p><?php esc_html_e( 'Nothing to fix: no published page or post has these claims.', 'mcrb' ); ?></p>
		<?php else : ?>
			<p><label><input type="checkbox" onclick="document.querySelectorAll('input[name=&quot;mcrb_tf_row[]&quot;]').forEach(function(c){c.checked=this.checked;}.bind(this))"> <?php esc_html_e( 'Tick all', 'mcrb' ); ?></label></p>
			<table class="widefat striped">
				<thead>
					<tr>
						<td class="check-column"></td>
						<th style="width:16%"><?php esc_html_e( 'Page', 'mcrb' ); ?></th>
						<th style="width:14%"><?php esc_html_e( 'Rule', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Old sentence', 'mcrb' ); ?></th>
						<th style="width:34%"><?php esc_html_e( 'New sentence (empty = remove)', 'mcrb' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $mcrb_key => $mcrb_row ) : ?>
						<tr>
							<th scope="row" class="check-column"><input type="checkbox" name="mcrb_tf_row[]" value="<?php echo esc_attr( $mcrb_key ); ?>"></th>
							<td>
								<a href="<?php echo esc_url( get_permalink( $mcrb_row['post'] ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( get_the_title( $mcrb_row['post'] ) ?: '#' . $mcrb_row['post'] ); ?></a>
								<?php if ( $mcrb_row['elementor'] ) : ?>
									<br><span class="description"><?php esc_html_e( 'Elementor page: Apply shows its saved text instead (Undo switches back).', 'mcrb' ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $mcrb_row['hidden'] ) ) : ?>
									<br><span class="description"><?php esc_html_e( 'Hidden on the site now (old line or hidden text); fixed in the saved text.', 'mcrb' ); ?></span>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( implode( ', ', array_map( static function ( $r ) use ( $rules ) { return $rules[ $r ]['label']; }, $mcrb_row['rules'] ) ) ); ?></td>
							<td><?php echo esc_html( $mcrb_row['old'] ); ?></td>
							<td><textarea name="mcrb_tf_new[<?php echo esc_attr( $mcrb_key ); ?>]" rows="2" style="width:100%"><?php echo esc_textarea( $mcrb_row['new'] ); ?></textarea></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<p>
			<?php if ( $rows ) : ?>
				<?php submit_button( __( 'Apply selected', 'mcrb' ), 'primary', 'mcrb_tf_apply', false ); ?>
			<?php endif; ?>
			<?php if ( get_option( MCRB_TEXT_FIXES_BACKUP ) ) : ?>
				<?php submit_button( __( 'Undo last apply', 'mcrb' ), 'secondary', 'mcrb_tf_undo', false ); ?>
			<?php endif; ?>
		</p>
	</form>
	<?php
}
