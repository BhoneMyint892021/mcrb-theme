<?php
/**
 * Site header: <head> (with wp_head() for Rank Math), black top bar
 * (reviews, since, hours, phone, WhatsApp; scrolls away), then the sticky
 * header: logo, menu and the orange "Book on WhatsApp" button. After 80px
 * of scroll it gets shorter (html.is-scrolled, see main.js); its height is
 * the CSS variable --header-h.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_header_bike = ( is_singular( 'page' ) && mcrb_is_bike_page() && ! mcrb_unavailable_page() ) ? mcrb_get_bike() : null; // Not rented any more: the general message.
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#1B2426">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'mcrb' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<div class="topbar__group">
			<?php mcrb_reviews_badge( 'topbar__reviews' ); ?>
			<span class="topbar__sep" aria-hidden="true">|</span>
			<span>
				<?php
				/* translators: %s: year. */
				echo esc_html( sprintf( __( 'Since %s · Sukhumvit 26', 'mcrb' ), mcrb_contact( 'mcrb_since' ) ) );
				?>
			</span>
			<span class="topbar__sep" aria-hidden="true">|</span>
			<span>
				<?php
				/* translators: %s: opening hours. */
				echo esc_html( sprintf( __( 'Mon–Sat %s', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) ) . mcrb_notice_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped.
				?>
			</span>
		</div>
		<div class="topbar__group">
			<?php mcrb_language_switcher(); // 0.9.2: EN | TH here from 900px; phones: top of the menu panel. ?>
			<span class="topbar__sep" aria-hidden="true">|</span>
			<a href="<?php echo esc_url( mcrb_phone_link() ); ?>" data-no-translation data-mcrb-location="top_bar"><?php echo esc_html( mcrb_phone_display() ); ?></a>
			<a class="topbar__wa" data-mcrb-location="top_bar" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message( $mcrb_header_bike ) ) ); ?>" target="_blank" rel="noopener" data-no-translation>WhatsApp</a>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="navbar">
		<div class="container navbar__inner">
			<?php mcrb_logo( 'color' ); ?>

			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
				<?php echo mcrb_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'mcrb' ); ?></span>
			</button>

			<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main menu', 'mcrb' ); ?>">
				<?php mcrb_language_switcher(); // EN | TH at the top of the phone / burger menu (hidden from 900px: it is in the top bar). ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-nav__list',
						'depth'          => 2,
						'fallback_cb'    => 'mcrb_menu_fallback',
					)
				);
				?>
				<a class="btn btn--wa site-nav__cta" data-mcrb-location="header" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message( $mcrb_header_bike ) ) ); ?>" target="_blank" rel="noopener">
					<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="site-nav__cta-text"><?php esc_html_e( 'Book on WhatsApp', 'mcrb' ); ?></span>
				</a>
			</nav>
		</div>
	</div>
</header>
