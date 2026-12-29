<?php
/**
 * Standard page (approved design standard-page.html), used by page.php
 * (services, about, FAQ, SEO landing pages) and single.php (blog posts).
 *
 * Dark hero (breadcrumb, eyebrow pill, H1, lead, chips, featured image on
 * the right when set; Why choose us: the shop banner behind it, then
 * "Visit our shop") → the cleaned page text in the styled prose (first
 * paragraph as lead, "Tip:" / "Note:" boxes, h2 / h3, lists, images) with
 * the sticky side cards (Ask us on WhatsApp, Popular bikes) → on About us,
 * its child pages ("More about us") → Our other services → orange CTA band.
 *
 * Eyebrow, lead, chips and H1 can be set in the "Page header" fields.
 * Defaults: eyebrow = parent page (pages) or first category (posts), lead =
 * "Hero text" field, else the first real sentence of the text (never old
 * lines), else none; chips = date (posts).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_id   = get_the_ID();
$mcrb_post = 'post' === get_post_type();

// Breadcrumb and defaults.
$mcrb_crumbs = array();
$mcrb_pill   = '';
$mcrb_chips  = array();
if ( $mcrb_post ) {
	$mcrb_blog = mcrb_blog_page_id();
	if ( $mcrb_blog ) {
		$mcrb_crumbs[] = array( mcrb_menu_label( $mcrb_blog, get_the_title( $mcrb_blog ) ), get_permalink( $mcrb_blog ) );
	}
	$mcrb_cats = get_the_category();
	$mcrb_pill = $mcrb_cats ? $mcrb_cats[0]->name : '';
	$mcrb_chips[] = get_the_date();
} else {
	foreach ( array_reverse( get_post_ancestors( $mcrb_id ) ) as $mcrb_parent ) {
		$mcrb_crumbs[] = array( mcrb_menu_label( $mcrb_parent, get_the_title( $mcrb_parent ) ), get_permalink( $mcrb_parent ) );
	}
	$mcrb_parents = get_post_ancestors( $mcrb_id );
	$mcrb_pill    = $mcrb_parents ? get_the_title( $mcrb_parents[0] ) : '';
}
// Breadcrumb = the menu's labels where the page is in the menu (client, 23 Nov 2026).
$mcrb_crumbs[] = array( $mcrb_post ? get_the_title() : mcrb_menu_label( $mcrb_id, get_the_title() ), '' );

$mcrb_header = mcrb_page_header(
	$mcrb_id,
	array(
		'pill'  => $mcrb_pill,
		'chips' => $mcrb_chips,
	)
);

// Cleaned text (inc/content-cleaner.php), then the hero lead: "Hero text"
// field, else the first real sentence (taken out of the text), else none.
$mcrb_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
$mcrb_typed_lead = '' !== $mcrb_header['lead']; // The "Hero text" field is filled.
list( $mcrb_header['lead'], $mcrb_content ) = mcrb_hero_lead( $mcrb_id, $mcrb_header['lead'], $mcrb_content );
// About us (inc/about.php): its own hero lead while "Hero text" is empty
// (the old first sentence still leaves the text), "Our team" for the old
// team heading, and the "Who we are" card after the first paragraph.
// Driving class page: its own hero lead while "Hero text" is empty (the old
// first sentence still leaves the text, inc/lessons.php).
if ( ! $mcrb_post && ! $mcrb_typed_lead && function_exists( 'mcrb_lesson_lead' ) && MCRB_LESSON_SLUG === get_post_field( 'post_name', $mcrb_id ) ) {
	$mcrb_header['lead'] = mcrb_lesson_lead();
}
if ( ! $mcrb_post && mcrb_is_about_page( $mcrb_id ) ) {
	if ( ! $mcrb_typed_lead ) {
		$mcrb_header['lead'] = mcrb_about_lead();
	}
	$mcrb_content = mcrb_about_insert_who_card( mcrb_about_fix_text( $mcrb_content ) );
}

// Side card "Popular bikes": the first bike of 3 classes.
$mcrb_popular = array();
foreach ( array( 'scooter', 'big-scooter', 'touring', 'city' ) as $mcrb_class ) {
	$mcrb_list = mcrb_get_bikes_by_class()[ $mcrb_class ] ?? array();
	if ( $mcrb_list && count( $mcrb_popular ) < 3 ) {
		$mcrb_popular[] = $mcrb_list[0];
	}
}

// "Our other services": 4 services, without the current page.
$mcrb_here     = untrailingslashit( get_permalink() );
$mcrb_services = array_slice(
	array_values(
		array_filter(
			mcrb_home_services_list(),
			static function ( $service ) use ( $mcrb_here ) {
				return '' === $service['link'] || untrailingslashit( $service['link'] ) !== $mcrb_here;
			}
		)
	),
	0,
	4
);
$mcrb_from = mcrb_bikes_from_price( 'day', 'scooter' );

// Why choose us: the shop banner behind the hero, then "Visit our shop".
$mcrb_why = ! $mcrb_post && MCRB_WHY_SLUG === get_post_field( 'post_name', $mcrb_id );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'     => $mcrb_crumbs,
		'pill'       => $mcrb_header['pill'],
		'title'      => $mcrb_header['title'],
		'lead'       => $mcrb_header['lead'],
		'chips'      => $mcrb_header['chips'],
		'image_id'   => $mcrb_why ? 0 : (int) get_post_thumbnail_id(),
		'background' => $mcrb_why ? mcrb_shop_img( 'mcrb_shop_banner', array( 'hero' => true, 'decorative' => true ) ) : '',
	)
);
if ( $mcrb_why ) {
	get_template_part( 'template-parts/visit-our-shop', null, array( 'class' => 'shop-visit--after-hero' ) );
}
// Driving class page: the riding lesson prices near the top (inc/lessons.php).
if ( ! $mcrb_post && function_exists( 'mcrb_lesson_prices_block' ) && MCRB_LESSON_SLUG === get_post_field( 'post_name', $mcrb_id ) ) {
	mcrb_lesson_prices_block();
	// 0.9.46: the riding school's own Google profile (inc/lessons.php), only here.
	if ( function_exists( 'mcrb_lessons_profile_block' ) ) {
		mcrb_lessons_profile_block();
	}
}
?>
<section class="container page-body page-body--standard">
	<article <?php post_class( 'page-body__main' ); ?>>
		<div class="prose">
			<?php
			echo $mcrb_content; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output.
			wp_link_pages();
			?>
		</div>
		<?php mcrb_editor_note( $mcrb_id ); ?>
	</article>

	<aside class="page-body__aside">
		<div class="side-card side-card--dark">
			<p class="eyebrow eyebrow--yellow"><?php esc_html_e( 'Questions?', 'mcrb' ); ?></p>
			<b class="side-card__title side-card__title--sm"><?php esc_html_e( 'Ask us on WhatsApp', 'mcrb' ); ?></b>
			<p class="side-card__text">
				<?php
				/* translators: %s: opening hours. */
				echo esc_html( sprintf( __( 'We answer Mon–Sat %s.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) );
				?>
			</p>
			<a class="btn btn--primary btn--block" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener">
				<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php esc_html_e( 'Chat on WhatsApp', 'mcrb' ); ?>
			</a>
			<a class="btn btn--outline-light btn--block" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
				<?php
				echo mcrb_call_label(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_call_label().
				?>
			</a>
		</div>

		<?php if ( $mcrb_popular ) : ?>
			<div class="side-card card">
				<b class="side-card__label"><?php esc_html_e( 'Popular bikes', 'mcrb' ); ?></b>
				<ul class="mini-bikes" role="list">
					<?php foreach ( $mcrb_popular as $mcrb_bike ) : ?>
						<li>
							<a class="mini-bike" href="<?php echo esc_url( $mcrb_bike['url'] ); ?>">
								<span class="mini-bike__photo<?php echo $mcrb_bike['photo_id'] ? ' has-photo' : ''; ?>">
									<?php
									if ( $mcrb_bike['photo_id'] ) {
										// "medium" (never the square-cropped "thumbnail"): the whole bike, contained in the 4:3 box.
										echo wp_get_attachment_image( $mcrb_bike['photo_id'], 'medium', false, array( 'alt' => $mcrb_bike['name'], 'data-no-translation' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '84px' ) );
									}
									?>
								</span>
								<span class="mini-bike__text">
									<b data-no-translation><?php echo esc_html( $mcrb_bike['name'] ); ?></b>
									<?php if ( $mcrb_bike['price_day'] ) : ?>
										<span><?php echo mcrb_nt( esc_html( mcrb_price( $mcrb_bike['price_day'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?> <?php esc_html_e( '/ day', 'mcrb' ); ?></span>
									<?php endif; ?>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<a class="side-card__more" href="<?php echo esc_url( mcrb_category_page_url( 'all' ) ); ?>"><?php esc_html_e( 'See all bikes →', 'mcrb' ); ?></a>
			</div>
		<?php endif; ?>
	</aside>
</section>

<?php
// About us: its child pages ("More about us", inc/about.php).
if ( ! $mcrb_post ) {
	mcrb_more_about_us( $mcrb_id );
}
?>

<?php if ( $mcrb_services ) : ?>
	<section class="band-white band-white--top">
		<div class="container other-services">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'More than rentals', 'mcrb' ); ?></p>
				<h2 class="section-title section-title--sm"><?php esc_html_e( 'Our other services', 'mcrb' ); ?></h2>
			</div>
			<ul class="other-services__grid" role="list">
				<?php foreach ( $mcrb_services as $mcrb_service ) : ?>
					<?php $mcrb_tag = '' !== $mcrb_service['link'] ? 'a' : 'div'; ?>
					<li>
						<<?php echo $mcrb_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- a or div. ?> class="mini-service"<?php echo 'a' === $mcrb_tag ? ' href="' . esc_url( $mcrb_service['link'] ) . '"' : ''; ?>>
							<b><?php echo esc_html( $mcrb_service['title'] ); ?></b>
							<?php if ( '' !== $mcrb_service['text'] ) : ?>
								<span class="mini-service__text"><?php echo esc_html( $mcrb_service['text'] ); ?></span>
							<?php endif; ?>
							<?php if ( 'a' === $mcrb_tag ) : ?>
								<span class="mini-service__more" aria-hidden="true"><?php esc_html_e( 'Learn more →', 'mcrb' ); ?></span>
							<?php endif; ?>
						</<?php echo $mcrb_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php
if ( $mcrb_post ) {
	get_template_part( 'template-parts/more-guides' );
}
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'title' => __( 'Ready to ride Bangkok?', 'mcrb' ),
		'text'  => $mcrb_from
			/* translators: %s: day price. */
			? sprintf( __( 'Scooters from %s a day. Pick your bike and book on WhatsApp in two minutes.', 'mcrb' ), mcrb_price( $mcrb_from ) )
			: __( 'Pick your bike and book on WhatsApp in two minutes.', 'mcrb' ),
	)
);
