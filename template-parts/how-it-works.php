<?php
/**
 * "How it works: Book, pick up, ride" (text on the left, 4 numbered steps).
 * Used on the homepage and the Services page; the Second-hand page passes
 * its own texts ("How buying works").
 *
 * @package MCRB
 *
 * @var array $args {
 *     Optional. Defaults = the rental steps.
 *
 *     @type string     $id      Section id (anchor).
 *     @type string     $eyebrow Eyebrow.
 *     @type string     $title   Title.
 *     @type string     $text    Text under the title ('' = none).
 *     @type string[][] $steps   [title, text] pairs.
 *     @type string     $after   Template part printed under the steps
 *                               (homepage: 'template-parts/accessories-payment').
 * }
 */

defined( 'ABSPATH' ) || exit;

$mcrb_args = wp_parse_args(
	$args ?? array(),
	array(
		'id'      => 'how',
		'after'   => '',
		'layout'  => '', // 'cards': centred title, steps as cards (homepage).
		'eyebrow' => __( 'How it works', 'mcrb' ),
		'title'   => __( 'Book, pick up, ride', 'mcrb' ),
		/* translators: %s: ways to pay ("cash, bank transfer, Visa, Mastercard, Wise, Revolut or crypto"). */
		'text'    => sprintf( __( 'Pay by %s. Staying a month or more? Call or message us first and we’ll hold a bike for you.', 'mcrb' ), mcrb_payment( 'sentence' ) ),
		'steps'   => array(
			array( __( 'Choose your bike', 'mcrb' ), __( 'Pick a model above, or tell us your trip and we will suggest one.', 'mcrb' ) ),
			/* translators: %s: opening hours. */
			array( __( 'Book on WhatsApp', 'mcrb' ), sprintf( __( 'Send your dates. Our team replies Mon–Sat %s, the night bot evenings and Sundays.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) ),
			array( __( 'Pick up at Sukhumvit 26', 'mcrb' ), __( 'Bring your passport (we only take a copy) and the deposit (from ฿2,000). Two helmets and a phone holder are free; kids’ helmets and raincoats on request.', 'mcrb' ) ),
			array( __( 'Ride and return', 'mcrb' ), __( 'Bring it back on the agreed date. Monthly riders can extend easily.', 'mcrb' ) ),
		),
	)
);
$mcrb_title_id = $mcrb_args['id'] . '-title';
?>
<section class="section how<?php echo 'cards' === $mcrb_args['layout'] ? ' how--cards' : ''; ?>" id="<?php echo esc_attr( $mcrb_args['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $mcrb_title_id ); ?>">
	<div class="container how__grid">
		<div class="how__intro">
			<?php if ( '' !== $mcrb_args['eyebrow'] ) : ?>
				<p class="eyebrow"><?php echo esc_html( $mcrb_args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="section-title section-title--md" id="<?php echo esc_attr( $mcrb_title_id ); ?>"><?php echo esc_html( $mcrb_args['title'] ); ?></h2>
			<?php if ( '' !== $mcrb_args['text'] ) : ?>
				<p class="how__text"><?php echo esc_html( $mcrb_args['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<ol class="how__steps" role="list">
			<?php foreach ( $mcrb_args['steps'] as $mcrb_i => $mcrb_step ) : ?>
				<li class="step">
					<span class="step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $mcrb_i + 1 ) ); ?></span>
					<div>
						<h3 class="step__title"><?php echo esc_html( $mcrb_step[0] ); ?></h3>
						<p class="step__text"><?php echo esc_html( $mcrb_step[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php
		if ( '' !== $mcrb_args['after'] ) {
			get_template_part( $mcrb_args['after'] );
		}
		?>
	</div>
</section>
