<?php
/**
 * Contact form without a plugin ("Send us a request", approved design).
 *
 * Fields: interests (checkbox pills), name, email, WhatsApp / phone with a
 * country code, bike type, pick-up and return dates, message (optional).
 * The form posts to admin-post.php, the request is sent with wp_mail() to
 * the contact email (Customizer), then the visitor is sent back to the page
 * with ?mcrb_contact=sent (or =error) to show the result.
 *
 * Anti-spam: hidden honeypot field, minimum fill time and one message per
 * 30 seconds per visitor. There is no WordPress nonce on purpose: pages are
 * cached (Varnish, Breeze, Cloudflare), so a cached nonce would expire after
 * 12-24 h and every message would fail.
 *
 * Use it anywhere with the shortcode [mcrb_contact_form]. A link with
 * ?interest=licence (class, buy-used, rent) ticks that "I'm interested in"
 * box instead of "Renting a bike".
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'mcrb_contact_form',
	static function () {
		ob_start();
		mcrb_contact_form();
		return ob_get_clean();
	}
);

/**
 * "I'm interested in" choices: value => label.
 *
 * @return array<string,string>
 */
function mcrb_contact_interests() {
	return array(
		'rent'     => __( 'Renting a bike', 'mcrb' ),
		'class'    => __( 'Riding lesson / test prep', 'mcrb' ),
		'buy-used' => __( 'Buying a second-hand bike', 'mcrb' ),
	);
}

/**
 * Names of the "I'm interested in" choices in the tracking events.
 *
 * @return array<string,string> Choice => event name.
 */
function mcrb_contact_track_interests() {
	return array(
		'rent'     => 'rent',
		'class'    => 'lesson',
		'buy-used' => 'second_hand',
	);
}

/**
 * Tracking data of a sent request, from the redirect after sending
 * (?mcrb_ci=rent,class&mcrb_cb=scooter): interests ("rent,lesson") and the
 * bike class key ("scooter", "unsure"). Only known values; no personal data.
 *
 * @return array{interest:string,bike:string}
 */
function mcrb_contact_track_data() {
	// phpcs:disable WordPress.Security.NonceVerification -- read-only, validated below.
	$names     = mcrb_contact_track_interests();
	$interests = array();
	foreach ( explode( ',', sanitize_text_field( wp_unslash( $_GET['mcrb_ci'] ?? '' ) ) ) as $key ) {
		$key = sanitize_key( $key );
		if ( isset( $names[ $key ] ) ) {
			$interests[] = $names[ $key ];
		}
	}
	$bike = sanitize_key( wp_unslash( $_GET['mcrb_cb'] ?? '' ) );
	// phpcs:enable
	$bike = ( isset( mcrb_bike_classes()[ $bike ] ) || 'unsure' === $bike ) ? $bike : '';
	return array(
		'interest' => implode( ',', array_unique( $interests ) ),
		'bike'     => $bike,
	);
}

/**
 * Country codes of the phone field (Thailand first).
 *
 * @return string[]
 */
function mcrb_contact_country_codes() {
	return array( '+66', '+44', '+33', '+49', '+1', '+61', '+7', '+31', '+32', '+34', '+39', '+41', '+45', '+46', '+47', '+48', '+81', '+82', '+86', '+91', '+65', '+60', '+852', '+353', '+971', '+972' );
}

/**
 * Prints the contact form.
 */
