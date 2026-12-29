<?php
/**
 * Homepage (0.4.0, structure A): each fact once. The old homepage text is
 * shown word for word in the section where it belongs (inc/old-text.php,
 * "moves"); the theme's own text is dropped where it repeated an old line.
 *
 * 1. Hero + booking bar · 2. Numbers strip (old counters) · 3. Fleet "Pick
 * your ride" + Bike types cards · 4. Driving Lessons band · 5. Services ·
 * 6. "Book, pick up, ride" + Accessories + Payment Methods · 7. About (Who
 * are we / Why choose us?) · 8. Reviews + "700 reviews…" banner · 9. FAQ ·
 * 10. Visit the shop + map · 11. Last band "Best Bangkok Motorcycle Rental".
 * Whatever old text is not placed is printed by template-parts/old-text.php
 * (expected: nothing). No contact form here: it is on the Contact page.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mcrb_cta_title = mcrb_old_text_moved( 'cta_title', 'title' );
$mcrb_cta_paras = array();
foreach ( array( 'cta_1', 'cta_2' ) as $mcrb_key ) {
	$mcrb_move = mcrb_old_text_move( $mcrb_key );
	if ( $mcrb_move ) {
		$mcrb_cta_paras[] = $mcrb_move['title_html'];
	}
}
?>
<main id="main" class="site-main">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/stats' );
	get_template_part( 'template-parts/bike-list' );
	get_template_part( 'template-parts/lessons-band' );
	get_template_part( 'template-parts/services' );
	get_template_part(
		'template-parts/how-it-works',
		null,
		array(
			'layout'  => 'cards',
			'eyebrow' => '',
			'text'    => '',
			'after'   => 'template-parts/accessories-payment',
			'steps'   => array(
				array( __( 'Book on WhatsApp', 'mcrb' ), __( 'Send your bike and dates. The night bot answers after hours.', 'mcrb' ) ),
				array( __( 'Pick up on Sukhumvit 26', 'mcrb' ), __( 'Bring your passport (we only take a copy) and the deposit, from ฿2,000. Two helmets and a phone holder are free.', 'mcrb' ) ),
				array( __( 'Ride, then return it', 'mcrb' ), __( 'Need more days? Extend on WhatsApp.', 'mcrb' ) ),
			),
		)
	);
	get_template_part( 'template-parts/about-home' );
	get_template_part( 'template-parts/reviews' );
	get_template_part( 'template-parts/old-text' );
	get_template_part( 'template-parts/faq' );
	get_template_part( 'template-parts/visit-map' );
	get_template_part(
		'template-parts/cta-band',
		null,
		'' !== $mcrb_cta_title
			? array(
				'eyebrow' => __( 'Ready to ride Bangkok?', 'mcrb' ),
				'title'   => $mcrb_cta_title,
				'paras'   => $mcrb_cta_paras,
				'layout'  => 'home',
				'button'  => __( 'Book on WhatsApp', 'mcrb' ),
			)
			: array(
				/* translators: %s: opening hours. */
				'text'   => sprintf( __( 'Tell us the bike and your dates. We reply on WhatsApp Mon–Sat %s.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ),
				'paras'  => $mcrb_cta_paras,
				'layout' => 'home',
				'button' => __( 'Book on WhatsApp', 'mcrb' ),
			)
	);
	?>
</main>
<?php
get_footer();
