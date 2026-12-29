<?php
/**
 * "Work with us" page: job application form without a plugin, and the
 * private "Applications" list in wp-admin.
 *
 * The form (template "Work with us", templates/template-jobs.php) posts to
 * admin-post.php. Each application is first saved as a private
 * "Applications" entry (wp-admin only: not public, no URL, not in any
 * sitemap), then sent with wp_mail() to the "Job applications email"
 * (Customizer, empty = the contact email). So nothing is lost if the email
 * fails: the entry says "Email sent: no".
 *
 * Same protection as the contact form (inc/contact-form.php): honeypot,
 * minimum fill time, one application per 30 seconds per visitor, every
 * field sanitised, no nonce on purpose (cached pages). No file uploads:
 * a CV link, or the CV by email.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Post type of the saved applications. */
define( 'MCRB_APPLICATION_TYPE', 'mcrb_application' );

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

/**
 * Email that receives the applications: the "Job applications email"
 * (Customizer), else the contact email.
 *
 * @return string
 */
function mcrb_jobs_email() {
	$email = sanitize_email( (string) get_theme_mod( 'mcrb_jobs_email', 'contact@motorcyclerentalbangkok.com' ) );
	return is_email( $email ) ? $email : mcrb_email();
}

/**
 * Default roles, one per line.
 *
 * @return string
 */
function mcrb_jobs_default_roles() {
	return 'Scooter Driving Instructor · Freelance';
}

/**
 * Roles of the "Roles" field (one per line, "Title · tag · tag").
 *
 * @param int $post_id Page ID.
 * @return array<int,array{label:string,title:string,tags:string[]}>
 */
function mcrb_jobs_roles( $post_id ) {
	$text  = $post_id ? trim( (string) mcrb_field( 'mcrb_jobs_roles', $post_id ) ) : '';
	$lines = mcrb_lines( '' !== $text ? $text : mcrb_jobs_default_roles() );
	$roles = array();
	foreach ( $lines as $line ) {
		$line  = sanitize_text_field( $line );
		$parts = array_values( array_filter( array_map( 'trim', preg_split( '/\s*[·|]\s*/u', $line ) ), 'strlen' ) );
		if ( ! $parts ) {
			continue;
		}
		$roles[] = array(
			'label' => implode( ' · ', $parts ),
			'title' => array_shift( $parts ),
			'tags'  => $parts,
		);
	}
	return $roles;
}

/**
 * Yes / No choices, and Yes / No / Not sure.
 *
 * @param bool $unsure Add "Not sure".
 * @return array<string,string>
 */
function mcrb_jobs_yes_no( $unsure = false ) {
	$choices = array(
		'yes' => __( 'Yes', 'mcrb' ),
		'no'  => __( 'No', 'mcrb' ),
	);
	if ( $unsure ) {
		$choices['not-sure'] = __( 'Not sure', 'mcrb' );
	}
	return $choices;
}

/* -------------------------------------------------------------------------
 * Form
 * ---------------------------------------------------------------------- */

/**
 * Prints radio pills (Yes / No…).
 *
 * @param string               $name    Field name.
 * @param string               $legend  Question.
 * @param array<string,string> $choices value => label.
 */
function mcrb_jobs_radios( $name, $legend, $choices ) {
	?>
	<fieldset class="chips">
		<legend><?php echo esc_html( $legend ); ?></legend>
		<div class="chips__list">
			<?php foreach ( $choices as $mcrb_value => $mcrb_label ) : ?>
				<label class="chip">
					<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $mcrb_value ); ?>" required>
					<?php echo esc_html( $mcrb_label ); ?>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<?php
}

/**
 * Prints the application form.
 *
 * @param int $post_id Page ID (its roles are the Role choices).
 */
