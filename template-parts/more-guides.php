<?php
/**
 * "More guides" at the bottom of a blog post: 3 post cards, same category
 * first, then the newest posts (never the current one).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_guides = mcrb_more_guides( get_the_ID() );
if ( ! $mcrb_guides ) {
	return;
}
$mcrb_blog = mcrb_blog_page_id();
?>
<section class="container more-guides" aria-labelledby="more-guides-title">
	<div class="more-guides__head">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Keep reading', 'mcrb' ); ?></p>
			<h2 class="section-title section-title--sm" id="more-guides-title"><?php esc_html_e( 'More guides', 'mcrb' ); ?></h2>
		</div>
		<?php if ( $mcrb_blog ) : ?>
			<a class="more-guides__all" href="<?php echo esc_url( get_permalink( $mcrb_blog ) ); ?>"><?php esc_html_e( 'All posts →', 'mcrb' ); ?></a>
		<?php endif; ?>
	</div>
	<ul class="post-grid" role="list">
		<?php
		foreach ( $mcrb_guides as $mcrb_guide ) {
			get_template_part( 'template-parts/post-card', null, array( 'post' => $mcrb_guide ) );
		}
		?>
	</ul>
</section>
