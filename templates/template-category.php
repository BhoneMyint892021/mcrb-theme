<?php
/**
 * Template Name: Bike category
 * Template Post Type: page
 *
 * Category page (approved design category-page.html): Automatic scooters,
 * Manual bikes (class key "city", URL /city-bikes/), Big scooters, Touring bikes, or all bikes. The "Bikes shown"
 * field picks the class; "all" shows the class tabs like the homepage.
 *
 * "all" (Our Motorcycles, /motorcycle-rental-in-bangkok/, step 4 part 4):
 * the old homepage sentence "We offer professional motor rental services
 * with a variety of motorcycles." under the tabs, the old homepage group
 * names as group headings, and an "Electric scooters" group last, marked
 * "Not available right now" (links to the 3 kept pages, no prices, no
 * Book; the project rules section 3).
 *
 * "electric" (/motorcycle-rental-in-bangkok/electric-scooter/, client 23 Nov
 * 2026): not available: a notice linking to Automatic scooters and the
 * "Electric scooters – not available right now" list of the 3 NIU pages;
 * no prices, no Book; every word of its old text (keep_words).
 *
 * Dark hero (breadcrumb, pill with the count, H1, intro with the real
 * chips, image) → class pills + Day / Week / Month switch + cards →
 * the cleaned old page text with the sticky "Quick answers" → Other classes
 * → orange CTA band. H1, pill, lead and chips can be changed in the
 * "Page header" fields.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mcrb_id      = get_the_ID();
	$mcrb_class   = mcrb_category_class( $mcrb_id );
	$mcrb_labels  = mcrb_bike_classes();
	$mcrb_groups  = mcrb_get_bikes_by_class();
	$mcrb_old     = 'all' === mcrb_category_class( get_the_ID() ) ? mcrb_old_group_names() : array(); // Old homepage group names (rule 2).
	$mcrb_ev_page = 'electric' === mcrb_category_class( get_the_ID() ); // The electric group page: not available.
	$mcrb_evs     = ( 'all' === mcrb_category_class( get_the_ID() ) || $mcrb_ev_page ) ? mcrb_electric_page_list() : array();
	$mcrb_bikes   = 'all' === $mcrb_class ? mcrb_get_bikes() : ( $mcrb_groups[ $mcrb_class ] ?? array() );
	$mcrb_texts   = mcrb_category_page_texts( $mcrb_id, $mcrb_class );
	$mcrb_filter  = 'all' === $mcrb_class ? '' : $mcrb_class;
	$mcrb_day     = mcrb_bikes_from_price( 'day', $mcrb_filter );
	$mcrb_deposit = mcrb_bikes_from_price( 'deposit', $mcrb_filter );

	$mcrb_chips = array();
	if ( $mcrb_ev_page ) {
		$mcrb_day     = 0;
		$mcrb_deposit = 0;
	}
	if ( $mcrb_day ) {
		/* translators: %s: price. */
		$mcrb_chips[] = sprintf( __( 'From %s / day', 'mcrb' ), mcrb_price( $mcrb_day ) );
	}
	if ( $mcrb_deposit ) {
		/* translators: %s: deposit. */
		$mcrb_chips[] = sprintf( __( 'Deposit from %s + passport copy', 'mcrb' ), mcrb_price( $mcrb_deposit ) );
	}
	if ( ! $mcrb_ev_page ) {
		$mcrb_chips[] = __( '2 free helmets', 'mcrb' );
		$mcrb_chips[] = __( 'Free delivery within 2 km for repeat customers', 'mcrb' );
	}

	// Old page text (cleaned) and the quick answers.
	$mcrb_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
	$mcrb_faq     = mcrb_blocks( (string) mcrb_field( 'mcrb_category_faq', $mcrb_id ) );
	// Near-duplicate questions once ("… a motorbike?" / "… in Bangkok?").
	$mcrb_first_line = static function ( $block ) {
		return $block[0];
	};
	$mcrb_faq = $mcrb_faq ? mcrb_unique_questions( $mcrb_faq, $mcrb_first_line, count( $mcrb_faq ) ) : mcrb_unique_questions( mcrb_home_faq_items(), $mcrb_first_line, 3 );
	$mcrb_header = mcrb_page_header(
		$mcrb_id,
		array(
			'title' => $mcrb_texts['title'],
			// "60+ bikes · 22 models" (all bikes), "12 models" (one class): the
			// number of models, never read as the size of the fleet.
			/* translators: %s: number of models. */
			'pill'  => $mcrb_ev_page ? __( 'Not available right now', 'mcrb' ) : ( 'all' === $mcrb_class ? mcrb_fleet_line() : sprintf( _n( '%s model', '%s models', count( $mcrb_bikes ), 'mcrb' ), count( $mcrb_bikes ) ) ),
			'chips' => $mcrb_chips,
		)
	);
	// Hero text: the "Hero text" field, else the class default (Manual
	// bikes: with "riding lesson" linked to the driving class page).
	$mcrb_lead_html = '';
	if ( '' === $mcrb_header['lead'] ) {
		$mcrb_header['lead'] = $mcrb_texts['lead'];
		$mcrb_lead_html      = 'city' === $mcrb_class ? mcrb_manual_bikes_lead() : '';
	}
	$mcrb_has = '' !== trim( wp_strip_all_tags( $mcrb_content, true ) );

	// Hero image: the "Hero image" field, else the best bike photo of the
	// class on a white card. Never the featured image or a video still.
	// Automatic scooters: the real shop photo (Aerox 155 at the gate).
	$mcrb_hero_img  = mcrb_image_id( mcrb_field( 'mcrb_page_hero_image', $mcrb_id ) );
	$mcrb_hero_shop = ( ! $mcrb_hero_img && 'scooter' === $mcrb_class ) ? mcrb_theme_img(
		'assets/images/shop/shop-front-aerox-155.jpg',
		1200,
		900,
		array(
			'alt'           => '',
			'sizes'         => '(min-width: 900px) 38vw, 92vw',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
		)
	) : '';
	$mcrb_hero_bike = ( $mcrb_hero_img || '' !== $mcrb_hero_shop ) ? 0 : mcrb_bikes_hero_photo( $mcrb_bikes, $mcrb_class );

	$mcrb_crumbs = array();
	if ( 'all' !== $mcrb_class ) {
		$mcrb_crumbs[] = array( __( 'Our Motorcycles', 'mcrb' ), mcrb_category_page_url( 'all' ) ); // The menu's name (client, 23 Nov 2026).
	}
	$mcrb_crumbs[] = array( $mcrb_texts['crumb'], '' );

	?>
	<main id="main" class="site-main">
		<?php
		get_template_part(
			'template-parts/page-hero',
			null,
			array(
				'crumbs'     => $mcrb_crumbs,
				'pill'       => $mcrb_header['pill'],
				'title'      => $mcrb_header['title'],
				'lead'       => $mcrb_header['lead'],
				'lead_html'  => $mcrb_lead_html,
				'chips'      => $mcrb_header['chips'],
				'image_id'   => $mcrb_hero_img ? $mcrb_hero_img : $mcrb_hero_bike,
				'image_html' => $mcrb_hero_shop,
				'bike'       => (bool) $mcrb_hero_bike,
				'rating'     => true,
			)
		);
		?>

		<section class="container cat-fleet" id="fleet" aria-label="<?php esc_attr_e( 'Bikes and prices', 'mcrb' ); ?>">
			<div class="cat-fleet__bar">
				<?php if ( 'all' === $mcrb_class ) : ?>
					<div class="cat-pills" role="tablist" aria-label="<?php esc_attr_e( 'Bike classes', 'mcrb' ); ?>">
						<?php $mcrb_first = true; ?>
						<?php foreach ( $mcrb_groups as $mcrb_key => $mcrb_list ) : ?>
							<button class="tabs__tab cat-pill" type="button" role="tab" id="tab-<?php echo esc_attr( $mcrb_key ); ?>" data-class="<?php echo esc_attr( $mcrb_key ); ?>" aria-controls="panel-<?php echo esc_attr( $mcrb_key ); ?>" aria-selected="<?php echo $mcrb_first ? 'true' : 'false'; ?>" tabindex="<?php echo $mcrb_first ? '0' : '-1'; ?>">
								<span class="tabs__text"><?php echo esc_html( $mcrb_labels[ $mcrb_key ] . ' · ' . count( $mcrb_list ) ); ?><small class="tabs__sub"><?php echo esc_html( mcrb_bike_class_line( $mcrb_key ) ); ?></small></span>
							</button>
							<?php $mcrb_first = false; ?>
						<?php endforeach; ?>
						<?php if ( $mcrb_evs ) : ?>
							<button class="tabs__tab cat-pill cat-pill--off" type="button" role="tab" id="tab-electric" data-class="electric" aria-controls="panel-electric" aria-selected="false" tabindex="-1">
								<span class="tabs__text"><?php echo esc_html( $mcrb_old['electric'] ?? __( 'Electric scooters', 'mcrb' ) ); ?><small class="tabs__sub"><?php esc_html_e( 'Not available right now', 'mcrb' ); ?></small></span>
							</button>
						<?php endif; ?>
					</div>
				<?php else : ?>
					<nav class="cat-pills" aria-label="<?php esc_attr_e( 'Bike classes', 'mcrb' ); ?>">
						<?php foreach ( $mcrb_labels as $mcrb_key => $mcrb_label ) : ?>
							<?php
							if ( empty( $mcrb_groups[ $mcrb_key ] ) ) {
								continue;
							}
							$mcrb_current = $mcrb_key === $mcrb_class;
							?>
							<a class="cat-pill<?php echo $mcrb_current ? ' is-active' : ''; ?>" href="<?php echo esc_url( $mcrb_current ? '#fleet' : mcrb_category_page_url( $mcrb_key ) ); ?>"<?php echo $mcrb_current ? ' aria-current="page"' : ''; ?>>
								<span class="tabs__text"><?php echo esc_html( $mcrb_label . ' · ' . count( $mcrb_groups[ $mcrb_key ] ) ); ?><small class="tabs__sub"><?php echo esc_html( mcrb_bike_class_line( $mcrb_key ) ); ?></small></span>
							</a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>

				<?php if ( $mcrb_bikes ) : ?>
					<div class="period js-only" role="group" aria-label="<?php esc_attr_e( 'Rental period', 'mcrb' ); ?>">
						<button type="button" class="period__btn" data-period="day" aria-pressed="true"><?php esc_html_e( 'Per day', 'mcrb' ); ?></button>
						<button type="button" class="period__btn" data-period="week" aria-pressed="false"><?php esc_html_e( 'Per week', 'mcrb' ); ?></button>
						<button type="button" class="period__btn" data-period="month" aria-pressed="false"><?php esc_html_e( 'Per month', 'mcrb' ); ?></button>
					</div>
				<?php endif; ?>
			</div>

			<?php $mcrb_intro = 'all' === $mcrb_class ? mcrb_old_fleet_intro() : ''; ?>
			<?php if ( '' !== $mcrb_intro ) : ?>
				<p class="cat-fleet__intro"><?php echo esc_html( $mcrb_intro ); ?></p>
			<?php endif; ?>

			<?php
			$mcrb_panels = 'all' === $mcrb_class ? $mcrb_groups : array( $mcrb_class => $mcrb_bikes );
			$mcrb_first  = true;
			foreach ( $mcrb_panels as $mcrb_key => $mcrb_list ) :
				if ( ! $mcrb_list ) {
					continue;
				}
				?>
				<div class="fleet__panel"<?php echo 'all' === $mcrb_class ? ' role="tabpanel" id="panel-' . esc_attr( $mcrb_key ) . '" aria-labelledby="tab-' . esc_attr( $mcrb_key ) . '" data-panel' . ( $mcrb_first ? '' : ' data-inactive' ) : ''; ?>>
					<?php if ( isset( $mcrb_old[ $mcrb_key ] ) ) : ?>
						<h2 class="fleet__group-title fleet__group-title--old"><?php echo esc_html( $mcrb_old[ $mcrb_key ] ); ?></h2>
					<?php elseif ( 'all' === $mcrb_class ) : ?>
						<h2 class="fleet__group-title no-js-only"><?php echo esc_html( $mcrb_labels[ $mcrb_key ] ); ?></h2>
					<?php endif; ?>
					<ul class="bike-grid" role="list">
						<?php
						foreach ( $mcrb_list as $mcrb_bike ) {
							get_template_part(
								'template-parts/bike-card',
								null,
								array(
									'bike'    => $mcrb_bike,
									'compact' => true,
								)
							);
						}
						?>
					</ul>
					<?php mcrb_fleet_gone_line( $mcrb_key ); // 0.9.14 (client, 27 Nov 2026): retired bikes = one small line, no cards. ?>
				</div>
				<?php $mcrb_first = false; ?>
			<?php endforeach; ?>

			<?php if ( $mcrb_ev_page ) : ?>
				<p class="bike-off">
					<b><?php esc_html_e( 'Not available right now.', 'mcrb' ); ?></b>
					<a href="<?php echo esc_url( mcrb_category_page_url( 'scooter' ) ); ?>"><?php esc_html_e( 'See our automatic scooters', 'mcrb' ); ?> <span aria-hidden="true">→</span></a>
				</p>
				<h2 class="fleet__group-title fleet__group-title--old">
					<?php esc_html_e( 'Electric scooters – not available right now', 'mcrb' ); ?>
				</h2>
				<ul class="ev-grid" role="list">
					<?php foreach ( $mcrb_evs as $mcrb_ev ) : ?>
						<li>
							<a class="ev-card" href="<?php echo esc_url( get_permalink( $mcrb_ev[0] ) ); ?>">
								<b class="ev-card__name" data-no-translation><?php echo esc_html( $mcrb_ev[1] ); ?></b>
								<span class="ev-card__status"><?php esc_html_e( 'Not available right now', 'mcrb' ); ?></span>
								<span class="ev-card__more"><?php esc_html_e( 'Details', 'mcrb' ); ?> <span aria-hidden="true">→</span></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php elseif ( $mcrb_evs ) : ?>
				<div class="fleet__panel" role="tabpanel" id="panel-electric" aria-labelledby="tab-electric" data-panel data-inactive>
					<h2 class="fleet__group-title fleet__group-title--old">
						<?php echo esc_html( $mcrb_old['electric'] ?? __( 'Electric scooters', 'mcrb' ) ); ?>
						<span class="ev-badge"><?php esc_html_e( 'Not available right now', 'mcrb' ); ?></span>
					</h2>
					<?php // 0.9.14 (client, 27 Nov 2026): one line, the project rules wording (they may come back). ?>
					<p class="fleet-gone fleet-gone--ev">
						<span class="fleet-gone__label"><?php esc_html_e( 'Not available right now:', 'mcrb' ); ?></span>
						<?php foreach ( $mcrb_evs as $mcrb_i => $mcrb_ev ) : ?>
							<?php echo $mcrb_i ? ' · ' : ' '; ?><a href="<?php echo esc_url( get_permalink( $mcrb_ev[0] ) ); ?>" data-no-translation><?php echo esc_html( $mcrb_ev[1] ); ?></a>
						<?php endforeach; ?>.
						<a class="fleet-gone__more" href="<?php echo esc_url( mcrb_category_page_url( 'scooter' ) ); ?>"><?php esc_html_e( 'See our automatic scooters', 'mcrb' ); ?> <span aria-hidden="true">→</span></a>
					</p>
				</div>
			<?php endif; ?>


			<?php if ( ! $mcrb_bikes && ! $mcrb_ev_page && current_user_can( 'edit_pages' ) ) : ?>
				<p class="notice"><?php esc_html_e( 'No bikes in this class yet: run Tools > MCRB tools.', 'mcrb' ); ?></p>
			<?php endif; ?>
		</section>

		<?php if ( $mcrb_has || mcrb_hidden_lines( $mcrb_id ) || '' !== $mcrb_texts['note'] ) : ?>
			<section class="band-white band-white--top">
				<div class="container page-body">
					<div class="page-body__main">
						<?php // 0.8.4 (client): no theme label ("About our motorbikes") above the old intro block. ?>
						<?php if ( '' !== $mcrb_texts['note'] ) : ?>
							<p class="cat-note"><?php echo esc_html( $mcrb_texts['note'] ); ?></p>
						<?php endif; ?>
						<?php if ( $mcrb_has ) : ?>
							<div class="prose">
								<?php echo $mcrb_content; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output. ?>
							</div>
						<?php endif; ?>
						<?php mcrb_editor_note( $mcrb_id ); ?>
					</div>
					<?php if ( $mcrb_faq ) : ?>
						<aside class="page-body__aside quick-answers">
							<h2 class="quick-answers__title"><?php esc_html_e( 'Quick answers', 'mcrb' ); ?></h2>
							<?php foreach ( $mcrb_faq as $mcrb_item ) : ?>
								<details class="faq-q quick-answer">
									<summary><span class="faq-q__text"><?php echo esc_html( array_shift( $mcrb_item ) ); ?></span><span class="faq-q__icon" aria-hidden="true"></span></summary>
									<div class="faq-q__answer">
										<?php foreach ( $mcrb_item as $mcrb_para ) : ?>
											<p><?php echo esc_html( $mcrb_para ); ?></p>
										<?php endforeach; ?>
									</div>
								</details>
							<?php endforeach; ?>
						</aside>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$mcrb_others = array_diff_key( $mcrb_groups, array( $mcrb_class => true ) );
		if ( $mcrb_others ) :
			?>
			<section class="container other-classes" aria-labelledby="other-title">
				<h2 class="section-title section-title--sm" id="other-title">
					<?php 'all' === $mcrb_class ? esc_html_e( 'Browse by class', 'mcrb' ) : esc_html_e( 'Other classes', 'mcrb' ); ?>
				</h2>
				<ul class="class-cards class-cards--<?php echo esc_attr( count( $mcrb_others ) ); ?>" role="list">
					<?php foreach ( $mcrb_others as $mcrb_key => $mcrb_list ) : ?>
						<?php
						$mcrb_photo = 0;
						foreach ( $mcrb_list as $mcrb_bike ) {
							if ( $mcrb_bike['photo_id'] ) {
								$mcrb_photo = $mcrb_bike['photo_id'];
								break;
							}
						}
						$mcrb_from = mcrb_bikes_from_price( 'day', $mcrb_key );
						?>
						<li>
							<a class="class-card card" href="<?php echo esc_url( mcrb_category_page_url( $mcrb_key ) ); ?>">
								<span class="class-card__media<?php echo $mcrb_photo ? ' has-photo' : ''; ?>">
									<?php
									if ( $mcrb_photo ) {
										echo wp_get_attachment_image( $mcrb_photo, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 899px) 92vw, 400px' ) );
									}
									?>
								</span>
								<span class="class-card__body">
									<span class="class-card__name"><b><?php echo esc_html( $mcrb_labels[ $mcrb_key ] ); ?></b><small class="class-card__sub"><?php echo esc_html( mcrb_bike_class_line( $mcrb_key ) ); ?></small></span>
									<?php if ( $mcrb_from ) : ?>
										<span class="class-card__from">
											<?php
											/* translators: %s: price. */
											echo esc_html( sprintf( __( 'from %s →', 'mcrb' ), mcrb_price( $mcrb_from ) ) );
											?>
										</span>
									<?php endif; ?>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		get_template_part(
			'template-parts/cta-band',
			null,
			array(
				'title' => __( 'Not sure which one?', 'mcrb' ),
				'text'  => __( 'Tell us your trip on WhatsApp and we will suggest the right bike.', 'mcrb' ),
			)
		);
		?>
	</main>
	<?php
endwhile;

get_footer();
