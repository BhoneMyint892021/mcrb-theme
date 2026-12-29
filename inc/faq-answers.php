<?php
/**
 * Tools > "MCRB tools" > "FAQ answers" (step 6, client 24 Nov 2026): ONE
 * answer per question on the FAQ page (/rent-motorcycle-bangkok/): MRB's
 * current answer first, then the old answer text right after it, in the
 * same answer block. Every old word stays (rule 2; page word check: 0
 * other words hidden): the page text is never rewritten.
 *
 * How: "Apply selected" saves the ticked answers in the page field
 * _mcrb_faq_new_answers (page question key => MRB answer); the FAQ
 * template (and the contact page's common questions) print each one first
 * in its answer block (mcrb_faq_add_new_answers()). Preview → Apply → Undo:
 * the field before Apply is saved, Undo puts it back. The licence question
 * keeps its old answer only (the project rules section 3).
 *
 * Also: "Old FAQ lines that contradict today's facts" (read-only): old
 * answer lines with an old fleet number, price, opening hours, payment
 * method, deposit, phone or e-mail, next to today's fact and its source.
 * client decides; nothing is changed. Markdown export for
 * docs/faq-contradictions.md.
 *
 * Admins only (tools), nonce-protected.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Post meta: the page text and Elementor mode before "Apply". */
define( 'MCRB_FAQ_BACKUP', '_mcrb_faq_answers_old' );

/**
 * New answers: question (as on the page) => answer.
 *
 * @return array<string,string>
 */
function mcrb_faq_new_answers() {
	return array(
		'What do I need to rent a motorbike in Bangkok?'           => 'A copy of your passport and the deposit (from ฿2,000, more for big bikes). We copy your passport and give it straight back.',
		'Is riding a scooter or motorbike in Bangkok for me?'      => 'If you have ridden before, a scooter is the quickest way around Bangkok. New to riding? Take a lesson with us first, on an automatic or a manual bike.',
		'When can I pay the rent?'                                 => 'When you pick up the bike. We take ' . mcrb_payment( 'and' ) . '.', // From the Customizer "Ways to pay".
		'When do I get my deposit back?'                           => 'When you return the bike in the same condition. You can pay the deposit in cash, by bank transfer, Wise or Revolut.',
		'Do you provide helmets?'                                  => 'Yes, two helmets come free with every bike. Kids’ helmets and raincoats are available on request.',
		'Do you provide insurance?'                                => 'Every bike has the standard compulsory motor insurance required by Thai law (Por Ror Bor).',
		// No licence answer on MCRB: the old licence text stays as it is
		// (the project rules section 3, the client's decision).
		'What type of fuel can I use?'                             => 'Gasohol 95. Please return the bike with the same fuel level.',
		'Are motorbikes allowed outside of Bangkok?'               => 'Yes, on bikes of 250cc and above. Smaller scooters stay in Bangkok.',
		'Where can I take the motorbike?'                          => 'Anywhere in Bangkok. Trips outside Bangkok are only allowed on bikes of 250cc and above.',
		'It’s possible to pick up / collect the motorbike at my hotel?' => 'Pick-up is at our shop on Sukhumvit 26. Repeat customers get free delivery within 2 km of the shop.',
		'How to contact us?'                                       => 'WhatsApp +66 90 542 3035 is the fastest. You can also call us or use the contact form. Open Mon–Sat 10:00–18:00, closed on Sunday.',
		'How many people can be on the motorbike?'                 => 'Two at most: the rider and one passenger.',
		'Can I extend my rental?'                                  => 'Yes. Message us on WhatsApp before your return date and we’ll extend it. You can pay for the extra days by bank transfer, Wise or Revolut, or at the shop.',
	);
}

/**
 * Other wordings of a question, as they are on the page (kept as they are):
 * alias => the question of mcrb_faq_new_answers() whose answer it gets.
 *
 * @return array<string,string>
 */
