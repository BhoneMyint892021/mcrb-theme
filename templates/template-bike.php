<?php
/**
 * Template Name: Bike page
 * Template Post Type: page
 *
 * One bike (e.g. /rent-honda-click-in-bangkok/), approved design
 * bike-page.html:
 * 1. top: breadcrumb, eyebrow (class · cc · seats), H1 (bike name), intro,
 *    photo with gallery thumbnails, rental price cards (save %), dark
 *    "included" strip, and the sticky "Book your bike" card;
 * 2. white band: Specs table + "Good to know" cards;
 * 3. "About this bike": the cleaned old page text in the styled prose,
 *    with the sticky "Ready to ride" card;
 * 4. Similar bikes (4, same class); 5. orange CTA band.
 *
 * "Not available" mode (mcrb_unavailable_page(): the 3 electric scooter
 * pages and the old bike pages not in the fleet, the project rules section 3): a
 * notice under the breadcrumb ("Not available right now. See our automatic
 * scooters →" / "See our manual bikes →"), no price cards, no
 * "included" strip, no Book box or Book buttons, no Good to know, no
 * similar bikes; the specs and every word of the old text stay.
 *
 * The old page text is cleaned by inc/content-cleaner.php: old prices,
 * buttons and Elementor leftovers go, spec lines ("Wheel" / "Cast Wheel",
 * "Torque: 11.2 Nm") move to the Specs table, its images feed the gallery.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mcrb_bike = mcrb_get_bike();
	$mcrb_off  = mcrb_unavailable_page(); // Not rented any more (electric scooters): notice, no prices, no Book.

	// Clean the old text first: the specs and photos found in it are used
	// above it. It is printed only when "Hide old page text" is off.
	$mcrb_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
	$mcrb_result  = mcrb_content_result( get_the_ID() );
	// Short intro: the field, else the bike's default, else the first real
	// sentence of the page text.
	list( $mcrb_lead, $mcrb_content ) = mcrb_hero_lead( get_the_ID(), mcrb_bike_intro( $mcrb_bike ), $mcrb_content );
	$mcrb_specs   = mcrb_bike_specs( $mcrb_bike, $mcrb_result['specs'] );
	$mcrb_photos  = mcrb_bike_gallery( $mcrb_bike, $mcrb_result['images'] );
	if ( $mcrb_off ) {
		$mcrb_photos = mcrb_off_page_photos( get_the_ID(), $mcrb_bike, $mcrb_photos ); // 0.9.26: an old photo, greyed out.
	}
	if ( function_exists( 'mcrb_keyword_first_photo' ) ) {
		$mcrb_photos = mcrb_keyword_first_photo( $mcrb_photos, get_the_ID() ); // 0.9.31: main photo alt = Media Library alt only when it starts with the focus keyword + ":" (0.9.32).
	}
	$mcrb_show    = ! $mcrb_bike['hide_text'] && '' !== trim( wp_strip_all_tags( $mcrb_content, true ) . ( false !== strpos( $mcrb_content, '<img' ) ? 'img' : '' ) );
	$mcrb_one     = mcrb_bike_class_label( $mcrb_bike['class'], 'one' );
	// Group of the page: the bike's class, or on a "not available" page the
	// group its notice links to (KSR, ZL 250 → Manual bikes; Fino, TTX, old
	// Mio, electric → Automatic scooters), so breadcrumb and notice agree.
	$mcrb_group   = $mcrb_off ? $mcrb_off['class'] : $mcrb_bike['class'];
	$mcrb_cat_url = mcrb_category_page_url( $mcrb_group );

	// Eyebrow: "Automatic scooter · 125 cc · 2 seats".
	$mcrb_eyebrow = array( $mcrb_off ? $mcrb_off['eyebrow'] : $mcrb_one );
	if ( $mcrb_bike['engine_cc'] ) {
		$mcrb_eyebrow[] = $mcrb_bike['engine_cc'] . ' cc';
	}
	foreach ( $mcrb_specs as $mcrb_spec ) {
		if ( 'seats' === mcrb_text_key( $mcrb_spec[0] ) && preg_match( '/^\d+$/', trim( $mcrb_spec[1] ) ) ) {
			/* translators: %d: number of seats. */
			$mcrb_eyebrow[] = sprintf( _n( '%d seat', '%d seats', (int) $mcrb_spec[1], 'mcrb' ), (int) $mcrb_spec[1] );
		}
	}

	$mcrb_prices = array(
		'day'   => __( 'Per day', 'mcrb' ),
		'week'  => __( 'Per week', 'mcrb' ),
		'month' => __( 'Per month', 'mcrb' ),
	);
	$mcrb_included = array(
		array( __( '2 helmets', 'mcrb' ), __( 'free · kids’ helmets and raincoats on request', 'mcrb' ) ),
		array( __( 'Phone holder', 'mcrb' ), __( 'free with every bike', 'mcrb' ) ),
		/* translators: %s: "Por Ror Bor" (never translated). */
		array( __( 'Insurance', 'mcrb' ), sprintf( __( 'standard compulsory (%s)', 'mcrb' ), mcrb_por_ror_bor() ) ),
		array( __( 'Gasohol 95', 'mcrb' ), __( 'return with the same level', 'mcrb' ) ),
	);
	$mcrb_know = array(
		array(
			__( 'What do I need?', 'mcrb' ),
			$mcrb_bike['deposit']
				/* translators: %s: deposit. */
				? sprintf( __( 'A copy of your passport and the %s deposit.', 'mcrb' ), mcrb_price( $mcrb_bike['deposit'] ) )
				: __( 'A copy of your passport and the deposit.', 'mcrb' ),
		),
		/* translators: %s: "Por Ror Bor" (never translated). */
		array( __( 'Is insurance included?', 'mcrb' ), sprintf( __( 'Yes: the standard compulsory insurance (%s).', 'mcrb' ), mcrb_por_ror_bor() ) ),
		array( __( 'Can you deliver it?', 'mcrb' ), __( 'Yes: free delivery within 2 km of the shop, for repeat customers. Message us your address.', 'mcrb' ) ),
	);
	?>
	<main id="main" class="site-main">
		<article <?php post_class( 'bike' ); ?>>
			<section class="container bike-top">
				<div class="bike-top__main">
					<header class="bike-head">
						<?php
						mcrb_breadcrumbs(
							array(
								array( __( 'Our Motorcycles', 'mcrb' ), mcrb_category_page_url( 'all' ) ),
								array( mcrb_bike_classes()[ $mcrb_group ], $mcrb_cat_url ),
								array( $mcrb_bike['name'], '', true ), // English on /th/ too, like the H1 (0.6.9).
							)
						);
						?>
						<?php if ( $mcrb_off ) : ?>
							<p class="bike-off">
								<b><?php esc_html_e( 'Not available right now.', 'mcrb' ); ?></b>
								<a href="<?php echo esc_url( mcrb_unavailable_link( $mcrb_off ) ); ?>"><?php echo esc_html( $mcrb_off['link_label'] ); ?> <span aria-hidden="true">→</span></a>
							</p>
						<?php endif; ?>
						<p class="eyebrow"><?php echo esc_html( implode( ' · ', $mcrb_eyebrow ) ); ?></p>
						<h1 class="bike-head__title" data-no-translation><?php echo esc_html( $mcrb_bike['name'] ); ?></h1>
						<?php $mcrb_tagline = mcrb_homepage_tagline(); // Old homepage line, word for word (rule 2). ?>
						<?php if ( '' !== $mcrb_tagline ) : ?>
							<p class="bike-head__tagline"><?php echo esc_html( $mcrb_tagline ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $mcrb_lead ) : ?>
							<p class="bike-head__lead"><?php echo esc_html( $mcrb_lead ); ?></p>
						<?php endif; ?>
					</header>

					<?php if ( $mcrb_photos ) : ?>
						<div class="bike-gallery<?php echo $mcrb_off ? ' bike-gallery--off' : ''; ?>" data-gallery>
							<figure class="bike-gallery__main card">
								<?php if ( $mcrb_off ) : ?>
									<span class="bike-gallery__off"><?php esc_html_e( 'Not available right now', 'mcrb' ); ?></span>
								<?php endif; ?>
								<?php
								$mcrb_first = $mcrb_photos[0];
								if ( $mcrb_first['id'] ) {
									echo wp_get_attachment_image(
										$mcrb_first['id'],
										'large',
										false,
										array(
											'loading'       => 'eager',
											'fetchpriority' => 'high',
											'sizes'         => '(max-width: 899px) 92vw, (max-width: 1199px) 60vw, 760px',
											'alt'           => $mcrb_first['alt'],
											'style'         => mcrb_image_max_style( $mcrb_first['id'] ),
											'class'         => 'attachment-large size-large' . ( $mcrb_off && function_exists( 'mcrb_retired_photo_flipped' ) && mcrb_retired_photo_flipped( $mcrb_first['id'] ) ? ' is-flipped' : '' ),
											'data-gallery-main' => '',
										)
									);
								} else {
									printf( '<img src="%1$s" alt="%2$s" fetchpriority="high" data-gallery-main>', esc_url( $mcrb_first['src'] ), esc_attr( $mcrb_first['alt'] ) );
								}
								?>
							</figure>
							<?php if ( count( $mcrb_photos ) > 1 ) : ?>
								<div class="bike-gallery__thumbs">
									<?php foreach ( $mcrb_photos as $mcrb_i => $mcrb_photo ) : ?>
										<?php
										$mcrb_full   = $mcrb_photo['id'] ? wp_get_attachment_image_url( $mcrb_photo['id'], 'large' ) : $mcrb_photo['src'];
										$mcrb_srcset = $mcrb_photo['id'] ? (string) wp_get_attachment_image_srcset( $mcrb_photo['id'], 'large' ) : '';
										?>
										<button type="button" class="bike-gallery__thumb" aria-pressed="<?php echo 0 === $mcrb_i ? 'true' : 'false'; ?>" data-full="<?php echo esc_url( $mcrb_full ); ?>" data-srcset="<?php echo esc_attr( $mcrb_srcset ); ?>" data-style="<?php echo esc_attr( $mcrb_photo['id'] ? mcrb_image_max_style( $mcrb_photo['id'] ) : '' ); ?>" data-alt="<?php echo esc_attr( $mcrb_photo['alt'] ); ?>">
											<?php
											if ( $mcrb_photo['id'] ) {
												echo wp_get_attachment_image( $mcrb_photo['id'], 'medium', false, array( 'alt' => $mcrb_bike['name'], 'data-no-translation' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 899px) 72px, 150px' ) );
											} else {
												printf( '<img src="%1$s" alt="%2$s" loading="lazy" data-no-translation>', esc_url( $mcrb_photo['src'] ), esc_attr( $mcrb_bike['name'] ) );
											}
											?>
											<span class="screen-reader-text">
												<?php
												/* translators: 1: photo number, 2: number of photos. */
												echo esc_html( sprintf( __( 'Photo %1$d of %2$d', 'mcrb' ), $mcrb_i + 1, count( $mcrb_photos ) ) );
												?>
											</span>
										</button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! $mcrb_off ) : ?>
					<div class="bike-prices">
						<h2 class="bike-prices__title"><?php esc_html_e( 'Rental prices', 'mcrb' ); ?></h2>
						<ul class="price-cards" role="list">
							<?php foreach ( $mcrb_prices as $mcrb_key => $mcrb_label ) : ?>
								<?php $mcrb_save = 'day' === $mcrb_key ? 0 : mcrb_bike_saving( $mcrb_bike, $mcrb_key ); ?>
								<li class="price-card card">
									<span class="price-card__label"><?php echo esc_html( $mcrb_label ); ?></span>
									<b class="price-card__value"><?php echo $mcrb_bike[ 'price_' . $mcrb_key ] ? mcrb_nt( esc_html( mcrb_price( $mcrb_bike[ 'price_' . $mcrb_key ] ) ) ) : esc_html__( 'On request', 'mcrb' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b>
									<?php if ( $mcrb_save ) : ?>
										<span class="save-badge">
											<?php
											// One string "Save %s%" everywhere (also main.js), so it is
											// translated once; the number is put in after translation.
											/* translators: %s: percent. */
											echo esc_html( str_replace( '%s', (string) (int) $mcrb_save, __( 'Save %s%', 'mcrb' ) ) );
											?>
										</span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
							<li class="price-card price-card--deposit">
								<span class="price-card__label"><?php esc_html_e( 'Deposit', 'mcrb' ); ?></span>
								<b class="price-card__value"><?php echo $mcrb_bike['deposit'] ? mcrb_nt( esc_html( mcrb_price( $mcrb_bike['deposit'] ) ) ) : esc_html__( 'Ask us', 'mcrb' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b>
								<span class="price-card__note"><?php esc_html_e( '+ passport copy, deposit back at drop-off', 'mcrb' ); ?></span>
							</li>
						</ul>
					</div>

					<ul class="included" role="list" aria-label="<?php esc_attr_e( 'Included with the bike', 'mcrb' ); ?>">
						<?php foreach ( $mcrb_included as $mcrb_item ) : ?>
							<li class="included__item"><b><?php echo esc_html( $mcrb_item[0] ); ?></b><span><?php echo esc_html( $mcrb_item[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</div>

				<aside class="bike-top__aside">
					<?php if ( $mcrb_off ) : ?>
						<?php mcrb_unavailable_card( $mcrb_off ); ?>
					<?php else : ?>
						<?php get_template_part( 'template-parts/booking-box', null, array( 'bike' => $mcrb_bike ) ); ?>
					<?php endif; ?>
				</aside>
			</section>

			<?php // 0.9.26: a "not available" page with no specs prints no empty "… specs" band. ?>
			<?php if ( ! $mcrb_off || $mcrb_specs || ! empty( $mcrb_result['spec_title'] ) ) : ?>
			<section class="band-white">
				<div class="container bike-facts">
					<div class="bike-facts__col">
						<?php // 0.8.0: the page's old "Specifications" heading is this section's title (every word kept). ?>
						<p class="eyebrow"><?php echo ! empty( $mcrb_result['spec_title'] ) ? esc_html( $mcrb_result['spec_title'] ) : esc_html__( 'Specifications', 'mcrb' ); ?></p>
						<h2 class="section-title section-title--sm">
							<?php
							/* translators: %s: bike name (never translated). */
							printf( esc_html__( '%s specs', 'mcrb' ), mcrb_nt( esc_html( $mcrb_bike['name'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped.
							?>
						</h2>
						<?php
						// 8 rows like the design; the rest (old pages have up to ~30) folds away.
						$mcrb_rows = array( array_slice( $mcrb_specs, 0, 8 ), array_slice( $mcrb_specs, 8 ) );
						foreach ( $mcrb_rows as $mcrb_part => $mcrb_list ) :
							if ( ! $mcrb_list ) {
								continue;
							}
							if ( 1 === $mcrb_part ) :
								?>
								<details class="spec-more">
									<summary>
										<?php
										/* translators: %d: number of specs. */
										echo esc_html( sprintf( __( 'Show all %d specs', 'mcrb' ), count( $mcrb_specs ) ) );
										?>
									</summary>
							<?php endif; ?>
							<dl class="spec-table">
								<?php foreach ( $mcrb_list as $mcrb_spec ) : ?>
									<dt><?php echo esc_html( '' !== $mcrb_spec[0] ? $mcrb_spec[0] : '—' ); ?></dt>
									<dd><?php echo esc_html( $mcrb_spec[1] ); ?></dd>
								<?php endforeach; ?>
							</dl>
							<?php if ( 1 === $mcrb_part ) : ?>
								</details>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
					<?php if ( ! $mcrb_off ) : ?>
					<div class="bike-facts__col">
						<p class="eyebrow"><?php esc_html_e( 'Before you ride', 'mcrb' ); ?></p>
						<h2 class="section-title section-title--sm"><?php esc_html_e( 'Good to know', 'mcrb' ); ?></h2>
						<ul class="know-cards" role="list">
							<?php foreach ( $mcrb_know as $mcrb_item ) : ?>
								<li class="know-card"><b><?php echo esc_html( $mcrb_item[0] ); ?></b><span><?php echo esc_html( $mcrb_item[1] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php endif; ?>
				</div>
			</section>
			<?php endif; ?>

			<?php if ( $mcrb_show || $mcrb_bike['hide_text'] || mcrb_hidden_lines( get_the_ID() ) ) : ?>
				<section class="container page-body">
					<div class="page-body__main">
						<?php // 0.8.4 (client): no theme label above the old intro block. ?>
						<?php if ( $mcrb_show ) : ?>
							<div class="prose">
								<?php echo $mcrb_content; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output. ?>
							</div>
						<?php endif; ?>
						<?php mcrb_editor_note( get_the_ID(), $mcrb_bike['hide_text'] ); ?>
					</div>
					<aside class="page-body__aside">
						<?php if ( $mcrb_off ) : ?>
							<?php mcrb_unavailable_card( $mcrb_off ); ?>
						<?php else : ?>
						<div class="side-card side-card--dark">
							<p class="eyebrow eyebrow--yellow"><?php esc_html_e( 'Ready to ride?', 'mcrb' ); ?></p>
							<b class="side-card__title">
								<?php
								echo esc_html(
									$mcrb_bike['price_day']
										/* translators: %s: day price. */
										? sprintf( __( '%s a day', 'mcrb' ), mcrb_price( $mcrb_bike['price_day'] ) )
										: __( 'Ask for a price', 'mcrb' )
								);
								?>
							</b>
							<a class="btn btn--primary btn--block" data-mcrb-location="bike_booking" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message( $mcrb_bike ) ) ); ?>" target="_blank" rel="noopener">
								<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php esc_html_e( 'Book on WhatsApp', 'mcrb' ); ?>
							</a>
							<a class="btn btn--outline-light btn--block" data-mcrb-location="bike_booking" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
								<?php
								echo mcrb_call_label(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_call_label().
								?>
							</a>
						</div>
						<?php endif; ?>
					</aside>
				</section>
			<?php endif; ?>
		</article>

		<?php
		$mcrb_related = array_slice(
			array_values(
				array_filter(
					mcrb_get_bikes(),
					static function ( $item ) use ( $mcrb_bike ) {
						return $item['class'] === $mcrb_bike['class'] && $item['id'] !== $mcrb_bike['id'];
					}
				)
			),
			0,
			4
		);
		if ( $mcrb_related && ! $mcrb_off ) :
			?>
			<section class="container related" aria-labelledby="related-title">
				<div class="section-head">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Same class', 'mcrb' ); ?></p>
						<h2 class="section-title section-title--lg" id="related-title"><?php esc_html_e( 'Similar bikes', 'mcrb' ); ?></h2>
					</div>
					<a class="link-strong" href="<?php echo esc_url( $mcrb_cat_url ); ?>">
						<?php
						/* translators: %s: class name, e.g. "automatic scooters". */
						echo esc_html( sprintf( __( 'All %s →', 'mcrb' ), strtolower( mcrb_bike_classes()[ $mcrb_bike['class'] ] ) ) );
						?>
					</a>
				</div>
				<ul class="bike-grid" role="list">
					<?php
					foreach ( $mcrb_related as $mcrb_item ) {
						get_template_part(
							'template-parts/bike-card',
							null,
							array(
								'bike'    => $mcrb_item,
								'compact' => true,
							)
						);
					}
					?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		get_template_part(
			'template-parts/cta-band',
			null,
			$mcrb_off ? array() : array(
				/* translators: %s: bike model, e.g. "Click". */
				'title' => sprintf( __( 'Questions about the %s?', 'mcrb' ), mcrb_bike_model( $mcrb_bike ) ),
				/* translators: %s: opening hours. */
				'text'  => sprintf( __( 'Our team answers on WhatsApp Mon–Sat %s. The night bot takes bookings evenings and Sundays.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ),
				'bike'  => $mcrb_bike,
			)
		);
		?>
	</main>
	<?php
endwhile;

get_footer();
