<?php
/**
 * Homepage: what is left of the old homepage text (inc/old-text.php) once
 * its lines are shown in their sections (0.4.0). Expected: nothing (the
 * old prices are hidden). A line the moves do not find stays here, so no
 * word is ever lost; Tools → MCRB tools → Homepage word check lists it.
 * The old photos are no longer shown as a gallery (the sections use them).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_old = mcrb_old_text();
if ( '' === $mcrb_old['html'] ) {
	return;
}
?>
<section class="section old-text" id="about-our-shop" aria-label="<?php esc_attr_e( 'About Motorcycle Rental Bangkok', 'mcrb' ); ?>">
	<div class="container old-text__inner">
		<div class="prose old-text__prose">
			<?php echo wp_kses_post( $mcrb_old['html'] ); ?>
		</div>
	</div>
</section>