function mcrb_jobs_form( $post_id ) {
	$status = isset( $_GET['mcrb_apply'] ) ? sanitize_key( wp_unslash( $_GET['mcrb_apply'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$roles  = mcrb_jobs_roles( $post_id );
	$email  = mcrb_jobs_email();
	?>
	<form class="contact-form apply-form" id="apply-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<div class="contact-form__head">
			<h2 class="contact-form__title"><?php esc_html_e( 'Apply now', 'mcrb' ); ?></h2>
			<p><?php esc_html_e( 'It takes about 5 minutes. * required', 'mcrb' ); ?></p>
		</div>

		<?php if ( 'sent' === $status ) : ?>
			<?php
			// For Google Tag Manager (main.js part 10): the role title only
			// (from ?mcrb_jr=, the role's number on this page), no personal data.
			$mcrb_ri   = isset( $_GET['mcrb_jr'] ) ? absint( $_GET['mcrb_jr'] ) : -1; // phpcs:ignore WordPress.Security.NonceVerification
			$mcrb_role = $mcrb_ri >= 0 && isset( $roles[ $mcrb_ri ] ) ? $roles[ $mcrb_ri ]['title'] : '';
			?>
			<p class="notice notice--ok" id="mcrb-job-success" role="status" data-mcrb-event="job_application" data-mcrb-role="<?php echo esc_attr( $mcrb_role ); ?>"><?php esc_html_e( 'Thank you! Your application has been sent. We read every application and we’ll get back to you.', 'mcrb' ); ?></p>
		<?php elseif ( 'missing' === $status ) : ?>
			<p class="notice notice--error" role="alert"><?php esc_html_e( 'Please fill in every field marked * and tick both boxes at the end.', 'mcrb' ); ?></p>
		<?php elseif ( 'wait' === $status ) : ?>
			<p class="notice notice--error" role="alert"><?php esc_html_e( 'You just sent an application. Please wait 30 seconds before sending another one.', 'mcrb' ); ?></p>
		<?php elseif ( 'error' === $status ) : ?>
			<p class="notice notice--error" role="alert">
				<?php
				/* translators: %s: email address. */
				echo esc_html( sprintf( __( 'Sorry, the application could not be sent. Please try again or email us at %s.', 'mcrb' ), $email ) );
				?>
			</p>
		<?php endif; ?>

		<input type="hidden" name="action" value="mcrb_apply">
		<input type="hidden" name="mcrb_ts" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="mcrb_page" value="<?php echo esc_attr( $post_id ); ?>">
		<input type="hidden" name="mcrb_back" value="<?php echo esc_url( get_permalink( $post_id ) ?: home_url( '/' ) ); ?>">

		<div class="field--hp" aria-hidden="true">
			<label for="apply-website"><?php esc_html_e( 'Leave this empty', 'mcrb' ); ?></label>
			<input type="text" id="apply-website" name="mcrb_website" tabindex="-1" autocomplete="off">
		</div>

		<div class="form-grid">
			<div class="field">
				<label for="apply-name"><?php esc_html_e( 'Full name *', 'mcrb' ); ?></label>
				<input type="text" id="apply-name" name="mcrb_name" required maxlength="100" autocomplete="name">
			</div>
			<div class="field">
				<label for="apply-email"><?php esc_html_e( 'Email *', 'mcrb' ); ?></label>
				<input type="email" id="apply-email" name="mcrb_email" required maxlength="150" autocomplete="email">
			</div>
			<div class="field">
				<label for="apply-phone"><?php esc_html_e( 'Phone with country code *', 'mcrb' ); ?></label>
				<div class="field__phone">
					<select name="mcrb_code" aria-label="<?php esc_attr_e( 'Country code', 'mcrb' ); ?>">
						<?php foreach ( mcrb_contact_country_codes() as $mcrb_code ) : ?>
							<option value="<?php echo esc_attr( $mcrb_code ); ?>"><?php echo esc_html( $mcrb_code ); ?></option>
						<?php endforeach; ?>
					</select>
					<input type="tel" id="apply-phone" name="mcrb_phone" required maxlength="30" autocomplete="tel-national">
				</div>
			</div>
			<div class="field">
				<label for="apply-nationality"><?php esc_html_e( 'Nationality *', 'mcrb' ); ?></label>
				<input type="text" id="apply-nationality" name="mcrb_nationality" required maxlength="60">
			</div>
		</div>

		<?php mcrb_jobs_radios( 'mcrb_bangkok', __( 'Living in Bangkok now? *', 'mcrb' ), mcrb_jobs_yes_no() ); ?>

		<div class="field">
			<label for="apply-role"><?php esc_html_e( 'Role *', 'mcrb' ); ?></label>
			<select id="apply-role" name="mcrb_role" required>
				<?php if ( count( $roles ) > 1 ) : ?>
					<option value=""><?php esc_html_e( 'Choose a role', 'mcrb' ); ?></option>
				<?php endif; ?>
				<?php foreach ( $roles as $mcrb_i => $mcrb_role ) : ?>
					<option value="<?php echo esc_attr( $mcrb_i ); ?>"><?php echo esc_html( $mcrb_role['label'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="field">
			<label for="apply-cv"><?php esc_html_e( 'Link to CV or LinkedIn / Google Drive', 'mcrb' ); ?> <span class="field__optional"><?php esc_html_e( '(optional)', 'mcrb' ); ?></span></label>
			<input type="url" id="apply-cv" name="mcrb_cv" maxlength="500" placeholder="https://" inputmode="url" aria-describedby="apply-cv-note">
			<p class="field__note" id="apply-cv-note">
				<?php esc_html_e( 'No CV link? Email it to', 'mcrb' ); ?>
				<a class="email" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo mcrb_email_html( $email ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped, <wbr> only. ?></a>.
			</p>
		</div>

		<div class="field">
			<label for="apply-why"><?php esc_html_e( 'Why do you want to work with us? *', 'mcrb' ); ?></label>
			<textarea id="apply-why" name="mcrb_why" rows="4" required maxlength="3000"></textarea>
		</div>
		<div class="field">
			<label for="apply-skills"><?php esc_html_e( 'Your skills and experience *', 'mcrb' ); ?></label>
			<textarea id="apply-skills" name="mcrb_skills" rows="4" required maxlength="3000"></textarea>
		</div>
		<div class="field">
			<label for="apply-languages"><?php esc_html_e( 'Languages you speak *', 'mcrb' ); ?></label>
			<input type="text" id="apply-languages" name="mcrb_languages" required maxlength="200">
		</div>

		<?php mcrb_jobs_radios( 'mcrb_permit', __( 'Allowed to work in Thailand? *', 'mcrb' ), mcrb_jobs_yes_no( true ) ); ?>

		<div class="consents">
			<label class="consent">
				<input type="checkbox" name="mcrb_consent_true" value="1" required>
				<span><?php esc_html_e( 'The information I gave is correct. *', 'mcrb' ); ?></span>
			</label>
			<label class="consent">
				<input type="checkbox" name="mcrb_consent_contact" value="1" required>
				<span><?php esc_html_e( 'You can contact me about this application by email, phone or WhatsApp. *', 'mcrb' ); ?></span>
			</label>
		</div>

		<button type="submit" class="btn btn--primary btn--block btn--lg"><?php esc_html_e( 'Send my application', 'mcrb' ); ?></button>
	</form>
	<?php
}

/* -------------------------------------------------------------------------
 * Sending
 * ---------------------------------------------------------------------- */

add_action( 'admin_post_nopriv_mcrb_apply', 'mcrb_handle_job_application' );
add_action( 'admin_post_mcrb_apply', 'mcrb_handle_job_application' );
/**
 * Validates, saves and emails an application, then redirects back.
 */
function mcrb_handle_job_application() {
	// phpcs:disable WordPress.Security.NonceVerification -- no nonce on purpose, see file header.
	$back = isset( $_POST['mcrb_back'] ) ? esc_url_raw( wp_unslash( $_POST['mcrb_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );

	// $role_i: the role's number, for the tracking event (no personal data).
	$redirect = static function ( $status, $role_i = -1 ) use ( $back ) {
		$args = array( 'mcrb_apply' => $status );
		if ( $role_i >= 0 ) {
			$args['mcrb_jr'] = (int) $role_i;
		}
		wp_safe_redirect( add_query_arg( $args, $back ) . '#apply-form' );
		exit;
	};

	// Bots fill the honeypot or submit in under 3 seconds: pretend it worked.
	$ts = isset( $_POST['mcrb_ts'] ) ? (int) $_POST['mcrb_ts'] : 0;
	if ( ! empty( $_POST['mcrb_website'] ) || ( time() - $ts ) < 3 ) {
		$redirect( 'sent' );
	}

	$text = static function ( $key, $max = 200 ) {
		return mb_substr( sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) ), 0, $max );
	};
	$long = static function ( $key ) {
		return mb_substr( sanitize_textarea_field( wp_unslash( $_POST[ $key ] ?? '' ) ), 0, 3000 );
	};
	$pick = static function ( $key, $choices ) {
		$value = sanitize_key( wp_unslash( $_POST[ $key ] ?? '' ) );
		return $choices[ $value ] ?? '';
	};

	$name        = $text( 'mcrb_name', 100 );
	$email       = sanitize_email( wp_unslash( $_POST['mcrb_email'] ?? '' ) );
	$code        = $text( 'mcrb_code', 6 );
	$phone       = $text( 'mcrb_phone', 30 );
	$nationality = $text( 'mcrb_nationality', 60 );
	$bangkok     = $pick( 'mcrb_bangkok', mcrb_jobs_yes_no() );
	$permit      = $pick( 'mcrb_permit', mcrb_jobs_yes_no( true ) );
	$languages   = $text( 'mcrb_languages', 200 );
	$why         = $long( 'mcrb_why' );
	$skills      = $long( 'mcrb_skills' );
	$consents    = ! empty( $_POST['mcrb_consent_true'] ) && ! empty( $_POST['mcrb_consent_contact'] );

	// Role: an index into the roles of the page the form was on.
	$page_id = absint( $_POST['mcrb_page'] ?? 0 );
	$roles   = wp_list_pluck( mcrb_jobs_roles( 'page' === get_post_type( $page_id ) ? $page_id : 0 ), 'label' );
	$role_i  = isset( $_POST['mcrb_role'] ) && is_numeric( $_POST['mcrb_role'] ) ? (int) $_POST['mcrb_role'] : -1;
	$role    = $roles[ $role_i ] ?? '';

	// CV link: http(s) only; "linkedin.com/in/…" gets https:// added.
	$cv = trim( sanitize_text_field( wp_unslash( $_POST['mcrb_cv'] ?? '' ) ) );
	if ( '' !== $cv && ! preg_match( '#^https?://#i', $cv ) ) {
		$cv = 'https://' . ltrim( $cv, '/' );
	}
	$cv = '' !== $cv ? esc_url_raw( mb_substr( $cv, 0, 500 ), array( 'http', 'https' ) ) : '';
	// phpcs:enable

	if ( ! in_array( $code, mcrb_contact_country_codes(), true ) ) {
		$code = '';
	}
	if ( '' === $name || ! is_email( $email ) || '' === $phone || '' === $nationality || '' === $bangkok || '' === $role
		|| '' === $why || '' === $skills || '' === $languages || '' === $permit || ! $consents ) {
		$redirect( 'missing' );
	}

	// One application per 30 s per visitor (IP is hashed, never stored as-is).
	$key = 'mcrb_jf_' . md5( mcrb_visitor_ip() . wp_salt() );
	if ( get_transient( $key ) ) {
		$redirect( 'wait' );
	}
	set_transient( $key, 1, 30 );

	$fields = array(
		__( 'Full name', 'mcrb' )                      => $name,
		__( 'Email', 'mcrb' )                          => $email,
		__( 'Phone', 'mcrb' )                          => trim( $code . ' ' . $phone ),
		__( 'Nationality', 'mcrb' )                    => $nationality,
		__( 'Living in Bangkok now?', 'mcrb' )         => $bangkok,
		__( 'Role', 'mcrb' )                           => $role,
		__( 'CV / LinkedIn / Google Drive', 'mcrb' )   => '' !== $cv ? $cv : '-',
		__( 'Languages', 'mcrb' )                      => $languages,
		__( 'Allowed to work in Thailand?', 'mcrb' )   => $permit,
		__( 'Why do you want to work with us?', 'mcrb' ) => $why,
		__( 'Skills and experience', 'mcrb' )          => $skills,
		__( 'Consents', 'mcrb' )                       => __( 'Information correct: yes · OK to contact: yes', 'mcrb' ),
	);

	// 1. Save it first, so nothing is lost if the email fails.
	// Slashed: wp_insert_post() and update_post_meta() unslash their input.
	$entry = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => MCRB_APPLICATION_TYPE,
				'post_status'  => 'private',
				/* translators: 1: applicant name, 2: role. */
				'post_title'   => sprintf( __( '%1$s · %2$s', 'mcrb' ), $name, $role ),
				'post_content' => '',
				'meta_input'   => array(
					'_mcrb_app_fields' => $fields,
					'_mcrb_app_email'  => $email,
					'_mcrb_app_role'   => $role,
					'_mcrb_app_page'   => $back,
					'_mcrb_app_mailed' => 0,
				),
			)
		),
		true
	);
	$entry = is_wp_error( $entry ) ? 0 : (int) $entry;

	// 2. Email.
	$lines = array();
	foreach ( $fields as $label => $value ) {
		$lines[] = false !== strpos( $value, "\n" ) || mb_strlen( $value ) > 80 ? "\n" . $label . ":\n" . $value . "\n" : $label . ': ' . $value;
	}
	$lines[] = '';
	$lines[] = __( 'Page:', 'mcrb' ) . ' ' . $back;
	if ( $entry ) {
		$lines[] = __( 'Saved in wp-admin → Applications:', 'mcrb' ) . ' ' . admin_url( 'post.php?post=' . $entry . '&action=edit' );
	}
	/* translators: 1: applicant name, 2: role. */
	$subject = sprintf( __( '[Website] Job application: %1$s (%2$s)', 'mcrb' ), $name, $role );
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', ',', ';' ), '', $name ) . ' <' . $email . '>' );
	$mailed  = wp_mail( mcrb_jobs_email(), $subject, implode( "\n", $lines ), $headers );

	if ( $entry && $mailed ) {
		update_post_meta( $entry, '_mcrb_app_mailed', 1 );
	}
	$redirect( $entry || $mailed ? 'sent' : 'error', $entry || $mailed ? $role_i : -1 );
}

/* -------------------------------------------------------------------------
 * Applications in wp-admin (private, admins only)
 * ---------------------------------------------------------------------- */

add_action( 'init', 'mcrb_register_application_type' );
/**
 * Registers "Applications": wp-admin only, admins only, no URL, not in
 * search, REST or sitemaps. Entries can be read and deleted, not created
 * by hand.
 */
function mcrb_register_application_type() {
	register_post_type(
		MCRB_APPLICATION_TYPE,
		array(
			'labels'              => array(
				'name'               => __( 'Applications', 'mcrb' ),
				'singular_name'      => __( 'Application', 'mcrb' ),
				'menu_name'          => __( 'Applications', 'mcrb' ),
				'all_items'          => __( 'All applications', 'mcrb' ),
				'edit_item'          => __( 'Application', 'mcrb' ),
				'search_items'       => __( 'Search applications', 'mcrb' ),
				'not_found'          => __( 'No applications yet.', 'mcrb' ),
				'not_found_in_trash' => __( 'No applications in the trash.', 'mcrb' ),
			),
			'description'         => __( 'Job applications sent from the "Work with us" page.', 'mcrb' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => false,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'can_export'          => true,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-id',
			'supports'            => array( 'title' ),
			'map_meta_cap'        => false,
			'capabilities'        => array(
				'edit_post'          => 'manage_options',
				'read_post'          => 'manage_options',
				'delete_post'        => 'manage_options',
				'edit_posts'         => 'manage_options',
				'edit_others_posts'  => 'manage_options',
				'delete_posts'       => 'manage_options',
				'publish_posts'      => 'manage_options',
				'read_private_posts' => 'manage_options',
				'create_posts'       => 'do_not_allow',
			),
		)
	);
}

// Never in a sitemap (WordPress core and Rank Math).
add_filter(
	'wp_sitemaps_post_types',
	static function ( $types ) {
		unset( $types[ MCRB_APPLICATION_TYPE ] );
		return $types;
	}
);
add_filter(
	'rank_math/sitemap/exclude_post_type',
	static function ( $exclude, $type ) {
		return MCRB_APPLICATION_TYPE === $type ? true : $exclude;
	},
	10,
	2
);

add_action( 'add_meta_boxes_' . MCRB_APPLICATION_TYPE, 'mcrb_application_meta_box' );
/**
 * "Application details" box on the entry screen.
 */
function mcrb_application_meta_box() {
	add_meta_box( 'mcrb-application', __( 'Application details', 'mcrb' ), 'mcrb_application_box', MCRB_APPLICATION_TYPE, 'normal', 'high' );
}

/**
 * Prints the application (read only).
 *
 * @param WP_Post $post Entry.
 */
function mcrb_application_box( $post ) {
	$fields = get_post_meta( $post->ID, '_mcrb_app_fields', true );
	$mailed = (int) get_post_meta( $post->ID, '_mcrb_app_mailed', true );
	?>
	<p>
		<?php
		/* translators: %s: date and time. */
		echo esc_html( sprintf( __( 'Received %s.', 'mcrb' ), get_the_date( 'j M Y, H:i', $post ) ) );
		echo ' ';
		echo $mailed ? esc_html__( 'Email sent.', 'mcrb' ) : '<strong>' . esc_html__( 'The email could NOT be sent: this entry is the only copy.', 'mcrb' ) . '</strong>';
		?>
	</p>
	<table class="widefat striped">
		<tbody>
			<?php foreach ( (array) $fields as $mcrb_label => $mcrb_value ) : ?>
				<tr>
					<th scope="row" style="width:28%"><?php echo esc_html( $mcrb_label ); ?></th>
					<td>
						<?php
						if ( is_email( $mcrb_value ) ) {
							printf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . $mcrb_value ), esc_html( $mcrb_value ) );
						} elseif ( preg_match( '#^https?://#i', (string) $mcrb_value ) ) {
							printf( '<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>', esc_url( $mcrb_value ), esc_html( $mcrb_value ) );
						} else {
							echo nl2br( esc_html( (string) $mcrb_value ) );
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

add_filter( 'manage_' . MCRB_APPLICATION_TYPE . '_posts_columns', 'mcrb_application_columns' );
/**
 * List columns: name · role, email, role, email sent, date.
 *
 * @param array $columns Columns.
 * @return array
 */
function mcrb_application_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'] ?? '',
		'title'      => __( 'Applicant', 'mcrb' ),
		'mcrb_email'  => __( 'Email', 'mcrb' ),
		'mcrb_role'   => __( 'Role', 'mcrb' ),
		'mcrb_mailed' => __( 'Email sent', 'mcrb' ),
		'date'       => __( 'Date', 'mcrb' ),
	);
}

add_action( 'manage_' . MCRB_APPLICATION_TYPE . '_posts_custom_column', 'mcrb_application_column', 10, 2 );
/**
 * List column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Entry.
 */
function mcrb_application_column( $column, $post_id ) {
	if ( 'mcrb_email' === $column ) {
		$email = (string) get_post_meta( $post_id, '_mcrb_app_email', true );
		printf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	} elseif ( 'mcrb_role' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_mcrb_app_role', true ) );
	} elseif ( 'mcrb_mailed' === $column ) {
		echo get_post_meta( $post_id, '_mcrb_app_mailed', true ) ? esc_html__( 'Yes', 'mcrb' ) : '<strong>' . esc_html__( 'No', 'mcrb' ) . '</strong>';
	}
}

add_filter( 'post_row_actions', 'mcrb_application_row_actions', 10, 2 );
/**
 * Entries have no front-end view and no Quick Edit.
 *
 * @param array   $actions Row actions.
 * @param WP_Post $post    Post.
 * @return array
 */
function mcrb_application_row_actions( $actions, $post ) {
	if ( MCRB_APPLICATION_TYPE === $post->post_type ) {
		unset( $actions['view'], $actions['inline hide-if-no-js'] );
	}
	return $actions;
}
