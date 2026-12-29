<?php
/**
 * Template Name: Second-hand
 * Template Post Type: page
 *
 * Second-hand motorbikes page (/second-hand-motorbikes/, URL kept): dark
 * hero (the "Hero image" field, else the best trimmed touring / big scooter
 * photo on a white card) → "Bikes for sale" ("Bikes for sale change often…"
 * + WhatsApp and email buttons; no bike list) with the dark "Questions?"
 * card on the right → "How buying works" (4 steps) → two paragraphs
 * ("Every bike we sell comes from our own rental fleet…"); the old page
 * text only when "Show old page text" is on, without its lines about
 * ownership transfer, the Land Transport Office or documents
 * (mcrb_second_hand_clean()) → orange CTA "Ask about bikes for sale".
 * H1 / lead / eyebrow: "Page header" fields.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();

$mcrb_id     = get_the_ID();
$mcrb_header = mcrb_page_header( $mcrb_id, mcrb_template_header_defaults( MCRB_SECOND_HAND_TEMPLATE ) );
// Old page text: hidden unless "Show old page text" is on (it made claims
// that are not true); the two paragraphs below are shown instead.
$mcrb_content = '';
if ( mcrb_field( 'mcrb_sale_show_old_text', $mcrb_id ) ) {
	$mcrb_content = mcrb_second_hand_clean( str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) ) );
	$mcrb_content = '' !== trim( wp_strip_all_tags( $mcrb_content ) ) ? $mcrb_content : '';
}
$mcrb_message = mcrb_whatsapp_greeting() . "\nI’m interested in buying a second-hand motorbike."; // WhatsApp message: the greeting, then English.

// Hero image: the "Hero image" field, else the best (trimmed) photo of the
// touring and big scooter bikes on a white card, like the category hero.
$mcrb_hero_img  = mcrb_image_id( mcrb_field( 'mcrb_page_hero_image', $mcrb_id ) );
$mcrb_by_class  = mcrb_get_bikes_by_class();
$mcrb_hero_bike = $mcrb_hero_img ? 0 : mcrb_bikes_hero_photo( array_merge( $mcrb_by_class['touring'] ?? array(), $mcrb_by_class['big-scooter'] ?? array() ) );
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'crumbs'   => mcrb_page_crumbs( get_the_ID(), $mcrb_header['title'] ), // About › Secondhand motorcycles, like the menu (client, 23 Nov 2026).
			'pill'     => $mcrb_header['pill'],
			'title'    => $mcrb_header['title'],
			'lead'     => $mcrb_header['lead'],
			'chips'    => $mcrb_header['chips'],
			'image_id' => $mcrb_hero_img ? $mcrb_hero_img : $mcrb_hero_bike,
			'bike'     => (bool) $mcrb_hero_bike,
		)
	);
	?>

	<section class="container sale" aria-labelledby="sale-title">
		<div class="sale__main">
			<p class="eyebrow"><?php esc_html_e( 'Available now', 'mcrb' ); ?></p>
			<h2 class="section-title section-title--sm" id="sale-title"><?php esc_html_e( 'Bikes for sale', 'mcrb' ); ?></h2>
			<div class="sale-empty">
				<p><?php esc_html_e( 'Bikes for sale change often. Ask us on WhatsApp or by email what’s available now.', 'mcrb' ); ?></p>
				<div class="sale-empty__actions">
					<a class="btn btn--primary" href="<?php echo esc_attr( mcrb_whatsapp_url( $mcrb_message ) ); ?>" target="_blank" rel="noopener">
						<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'Ask on WhatsApp', 'mcrb' ); ?>
					</a>
					<a class="btn btn--line" href="<?php echo esc_url( 'mailto:' . mcrb_email() . '?subject=' . rawurlencode( 'Second-hand motorbike' ) ); ?>">
						<?php echo mcrb_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'Ask by email', 'mcrb' ); ?>
					</a>
				</div>
			</div>
		</div>

		<aside class="sale__aside">
			<div class="side-card side-card--dark">
				<p class="eyebrow eyebrow--yellow"><?php esc_html_e( 'Questions?', 'mcrb' ); ?></p>
				<b class="side-card__title side-card__title--sm"><?php esc_html_e( 'Ask before you buy', 'mcrb' ); ?></b>
				<p class="side-card__text"><?php esc_html_e( 'Price, a test ride or renting the bike first: ask us on WhatsApp or call.', 'mcrb' ); ?></p>
				<a class="btn btn--primary btn--block" href="<?php echo esc_attr( mcrb_whatsapp_url( $mcrb_message ) ); ?>" target="_blank" rel="noopener">
					<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php esc_html_e( 'Chat on WhatsApp', 'mcrb' ); ?>
				</a>
				<a class="btn btn--outline-light btn--block" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
					<?php
					echo mcrb_call_label(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_call_label().
					?>
				</a>
			</div>
		</aside>
	</section>

	<div class="band-white band-white--top">
		<?php
		get_template_part(
			'template-parts/how-it-works',
			null,
			array(
				'id'      => 'buying',
				'eyebrow' => __( 'Buying a bike', 'mcrb' ),
				'title'   => __( 'How buying works', 'mcrb' ),
				'text'    => __( 'You buy a bike we know well: every bike for sale comes from our own rental fleet.', 'mcrb' ),
				'steps'   => array(
					array( __( 'Ask us what’s available', 'mcrb' ), __( 'Message us on WhatsApp or by email: tell us the kind of bike and your budget.', 'mcrb' ) ),
					/* translators: %s: opening hours. */
					array( __( 'See the bike at the shop', 'mcrb' ), sprintf( __( 'Come to Sukhumvit 26 and look at the bike, open Mon–Sat %s.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) ),
					array( __( 'Test it', 'mcrb' ), __( 'Take it for a test ride, or rent it for a few days to be sure it suits you.', 'mcrb' ) ),
					array( __( 'Pay and take it home', 'mcrb' ), __( 'Agree on the price, pay, and ride it home.', 'mcrb' ) ),
				),
			)
		);
		?>
	</div>

	<section class="container page-body page-body--single">
		<article <?php post_class( 'page-body__main' ); ?>>
			<div class="prose">
				<?php if ( '' !== $mcrb_content ) : ?>
					<?php echo $mcrb_content; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content output. ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Every bike we sell comes from our own rental fleet, so we know its history and how it has been looked after.', 'mcrb' ); ?></p>
					<p><?php esc_html_e( 'Bikes for sale change often. Message us on WhatsApp or email us to ask what is available, the price, and when you can see it at our shop on Sukhumvit 26.', 'mcrb' ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $mcrb_content ) : ?>
				<?php mcrb_editor_note( $mcrb_id ); ?>
			<?php elseif ( current_user_can( 'edit_post', $mcrb_id ) ) : ?>
				<p class="editor-note"><?php esc_html_e( 'Old page text hidden ("Show old page text" is off in the "Second-hand page" box).', 'mcrb' ); ?> <span><?php esc_html_e( '(only editors see this)', 'mcrb' ); ?></span></p>
			<?php endif; ?>
		</article>
	</section>

	<?php
	get_template_part(
		'template-parts/cta-band',
		null,
		array(
			'title'   => __( 'Ask about bikes for sale', 'mcrb' ),
			'text'    => __( 'Tell us your budget and the kind of bike you want. We reply on WhatsApp.', 'mcrb' ),
			'message' => $mcrb_message,
			'button'  => __( 'Ask about bikes for sale', 'mcrb' ),
		)
	);
	?>
</main>
<?php
get_footer();
