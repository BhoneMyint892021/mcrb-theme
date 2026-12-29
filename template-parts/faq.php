<?php
/**
 * Homepage FAQ (approved design): four questions, "All questions →" to the
 * FAQ page. One column (0.4.0: the shop and its map are their own section,
 * template-parts/visit-map.php).
 *
 * The front page "FAQ" field replaces the questions when filled.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

if ( '' !== trim( mcrb_home_field( 'mcrb_home_faq', '' ) ) ) {
	$mcrb_faq = mcrb_home_faq_items();
} else {
	$mcrb_faq = array(
		array( __( 'What do I need to rent a motorbike in Bangkok?', 'mcrb' ), __( 'A copy of your passport and the deposit (from ฿2,000, more for big bikes). We copy your passport and give it straight back.', 'mcrb' ) ),
		array( __( 'Are motorbikes allowed outside of Bangkok?', 'mcrb' ), __( 'Yes, on bikes of 250cc and above. Smaller scooters stay in Bangkok.', 'mcrb' ) ),
		array( __( 'Do you provide helmets?', 'mcrb' ), __( 'Yes, two helmets come free with every bike. Kids’ helmets and raincoats are available on request.', 'mcrb' ) ),
		/* translators: %s: "Por Ror Bor" (never translated). */
		array( __( 'Do you provide insurance?', 'mcrb' ), sprintf( __( 'Every bike has the standard compulsory motor insurance required by Thai law (%s).', 'mcrb' ), mcrb_por_ror_bor() ) ),
	);
}
$mcrb_faq_url = defined( 'MCRB_FAQ_SLUG' ) ? mcrb_page_url( MCRB_FAQ_SLUG ) : '';
?>
<section class="section faq faq--home" id="faq" aria-labelledby="faq-title">
	<div class="container faq__grid">
		<div class="faq__main">
			<h2 class="section-title section-title--md" id="faq-title"><?php esc_html_e( 'FAQ', 'mcrb' ); ?></h2>
			<div class="faq__list">
				<?php foreach ( $mcrb_faq as $mcrb_item ) : ?>
					<details class="faq-q faq__item">
						<summary><span class="faq-q__text"><?php echo esc_html( array_shift( $mcrb_item ) ); ?></span><span class="faq-q__icon" aria-hidden="true"></span></summary>
						<div class="faq-q__answer">
							<?php foreach ( $mcrb_item as $mcrb_para ) : ?>
								<p><?php echo wp_kses( $mcrb_para, array( 'a' => array( 'href' => array() ), 'strong' => array(), 'b' => array(), 'em' => array() ) ); ?></p>
							<?php endforeach; ?>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
			<?php if ( '' !== $mcrb_faq_url ) : ?>
				<p class="faq__all"><a class="link-arrow" href="<?php echo esc_url( $mcrb_faq_url ); ?>"><?php esc_html_e( 'All questions', 'mcrb' ); ?> <?php echo mcrb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
			<?php endif; ?>
		</div>
	</div>
</section>