function mcrb_faq_question_aliases() {
	return array(
		'Do you provide driving licenses?' => 'Do you provide driving licences?',
		'What type of fuel can I use with rent motorbike Bangkok’ models?' => 'What type of fuel can I use?',
		'Can I extend the rent with rent motorbike Bangkok’ models?' => 'Can I extend my rental?',
		'Can I extend the rent with rent motorbike Bangkok\' models?' => 'Can I extend my rental?',
		// After Text fixes ("rent motorbike Bangkok’ models" → "our bikes").
		'Can I extend the rent with our bikes?'                     => 'Can I extend my rental?',
		'It’s possible to pick up collect the motorbike at my hotel.' => 'It’s possible to pick up / collect the motorbike at my hotel?',
	);
}

/**
 * Questions whose wording changes too when their row is applied (the old
 * wording is an alias): "Can I extend the rent with rent motorbike
 * Bangkok’ models?" becomes "Can I extend my rental?".
 *
 * @return string[]
 */
function mcrb_faq_renamed_questions() {
	return array( 'Can I extend my rental?' );
}

/**
 * Words a page question must have to be one of the new questions, when
 * neither the question, an alias nor a close spelling is on the page:
 * question => regex.
 *
 * @return array<string,string>
 */
function mcrb_faq_question_patterns() {
	return array(
		'Can I extend my rental?' => '/\bextend\w*\b.*\brent|\brent\w*\b.*\bextend/iu',
	);
}

/**
 * The page question closest to one of the wanted ones (92% alike or more,
 * or one contains the other), or ''.
 *
 * @param string[] $wanted Wanted keys (mcrb_text_key()).
 * @param string[] $keys   Keys of the page questions.
 * @return string
 */
function mcrb_faq_closest_key( $wanted, $keys ) {
	$best  = '';
	$score = 0;
	foreach ( $wanted as $want ) {
		foreach ( $keys as $key ) {
			if ( '' === $want || '' === $key ) {
				continue;
			}
			similar_text( $want, $key, $pct );
			if ( ( false !== strpos( $key, $want ) || false !== strpos( $want, $key ) ) && min( strlen( $want ), strlen( $key ) ) >= 20 ) {
				$pct = max( $pct, 95 );
			}
			if ( $pct >= 92 && $pct > $score ) {
				$score = $pct;
				$best  = $key;
			}
		}
	}
	return $best;
}

/**
 * New questions, added at the end of "Before you rent" (a new question
 * already on the page is an answer row instead, so a new price can be
 * written in): [question, answer].
 *
 * @return array<int,array{0:string,1:string}>
 */
function mcrb_faq_new_questions() {
	return array(
		array( 'What is the minimum rental?', 'One day. Weekly and monthly rentals cost less per day.' ),
		// From the Customizer "Riding lessons" prices (inc/lessons.php).
		array( 'How much is a riding lesson?', function_exists( 'mcrb_lesson_faq_answer' ) ? mcrb_lesson_faq_answer() : '' ),
	);
}

/** The duplicate question to drop (the "… in Bangkok?" one stays). */
define( 'MCRB_FAQ_DUPLICATE', 'What do I need to rent a motorbike?' );

/**
 * The FAQ page by slug (any status but trash), or null.
 *
 * @return WP_Post|null
 */
function mcrb_faq_answers_page() {
	$page = get_page_by_path( MCRB_FAQ_SLUG );
	return ( $page && 'trash' !== $page->post_status ) ? $page : null;
}

/**
 * The FAQ page parsed like the site shows it (the_content: Elementor glue
 * apart, cleaned with the page's own rules, keep_words), without the MRB
 * answers.
 *
 * @param WP_Post $page Page.
 * @return array{intro:string,outro:string,items:array}
 */
function mcrb_faq_answers_parse( $page ) {
	$html = wpautop( (string) $page->post_content );
	if ( function_exists( 'mcrb_extras_prep' ) ) {
		$html = mcrb_extras_prep( $html, $page->ID, true );
	}
	if ( function_exists( 'mcrb_price_page' ) ) {
		mcrb_price_page( $page );
	}
	$clean = mcrb_clean_content( $html, mcrb_content_clean_args( $page ) );
	return mcrb_faq_parse( $clean['html'] );
}

