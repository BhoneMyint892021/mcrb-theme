<?php
/**
 * Site footer (approved design): 4 columns (white logo + "Our shop on
 * Google", Our Motorcycles, Company, Contact), bottom line with the ways to
 * pay and ©; the fixed mobile bar "Book on WhatsApp" + "Call" (under
 * 900px), and wp_footer().
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_bar_bike = ( is_singular( 'page' ) && mcrb_is_bike_page() && ! mcrb_unavailable_page() ) ? mcrb_get_bike() : null; // Not rented any more: the general message.
?>
<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<?php mcrb_logo( 'white' ); ?>
			<p>
				<?php
				/* translators: %s: year. */
				echo esc_html( sprintf( __( 'Motorcycle rental in Bangkok since %s.', 'mcrb' ), mcrb_contact( 'mcrb_since' ) ) );
				?>
			</p>
			<?php
			$mcrb_shop   = mcrb_shop_name();
			$mcrb_rating = mcrb_rating_value();
			$mcrb_count  = trim( mcrb_contact( 'mcrb_reviews_count' ) );
			if ( '' !== $mcrb_shop ) :
				$mcrb_reviews_url = mcrb_reviews_link();
				?>
				<p class="site-footer__google">
					<span class="site-footer__star" aria-hidden="true">★</span>
					<?php
					$mcrb_shop_html = '<strong>' . esc_html( $mcrb_shop ) . '</strong>';
					if ( '' !== $mcrb_reviews_url ) {
						$mcrb_shop_html = '<a href="' . esc_url( $mcrb_reviews_url ) . '" target="_blank" rel="noopener">' . $mcrb_shop_html . '</a>';
					}
					printf(
						/* translators: %s: shop name on Google (linked). */
						esc_html__( 'Our shop on Google: %s', 'mcrb' ),
						$mcrb_shop_html // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
					);
					if ( $mcrb_rating ) {
						echo ' <span data-no-translation>· ' . esc_html( number_format_i18n( $mcrb_rating, 1 ) ) . ( '' !== $mcrb_count ? ' · ' . esc_html( $mcrb_count ) : '' ) . '</span>';
					}
					?>
				</p>
			<?php endif; ?>
		</div>

		<nav class="site-footer__col" aria-labelledby="footer-bikes">
			<h2 class="site-footer__title" id="footer-bikes"><?php esc_html_e( 'Our Motorcycles', 'mcrb' ); ?></h2>
			<ul>
				<?php foreach ( mcrb_bike_classes() as $mcrb_class => $mcrb_label ) : ?>
					<li><a href="<?php echo esc_url( mcrb_category_page_url( $mcrb_class ) ); ?>"><?php echo esc_html( $mcrb_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<nav class="site-footer__col" aria-labelledby="footer-company">
			<h2 class="site-footer__title" id="footer-company"><?php esc_html_e( 'Company', 'mcrb' ); ?></h2>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul>
					<?php
					$mcrb_blog_id = function_exists( 'mcrb_blog_page_id' ) ? mcrb_blog_page_id() : 0;
					$mcrb_company = array(
						array( mcrb_page_url( MCRB_ABOUT_SLUG ), __( 'About us', 'mcrb' ) ),
						array( mcrb_page_url( MCRB_WHY_SLUG ), __( 'Why choose us', 'mcrb' ) ),
						array( mcrb_page_url( MCRB_LESSON_SLUG ), __( 'Riding lessons', 'mcrb' ) ),
						array( mcrb_page_url( 'secondhand-motorcycles' ), __( 'Secondhand motorcycles', 'mcrb' ) ),
						array( mcrb_page_url( MCRB_FAQ_SLUG ), __( 'FAQ', 'mcrb' ) ),
						array( $mcrb_blog_id ? (string) get_permalink( $mcrb_blog_id ) : '', __( 'Blog', 'mcrb' ) ),
					);
					foreach ( $mcrb_company as $mcrb_item ) :
						if ( '' === $mcrb_item[0] ) {
							continue;
						}
						?>
						<li><a href="<?php echo esc_url( $mcrb_item[0] ); ?>"><?php echo esc_html( $mcrb_item[1] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</nav>

		<div class="site-footer__col">
			<h2 class="site-footer__title"><?php esc_html_e( 'Contact', 'mcrb' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( mcrb_phone_link() ); ?>" data-no-translation data-mcrb-location="footer"><?php echo esc_html( mcrb_phone_display() ); ?></a></li>
				<li><a href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener" data-no-translation data-mcrb-location="footer">WhatsApp</a></li>
				<li><a class="site-footer__email email" data-mcrb-location="footer" href="<?php echo esc_url( 'mailto:' . mcrb_email() ); ?>"><?php echo mcrb_email_html( mcrb_email() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped, <wbr> only. ?></a></li>
				<li><?php echo esc_html( mcrb_contact( 'mcrb_address' ) ); ?></li>
				<li>
					<?php
					/* translators: %s: opening hours. */
					echo esc_html( sprintf( __( 'Mon–Sat %s · Sunday closed', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) ) . mcrb_notice_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped.
					?>
				</li>
			</ul>
		</div>
	</div>

	<div class="container site-footer__bottom">
		<p>
			<?php
			/* translators: %s: ways to pay. */
			printf( esc_html__( 'Ways to pay: %s', 'mcrb' ), mcrb_payment_html( mcrb_payment( mcrb_is_thai() ? 'thai-full' : 'full' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_payment_html().
			?>
		</p>
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <span data-no-translation><?php echo esc_html( mcrb_site_name() ); ?></span></p>
	</div>
</footer>

<div class="mobile-bar" role="region" aria-label="<?php esc_attr_e( 'Quick booking', 'mcrb' ); ?>">
	<a class="btn btn--wa mobile-bar__book" data-mcrb-location="sticky_bar" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message( $mcrb_bar_bike ) ) ); ?>" target="_blank" rel="noopener">
		<?php
		// No Book button on a page of a bike we do not rent any more.
		echo ( is_singular( 'page' ) && mcrb_unavailable_page() ) ? esc_html__( 'Chat on WhatsApp', 'mcrb' ) : esc_html__( 'Book on WhatsApp', 'mcrb' );
		?>
	</a>
	<a class="btn btn--ink mobile-bar__call" data-mcrb-location="sticky_bar" href="<?php echo esc_url( mcrb_phone_link() ); ?>">
		<?php esc_html_e( 'Call', 'mcrb' ); ?>
	</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