function mcrb_contact_form() {
	$status = isset( $_GET['mcrb_contact'] ) ? sanitize_key( wp_unslash( $_GET['mcrb_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	// ?interest=licence (service links) ticks that box instead of "Renting a bike".
	$ticked = isset( $_GET['interest'] ) ? sanitize_key( wp_unslash( $_GET['interest'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$ticked = 'licence' === $ticked ? 'class' : $ticked; // Old links.
	$ticked = isset( mcrb_contact_interests()[ $ticked ] ) ? $ticked : 'rent';
	?>
	<form class="contact-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<div class="contact-form__head">
			<h2 class="contact-form__title"><?php esc_html_e( 'Send us a request', 'mcrb' ); ?></h2>
			<p><?php esc_html_e( 'We confirm availability and price by WhatsApp or email. * required', 'mcrb' ); ?></p>
		</div>

		<?php if ( 'sent' === $status ) : ?>
			<?php
			// For Google Tag Manager (main.js part 10): what was asked, never
			// who asked (no name, email, phone or message).
			$mcrb_track = mcrb_contact_track_data();
			?>
			<p class="notice notice--ok" id="mcrb-contact-success" role="status" data-mcrb-event="generate_lead_contact_form" data-mcrb-interest="<?php echo esc_attr( $mcrb_track['interest'] ); ?>" data-mcrb-bike="<?php echo esc_attr( $mcrb_track['bike'] ); ?>"><?php esc_html_e( 'Thank you! Your request has been sent. We usually answer within a few hours.', 'mcrb' ); ?></p>
		<?php elseif ( 'error' === $status ) : ?>
			<p class="notice notice--error" role="alert"><?php esc_html_e( 'Sorry, the request could not be sent. Please check the fields or contact us on WhatsApp.', 'mcrb' ); ?></p>
		<?php endif; ?>

		<input type="hidden" name="action" value="mcrb_contact">
		<input type="hidden" name="mcrb_ts" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="mcrb_back" value="<?php echo esc_url( get_permalink() ?: home_url( '/' ) ); ?>">

		<div class="field--hp" aria-hidden="true">
			<label for="mcrb-website"><?php esc_html_e( 'Leave this empty', 'mcrb' ); ?></label>
			<input type="text" id="mcrb-website" name="mcrb_website" tabindex="-1" autocomplete="off">
		</div>

		<fieldset class="chips">
			<legend><?php esc_html_e( 'I’m interested in', 'mcrb' ); ?></legend>
			<div class="chips__list">
				<?php foreach ( mcrb_contact_interests() as $mcrb_value => $mcrb_label ) : ?>
					<label class="chip">
						<input type="checkbox" name="mcrb_interests[]" value="<?php echo esc_attr( $mcrb_value ); ?>"<?php checked( $ticked, $mcrb_value ); ?>>
						<?php echo esc_html( $mcrb_label ); ?>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<div class="form-grid">
			<div class="field">
				<label for="mcrb-name"><?php esc_html_e( 'Name *', 'mcrb' ); ?></label>
				<input type="text" id="mcrb-name" name="mcrb_name" required maxlength="100" autocomplete="name">
			</div>
			<div class="field">
				<label for="mcrb-email"><?php esc_html_e( 'Email *', 'mcrb' ); ?></label>
				<input type="email" id="mcrb-email" name="mcrb_email" required maxlength="150" autocomplete="email">
			</div>
			<div class="field">
				<label for="mcrb-phone"><?php esc_html_e( 'WhatsApp / phone *', 'mcrb' ); ?></label>
				<div class="field__phone">
					<select name="mcrb_code" aria-label="<?php esc_attr_e( 'Country code', 'mcrb' ); ?>">
						<?php foreach ( mcrb_contact_country_codes() as $mcrb_code ) : ?>
							<option value="<?php echo esc_attr( $mcrb_code ); ?>"><?php echo esc_html( $mcrb_code ); ?></option>
						<?php endforeach; ?>
					</select>
					<input type="tel" id="mcrb-phone" name="mcrb_phone" required maxlength="30" autocomplete="tel-national">
				</div>
			</div>
			<div class="field">
				<label for="mcrb-bike"><?php esc_html_e( 'Bike', 'mcrb' ); ?></label>
				<select id="mcrb-bike" name="mcrb_bike">
					<option value=""><?php esc_html_e( 'Not sure — recommend one', 'mcrb' ); ?></option>
					<?php foreach ( array_keys( mcrb_bike_classes() ) as $mcrb_class ) : ?>
						<?php $mcrb_from = mcrb_bikes_from_price( 'day', $mcrb_class ); ?>
						<option value="<?php echo esc_attr( $mcrb_class ); ?>">
							<?php
							echo esc_html( mcrb_bike_class_label( $mcrb_class, 'one' ) );
							if ( $mcrb_from ) {
								/* translators: %s: price. */
								echo esc_html( ' · ' . sprintf( __( 'from %s/day', 'mcrb' ), mcrb_price( $mcrb_from ) ) );
							}
							?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="mcrb-from"><?php esc_html_e( 'Pick-up date', 'mcrb' ); ?></label>
				<input type="date" id="mcrb-from" name="mcrb_from">
			</div>
			<div class="field">
				<label for="mcrb-to"><?php esc_html_e( 'Return date', 'mcrb' ); ?></label>
				<input type="date" id="mcrb-to" name="mcrb_to">
			</div>
		</div>

		<div class="field">
			<label for="mcrb-message"><?php esc_html_e( 'Message', 'mcrb' ); ?> <span class="field__optional"><?php esc_html_e( '(optional)', 'mcrb' ); ?></span></label>
			<textarea id="mcrb-message" name="mcrb_message" rows="4" maxlength="3000"></textarea>
		</div>

		<button type="submit" class="btn btn--primary btn--block btn--lg"><?php esc_html_e( 'Send request', 'mcrb' ); ?></button>
	</form>
	<?php
}

/**
 * Visitor IP: Cloudflare's CF-Connecting-IP header first (the site is behind
 * Cloudflare, so REMOTE_ADDR is a Cloudflare server), then REMOTE_ADDR.
 *
 * @return string Valid IP, or '' if none.
 */
function mcrb_visitor_ip() {
	foreach ( array( 'HTTP_CF_CONNECTING_IP', 'REMOTE_ADDR' ) as $header ) {
		if ( empty( $_SERVER[ $header ] ) ) {
			continue;
		}
		$ip = filter_var( trim( wp_unslash( $_SERVER[ $header ] ) ), FILTER_VALIDATE_IP ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( $ip ) {
			return $ip;
		}
	}
	return '';
}

/**
 * A Y-m-d date from the form, or '' if missing / invalid.
 *
 * @param string $key POST key.
 * @return string
 */
function mcrb_contact_date( $key ) {
	$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
}

add_action( 'admin_post_nopriv_mcrb_contact', 'mcrb_handle_contact' );
add_action( 'admin_post_mcrb_contact', 'mcrb_handle_contact' );
/**
 * Validates and sends the contact form, then redirects back.
 */
function mcrb_handle_contact() {
	// phpcs:disable WordPress.Security.NonceVerification -- no nonce on purpose, see file header.
	$back = isset( $_POST['mcrb_back'] ) ? esc_url_raw( wp_unslash( $_POST['mcrb_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );

	// $track: interest keys and bike class for the tracking event (no personal data).
	$redirect = static function ( $status, $track = array() ) use ( $back ) {
		wp_safe_redirect( add_query_arg( array_merge( array( 'mcrb_contact' => $status ), array_map( 'rawurlencode', $track ) ), $back ) . '#contact-form' );
		exit;
	};

	// Bots fill the honeypot or submit in under 3 seconds: pretend it worked.
	$ts = isset( $_POST['mcrb_ts'] ) ? (int) $_POST['mcrb_ts'] : 0;
	if ( ! empty( $_POST['mcrb_website'] ) || ( time() - $ts ) < 3 ) {
		$redirect( 'sent' );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['mcrb_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['mcrb_email'] ?? '' ) );
	$code    = sanitize_text_field( wp_unslash( $_POST['mcrb_code'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['mcrb_phone'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['mcrb_message'] ?? '' ) );
	$from    = mcrb_contact_date( 'mcrb_from' );
	$to_date = mcrb_contact_date( 'mcrb_to' );

	$bike     = sanitize_key( wp_unslash( $_POST['mcrb_bike'] ?? '' ) );
	$classes  = mcrb_bike_classes();
	$bike_key = isset( $classes[ $bike ] ) ? $bike : 'unsure';
	$bike     = isset( $classes[ $bike ] ) ? mcrb_bike_class_label( $bike, 'one' ) : __( 'Not sure — recommend one', 'mcrb' );

	$choices   = mcrb_contact_interests();
	$interests = array();
	$keys      = array();
	foreach ( (array) wp_unslash( $_POST['mcrb_interests'] ?? array() ) as $value ) {
		$value = sanitize_key( $value );
		if ( isset( $choices[ $value ] ) ) {
			$interests[] = $choices[ $value ];
			$keys[]      = $value;
		}
	}
	// phpcs:enable

	if ( '' === $name || ! is_email( $email ) || '' === $phone ) {
		$redirect( 'error' );
	}
	if ( ! in_array( $code, mcrb_contact_country_codes(), true ) ) {
		$code = '';
	}

	// One message per 30 s per visitor (IP is hashed, never stored as-is).
	$key = 'mcrb_cf_' . md5( mcrb_visitor_ip() . wp_salt() );
	if ( get_transient( $key ) ) {
		$redirect( 'error' );
	}
	set_transient( $key, 1, 30 );

	/* translators: %s: visitor name. */
	$subject = sprintf( __( 'Motorcycle Rental Bangkok Enquiry – %s', 'mcrb' ), $name );
	$body    = implode(
		"\n",
		array(
			__( 'Interested in:', 'mcrb' ) . ' ' . ( $interests ? implode( ', ', $interests ) : '-' ),
			__( 'Name:', 'mcrb' ) . ' ' . $name,
			__( 'Email:', 'mcrb' ) . ' ' . $email,
			__( 'WhatsApp / phone:', 'mcrb' ) . ' ' . trim( $code . ' ' . $phone ),
			__( 'Bike:', 'mcrb' ) . ' ' . $bike,
			__( 'Pick-up date:', 'mcrb' ) . ' ' . ( '' !== $from ? $from : '-' ),
			__( 'Return date:', 'mcrb' ) . ' ' . ( '' !== $to_date ? $to_date : '-' ),
			__( 'Page:', 'mcrb' ) . ' ' . $back,
			'',
			'' !== $message ? $message : __( '(no message)', 'mcrb' ),
		)
	);
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $name ) . ' <' . $email . '>' );

	if ( wp_mail( mcrb_email(), $subject, $body, $headers ) ) {
		$redirect(
			'sent',
			array(
				'mcrb_ci' => implode( ',', $keys ),
				'mcrb_cb' => $bike_key,
			)
		);
	}
	$redirect( 'error' );
}
