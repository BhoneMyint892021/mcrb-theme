<?php
/**
 * Blog post card (design blog-page): 16:10 photo (or striped placeholder
 * with the logo mark), the post's theme topic as a yellow tag (0.9.16), title, ~20-word
 * excerpt, date · reading time, "Read →".
 *
 * @package MCRB
 *
 * @var array $args { @type WP_Post $post Post. }
 */

defined( 'ABSPATH' ) || exit;

$mcrb_post  = $args['post'];
$mcrb_topic = mcrb_post_topic( $mcrb_post ); // 0.9.16: theme topic, not the category ("Motobike", "Uncategorized").
$mcrb_label = '' !== $mcrb_topic ? mcrb_blog_topics()[ $mcrb_topic ]['label'] : '';
?>
<li data-topic="<?php echo esc_attr( $mcrb_topic ); ?>">
	<a class="post-card card" href="<?php echo esc_url( get_permalink( $mcrb_post ) ); ?>">
		<span class="post-card__media">
			<?php mcrb_post_image( $mcrb_post, '(min-width: 1200px) 400px, (min-width: 700px) 45vw, 92vw' ); ?>
			<?php if ( '' !== $mcrb_label ) : ?>
				<span class="post-card__tag"><?php echo esc_html( $mcrb_label ); ?></span>
			<?php endif; ?>
		</span>
		<span class="post-card__body">
			<b class="post-card__title"><?php echo esc_html( get_the_title( $mcrb_post ) ); ?></b>
			<?php $mcrb_excerpt = mcrb_post_excerpt( $mcrb_post ); ?>
			<?php if ( '' !== $mcrb_excerpt ) : ?>
				<span class="post-card__excerpt"><?php echo esc_html( $mcrb_excerpt ); ?></span>
			<?php endif; ?>
			<span class="post-card__meta">
				<span><?php echo esc_html( mcrb_post_meta_line( $mcrb_post ) ); ?></span>
				<span class="post-card__read" aria-hidden="true"><?php esc_html_e( 'Read →', 'mcrb' ); ?></span>
			</span>
		</span>
	</a>
</li>
