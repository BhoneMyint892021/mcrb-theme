<?php
/**
 * Template Name: FAQ page
 * Template Post Type: page
 *
 * FAQ page (approved design faq-page.html). The questions and answers come
 * from the page's own old text (inc/faq.php: accordion titles or headings
 * ending with "?"), cleaned, and are grouped by topic.
 *
 * Dark hero with a live search box (main.js, no reload) → sticky topic nav
 * with counts + "Still not sure?" card → 3 fact cards → intro text (text
 * above the questions) → topic groups of <details> accordions (first of
 * each group open) → text after the questions → CTA band.
 * No FAQ schema: Rank Math handles SEO.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mcrb_id      = get_the_ID();
	$mcrb_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
	// ?mcrb_raw=1 on staging: the text as it is (see mcrb_is_raw_view()).
	$mcrb_faq     = mcrb_is_raw_view() ? array( 'intro' => $mcrb_content, 'items' => array(), 'outro' => '' ) : mcrb_faq_parse( $mcrb_content );
	// One answer per question: MRB's answer first, the old answer right after
	// (client, 24 Nov 2026; Tools → MCRB tools → FAQ answers).
	$mcrb_faq['items'] = mcrb_faq_add_new_answers( $mcrb_faq['items'], $mcrb_id );
	$mcrb_groups  = mcrb_faq_group( $mcrb_faq['items'] );
	$mcrb_topics  = mcrb_faq_topics();
	$mcrb_count   = count( $mcrb_faq['items'] );
	$mcrb_header  = mcrb_page_header(
		$mcrb_id,
		array(
			'title' => __( 'Rent a motorbike in Bangkok: your questions', 'mcrb' ),
			/* translators: %d: number of answers. */
			'pill'  => sprintf( _n( '%d answer', '%d answers', $mcrb_count, 'mcrb' ), $mcrb_count ),
			'lead'  => __( 'Documents, deposit, insurance, fuel and more. Can’t find your answer? Message us on WhatsApp.', 'mcrb' ),
		)
	);
	$mcrb_deposit = mcrb_bikes_from_price( 'deposit' );
	$mcrb_facts   = array(
		array( __( 'You need', 'mcrb' ), __( 'Passport copy', 'mcrb' ), __( '+ the deposit', 'mcrb' ) ),
		array( __( 'Deposit from', 'mcrb' ), $mcrb_deposit ? mcrb_price( $mcrb_deposit ) : __( 'Ask us', 'mcrb' ), __( 'back when you return', 'mcrb' ) ),
		array( __( 'Included', 'mcrb' ), __( '2 helmets', 'mcrb' ), __( '+ phone holder · kids’ helmets and raincoats on request', 'mcrb' ) ),
	);
	$mcrb_from = mcrb_bikes_from_price( 'day', 'scooter' );
	?>
	<main id="main" class="site-main">
		<section class="page-hero faq-hero" aria-labelledby="page-title">
			<div class="faq-hero__ring" aria-hidden="true"></div>
			<div class="faq-hero__mark" aria-hidden="true">?</div>
			<div class="container page-hero__inner">
				<?php mcrb_breadcrumbs( array( array( __( 'FAQ', 'mcrb' ), '' ) ), 'breadcrumbs--dark' ); ?>
				<p class="pill"><?php echo esc_html( $mcrb_header['pill'] ); ?></p>
				<h1 class="page-hero__title" id="page-title"><?php echo esc_html( $mcrb_header['title'] ); ?></h1>
				<?php if ( '' !== $mcrb_header['lead'] ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( $mcrb_header['lead'] ); ?></p>
				<?php endif; ?>
				<form class="faq-search" role="search" data-faq-search>
					<label for="faq-q" class="screen-reader-text"><?php esc_html_e( 'Search questions', 'mcrb' ); ?></label>
					<?php echo mcrb_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<input type="search" id="faq-q" placeholder="<?php esc_attr_e( 'Search questions, e.g. "deposit"', 'mcrb' ); ?>" autocomplete="off">
					<button type="submit" class="btn btn--primary btn--sm"><?php esc_html_e( 'Search', 'mcrb' ); ?></button>
				</form>
			</div>
		</section>

		<section class="container faq-page">
			<aside class="faq-page__aside">
				<p class="eyebrow faq-page__topics-label"><?php esc_html_e( 'Topics', 'mcrb' ); ?></p>
				<nav class="faq-topics" aria-label="<?php esc_attr_e( 'FAQ topics', 'mcrb' ); ?>">
					<?php $mcrb_first = true; ?>
					<?php foreach ( $mcrb_groups as $mcrb_key => $mcrb_items ) : ?>
						<a class="faq-topic<?php echo $mcrb_first ? ' is-active' : ''; ?>" href="#faq-<?php echo esc_attr( $mcrb_key ); ?>" data-faq-link="<?php echo esc_attr( $mcrb_key ); ?>">
							<span><?php echo esc_html( $mcrb_topics[ $mcrb_key ] ); ?></span>
							<span class="faq-topic__count" data-faq-count="<?php echo esc_attr( $mcrb_key ); ?>"><?php echo esc_html( count( $mcrb_items ) ); ?></span>
						</a>
						<?php $mcrb_first = false; ?>
					<?php endforeach; ?>
				</nav>
				<div class="faq-help">
					<b class="faq-help__title"><?php esc_html_e( 'Still not sure?', 'mcrb' ); ?></b>
					<span>
						<?php
						/* translators: %s: opening hours. */
						echo esc_html( sprintf( __( 'We answer Mon–Sat %s.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) );
						?>
					</span>
					<a class="btn btn--ink btn--block" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener">
						<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'WhatsApp us', 'mcrb' ); ?>
					</a>
				</div>
			</aside>

			<div class="faq-page__main">
				<ul class="fact-cards" role="list">
					<?php foreach ( $mcrb_facts as $mcrb_fact ) : ?>
						<li class="fact-card card">
							<span class="fact-card__label"><?php echo esc_html( $mcrb_fact[0] ); ?></span>
							<b class="fact-card__value"><?php echo esc_html( $mcrb_fact[1] ); ?></b>
							<span class="fact-card__note"><?php echo esc_html( $mcrb_fact[2] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php if ( '' !== trim( wp_strip_all_tags( $mcrb_faq['intro'], true ) ) ) : ?>
					<div class="prose faq-intro"><?php echo $mcrb_faq['intro']; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned the_content. ?></div>
				<?php endif; ?>

				<p class="faq-empty" data-faq-empty hidden>
					<?php esc_html_e( 'No answer found for this search.', 'mcrb' ); ?>
					<a href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask us on WhatsApp →', 'mcrb' ); ?></a>
				</p>

				<?php $mcrb_n = 0; ?>
				<?php foreach ( $mcrb_groups as $mcrb_key => $mcrb_items ) : ?>
					<?php ++$mcrb_n; ?>
					<section class="faq-group" id="faq-<?php echo esc_attr( $mcrb_key ); ?>" data-faq-group="<?php echo esc_attr( $mcrb_key ); ?>" aria-labelledby="faq-<?php echo esc_attr( $mcrb_key ); ?>-title">
						<div class="faq-group__head">
							<span class="faq-group__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $mcrb_n ) ); ?></span>
							<h2 class="faq-group__title" id="faq-<?php echo esc_attr( $mcrb_key ); ?>-title"><?php echo esc_html( $mcrb_topics[ $mcrb_key ] ); ?></h2>
						</div>
						<?php foreach ( $mcrb_items as $mcrb_i => $mcrb_item ) : ?>
							<details class="faq-q" data-faq-item<?php echo 0 === $mcrb_i ? ' open' : ''; ?>>
								<summary><span class="faq-q__text"><?php echo esc_html( $mcrb_item['q'] ); ?></span><span class="faq-q__icon" aria-hidden="true"></span></summary>
								<div class="faq-q__answer">
									<?php echo '' !== $mcrb_item['a'] ? $mcrb_item['a'] : '<p>' . esc_html__( 'Message us on WhatsApp and we will answer.', 'mcrb' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned the_content. ?>
								</div>
							</details>
						<?php endforeach; ?>
					</section>
				<?php endforeach; ?>

				<?php if ( '' !== trim( wp_strip_all_tags( $mcrb_faq['outro'], true ) ) ) : ?>
					<div class="prose faq-intro"><?php echo $mcrb_faq['outro']; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned the_content. ?></div>
				<?php endif; ?>

				<?php mcrb_editor_note( $mcrb_id ); ?>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/cta-band',
			null,
			array(
				'title' => __( 'Ready to ride?', 'mcrb' ),
				'text'  => $mcrb_from
					/* translators: %s: day price. */
					? sprintf( __( 'Scooters from %s a day. Pick your bike and book on WhatsApp in two minutes.', 'mcrb' ), mcrb_price( $mcrb_from ) )
					: __( 'Pick your bike and book on WhatsApp in two minutes.', 'mcrb' ),
			)
		);
		?>
	</main>
	<?php
endwhile;

get_footer();