/**
 * Plain text of an answer.
 *
 * @param string $html Answer HTML.
 * @return string
 */
function mcrb_faq_plain( $html ) {
	return mcrb_norm_text( html_entity_decode( wp_strip_all_tags( str_replace( '<', ' <', (string) $html ) ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Preview rows: page question key => row. Only questions on the page get
 * a row (no question is added, renamed or removed: every old word stays).
 *
 * @param array $parsed Parsed page.
 * @return array<string,array{q:string,old:string,new:string,found:bool}>
 */
function mcrb_faq_answers_rows( $parsed ) {
	$by_key = array();
	foreach ( $parsed['items'] as $item ) {
		$by_key[ mcrb_text_key( $item['q'] ) ] = $item;
	}
	$aliases = array();
	foreach ( mcrb_faq_question_aliases() as $alias => $question ) {
		$aliases[ mcrb_text_key( $question ) ][] = mcrb_text_key( $alias );
	}
	$rows = array();
	foreach ( mcrb_faq_new_answers() as $question => $answer ) {
		$key   = mcrb_text_key( $question );
		$tries = array_merge( array( $key ), $aliases[ $key ] ?? array() );
		$found = '';
		foreach ( $tries as $try ) {
			if ( isset( $by_key[ $try ] ) ) {
				$found = $try;
				break;
			}
		}
		if ( '' === $found ) {
			$found = mcrb_faq_closest_key( $tries, array_keys( $by_key ) );
		}
		if ( '' === $found && isset( mcrb_faq_question_patterns()[ $question ] ) ) {
			foreach ( $by_key as $page_key => $page_item ) {
				if ( preg_match( mcrb_faq_question_patterns()[ $question ], $page_item['q'] ) ) {
					$found = $page_key;
					break;
				}
			}
		}
		$item = '' !== $found ? $by_key[ $found ] : null;
		$rows[ '' !== $found ? $found : 'missing-' . $key ] = array(
			'q'     => $item ? $item['q'] : $question,
			'mrb_q' => $question,
			'old'   => $item ? mcrb_faq_plain( $item['a'] ) : '',
			'new'   => $answer,
			'found' => (bool) $item,
		);
	}
	return $rows;
}

/**
 * Applies the ticked rows (saves the page field; the page text is not
 * touched).
 *
 * @param string[] $keys Ticked row keys.
 * @return string Result line.
 */
function mcrb_faq_answers_apply( $keys ) {
	$page = mcrb_faq_answers_page();
	if ( ! $page ) {
		return __( 'FAQ page not found.', 'mcrb' );
	}
	$rows  = mcrb_faq_answers_rows( mcrb_faq_answers_parse( $page ) );
	$saved = array();
	foreach ( $keys as $key ) {
		if ( isset( $rows[ $key ] ) && $rows[ $key ]['found'] ) {
			$saved[ $key ] = $rows[ $key ]['new'];
		}
	}
	if ( ! $saved ) {
		return __( 'No row ticked: nothing was changed.', 'mcrb' );
	}
	// Backup for Undo: the field as it was before this Apply.
	update_post_meta( $page->ID, MCRB_FAQ_NEW_BACKUP, wp_slash( array( 'value' => mcrb_faq_new_answers_saved( $page->ID ) ) ) );
	update_post_meta( $page->ID, MCRB_FAQ_NEW_META, wp_slash( $saved ) );
	clean_post_cache( $page->ID );
	/* translators: %d: number of answers. */
	return sprintf( _n( '%d MRB answer saved: it shows first, the old answer right after it.', '%d MRB answers saved: each shows first, the old answer right after it.', count( $saved ), 'mcrb' ), count( $saved ) );
}

/**
 * Undo: the field as it was before the last Apply.
 *
 * @return string Result line.
 */
function mcrb_faq_answers_undo() {
	$page = mcrb_faq_answers_page();
	$old  = $page ? get_post_meta( $page->ID, MCRB_FAQ_NEW_BACKUP, true ) : null;
	if ( ! is_array( $old ) ) {
		return __( 'Nothing to undo.', 'mcrb' );
	}
	if ( ! empty( $old['value'] ) ) {
		update_post_meta( $page->ID, MCRB_FAQ_NEW_META, wp_slash( (array) $old['value'] ) );
	} else {
		delete_post_meta( $page->ID, MCRB_FAQ_NEW_META );
	}
	delete_post_meta( $page->ID, MCRB_FAQ_NEW_BACKUP );
	clean_post_cache( $page->ID );
	return __( 'The FAQ answers are back as they were before the last Apply.', 'mcrb' );
}

/**
 * Today's facts an old FAQ line can contradict: [label, regex of an old
 * line, is it today's fact? (callable on the match), today's fact, source].
 *
 * @return array<int,array{0:string,1:string,2:callable,3:string,4:string}>
 */
function mcrb_faq_fact_checks() {
	$hours   = mcrb_contact( 'mcrb_hours' );
	$phone   = preg_replace( '/\D/', '', mcrb_phone_display() );
	$email   = strtolower( mcrb_email() );
	$deposit = function_exists( 'mcrb_current_deposits' ) ? mcrb_current_deposits() : array( 2000.0 );
	$amount  = static function ( $text ) {
		return preg_match( '/\d[\d,.]*/', $text, $m ) ? (float) str_replace( ',', '', $m[0] ) : 0.0;
	};
	return array(
		array(
			__( 'Fleet size', 'mcrb' ),
			'/\b(\d{2,3})\s*\+?\s*(?:motor\s?bikes?|motorcycles?|bikes?|scooters?)\b/iu',
			static function ( $m ) {
				return '60' === $m[1];
			},
			__( '60+ bikes', 'mcrb' ),
			__( 'Theme numbers strip (the project rules section 4: "60+")', 'mcrb' ),
		),
		array(
			__( 'Price', 'mcrb' ),
			function_exists( 'mcrb_price_figure_regex' ) ? mcrb_price_figure_regex() : '/(?!)/',
			static function ( $m ) use ( $deposit, $amount ) {
				return in_array( $amount( $m[0] ), $deposit, true ); // A current deposit is not an old price.
			},
			__( 'Prices of each bike page (MRB\'s prices)', 'mcrb' ),
			__( 'Bike data (MRB import), Customizer lesson prices', 'mcrb' ),
		),
		array(
			__( 'Opening hours', 'mcrb' ),
			'/\b\d{1,2}(?:[:.]\d{2})?\s*(?:am|pm|a\.m\.|p\.m\.)|\b\d{1,2}[:.]\d{2}\s*(?:-|–|to)\s*\d{1,2}[:.]\d{2}/iu',
			static function ( $m ) use ( $hours ) {
				// Same hours as today's (6pm = 18:00)?
				$now = mcrb_faq_hours_of( $hours );
				$old = mcrb_faq_hours_of( $m[0] );
				return $old && ! array_diff( $old, $now );
			},
			$hours,
			__( 'Customizer: Opening hours', 'mcrb' ),
		),
		array(
			__( 'Payment', 'mcrb' ),
			'/\b(?:paypal|usdt|western union|credit cards?|cash only|only cash|bitcoin)\b/iu',
			static function () {
				return false;
			},
			mcrb_payment(),
			__( 'Customizer: Ways to pay (MRB)', 'mcrb' ),
		),
		array(
			__( 'Deposit', 'mcrb' ),
			'/\bdeposit\b[^.?!]{0,40}?(\d[\d,.]*\s*(?:thb|baht|฿)|฿\s*\d[\d,.]*)/iu',
			static function ( $m ) use ( $deposit, $amount ) {
				return in_array( $amount( $m[1] ), $deposit, true );
			},
			__( 'From ฿2,000 + passport copy (more for big bikes)', 'mcrb' ),
			__( 'Bike data deposits (MRB import), the project rules section 4', 'mcrb' ),
		),
		array(
			__( 'Phone / WhatsApp', 'mcrb' ),
			'/(?:\+?66|\b0)[\s-]?\d{1,2}[\s-]?\d{3}[\s-]?\d{4}\b/u',
			static function ( $m ) use ( $phone ) {
				$d = preg_replace( '/\D/', '', $m[0] );
				return substr( $d, -9 ) === substr( $phone, -9 );
			},
			mcrb_phone_display(),
			__( 'Customizer: Phone / WhatsApp (Nob)', 'mcrb' ),
		),
		array(
			__( 'E-mail', 'mcrb' ),
			'/[\w.+-]+@[\w-]+\.[\w.]+/u',
			static function ( $m ) use ( $email ) {
				return strtolower( $m[0] ) === $email;
			},
			mcrb_email(),
			__( 'Customizer: E-mail', 'mcrb' ),
		),
	);
}

/**
 * The hours (0–23) of the times in a text ("10:00–18:00", "9am", "6 pm").
 *
 * @param string $text Text.
 * @return int[]
 */
function mcrb_faq_hours_of( $text ) {
	preg_match_all( '/\b(\d{1,2})(?:[:.](\d{2}))?\s*(am|pm|a\.m\.|p\.m\.)?/iu', (string) $text, $all, PREG_SET_ORDER );
	$out = array();
	foreach ( $all as $t ) {
		if ( empty( $t[2] ) && empty( $t[3] ) ) {
			continue; // A plain number is no time.
		}
		$h = (int) $t[1];
		if ( ! empty( $t[3] ) && 'p' === strtolower( $t[3][0] ) && $h < 12 ) {
			$h += 12;
		}
		$out[] = $h % 24;
	}
	return array_values( array_unique( $out ) );
}

/**
 * Old FAQ lines that contradict today's facts (from the old page text, as
 * written; the price figures in it are hidden on the page already).
 *
 * @param WP_Post $page FAQ page.
 * @return array<int,array{q:string,line:string,what:string,found:string,fact:string,source:string}>
 */
function mcrb_faq_contradictions( $page ) {
	// The old text as written (figures not hidden), parsed into questions.
	$html = wpautop( (string) $page->post_content );
	if ( function_exists( 'mcrb_extras_prep' ) ) {
		$html = mcrb_extras_prep( $html, $page->ID, false );
	}
	$args                 = mcrb_content_clean_args( $page );
	$args['hide_figures'] = false;
	$items                = mcrb_faq_parse( mcrb_clean_content( $html, $args )['html'] )['items'];
	$out                  = array();
	foreach ( $items as $item ) {
		$text  = mcrb_faq_plain( $item['a'] );
		$lines = preg_split( '/(?<=[.!?])\s+/u', $text );
		foreach ( $lines as $line ) {
			foreach ( mcrb_faq_fact_checks() as $check ) {
				if ( ! preg_match_all( $check[1], $line, $all, PREG_SET_ORDER ) ) {
					continue;
				}
				foreach ( $all as $m ) {
					if ( call_user_func( $check[2], $m ) ) {
						continue; // Today's fact.
					}
					$out[] = array(
						'q'      => $item['q'],
						'line'   => $line,
						'what'   => $check[0],
						'found'  => trim( $m[0] ),
						'fact'   => $check[3],
						'source' => $check[4],
					);
				}
			}
		}
	}
	return $out;
}

/**
 * Handles the buttons (called by the Tools page).
 *
 * @return string[] Result lines.
 */
function mcrb_faq_answers_handle() {
	if ( ! isset( $_POST['mcrb_faq_apply'] ) && ! isset( $_POST['mcrb_faq_undo'] ) ) {
		return array();
	}
	check_admin_referer( 'mcrb_faq_answers', 'mcrb_faq_nonce' );
	if ( isset( $_POST['mcrb_faq_undo'] ) ) {
		return array( mcrb_faq_answers_undo() );
	}
	$keys = array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['mcrb_faq_row'] ?? array() ) );
	return array( mcrb_faq_answers_apply( $keys ) );
}

/**
 * The section on the Tools page.
 *
 * @param string[] $lines Result lines of the last action.
 */
function mcrb_faq_answers_section( $lines ) {
	$page = mcrb_faq_answers_page();
	$show = $lines || isset( $_POST['mcrb_faq_preview'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view switch.
	?>
	<hr>
	<h2 id="mcrb-faq-answers"><?php esc_html_e( 'FAQ answers (MRB answer first, old answer kept)', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'client, 24 Nov 2026: one answer per question on the FAQ page: MRB\'s current answer first, then the old answer text right after it, in the same answer block. The page text is not changed (every old word stays): the ticked answers are saved in a page field and shown by the FAQ template. The licence question keeps its old answer only. Preview → Apply selected → Undo.', 'mcrb' ); ?></p>
	<?php if ( ! $page ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'FAQ page not found.', 'mcrb' ); ?></p></div>
		<?php
		return;
	endif;
	?>
	<?php if ( $lines ) : ?>
		<div class="notice notice-info inline">
			<?php foreach ( $lines as $mcrb_line ) : ?>
				<p><?php echo esc_html( $mcrb_line ); ?></p>
			<?php endforeach; ?>
			<p><strong><?php esc_html_e( 'Purge Breeze (and Varnish) now, then check the FAQ page in EN and TH.', 'mcrb' ); ?></strong></p>
		</div>
	<?php endif; ?>
	<?php if ( ! $show ) : ?>
		<form method="post" action="#mcrb-faq-answers">
			<?php submit_button( __( 'Preview FAQ answers', 'mcrb' ), 'secondary', 'mcrb_faq_preview', false ); ?>
		</form>
		<?php
		return;
	endif;
	$rows  = mcrb_faq_answers_rows( mcrb_faq_answers_parse( $page ) );
	$saved = mcrb_faq_new_answers_saved( $page->ID );
	?>
	<form method="post" action="#mcrb-faq-answers">
		<?php wp_nonce_field( 'mcrb_faq_answers', 'mcrb_faq_nonce' ); ?>
		<p><label><input type="checkbox" onclick="document.querySelectorAll('input[name=&quot;mcrb_faq_row[]&quot;]').forEach(function(c){c.checked=this.checked;}.bind(this))"> <?php esc_html_e( 'Tick all', 'mcrb' ); ?></label></p>
		<table class="widefat striped">
			<thead>
				<tr>
					<td class="check-column"></td>
					<th style="width:22%"><?php esc_html_e( 'Question (as on the page)', 'mcrb' ); ?></th>
					<th><?php esc_html_e( '1. MRB answer (first)', 'mcrb' ); ?></th>
					<th><?php esc_html_e( '2. Old answer (right after, unchanged)', 'mcrb' ); ?></th>
					<th><?php esc_html_e( 'Now', 'mcrb' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $mcrb_key => $mcrb_row ) : ?>
					<tr>
						<th scope="row" class="check-column">
							<?php if ( $mcrb_row['found'] ) : ?>
								<input type="checkbox" name="mcrb_faq_row[]" value="<?php echo esc_attr( $mcrb_key ); ?>"<?php checked( isset( $saved[ $mcrb_key ] ) ); ?> aria-label="<?php echo esc_attr( $mcrb_row['q'] ); ?>">
							<?php endif; ?>
						</th>
						<td><strong><?php echo esc_html( $mcrb_row['q'] ); ?></strong><?php echo $mcrb_row['found'] ? '' : '<br><span class="description">' . esc_html__( 'Not on the page: nothing to do', 'mcrb' ) . '</span>'; ?></td>
						<td><?php echo esc_html( $mcrb_row['new'] ); ?></td>
						<td><?php echo esc_html( $mcrb_row['old'] ); ?></td>
						<td><?php echo isset( $saved[ $mcrb_key ] ) ? '✔ ' . esc_html__( 'applied', 'mcrb' ) : '—'; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p class="description"><?php esc_html_e( 'Apply selected saves exactly the ticked rows (an unticked row that was applied goes back to the old answer only).', 'mcrb' ); ?></p>
		<p>
			<?php submit_button( __( 'Apply selected', 'mcrb' ), 'primary', 'mcrb_faq_apply', false ); ?>
			<?php if ( metadata_exists( 'post', $page->ID, MCRB_FAQ_NEW_BACKUP ) ) : ?>
				<?php submit_button( __( 'Undo last Apply', 'mcrb' ), 'secondary', 'mcrb_faq_undo', false ); ?>
			<?php endif; ?>
		</p>
	</form>
	<?php mcrb_faq_contradictions_section( $page ); ?>
	<?php
}

/**
 * "Old FAQ lines that contradict today's facts" (read-only, for client).
 *
 * @param WP_Post $page FAQ page.
 */
function mcrb_faq_contradictions_section( $page ) {
	$rows = mcrb_faq_contradictions( $page );
	$md   = "| Question | Old line | What | Today's fact | Source |\n|---|---|---|---|---|\n";
	$cell = static function ( $t ) {
		return str_replace( array( '|', "\n" ), array( '\\|', ' ' ), (string) $t );
	};
	foreach ( $rows as $r ) {
		$md .= '| ' . $cell( $r['q'] ) . ' | ' . $cell( $r['line'] ) . ' | ' . $cell( $r['what'] . ': ' . $r['found'] ) . ' | ' . $cell( $r['fact'] ) . ' | ' . $cell( $r['source'] ) . " |\n";
	}
	?>
	<h3 id="mcrb-faq-contradictions"><?php esc_html_e( 'Old FAQ lines that contradict today\'s facts', 'mcrb' ); ?> (<?php echo (int) count( $rows ); ?>)</h3>
	<p><?php esc_html_e( 'Read-only, for client (he decides; nothing is changed): old answer lines with an old fleet number, price, opening hours, payment method, deposit, phone or e-mail, next to today\'s fact. Old price figures are hidden on the page already; they are listed so client sees the whole line. Copy the Markdown into docs/faq-contradictions.md.', 'mcrb' ); ?></p>
	<?php if ( ! $rows ) : ?>
		<p><?php esc_html_e( 'None found.', 'mcrb' ); ?></p>
		<?php
		return;
	endif;
	?>
	<table class="widefat striped">
		<thead><tr><th><?php esc_html_e( 'Question', 'mcrb' ); ?></th><th><?php esc_html_e( 'Old line', 'mcrb' ); ?></th><th><?php esc_html_e( 'What', 'mcrb' ); ?></th><th><?php esc_html_e( 'Today\'s fact', 'mcrb' ); ?></th><th><?php esc_html_e( 'Source', 'mcrb' ); ?></th></tr></thead>
		<tbody>
			<?php foreach ( $rows as $mcrb_r ) : ?>
				<tr><td><?php echo esc_html( $mcrb_r['q'] ); ?></td><td><?php echo esc_html( $mcrb_r['line'] ); ?></td><td><strong><?php echo esc_html( $mcrb_r['what'] ); ?>:</strong> <?php echo esc_html( $mcrb_r['found'] ); ?></td><td><?php echo esc_html( $mcrb_r['fact'] ); ?></td><td><?php echo esc_html( $mcrb_r['source'] ); ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p><label for="mcrb-faq-md"><?php esc_html_e( 'Markdown for docs/faq-contradictions.md:', 'mcrb' ); ?></label></p>
	<textarea id="mcrb-faq-md" class="large-text code" rows="8" readonly onclick="this.select()"><?php echo esc_textarea( $md ); ?></textarea>
	<?php
}
