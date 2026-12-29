<?php
/**
 * Tools > "MCRB tools": the tools that are safe on MCRB now.
 *
 * - Contact page template (Preview → Apply → Undo): the contact page
 *   /rent-a-motorcycle-now/ had the old Ireca template "templates/home.php"
 *   (a full-width layout Ireca offered; About Us, Why choose us, Services
 *   and /rent-motorcycle-bangkok/ have it too). It gets the theme's
 *   "Contact page" template. The old value is saved before Apply.
 * - Homepage word check (inc/old-text.php).
 * - Elementor leftovers check (inc/elementor-check.php).
 * - Pages audit (inc/pages-audit.php).
 *
 * The MRB tools (bike import, assign templates, SEO titles, text fixes,
 * Thai glossary…) are in the theme but not on this page yet: each comes
 * back in its step, adapted to MCRB's pages, with Preview → Apply → Undo.
 *
 * Admins only, nonce-protected, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Option holding the contact template backup: [page_id => old template]. */
define( 'MCRB_CONTACT_TEMPLATE_BACKUP', 'mcrb_contact_template_backup' );

add_action(
	'admin_menu',
	function () {
		add_management_page(
			__( 'MCRB tools', 'mcrb' ),
			__( 'MCRB tools', 'mcrb' ),
			'manage_options',
			'mcrb-tools',
			'mcrb_tools_page'
		);
	}
);

/**
 * The contact page (by slug), or null.
 *
 * @return WP_Post|null
 */
