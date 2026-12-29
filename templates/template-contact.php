<?php
/**
 * Template Name: Contact page
 * Template Post Type: page
 *
 * Contact page (approved design contact.html): dark hero with a shop photo
 * in the slanted right panel (0.6.9; the logo before), "Send us a request" form, WhatsApp / phone / email /
 * hours tiles, shop card with map and directions, ways to pay.
 *
 * Below it (design contact-lower, template-parts/contact-lower.php): three
 * things to know, "About our shop" with the page's old text cleaned
 * (inc/content-cleaner.php: the old form and map go, every word stays), common
 * questions from the FAQ page, CTA band. The H1 and intro can be changed with the "Contact page"
 * fields. The real contact page is /rent-a-motorcycle-now/ (MCRB_CONTACT_SLUG,
 * URL kept; Tools > MCRB tools > Contact page template, Preview → Apply →
 * Undo). Every old word of the page stays (keep_words, rule 2).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();

$mcrb_id    = get_the_ID();
list( $mcrb_title, $mcrb_intro ) = mcrb_contact_header( $mcrb_id );
$mcrb_logo  = mcrb_logo_url( 'color' );
// 0.6.9 (client, 24 Nov 2026): a real shop photo in the right panel, the same
// in EN and TH: the homepage's shop entrance photo (Media), cover-cropped;
// else the theme's shop front photo. The logo only if neither exists.
$mcrb_photo = function_exists( 'mcrb_home_photo' ) ? mcrb_home_photo( 'shop_entrance', 'large', array( 'class' => 'contact-hero__photo', 'alt' => '', 'loading' => 'eager', 'sizes' => '(max-width: 899px) 1px, 34vw' ) ) : '';
if ( '' === $mcrb_photo && function_exists( 'mcrb_shop_img' ) ) {
	$mcrb_photo = mcrb_shop_img( 'mcrb_shop_gallery_1', array( 'class' => 'contact-hero__photo', 'decorative' => true, 'hero' => true, 'sizes' => '(max-width: 899px) 1px, 34vw' ) );
}
?>
<main id="main" class="site-main">
	<section class="contact-hero" aria-labelledby="contact-title">
		<div class="contact-hero__panel<?php echo '' !== $mcrb_photo ? ' contact-hero__panel--photo' : ''; ?>" aria-hidden="true">
			<?php if ( '' !== $mcrb_photo ) : ?>
				<?php echo $mcrb_photo; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image() / mcrb_shop_img(). ?>
			<?php elseif ( $mcrb_logo ) : ?>
				<img class="contact-hero__logo" src="<?php echo esc_url( $mcrb_logo ); ?>" width="236" height="67" alt="">
			<?php endif; ?>
		</div>
		<div class="container contact-hero__inner">
			<p class="eyebrow eyebrow--yellow"><?php esc_html_e( 'Contact us', 'mcrb' ); ?></p>
			<h1 class="contact-hero__title" id="contact-title"><?php echo esc_html( $mcrb_title ); ?></h1>
			<p class="contact-hero__lead"><?php echo esc_html( $mcrb_intro ); ?></p>
			<div class="contact-hero__actions">
				<a class="btn btn--primary btn--lg" data-mcrb-location="contact_page" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener">
					<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php esc_html_e( 'Chat on WhatsApp', 'mcrb' ); ?>
				</a>
				<a class="btn btn--outline-light btn--lg" data-mcrb-location="contact_page" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
					<?php
					echo mcrb_call_label(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_call_label().
					?>
				</a>
			</div>
		</div>
	</section>

	<?php
	// Map card: in the side column on phones and tablets (order unchanged),
	// under the form from 1024px wide, where the side column was about
	// 700px taller than the form (printed twice, one hidden per breakpoint;
	// the hidden map iframe is lazy, so it is never loaded).
	ob_start();
	?>
			<div class="shop-card">
				<div class="shop-card__map">
					<iframe src="<?php echo esc_url( mcrb_map_embed_url() ); ?>" title="<?php esc_attr_e( 'Map: our shop in Bangkok', 'mcrb' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				</div>
				<div class="shop-card__body">
					<h2 class="shop-card__title">
						<?php
						/* translators: %s: shop name on Google. */
						echo esc_html( '' !== mcrb_shop_name() ? sprintf( __( 'Our shop: %s', 'mcrb' ), mcrb_shop_name() ) : __( 'Our shop', 'mcrb' ) );
						?>
					</h2>
					<p class="shop-card__address"><?php echo esc_html( mcrb_contact( 'mcrb_address' ) ); ?></p>
					<?php $mcrb_steps = mcrb_directions(); ?>
					<?php if ( $mcrb_steps ) : ?>
						<ol class="shop-card__steps" role="list">
							<?php foreach ( $mcrb_steps as $mcrb_i => $mcrb_step ) : ?>
								<li><b class="shop-card__num" aria-hidden="true"><?php echo esc_html( $mcrb_i + 1 ); ?></b><span><?php echo $mcrb_step; // phpcs:ignore WordPress.Security.EscapeOutput -- kses in mcrb_directions(). ?></span></li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
					<a class="shop-card__link" href="<?php echo esc_url( mcrb_map_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open in Google Maps →', 'mcrb' ); ?></a>
				</div>
			</div>
	<?php
	$mcrb_shop_card = ob_get_clean();
	?>
	<section class="container contact-main">
		<div class="contact-main__form" data-sticky-fit>
			<?php mcrb_contact_form(); ?>
			<?php echo str_replace( 'class="shop-card"', 'class="shop-card shop-card--under-form"', $mcrb_shop_card ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. From 1024px: here. ?>
		</div>

		<div class="contact-main__side">
			<ul class="contact-tiles" role="list">
				<li>
					<a class="contact-tile contact-tile--dark" data-mcrb-location="contact_page" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener">
						<b data-no-translation>WhatsApp</b>
						<span><?php esc_html_e( 'Fastest · night bot after hours', 'mcrb' ); ?></span>
					</a>
				</li>
				<li>
					<a class="contact-tile" data-mcrb-location="contact_page" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
						<b><?php esc_html_e( 'Phone', 'mcrb' ); ?></b>
						<span data-no-translation><?php echo esc_html( mcrb_phone_display() ); ?></span>
					</a>
				</li>
				<li>
					<a class="contact-tile contact-tile--email" data-mcrb-location="contact_page" href="<?php echo esc_url( 'mailto:' . mcrb_email() ); ?>">
						<b><?php esc_html_e( 'Email', 'mcrb' ); ?></b>
						<span class="email"><?php echo mcrb_email_html( mcrb_email() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped, <wbr> only. ?></span>
					</a>
				</li>
				<li>
					<div class="contact-tile">
						<b><?php esc_html_e( 'Opening hours', 'mcrb' ); ?></b>
						<span><?php echo esc_html( sprintf( __( 'Mon–Sat %s · Sunday closed', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) ) . mcrb_notice_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></span>
					</div>
				</li>
			</ul>

			<?php get_template_part( 'template-parts/visit-our-shop', null, array( 'compact' => true ) ); ?>

			<?php echo str_replace( 'class="shop-card"', 'class="shop-card shop-card--side"', $mcrb_shop_card ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. Phones and tablets: here. ?>

			<div class="pay-note">
				<b><?php esc_html_e( 'Ways to pay', 'mcrb' ); ?></b>
				<span><?php echo mcrb_payment_html( mcrb_payment( mcrb_is_thai() ? 'thai-full' : 'full' ) ) . ' · ' . esc_html( mcrb_t( mcrb_contact( 'mcrb_deposit_note' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. 0.7.0: list built in the page's language, items nowrap; deposit note from the glossary. ?></span>
				<?php
				$mcrb_dep_pay = trim( mcrb_contact( 'mcrb_deposit_pay' ) );
				if ( '' !== $mcrb_dep_pay ) :
					?>
					<span>
						<?php
						/* translators: %s: how the deposit can be paid ("cash, bank transfer, Wise or Revolut"). */
						$mcrb_dep_pay = mcrb_t( $mcrb_dep_pay ); // Thai from the glossary.
						echo esc_html( sprintf( __( 'Deposit: %s', 'mcrb' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( mb_substr( $mcrb_dep_pay, 0, 1 ) ) . mb_substr( $mcrb_dep_pay, 1 ) : lcfirst( $mcrb_dep_pay ) ) );
						?>
					</span>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/contact-lower', null, array( 'post_id' => $mcrb_id ) ); ?>
</main>
<?php
get_footer();
