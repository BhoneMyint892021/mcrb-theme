<?php
/**
 * Homepage "Learn to ride with us" band (approved design): deep teal, the
 * text and the WhatsApp button on the left, the automatic and manual price
 * cards on the right. Prices: Customize → Riding lessons (inc/lessons.php).
 *
 * 0.4.0: the eyebrow "Driving Lessons" and the lead are the old homepage
 * Driving Lessons heading and text, word for word (inc/old-text.php); its
 * old "Learn More" button becomes the link to the lessons page.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'mcrb_lesson_price' ) ) {
	return;
}
$mcrb_lesson_url = function_exists( 'mcrb_page_url' ) ? mcrb_page_url( MCRB_LESSON_SLUG ) : '';
$mcrb_types      = array(
	'auto'   => __( 'Automatic', 'mcrb' ),
	'manual' => __( 'Manual', 'mcrb' ),
);
// WhatsApp message: the greeting, then English (the team reads English).
$mcrb_message = mcrb_whatsapp_greeting() . "\nI'd like to book a riding lesson.";
$mcrb_old     = mcrb_old_text_move( 'lessons' );
if ( $mcrb_old && '' !== $mcrb_old['more_href'] ) {
	$mcrb_lesson_url = $mcrb_old['more_href'];
}
?>
<section class="lessons-band" id="lessons" aria-labelledby="lessons-title">
	<div class="container lessons-band__grid">
		<div class="lessons-band__text">
			<p class="eyebrow eyebrow--light"><?php echo esc_html( mcrb_old_text_moved( 'lessons', 'title', __( 'Driving Lessons', 'mcrb' ) ) ); ?></p>
			<h2 class="section-title" id="lessons-title"><?php esc_html_e( 'Learn to ride with us', 'mcrb' ); ?></h2>
			<?php if ( $mcrb_old && $mcrb_old['body'] ) : ?>
				<?php mcrb_old_text_print_body( $mcrb_old, 'lessons-band__lead' ); ?>
			<?php else : ?>
				<p class="lessons-band__lead"><?php esc_html_e( 'Private 1-on-1 lessons in Bangkok, bike and helmet included. Automatic or manual, and help to prepare for the practical riding test.', 'mcrb' ); ?></p>
			<?php endif; ?>
			<div class="lessons-band__actions">
				<a class="btn btn--wa" data-mcrb-location="lessons_band" href="<?php echo esc_attr( mcrb_whatsapp_url( $mcrb_message ) ); ?>" target="_blank" rel="noopener">
					<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php esc_html_e( 'Book a lesson on WhatsApp', 'mcrb' ); ?>
				</a>
				<?php if ( $mcrb_lesson_url ) : ?>
					<a class="link-arrow link-arrow--light" href="<?php echo esc_url( $mcrb_lesson_url ); ?>"><?php echo $mcrb_old && $mcrb_old['more'] ? esc_html__( 'Learn More', 'mcrb' ) : esc_html__( 'All about our riding lessons', 'mcrb' ); ?> <?php echo mcrb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<?php endif; ?>
			</div>
		</div>

		<ul class="lessons-band__cards" role="list">
			<?php foreach ( $mcrb_types as $mcrb_type => $mcrb_label ) : ?>
				<li class="lesson-mini">
					<h3 class="lesson-mini__title"><?php echo esc_html( $mcrb_label ); ?></h3>
					<p class="lesson-mini__row"><span><?php esc_html_e( '1 hour', 'mcrb' ); ?></span><b><?php echo mcrb_nt( esc_html( mcrb_price( mcrb_lesson_price( $mcrb_type, '1h' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b></p>
					<p class="lesson-mini__row"><span><?php esc_html_e( '3-hour package', 'mcrb' ); ?></span><b><?php echo mcrb_nt( esc_html( mcrb_price( mcrb_lesson_price( $mcrb_type, '3h' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b></p>
					<p class="lesson-mini__row"><span><?php esc_html_e( 'Each extra hour (from the 4th)', 'mcrb' ); ?></span><b><?php echo mcrb_nt( esc_html( mcrb_price( mcrb_lesson_price( $mcrb_type, 'more' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
