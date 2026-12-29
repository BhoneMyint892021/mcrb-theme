<?php
/**
 * Contact page, lower half (approved design contact-lower.html):
 * "Three things to know" cards → white "About our shop" section (the
 * cleaned old page text in the prose style, with its first photo and the
 * "Opening hours" card on the right) → "Common questions" (first 4 answers
 * of the FAQ page + "See all answers") → CTA band.
 *
 * Old E-MAIL / CALL / Click here buttons, forms and maps are removed by
 * inc/content-cleaner.php.
 *
 * @package MCRB
 *
 * @var array $args { @type int $post_id Contact page ID. }
 */

defined( 'ABSPATH' ) || exit;

$mcrb_id      = (int) $args['post_id'];
$mcrb_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content( null, false, $mcrb_id ) ) );
list( $mcrb_photo, $mcrb_content ) = mcrb_html_take_first_image( $mcrb_content );
$mcrb_has     = '' !== trim( wp_strip_all_tags( $mcrb_content, true ) );
$mcrb_deposit = mcrb_bikes_from_price( 'deposit' );

$mcrb_things = array(
	array(
		__( 'Bring your passport — we only take a copy.', 'mcrb' ),
		$mcrb_deposit
			/* translators: %s: lowest deposit. */
			? sprintf( __( 'Plus the deposit, from %s. You get it back when you bring the bike back.', 'mcrb' ), mcrb_price( $mcrb_deposit ) )
			: __( 'Plus the deposit. You get it back when you bring the bike back.', 'mcrb' ),
	),
	array( __( 'Message us first', 'mcrb' ), __( 'Tell us the bike and dates on WhatsApp so it is ready when you arrive.', 'mcrb' ) ),
	/* translators: %s: opening hours. */
	array( sprintf( __( 'Come Mon–Sat %s', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ), __( 'Closed on Sunday. Free delivery within 2 km of the shop, for repeat customers.', 'mcrb' ) ),
);

// Common questions: the first 4 answers of the FAQ page, else the homepage
// FAQ; near-duplicate questions ("… a motorbike?" / "… in Bangkok?") once.
$mcrb_faq = mcrb_unique_questions(
	mcrb_faq_page_items(),
	static function ( $item ) {
		return $item['q'];
	},
	4
);
$mcrb_all = count( mcrb_faq_page_items() );
if ( ! $mcrb_faq ) {
	$mcrb_first_line = static function ( $block ) {
		return $block[0];
	};
	foreach ( mcrb_unique_questions( mcrb_home_faq_items(), $mcrb_first_line, 4 ) as $mcrb_block ) {
		$mcrb_faq[] = array(
			'q' => array_shift( $mcrb_block ),
			'a' => '<p>' . esc_html( implode( ' ', $mcrb_block ) ) . '</p>',
		);
	}
}
$mcrb_faq_page = mcrb_faq_page();
$mcrb_faq_url  = $mcrb_faq_page ? get_permalink( $mcrb_faq_page ) : home_url( '/' . MCRB_FAQ_SLUG . '/' );
?>
<section class="container things" aria-labelledby="things-title">
	<div>
		<p class="eyebrow"><?php esc_html_e( 'Before you come', 'mcrb' ); ?></p>
		<h2 class="section-title section-title--lg" id="things-title"><?php esc_html_e( 'Three things to know', 'mcrb' ); ?></h2>
	</div>
	<ol class="things__grid" role="list">
		<?php foreach ( $mcrb_things as $mcrb_i => $mcrb_thing ) : ?>
			<li class="thing card">
				<span class="thing__num" aria-hidden="true"><?php echo esc_html( $mcrb_i + 1 ); ?></span>
				<b class="thing__title"><?php echo esc_html( $mcrb_thing[0] ); ?></b>
				<span class="thing__text"><?php echo esc_html( $mcrb_thing[1] ); ?></span>
			</li>
		<?php endforeach; ?>
	</ol>
</section>

<section class="band-white" aria-labelledby="shop-about-title">
	<div class="container shop-about">
		<article class="shop-about__main prose">
			<p class="eyebrow"><?php esc_html_e( 'About our shop', 'mcrb' ); ?></p>
			<h2 id="shop-about-title"><?php esc_html_e( 'Motorbike rental on Sukhumvit 26', 'mcrb' ); ?></h2>
			<?php
			if ( $mcrb_has ) {
				echo $mcrb_content; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned the_content.
			}
			mcrb_editor_note( $mcrb_id );
			?>
		</article>
		<aside class="shop-about__aside">
			<?php if ( '' !== $mcrb_photo ) : ?>
				<figure class="shop-about__photo"><?php echo $mcrb_photo; // phpcs:ignore WordPress.Security.EscapeOutput -- image from the cleaned content. ?></figure>
			<?php endif; ?>
			<div class="hours-card">
				<b class="hours-card__title"><?php esc_html_e( 'Opening hours', 'mcrb' ); ?></b>
				<div class="hours-card__row"><span><?php esc_html_e( 'Monday – Saturday', 'mcrb' ); ?></span><b><?php echo esc_html( str_replace( '–', ' – ', mcrb_contact( 'mcrb_hours' ) ) ); ?></b></div>
				<div class="hours-card__row"><span><?php esc_html_e( 'Sunday', 'mcrb' ); ?></span><b><?php esc_html_e( 'Closed', 'mcrb' ); ?></b></div>
				<?php if ( '' !== mcrb_notice() ) : ?>
					<p class="hours-card__notice"><?php echo esc_html( mcrb_notice() ); ?></p>
				<?php endif; ?>
				<div class="hours-card__row"><span><?php esc_html_e( 'WhatsApp night bot', 'mcrb' ); ?></span><b><?php $mcrb_night = mcrb_night_bot_hours(); /* translators: 1: night bot start time, 2: end time (0.9.41, client 2 Dec 2026). */ echo esc_html( sprintf( __( '%1$s–%2$s · Sunday all day', 'mcrb' ), $mcrb_night['start'], $mcrb_night['end'] ) ); ?></b></div>
			</div>
		</aside>
	</div>
</section>

<?php if ( $mcrb_faq ) : ?>
	<section class="container common-q" aria-labelledby="common-q-title">
		<div class="common-q__head">
			<p class="eyebrow"><?php esc_html_e( 'Quick answers', 'mcrb' ); ?></p>
			<h2 class="section-title section-title--md" id="common-q-title"><?php esc_html_e( 'Common questions', 'mcrb' ); ?></h2>
			<a class="common-q__all" href="<?php echo esc_url( $mcrb_faq_url ); ?>">
				<?php
				echo esc_html(
					$mcrb_all
						/* translators: %d: number of answers. */
						? sprintf( _n( 'See the %d answer →', 'See all %d answers →', $mcrb_all, 'mcrb' ), $mcrb_all )
						: __( 'See all answers →', 'mcrb' )
				);
				?>
			</a>
		</div>
		<div class="common-q__list">
			<?php foreach ( $mcrb_faq as $mcrb_i => $mcrb_item ) : ?>
				<details class="faq-q"<?php echo 0 === $mcrb_i ? ' open' : ''; ?>>
					<summary><span class="faq-q__text"><?php echo esc_html( $mcrb_item['q'] ); ?></span><span class="faq-q__icon" aria-hidden="true"></span></summary>
					<div class="faq-q__answer"><?php echo '' !== $mcrb_item['a'] ? $mcrb_item['a'] : '<p>' . esc_html__( 'Message us on WhatsApp and we will answer.', 'mcrb' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned content. ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'title' => __( 'See you at the shop', 'mcrb' ),
		'text'  => __( 'Message us your dates and we will have the bike ready.', 'mcrb' ),
	)
);
