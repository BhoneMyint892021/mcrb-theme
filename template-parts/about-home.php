<?php
/**
 * Homepage About (0.4.0, replaces why-us.php): dark band, eyebrow "Who are
 * we", H2 "Why choose us?", the two old story paragraphs on the left, the
 * shop entrance photo with the PCX row photo over its corner on the right,
 * and the four old cards (Modern Fleet, Quality Standard, Safety Is Our #1
 * Priority, Insurance) below. Every word is the old homepage text
 * (inc/old-text.php); the design texts are only a fallback for the cards.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_icons = array(
	'why_1' => '<circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M9 17h6l-3-7h4M6 17l3-7"/>',
	'why_2' => '<path d="M5 12l4 4L19 6"/>',
	'why_3' => '<path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z"/>',
	'why_4' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
);
$mcrb_fallback = array(
	'why_1' => array( __( 'Modern Fleet', 'mcrb' ), __( 'We provide you with the latest models, constantly renewed.', 'mcrb' ) ),
	'why_2' => array( __( 'Quality Standard', 'mcrb' ), __( 'Every bike is checked before it goes out and when it comes back.', 'mcrb' ) ),
	'why_3' => array( __( 'Safety Is Our #1 Priority', 'mcrb' ), __( 'Two helmets with every bike, and riding lessons to ride with confidence.', 'mcrb' ) ),
	/* translators: %s: "Por Ror Bor" (never translated). */
	'why_4' => array( __( 'Insurance', 'mcrb' ), sprintf( __( 'Every bike has the compulsory motor insurance (%s).', 'mcrb' ), mcrb_por_ror_bor() ) ),
);
$mcrb_story = array_filter( array( mcrb_old_text_move( 'story_1' ), mcrb_old_text_move( 'story_2' ) ) );
$mcrb_big   = mcrb_home_photo( 'shop_entrance', 'large', array( 'class' => 'about-home__big', 'sizes' => '(max-width: 899px) 92vw, 560px' ) );
$mcrb_small = mcrb_home_photo( 'pcx_row', 'medium_large', array( 'class' => 'about-home__small', 'sizes' => '(max-width: 899px) 42vw, 260px' ) );
?>
<section class="section section--ink about-home why-us" id="why-us" aria-labelledby="why-us-title">
	<div class="container">
		<div class="about-home__grid<?php echo '' === $mcrb_big ? ' about-home__grid--text' : ''; ?>">
			<div class="about-home__text">
				<p class="eyebrow"><?php echo esc_html( mcrb_old_text_moved( 'why_eyebrow', 'title', __( 'Who are we', 'mcrb' ) ) ); ?></p>
				<h2 class="section-title" id="why-us-title"><?php echo esc_html( mcrb_old_text_moved( 'why_title', 'title', __( 'Why choose us?', 'mcrb' ) ) ); ?></h2>
				<?php foreach ( $mcrb_story as $mcrb_para ) : ?>
					<p class="about-home__story"><?php echo wp_kses_post( $mcrb_para['title_html'] ); ?></p>
				<?php endforeach; ?>
			</div>
			<?php if ( '' !== $mcrb_big ) : ?>
				<div class="about-home__media">
					<?php
					echo $mcrb_big; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image().
					echo $mcrb_small; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image().
					?>
				</div>
			<?php endif; ?>
		</div>
		<ul class="why-us__grid" role="list">
			<?php foreach ( $mcrb_icons as $mcrb_key => $mcrb_icon ) : ?>
				<li class="why-card">
					<svg class="why-card__icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo $mcrb_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed SVG. ?></svg>
					<h3 class="why-card__title"><?php echo esc_html( mcrb_old_text_moved( $mcrb_key, 'title', $mcrb_fallback[ $mcrb_key ][0] ) ); ?></h3>
					<p class="why-card__text"><?php echo esc_html( mcrb_old_text_moved( $mcrb_key, 'text', $mcrb_fallback[ $mcrb_key ][1] ) ); ?></p>
					<?php $mcrb_old = mcrb_old_text_move( $mcrb_key ); ?>
					<?php if ( $mcrb_old && $mcrb_old['more'] ) : ?>
						<?php if ( '' !== $mcrb_old['more_href'] ) : ?>
							<a class="why-card__more link-arrow link-arrow--light" href="<?php echo esc_url( $mcrb_old['more_href'] ); ?>"><?php esc_html_e( 'Learn More', 'mcrb' ); ?></a>
						<?php else : ?>
							<span class="why-card__more"><?php esc_html_e( 'Learn More', 'mcrb' ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
