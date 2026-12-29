<?php
/**
 * Orange call-to-action band of the inner pages: title, text,
 * "Chat on WhatsApp" and "Call".
 *
 * @package MCRB
 *
 * @var array $args {
 *     @type string     $eyebrow Small line above the title ('' = none).
 *     @type string     $title   Title.
 *     @type string     $text    Text under the title.
 *     @type string[]   $paras   Paragraphs (sanitized HTML) instead of $text.
 *     @type string     $layout  'home': wide text column (homepage).
 *     @type array|null $bike    Bike, for the WhatsApp message.
 *     @type string     $message WhatsApp message ('' = the bike / default one).
 *     @type string     $button  Label of the WhatsApp button.
 * }
 */

defined( 'ABSPATH' ) || exit;

$mcrb_args = wp_parse_args(
	$args,
	array(
		'eyebrow' => '',
		'title'   => __( 'Ready to ride Bangkok?', 'mcrb' ),
		'text'    => '',
		'paras'   => array(),
		'layout'  => '',
		'bike'    => null,
		'message' => '',
		'button'  => __( 'Chat on WhatsApp', 'mcrb' ),
	)
);
?>
<section class="cta-band<?php echo 'home' === $mcrb_args['layout'] ? ' cta-band--home' : ''; ?>" aria-label="<?php echo esc_attr( $mcrb_args['title'] ); ?>">
	<div class="container cta-band__inner">
		<div class="cta-band__text">
			<?php if ( '' !== $mcrb_args['eyebrow'] ) : ?>
				<p class="eyebrow eyebrow--light"><?php echo esc_html( $mcrb_args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="cta-band__title"><?php echo esc_html( $mcrb_args['title'] ); ?></h2>
			<?php if ( $mcrb_args['paras'] ) : ?>
				<?php foreach ( $mcrb_args['paras'] as $mcrb_para ) : ?>
					<p><?php echo wp_kses_post( $mcrb_para ); ?></p>
				<?php endforeach; ?>
			<?php elseif ( '' !== $mcrb_args['text'] ) : ?>
				<p><?php echo esc_html( $mcrb_args['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--wa btn--lg" data-mcrb-location="cta_band" href="<?php echo esc_attr( mcrb_whatsapp_url( '' !== $mcrb_args['message'] ? $mcrb_args['message'] : mcrb_bike_whatsapp_message( $mcrb_args['bike'] ) ) ); ?>" target="_blank" rel="noopener">
				<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo esc_html( $mcrb_args['button'] ); ?>
			</a>
			<a class="btn btn--outline-light btn--lg" data-mcrb-location="cta_band" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
				<?php
				echo mcrb_call_label(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_call_label().
				?>
			</a>
		</div>
	</div>
</section>