function mcrb_tools_contact_page() {
	$page = get_page_by_path( MCRB_CONTACT_SLUG );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Handles the contact template buttons.
 *
 * @return array{mode:string,lines:string[]}|null
 */
function mcrb_contact_template_handle() {
	$mode = '';
	foreach ( array( 'preview', 'apply', 'undo' ) as $m ) {
		if ( isset( $_POST[ 'mcrb_contact_tpl_' . $m ] ) ) {
			$mode = $m;
		}
	}
	if ( '' === $mode ) {
		return null;
	}
	check_admin_referer( 'mcrb_contact_tpl', 'mcrb_contact_tpl_nonce' );
	$page  = mcrb_tools_contact_page();
	$lines = array();
	if ( ! $page ) {
		return array(
			'mode'  => $mode,
			/* translators: %s: slug */
			'lines' => array( sprintf( __( 'Contact page /%s/ not found.', 'mcrb' ), MCRB_CONTACT_SLUG ) ),
		);
	}
	$current = (string) get_post_meta( $page->ID, '_wp_page_template', true );
	$backup  = (array) get_option( MCRB_CONTACT_TEMPLATE_BACKUP, array() );

	if ( 'preview' === $mode ) {
		/* translators: 1: title, 2: URL path, 3: current template, 4: new template. */
		$lines[] = sprintf( __( '%1$s (%2$s): template "%3$s" → "%4$s". Title, URL, text and SEO meta are not changed.', 'mcrb' ), get_the_title( $page ), wp_make_link_relative( get_permalink( $page ) ), '' !== $current ? $current : 'default', MCRB_CONTACT_TEMPLATE );
		if ( MCRB_CONTACT_TEMPLATE === $current ) {
			$lines[] = __( 'No change: the page already has the Contact page template.', 'mcrb' );
		}
	} elseif ( 'apply' === $mode ) {
		if ( MCRB_CONTACT_TEMPLATE === $current ) {
			$lines[] = __( 'No change: the page already has the Contact page template.', 'mcrb' );
		} else {
			$backup[ $page->ID ] = $current; // Saved before the change.
			update_option( MCRB_CONTACT_TEMPLATE_BACKUP, $backup, false );
			update_post_meta( $page->ID, '_wp_page_template', MCRB_CONTACT_TEMPLATE );
			clean_post_cache( $page->ID );
			/* translators: 1: old template, 2: new template. */
			$lines[] = sprintf( __( 'Applied: "%1$s" → "%2$s". Old value saved for Undo. Purge Breeze + Varnish.', 'mcrb' ), '' !== $current ? $current : 'default', MCRB_CONTACT_TEMPLATE );
		}
	} elseif ( 'undo' === $mode ) {
		if ( ! array_key_exists( $page->ID, $backup ) ) {
			$lines[] = __( 'Nothing to undo.', 'mcrb' );
		} else {
			$old = (string) $backup[ $page->ID ];
			if ( '' === $old ) {
				delete_post_meta( $page->ID, '_wp_page_template' );
			} else {
				update_post_meta( $page->ID, '_wp_page_template', $old );
			}
			unset( $backup[ $page->ID ] );
			update_option( MCRB_CONTACT_TEMPLATE_BACKUP, $backup, false );
			clean_post_cache( $page->ID );
			/* translators: %s: template */
			$lines[] = sprintf( __( 'Undone: template back to "%s".', 'mcrb' ), '' !== $old ? $old : 'default' );
		}
	}
	return array(
		'mode'  => $mode,
		'lines' => $lines,
	);
}

/**
 * Prints the contact template section.
 *
 * @param array|null $result Result of mcrb_contact_template_handle().
 */
function mcrb_contact_template_section( $result ) {
	$page    = mcrb_tools_contact_page();
	$backup  = (array) get_option( MCRB_CONTACT_TEMPLATE_BACKUP, array() );
	$current = $page ? (string) get_post_meta( $page->ID, '_wp_page_template', true ) : '';
	?>
	<hr>
	<h2 id="mcrb-contact-template"><?php esc_html_e( 'Contact page template', 'mcrb' ); ?></h2>
	<p>
		<?php
		/* translators: %s: URL path. */
		echo esc_html( sprintf( __( 'Gives the contact page (%s) the theme\'s "Contact page" template. It had "templates/home.php", a template of the old Ireca theme that no longer exists once the MCRB theme is active. Only the template changes: title, URL, text and SEO meta stay.', 'mcrb' ), '/' . MCRB_CONTACT_SLUG . '/' ) );
		?>
	</p>
	<?php if ( $page ) : ?>
		<p><strong><?php esc_html_e( 'Now:', 'mcrb' ); ?></strong> <code><?php echo esc_html( '' !== $current ? $current : 'default' ); ?></code></p>
	<?php endif; ?>
	<form method="post" action="#mcrb-contact-template">
		<?php wp_nonce_field( 'mcrb_contact_tpl', 'mcrb_contact_tpl_nonce' ); ?>
		<?php submit_button( __( 'Preview', 'mcrb' ), 'secondary', 'mcrb_contact_tpl_preview', false ); ?>
		<?php submit_button( __( 'Apply', 'mcrb' ), 'primary', 'mcrb_contact_tpl_apply', false ); ?>
		<?php if ( $page && array_key_exists( $page->ID, $backup ) ) : ?>
			<?php submit_button( __( 'Undo', 'mcrb' ), 'secondary', 'mcrb_contact_tpl_undo', false ); ?>
		<?php endif; ?>
	</form>
	<?php if ( $result ) : ?>
		<div class="notice notice-info inline"><p><?php echo esc_html( implode( ' ', $result['lines'] ) ); ?></p></div>
	<?php endif; ?>
	<?php
}

/**
 * Prints the Tools page.
 */
function mcrb_tools_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do this.', 'mcrb' ) );
	}
	$contact = mcrb_contact_template_handle();
	$reviews = mcrb_home_reviews_handle();
	$bike_tpl = mcrb_bike_templates_handle();
	$step5    = mcrb_step5_handle();

	$elementor = null;
	if ( isset( $_POST['mcrb_elementor_run'] ) ) {
		check_admin_referer( 'mcrb_elementor_check', 'mcrb_elementor_nonce' );
		$elementor = mcrb_elementor_check();
	}
	$bike_data = null;
	if ( isset( $_POST['mcrb_bike_data_apply'] ) || isset( $_POST['mcrb_bike_data_undo'] ) ) {
		check_admin_referer( 'mcrb_bike_data', 'mcrb_bike_data_nonce' );
		if ( isset( $_POST['mcrb_bike_data_undo'] ) ) {
			/* translators: %d: fields. */
			$bike_data = sprintf( __( 'Undone: %d fields restored.', 'mcrb' ), mcrb_bike_data_undo() );
		} else {
			/* translators: %d: fields. */
			$bike_data = sprintf( __( 'Applied: %d fields written (backup saved). Purge Breeze + Varnish + Object Cache.', 'mcrb' ), mcrb_bike_data_apply() );
		}
	}
	$bike_photos = null;
	if ( isset( $_POST['mcrb_bike_photos_apply'] ) || isset( $_POST['mcrb_bike_photos_undo'] ) ) {
		check_admin_referer( 'mcrb_bike_photos', 'mcrb_bike_photos_nonce' );
		if ( isset( $_POST['mcrb_bike_photos_undo'] ) ) {
			/* translators: %d: fields. */
			$bike_photos = sprintf( __( 'Undone: %d photo fields restored.', 'mcrb' ), mcrb_bike_photos_undo() );
		} else {
			/* translators: %d: fields. */
			$bike_photos = sprintf( __( 'Applied: %d photo fields changed (backup saved). Purge Breeze + Varnish + Object Cache.', 'mcrb' ), mcrb_bike_photos_apply() );
		}
	}
	$thai_fix = mcrb_thai_fix_handle();
	$faq_new  = function_exists( 'mcrb_faq_answers_handle' ) ? mcrb_faq_answers_handle() : array(); // 0.7.4: FAQ answers. // 0.6.8: Thai fixes (Preview → Apply → Undo).
	$glossary = null;
	if ( isset( $_POST['mcrb_glossary_run'] ) || isset( $_POST['mcrb_glossary_undo'] ) ) {
		check_admin_referer( 'mcrb_thai_glossary', 'mcrb_glossary_nonce' );
		$glossary = isset( $_POST['mcrb_glossary_undo'] ) ? mcrb_undo_thai_glossary() : mcrb_apply_thai_glossary();
	}
	$audit = null;
	if ( isset( $_POST['mcrb_audit_run'] ) ) {
		check_admin_referer( 'mcrb_pages_audit', 'mcrb_audit_nonce' );
		$audit = mcrb_pages_audit();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MCRB tools', 'mcrb' ); ?></h1>
		<p><?php esc_html_e( 'Staging tools. Every tool that changes content has Preview → Apply → Undo. Take a Cloudways backup before a big Apply.', 'mcrb' ); ?></p>
		<?php
		mcrb_contact_template_section( $contact );
		mcrb_old_text_check_section();
		mcrb_home_reviews_section( $reviews );
		mcrb_page_word_check_section();
		mcrb_bike_templates_section( $bike_tpl );
		mcrb_step5_section( $step5 );
		mcrb_bike_data_section( $bike_data );
		mcrb_bike_photos_section( $bike_photos );
		mcrb_thai_glossary_section( $glossary );
		mcrb_thai_fix_section( $thai_fix );
		mcrb_thai_leftovers_section(); // 0.6.9 (step 6, Thai version): read-only.
		mcrb_elementor_check_section( $elementor );
		mcrb_faq_answers_section( $faq_new ); // 0.7.4 (step 6): MRB answer first, old answer kept.
		mcrb_pages_audit_section( $audit );
		mcrb_url_check_section(); // 0.7.0 (step 6): live vs staging, read-only.
		mcrb_plugins_list_section(); // 0.7.0 (step 6): rule 16, read-only.
		mcrb_find_text_section(); // 0.7.7: find a text everywhere, read-only.
		mcrb_keyword_alt_section(); // 0.9.31: keyword alts, alt today / after, read-only.
		?>
	</div>
	<?php
}
