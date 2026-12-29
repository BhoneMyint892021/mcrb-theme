<?php
/**
 * "Visit our shop": real shop photos (1 big + 2 small on desktop, a swipe
 * row with dots on phones), the address, opening hours, the Google rating
 * line, the "Find us" line, "What to bring" (passport; deposit from the
 * Customizer "Deposit payment" text), then "Get directions" and "Book on
 * WhatsApp" at the bottom. Photos and the Find us line: Customize > Our shop photos
 * (inc/shop-photos.php); address, hours, rating and the Maps link:
 * Customize > MCRB contact & shop / Our shop on Google.
 *
 * Homepage (after the reviews), Why choose us (after the hero and its
 * intro), contact page (side column, above the map: "compact", with the
 * photos, rating, Find us line and Get directions; address, hours and
 * WhatsApp are already in the tiles and the shop card there).
 *
 * All photos are lazy (below the fold) with width / height and srcset.
 *
 * @package MCRB
 *
 * @var array $args {
 *     @type string $id      Section id. Default "visit-shop".
 *     @type bool   $compact Contact page side column.
 *     @type string $class   Extra section class.
 * }
 */

defined( 'ABSPATH' ) || exit;

$mcrb_args  = wp_parse_args(
	$args ?? array(),
	array(
		'id'      => 'visit-shop',
		'compact' => false,
		'class'   => '',
	)
);
$mcrb_id    = sanitize_html_class( $mcrb_args['id'] );
$mcrb_find  = mcrb_find_us_line();
// "Deposit: cash, bank transfer, Wise or Revolut": the Customizer "Deposit
// payment" text (Thai from the glossary), like the contact page.
$mcrb_dep     = trim( mcrb_contact( 'mcrb_deposit_pay' ) );
$mcrb_dep     = '' !== $mcrb_dep ? mcrb_t( $mcrb_dep ) : '';
/* translators: %s: how the deposit can be paid ("cash, bank transfer, Wise or Revolut"). */
$mcrb_deposit = '' !== $mcrb_dep ? sprintf( __( 'Deposit: %s', 'mcrb' ), mb_strtolower( mb_substr( $mcrb_dep, 0, 1 ) ) . mb_substr( $mcrb_dep, 1 ) ) : '';
// sizes: phones = the swipe row (86% of the screen), desktop = the grid.
$mcrb_small = $mcrb_args['compact'] ? '(max-width: 899px) 46vw, 190px' : '(max-width: 899px) 86vw, (max-width: 1199px) 30vw, 300px';
$mcrb_big   = $mcrb_args['compact'] ? '(max-width: 899px) 92vw, 380px' : '(max-width: 899px) 86vw, (max-width: 1199px) 62vw, 620px';
?>
<section class="shop-visit<?php echo $mcrb_args['compact'] ? ' shop-visit--compact' : ' section section--tight'; ?> <?php echo esc_attr( $mcrb_args['class'] ); ?>" id="<?php echo esc_attr( $mcrb_id ); ?>" aria-labelledby="<?php echo esc_attr( $mcrb_id ); ?>-title">
	<div class="<?php echo $mcrb_args['compact'] ? 'shop-visit__inner' : 'container shop-visit__inner'; ?>">
		<div class="shop-visit__head">
			<?php if ( ! $mcrb_args['compact'] ) : ?>
				<p class="eyebrow"><?php esc_html_e( 'Sukhumvit 26', 'mcrb' ); ?></p>
			<?php endif; ?>
			<h2 class="<?php echo $mcrb_args['compact'] ? 'shop-card__title' : 'section-title section-title--md'; ?>" id="<?php echo esc_attr( $mcrb_id ); ?>-title"><?php esc_html_e( 'Visit our shop', 'mcrb' ); ?></h2>
		</div>

		<div class="shop-visit__photos-wrap">
			<ul class="shop-visit__photos" id="<?php echo esc_attr( $mcrb_id ); ?>-photos" role="list">
				<li class="shop-visit__photo shop-visit__photo--big"><?php echo mcrb_shop_img( 'mcrb_shop_gallery_1', array( 'sizes' => $mcrb_big ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_shop_img(). ?></li>
				<li class="shop-visit__photo"><?php echo mcrb_shop_img( 'mcrb_shop_gallery_2', array( 'sizes' => $mcrb_small ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
				<li class="shop-visit__photo"><?php echo mcrb_shop_img( 'mcrb_shop_gallery_3', array( 'sizes' => $mcrb_small ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			</ul>
			<div class="swipe-dots js-only" data-swipe-dots="<?php echo esc_attr( $mcrb_id ); ?>-photos">
				<?php for ( $mcrb_i = 0; $mcrb_i < 3; $mcrb_i++ ) : ?>
					<button type="button" class="swipe-dots__dot"<?php echo 0 === $mcrb_i ? ' aria-current="true"' : ''; ?>>
						<span class="screen-reader-text">
							<?php
							/* translators: %d: photo number. */
							echo esc_html( sprintf( __( 'Photo %d', 'mcrb' ), $mcrb_i + 1 ) );
							?>
						</span>
					</button>
				<?php endfor; ?>
			</div>
		</div>

		<div class="shop-visit__card">
			<?php mcrb_rating_line( 'shop-visit__rating' ); ?>
			<?php if ( ! $mcrb_args['compact'] ) : ?>
				<p class="shop-visit__line shop-visit__line--address"><?php echo mcrb_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( mcrb_contact( 'mcrb_address' ) ); ?></span></p>
				<p class="shop-visit__line">
					<?php echo mcrb_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span>
						<?php
						/* translators: %s: opening hours. */
						echo esc_html( sprintf( __( 'Open Mon–Sat %s · Sunday closed', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) ) . mcrb_notice_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped.
						?>
					</span>
				</p>
			<?php endif; ?>
			<?php if ( '' !== $mcrb_find ) : ?>
				<p class="shop-visit__find"><?php echo esc_html( $mcrb_find ); ?></p>
			<?php endif; ?>
			<?php if ( ! $mcrb_args['compact'] ) : ?>
				<div class="shop-visit__bring">
					<p class="shop-visit__bring-title"><?php esc_html_e( 'What to bring', 'mcrb' ); ?></p>
					<ul class="shop-visit__bring-list" role="list">
						<li><?php echo mcrb_icon( 'passport' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Your passport (we keep a copy)', 'mcrb' ); ?></span></li>
						<?php if ( '' !== $mcrb_deposit ) : ?>
							<li><?php echo mcrb_icon( 'wallet' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $mcrb_deposit ); ?></span></li>
						<?php endif; ?>
					</ul>
				</div>
			<?php endif; ?>
			<div class="shop-visit__actions">
				<a class="btn <?php echo $mcrb_args['compact'] ? 'btn--line btn--sm' : 'btn--line'; ?>" href="<?php echo esc_url( mcrb_map_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'mcrb' ); ?></a>
				<?php if ( ! $mcrb_args['compact'] ) : ?>
					<a class="btn btn--primary" data-mcrb-location="shop_block" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_bike_whatsapp_message() ) ); ?>" target="_blank" rel="noopener">
						<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'Book on WhatsApp', 'mcrb' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
