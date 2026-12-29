<?php
/**
 * Homepage, under "Book, pick up, ride" (0.4.0): two boxes side by side,
 * the old homepage "Accessories" (2 × 2 big photos with their captions) and
 * "Payment Methods" (the old sentence, the old icon strip, the old lines
 * as a ✓ list, links kept). Every word is the old text (inc/old-text.php);
 * photos from the Media Library (inc/home-sections.php).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_acc = array(
	'acc_1' => __( 'Motorbike Helmet', 'mcrb' ),
	'acc_2' => __( 'Motorbike Gloves', 'mcrb' ),
	'acc_3' => __( 'GPS/Cellphone Holder', 'mcrb' ),
	'acc_4' => __( 'Battery Charger', 'mcrb' ),
);
$mcrb_pay = mcrb_old_text_move( 'pay_title' );
$mcrb_has = (bool) mcrb_old_text_move( 'acc_title' );
foreach ( array_keys( $mcrb_acc ) as $mcrb_key ) {
	$mcrb_has = $mcrb_has || (bool) mcrb_old_text_move( $mcrb_key );
}
if ( ! $mcrb_has && ! $mcrb_pay ) {
	return; // Not the homepage, or the old text has neither box.
}
?>
<div class="extras">
	<?php if ( $mcrb_has ) : ?>
		<div class="extras__box">
			<h3 class="extras__title"><?php echo esc_html( mcrb_old_text_moved( 'acc_title', 'title', __( 'Accessories', 'mcrb' ) ) ); ?></h3>
			<ul class="acc-grid" role="list">
				<?php foreach ( $mcrb_acc as $mcrb_key => $mcrb_label ) : ?>
					<li class="acc">
						<span class="acc__tile"><?php echo mcrb_home_photo( $mcrb_key, 'medium', array( 'sizes' => '(max-width: 599px) 120px, 170px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image(). ?></span>
						<span class="acc__name"><?php echo esc_html( mcrb_old_text_moved( $mcrb_key, 'title', $mcrb_label ) ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( $mcrb_pay ) : ?>
		<?php
		$mcrb_lines = $mcrb_pay['body'];
		$mcrb_intro = ( $mcrb_lines && 'li' !== $mcrb_lines[0]['tag'] ) ? array_shift( $mcrb_lines ) : null;
		?>
		<div class="extras__box">
			<h3 class="extras__title"><?php echo esc_html( $mcrb_pay['title'] ); ?></h3>
			<?php if ( $mcrb_intro ) : ?>
				<p class="extras__text"><?php echo wp_kses_post( $mcrb_intro['html'] ); ?></p>
			<?php endif; ?>
			<?php
			$mcrb_icons = mcrb_home_photo( 'payment', 'medium_large', array( 'class' => 'pay__icons', 'sizes' => '(max-width: 479px) 90vw, 420px' ) );
			echo $mcrb_icons; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image().
			?>
			<?php if ( $mcrb_lines ) : ?>
				<ul class="pay__list" role="list">
					<?php foreach ( $mcrb_lines as $mcrb_line ) : ?>
						<li><?php echo wp_kses_post( $mcrb_line['html'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
