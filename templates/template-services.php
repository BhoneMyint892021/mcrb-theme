<?php
/**
 * Template Name: Services
 * Template Post Type: page
 *
 * Services page (/motorbike-rental-services/, URL kept): dark hero (H1
 * "Our services", lead = "Hero text" field, else the default line) →
 * service cards (the same services as the homepage: icon, title, text,
 * "from ฿…" for rentals and touring bikes from the bike data, "Learn more →",
 * the same strings as the homepage, "Our other services" and the footer)
 * → How it works → the cleaned old page text under "More about our
 * services" (its first heading dropped when the text starts with one; a
 * heading that names a service gets a "See … →" link) →
 * orange CTA band. H1 / lead / eyebrow: "Page header" fields.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();

$mcrb_id     = get_the_ID();
$mcrb_header = mcrb_page_header( $mcrb_id, mcrb_template_header_defaults( MCRB_SERVICES_TEMPLATE ) );
$mcrb_here     = (string) get_permalink();
$mcrb_services = mcrb_home_services_list();

// Old page text, cleaned (inc/content-cleaner.php), with "See … →" links.
$mcrb_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
$mcrb_content = mcrb_html_drop_first_heading( $mcrb_content ); // Under "More about our services": no second big heading.
$mcrb_content = mcrb_service_heading_links( $mcrb_content, $mcrb_services, $mcrb_here );
$mcrb_from    = mcrb_bikes_from_price( 'day', 'scooter' );
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'crumbs' => array( array( mcrb_menu_label( get_the_ID(), $mcrb_header['title'] ), '' ) ), // The menu's label (client, 23 Nov 2026).
			'pill'   => $mcrb_header['pill'],
			'title'  => $mcrb_header['title'],
			'lead'   => $mcrb_header['lead'],
			'chips'  => $mcrb_header['chips'],
		)
	);
	?>

	<?php if ( $mcrb_services ) : ?>
		<section class="container services-page" aria-label="<?php esc_attr_e( 'Our services', 'mcrb' ); ?>">
			<ul class="service-list" role="list">
				<?php foreach ( $mcrb_services as $mcrb_i => $mcrb_service ) : ?>
					<?php
					$mcrb_link = untrailingslashit( strtok( $mcrb_service['link'], '?#' ) ) === untrailingslashit( $mcrb_here ) ? '' : $mcrb_service['link'];
					$mcrb_from_text = mcrb_service_from( $mcrb_service['kind'] );
					?>
					<li class="service-box">
						<span class="service-box__icon" aria-hidden="true"><?php echo mcrb_icon( mcrb_service_icon( $mcrb_service['kind'], $mcrb_i ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<div class="service-box__body">
							<h2 class="service-box__title"><?php echo esc_html( $mcrb_service['title'] ); ?></h2>
							<?php if ( '' !== $mcrb_service['text'] ) : ?>
								<p class="service-box__text"><?php echo esc_html( $mcrb_service['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $mcrb_from_text ) : ?>
								<p class="service-box__from"><?php echo esc_html( $mcrb_from_text ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( '' !== $mcrb_link ) : ?>
							<a class="btn btn--line btn--sm service-box__btn" href="<?php echo esc_url( $mcrb_link ); ?>">
								<?php esc_html_e( 'Learn more →', 'mcrb' ); ?>
								<span class="screen-reader-text"><?php echo esc_html( $mcrb_service['title'] ); ?></span>
							</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<div class="band-white band-white--top">
		<?php get_template_part( 'template-parts/how-it-works' ); ?>
	</div>

	<?php if ( '' !== trim( wp_strip_all_tags( $mcrb_content ) ) ) : ?>
		<section class="container page-body page-body--single services-more" aria-labelledby="services-more-title">
			<article <?php post_class( 'page-body__main' ); ?>>
				<p class="eyebrow"><?php esc_html_e( 'About our services', 'mcrb' ); ?></p>
				<h2 class="section-title section-title--sm" id="services-more-title"><?php esc_html_e( 'More about our services', 'mcrb' ); ?></h2>
				<div class="prose">
					<?php echo $mcrb_content; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output. ?>
				</div>
				<?php mcrb_editor_note( $mcrb_id ); ?>
			</article>
		</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/cta-band',
		null,
		array(
			'title' => __( 'Ready to ride Bangkok?', 'mcrb' ),
			'text'  => $mcrb_from
				/* translators: %s: day price. */
				? sprintf( __( 'Scooters from %s a day. Tell us what you need on WhatsApp: bike, lesson, test prep or a bike to buy.', 'mcrb' ), mcrb_price( $mcrb_from ) )
				: __( 'Tell us what you need on WhatsApp: bike, lesson, test prep or a bike to buy.', 'mcrb' ),
		)
	);
	?>
</main>
<?php
get_footer();
