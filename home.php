<?php
/**
 * Blog page (Settings → Reading → Posts page = /blogs/), design blog-page:
 * title block, the newest post as the big dark featured card (page 1),
 * topic chips (JS filter), card grid (4 columns from 1200px, 12 per page,
 * 0.9.18), numbered pagination, CTA band.
 *
 * Title, eyebrow and text can be changed in the Blogs page's "Page header"
 * fields.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mcrb_blog   = mcrb_blog_page_id();
$mcrb_header = array(
	'title' => __( 'The Bangkok rider’s blog', 'mcrb' ),
	'pill'  => __( 'Ride guides & news', 'mcrb' ),
	/* translators: %s: year. */
	'lead'  => sprintf( __( 'Routes, safety tips and bike advice from a team renting motorbikes in Bangkok since %s.', 'mcrb' ), mcrb_contact( 'mcrb_since' ) ),
);
if ( $mcrb_blog ) {
	$mcrb_header = mcrb_page_header( $mcrb_blog, $mcrb_header );
}
$mcrb_newest = ( is_paged() && empty( $GLOBALS['mcrb_blog_page_fallback'] ) ) ? 0 : mcrb_newest_post_id(); // As in 0.9.15 (featured card on page 1; also on an old page number that shows page 1).
?>
<main id="main" class="site-main">
	<section class="container blog-head" aria-labelledby="blog-title">
		<?php mcrb_breadcrumbs( array( array( $mcrb_blog ? get_the_title( $mcrb_blog ) : __( 'Blog', 'mcrb' ), '' ) ) ); ?>
		<div class="blog-head__row">
			<div>
				<p class="eyebrow"><?php echo esc_html( $mcrb_header['pill'] ); ?></p>
				<h1 class="blog-head__title" id="blog-title"><?php echo esc_html( $mcrb_header['title'] ); ?></h1>
			</div>
			<?php if ( '' !== $mcrb_header['lead'] ) : ?>
				<p class="blog-head__lead"><?php echo esc_html( $mcrb_header['lead'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $mcrb_newest ) : ?>
		<?php
		$mcrb_post = get_post( $mcrb_newest );
		$mcrb_tkey = mcrb_post_topic( $mcrb_post ); // 0.9.18: the theme topic, not the category ("Motobike").
		$mcrb_line = array_filter( array( '' !== $mcrb_tkey ? mcrb_blog_topics()[ $mcrb_tkey ]['label'] : '', get_the_date( 'j M Y', $mcrb_post ), sprintf( /* translators: %d: minutes. */ __( '%d min read', 'mcrb' ), mcrb_read_minutes( $mcrb_post ) ) ) );
		?>
		<section class="container blog-featured-wrap" aria-label="<?php esc_attr_e( 'Latest post', 'mcrb' ); ?>">
			<a class="blog-featured" href="<?php echo esc_url( get_permalink( $mcrb_post ) ); ?>">
				<span class="blog-featured__media">
					<?php mcrb_post_image( $mcrb_post, '(min-width: 1200px) 720px, 92vw', true ); ?>
					<span class="blog-featured__tag"><?php esc_html_e( 'Latest post', 'mcrb' ); ?></span>
				</span>
				<span class="blog-featured__body">
					<span class="eyebrow eyebrow--yellow"><?php echo esc_html( implode( ' · ', $mcrb_line ) ); ?></span>
					<b class="blog-featured__title"><?php echo esc_html( get_the_title( $mcrb_post ) ); ?></b>
					<?php $mcrb_excerpt = mcrb_post_excerpt( $mcrb_post, 30 ); ?>
					<?php if ( '' !== $mcrb_excerpt ) : ?>
						<span class="blog-featured__text"><?php echo esc_html( $mcrb_excerpt ); ?></span>
					<?php endif; ?>
					<span class="btn btn--primary blog-featured__btn"><?php esc_html_e( 'Read the guide →', 'mcrb' ); ?></span>
				</span>
			</a>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/blog-list', null, array( 'current' => 0 ) ); ?>

	<?php
	$mcrb_from = mcrb_bikes_from_price( 'day', 'scooter' );
	get_template_part(
		'template-parts/cta-band',
		null,
		array(
			'title' => __( 'Ride it yourself', 'mcrb' ),
			'text'  => $mcrb_from
				/* translators: %s: day price. */
				? sprintf( __( 'Scooters from %s a day. Pick your bike and book on WhatsApp in two minutes.', 'mcrb' ), mcrb_price( $mcrb_from ) )
				: __( 'Pick your bike and book on WhatsApp in two minutes.', 'mcrb' ),
		)
	);
	?>
</main>
<?php
get_footer();
