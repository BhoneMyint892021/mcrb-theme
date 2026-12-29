<?php
/**
 * Homepage booking bar (one row on desktop): bike type, pick-up, return,
 * "Check availability". main.js builds the WhatsApp message (bike type,
 * dates, number of days) exactly like the bike page booking box.
 *
 * Without JavaScript the form still opens WhatsApp with a general message:
 * only the hidden "text" input has a name.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_groups = mcrb_get_bikes_by_class();
if ( ! $mcrb_groups ) { // No bikes yet: offer every class.
	$mcrb_groups = array_fill_keys( array_keys( mcrb_bike_classes() ), array() );
}
?>
<form class="booking-bar" id="book" data-mcrb-location="hero" action="<?php echo esc_attr( 'https://wa.me/' . mcrb_whatsapp_number() ); ?>" method="get" target="_blank" data-booking>
	<input type="hidden" name="text" value="<?php echo esc_attr( mcrb_bike_whatsapp_message() ); ?>" data-text>

	<div class="field field--type">
		<label for="book-bike"><?php esc_html_e( 'Bike type', 'mcrb' ); ?></label>
		<select id="book-bike" data-field="bike">
			<?php foreach ( array_keys( $mcrb_groups ) as $mcrb_class ) : ?>
				<?php
				$mcrb_one  = mcrb_bike_class_label( $mcrb_class, 'one' );
				$mcrb_from = mcrb_bikes_from_price( 'day', $mcrb_class );
				?>
				<option value="<?php echo esc_attr( $mcrb_class ); ?>" data-name="<?php echo esc_attr( $mcrb_one ); ?>">
					<?php
					echo esc_html( $mcrb_one );
					if ( $mcrb_from ) {
						/* translators: %s: price. */
						echo esc_html( ' — ' . sprintf( __( 'from %s', 'mcrb' ), mcrb_price( $mcrb_from ) ) );
					}
					?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="booking-bar__dates">
		<div class="field">
			<label for="book-from"><?php esc_html_e( 'Pick-up', 'mcrb' ); ?></label>
			<input type="date" id="book-from" data-field="from" required>
		</div>
		<div class="field">
			<label for="book-to"><?php esc_html_e( 'Return', 'mcrb' ); ?></label>
			<input type="date" id="book-to" data-field="to" required>
		</div>
	</div>

	<button type="submit" class="btn btn--primary booking-bar__submit"><?php esc_html_e( 'Check availability', 'mcrb' ); ?></button>
	<p class="booking__error" data-error role="alert" hidden></p>
	<p class="booking-bar__note">
		<?php
		/* translators: %s: opening hours. */
		echo esc_html( sprintf( __( 'Opens WhatsApp with your bike and dates. Our team answers Mon–Sat %s, the night bot takes bookings evenings and Sundays.', 'mcrb' ), mcrb_contact( 'mcrb_hours' ) ) );
		?>
	</p>
</form>
