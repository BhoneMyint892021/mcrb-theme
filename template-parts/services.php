<?php
/**
 * Homepage services (0.4.0): "Services · Rent, learn and ride" (the eyebrow
 * is the old h3 "Services"), four photo
 * cards with the old homepage texts, word for word (inc/old-text.php):
 * Motorcycle Rental, Big Bike Rentals, Driving License (the client's decision:
 * kept word for word), Secondhand Motorcycles. Each card: photo (4:3), H3,
 * the old text, "Learn More →" to the old link target.
 *
 * Photos: Media Library (inc/home-sections.php) or the theme's shop photo.
 * A card whose old text is not found falls back to the design text. The
 * front page "Services" field ("Title | text | link" per line) replaces the
 * cards only when the old text has none of them (rule 2).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_cards = array(
	'svc_rental'  => array( __( 'Motorcycle Rental', 'mcrb' ), '', mcrb_fleet_page_url(), 'pcx_row' ),
	'svc_bigbike' => array( __( 'Big Bike Rental', 'mcrb' ), __( 'Big scooters and touring bikes. Bikes of 250cc and above can leave Bangkok.', 'mcrb' ), mcrb_page_url( 'bangkok-big-bike-rental' ), 'bmw_gs' ),
	'svc_licence' => array( __( 'Riding Lessons & Test Prep', 'mcrb' ), __( 'Learn on an automatic or a manual bike and prepare for the riding test.', 'mcrb' ), mcrb_page_url( MCRB_LESSON_SLUG ), 'licence' ),
	'secondhand'  => array( __( 'Secondhand Motorcycles', 'mcrb' ), __( 'Buy a well-kept bike from our rental fleet.', 'mcrb' ), mcrb_page_url( 'secondhand-motorcycles' ), '' ),
);
$mcrb_found = false;
foreach ( array_keys( $mcrb_cards ) as $mcrb_key ) {
	$mcrb_found = $mcrb_found || (bool) mcrb_old_text_move( $mcrb_key );
}

$mcrb_services = array();
if ( ! $mcrb_found && '' !== trim( mcrb_home_field( 'mcrb_home_services', '' ) ) ) {
	foreach ( mcrb_home_services_list() as $mcrb_item ) {
		$mcrb_services[] = array(
			'title' => $mcrb_item['title'],
			'body'  => '' !== $mcrb_item['text'] ? array( esc_html( $mcrb_item['text'] ) ) : array(),
			'link'  => (string) ( $mcrb_item['link'] ?? '' ),
			'photo' => '',
			'more'  => __( 'Learn more →', 'mcrb' ),
		);
	}
} else {
	foreach ( $mcrb_cards as $mcrb_key => $mcrb_card ) {
		$mcrb_old = mcrb_old_text_move( $mcrb_key );
		if ( 'svc_rental' === $mcrb_key && ! $mcrb_old ) {
			/* translators: %s: fleet size ("60+"). */
			$mcrb_card[1] = sprintf( __( '%s bikes by the day, week or month. Longer rentals cost less per day.', 'mcrb' ), mcrb_fleet_size( mcrb_is_thai() ) );
		}
		$mcrb_body = array();
		if ( $mcrb_old ) {
			foreach ( $mcrb_old['body'] as $mcrb_block ) {
				$mcrb_body[] = wp_kses_post( $mcrb_block['html'] );
			}
		} elseif ( '' !== $mcrb_card[1] ) {
			$mcrb_body[] = esc_html( $mcrb_card[1] );
		}
		$mcrb_services[] = array(
			'title' => $mcrb_old ? $mcrb_old['title'] : $mcrb_card[0],
			'body'  => $mcrb_body,
			'link'  => $mcrb_old && '' !== $mcrb_old['more_href'] ? $mcrb_old['more_href'] : $mcrb_card[2],
			'photo' => $mcrb_card[3],
			'more'  => __( 'Learn More', 'mcrb' ) . ' →',
		);
	}
}
if ( ! $mcrb_services ) {
	return;
}
?>
<section class="section home-services" id="services" aria-labelledby="services-title">
	<div class="container">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php echo esc_html( mcrb_old_text_moved( 'svc_eyebrow', 'title', __( 'Services', 'mcrb' ) ) ); ?></p>
				<h2 class="section-title" id="services-title"><?php esc_html_e( 'Rent, learn and ride', 'mcrb' ); ?></h2>
			</div>
		</div>
		<ul class="svc-grid" role="list">
			<?php foreach ( $mcrb_services as $mcrb_service ) : ?>
				<li class="svc-card">
					<div class="svc-card__media">
						<?php
						$mcrb_img = '' !== $mcrb_service['photo'] ? mcrb_home_photo( $mcrb_service['photo'], 'medium_large', array( 'sizes' => '(max-width: 599px) 92vw, (max-width: 1099px) 46vw, 290px' ) ) : '';
						if ( '' === $mcrb_img ) {
							// Secondhand (and any missing photo): the theme photo of the shop front.
							$mcrb_img = mcrb_theme_img(
								'assets/images/shop/shop-front-nmax-155.jpg',
								1200,
								900,
								array(
									'alt'      => __( 'Yamaha NMAX 155 in front of our shop on Sukhumvit 26', 'mcrb' ),
									'sizes'    => '(max-width: 599px) 92vw, (max-width: 1099px) 46vw, 290px',
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
						}
						echo $mcrb_img; // phpcs:ignore WordPress.Security.EscapeOutput -- built by WordPress / mcrb_theme_img().
						?>
					</div>
					<div class="svc-card__body">
						<h3 class="svc-card__title"><?php echo esc_html( $mcrb_service['title'] ); ?></h3>
						<?php foreach ( $mcrb_service['body'] as $mcrb_para ) : ?>
							<p class="svc-card__text"><?php echo $mcrb_para; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></p>
						<?php endforeach; ?>
						<?php if ( '' !== $mcrb_service['link'] ) : ?>
							<a class="svc-card__more" href="<?php echo esc_url( $mcrb_service['link'] ); ?>"><?php echo esc_html( $mcrb_service['more'] ); ?></a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
