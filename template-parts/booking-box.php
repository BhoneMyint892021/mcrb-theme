<?php
/**
 * Bike page booking card "Book your bike" → pre-filled WhatsApp message.
 *
 * main.js builds the message (bike, dates, number of days, hotel, price
 * estimate, page link) and opens https://wa.me/<number>?text=...
 * Without JavaScript the form still opens WhatsApp with a general message:
 * only the hidden "text" input has a name.
 *
 * @package MCRB
 *
 * @var array $args { @type array $bike Bike data. }
 */

defined( 'ABSPATH' ) || exit;

$mcrb_bike = $args['bike'];
?>
<form class="booking card" id="book" data-mcrb-location="bike_booking" action="<?php echo esc_attr( 'https://wa.me/' . mcrb_whatsapp_number() ); ?>" method="get" target="_blank" data-booking>
	<h2 class="booking__title"><?php esc_html_e( 'Book your bike', 'mcrb' ); ?></h2>
	<input type="hidden" name="text" value="<?php echo esc_attr( mcrb_bike_whatsapp_message( $mcrb_bike ) ); ?>" data-text>
	<input type="hidden" data-field="bike" data-name="<?php echo esc_attr( $mcrb_bike['name'] ); ?>" data-url="<?php echo esc_url( $mcrb_bike['url'] ); ?>" <?php echo mcrb_bike_price_attrs( $mcrb_bike ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>

	<p class="booking__bike">
		<b data-no-translation><?php echo esc_html( $mcrb_bike['name'] ); ?></b>
		<?php if ( $mcrb_bike['price_day'] ) : ?>
			<span><?php echo mcrb_nt( esc_html( mcrb_price( $mcrb_bike['price_day'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?> <?php esc_html_e( '/ day', 'mcrb' ); ?></span>
		<?php endif; ?>
	</p>
	<?php mcrb_rating_line( 'rating-line--sm', true ); ?>

	<div class="booking__dates">
		<div class="field">
			<label for="book-from"><?php esc_html_e( 'Pick-up', 'mcrb' ); ?></label>
			<input type="date" id="book-from" data-field="from" required>
		</div>
		<div class="field">
			<label for="book-to"><?php esc_html_e( 'Return', 'mcrb' ); ?></label>
			<input type="date" id="book-to" data-field="to" required>
		</div>
	</div>

	<div class="field">
		<label for="book-place"><?php esc_html_e( 'Hotel or address (optional)', 'mcrb' ); ?></label>
		<input type="text" id="book-place" data-field="place" maxlength="200" autocomplete="street-address">
	</div>

	<p class="booking__estimate" data-estimate aria-live="polite" hidden></p>
	<p class="booking__error" data-error role="alert" hidden></p>

	<button type="submit" class="btn btn--primary btn--block booking__submit">
		<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php esc_html_e( 'Book on WhatsApp', 'mcrb' ); ?>
	</button>

	<ul class="booking__list" role="list">
		<li>
			<?php
			echo esc_html(
				$mcrb_bike['deposit']
					/* translators: %s: deposit. */
					? sprintf( __( '✓ Deposit %s + passport copy', 'mcrb' ), mcrb_price( $mcrb_bike['deposit'] ) )
					: __( '✓ Deposit + passport copy', 'mcrb' )
			);
			?>
		</li>
		<li><?php esc_html_e( '✓ 2 helmets + phone holder free', 'mcrb' ); ?></li>
		<li><?php esc_html_e( '✓ Kids’ helmets and raincoats on request', 'mcrb' ); ?></li>
		<li>
			<?php
			// 0.6.9: the Thai list is built by the theme (not left to TranslatePress),
			// with the same · separators as the English (client, 24 Nov 2026).
			/* translators: %s: ways to pay, short ("Cash · transfer · card · Wise · Revolut · crypto"). */
			// 0.7.0: each item nowrap, lines break only at " · " (mcrb_payment_html()).
			printf( esc_html__( '✓ Pay: %s', 'mcrb' ), mcrb_payment_html( mcrb_is_thai() ? mcrb_payment( 'thai-list' ) : mcrb_payment( 'short' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mcrb_payment_html().
			?>
		</li>
	</ul>
</form>
