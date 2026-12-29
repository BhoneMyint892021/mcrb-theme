<?php
/**
 * Category, tag, date and author archives: the blog card grid (design
 * blog-page) under a title block. category.php uses this file too.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mcrb_blog  = mcrb_blog_page_id();
$mcrb_title = is_category() || is_tag() ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
$mcrb_desc  = wp_strip_all_tags( (string) get_the_archive_description() );
$mcrb_crumb = array();
if ( $mcrb_blog ) {
	$mcrb_crumb[] = array( get_the_title( $mcrb_blog ), get_permalink( $mcrb_blog ) );
}
$mcrb_crumb[] = array( $mcrb_title, '' );
?>
<main id="main" class="site-main">
	<section class="container blog-head" aria-labelledby="blog-title">
		<?php mcrb_breadcrumbs( $mcrb_crumb ); ?>
		<div class="blog-head__row">
			<div>
				<p class="eyebrow"><?php echo is_category() ? esc_html__( 'Category', 'mcrb' ) : esc_html__( 'Ride guides & news', 'mcrb' ); ?></p>
				<h1 class="blog-head__title blog-head__title--sm" id="blog-title"><?php echo esc_html( $mcrb_title ); ?></h1>
			</div>
			<?php if ( '' !== trim( $mcrb_desc ) ) : ?>
				<p class="blog-head__lead"><?php echo esc_html( $mcrb_desc ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/blog-list', null, array( 'current' => is_category() ? get_queried_object_id() : 0 ) ); ?>
</main>
<?php
get_footer();
