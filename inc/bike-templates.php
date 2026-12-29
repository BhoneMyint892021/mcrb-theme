<?php
/**
 * Tools > "MCRB tools" > "Step 4 page templates" (step 4 parts 2–4):
 * - the 22 bike pages of mcrb_import_rows(): "Bike page";
 * - the 3 electric scooter pages and the 5 old bike pages not in the
 *   fleet (Fino, TTX, old Mio, KSR, ZL 250): "Bike page", shown in "not
 *   available" mode (mcrb_unavailable_page());
 * - Our Motorcycles (/motorcycle-rental-in-bangkok/, "all"), its big
 *   scooter child, /automatic-scooter/, /city-bikes/ and /touring-bikes/:
 *   "Bike category" + "Bikes shown".
 * Preview (page, now, after), Apply (old template and "Bikes shown" saved
 * in the option first), Undo (puts them back). Only the template (and that
 * value) changes: text, title, slug and SEO meta are not touched (rules 1,
 * 3).
 *
 * The bike page shows every old word (keep_words, inc/content-cleaner.php)
 * and the old homepage tagline (mcrb_homepage_tagline()). Check each page
 * with Page word check.
 *
 * Admins only, nonce-protected, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Option: page ID => [template, category class (null: none)] before "Apply". */
define( 'MCRB_BIKE_TEMPLATES_BACKUP', 'mcrb_bike_templates_backup' );

/**
 * The step 4 pages and what they get: path => [template, "Bikes shown"
 * class of a category page or '' , group label].
 *
 * @return array<string,array{0:string,1:string,2:string}>
 */
function mcrb_step4_template_rows() {
	$rows = array();
	foreach ( array_keys( mcrb_import_rows() ) as $slug ) {
		$rows[ $slug ] = array( MCRB_BIKE_TEMPLATE, '', __( 'Bike page', 'mcrb' ) );
	}
	foreach ( mcrb_electric_slugs() as $slug ) {
		$rows[ $slug ] = array( MCRB_BIKE_TEMPLATE, '', __( 'Electric: not available', 'mcrb' ) );
	}
	// Old bike pages not in the fleet (client, 23 Nov 2026): not available.
	foreach ( array_keys( mcrb_old_bike_pages() ) as $slug ) {
		$rows[ $slug ] = array( MCRB_BIKE_TEMPLATE, '', __( 'Old bike: not available', 'mcrb' ) );
	}
	// Our Motorcycles (part 4) and the electric group page (client, 23 Nov
	// 2026: category template, "not available" list).
	$rows['motorcycle-rental-in-bangkok']                         = array( MCRB_CATEGORY_TEMPLATE, 'all', __( 'Our Motorcycles', 'mcrb' ) );
	$rows[ 'motorcycle-rental-in-bangkok/' . MCRB_BIG_SCOOTER_SLUG ] = array( MCRB_CATEGORY_TEMPLATE, 'big-scooter', __( 'Category: big scooters', 'mcrb' ) );
	$rows['automatic-scooter']                                    = array( MCRB_CATEGORY_TEMPLATE, 'scooter', __( 'Category: automatic scooters', 'mcrb' ) );
	$rows['city-bikes']                                           = array( MCRB_CATEGORY_TEMPLATE, 'city', __( 'Category: manual bikes', 'mcrb' ) );
	$rows['touring-bikes']                                        = array( MCRB_CATEGORY_TEMPLATE, 'touring', __( 'Category: touring bikes', 'mcrb' ) );
	$rows['motorcycle-rental-in-bangkok/electric-scooter']        = array( MCRB_CATEGORY_TEMPLATE, 'electric', __( 'Electric group: not available', 'mcrb' ) );
	return $rows;
}

/**
 * A page by path, any status but trash, or null.
 *
 * @param string $path Path.
 * @return WP_Post|null
 */
function mcrb_step4_page( $path ) {
	$page = get_page_by_path( $path, OBJECT, 'page' );
	return ( $page instanceof WP_Post && 'trash' !== $page->post_status ) ? $page : null;
}

/**
 * Is the page already set as the row asks?
 *
 * @param WP_Post $page Page.
 * @param array   $row  Row of mcrb_step4_template_rows().
 * @return bool
 */
function mcrb_step4_row_done( $page, $row ) {
	return $row[0] === get_page_template_slug( $page ) && ( '' === $row[1] || $row[1] === (string) get_post_meta( $page->ID, 'mcrb_category_class', true ) );
}

/**
 * Handles "Apply" and "Undo" (called by the Tools page).
 *
 * @return string[] Result lines.
 */
function mcrb_bike_templates_handle() {
	if ( ! isset( $_POST['mcrb_bike_tpl_apply'] ) && ! isset( $_POST['mcrb_bike_tpl_undo'] ) ) {
		return array();
	}
	check_admin_referer( 'mcrb_bike_templates', 'mcrb_bike_tpl_nonce' );
	$backup = get_option( MCRB_BIKE_TEMPLATES_BACKUP, array() );
	$backup = is_array( $backup ) ? $backup : array();
	if ( isset( $_POST['mcrb_bike_tpl_undo'] ) ) {
		if ( ! $backup ) {
			return array( __( 'Nothing to undo.', 'mcrb' ) );
		}
		foreach ( $backup as $id => $old ) {
			$old = is_array( $old ) ? $old : array( 'template' => (string) $old ); // 0.5.1 backups: the template only.
			update_post_meta( (int) $id, '_wp_page_template', '' !== (string) $old['template'] ? $old['template'] : 'default' );
			if ( array_key_exists( 'class', $old ) ) {
				if ( null === $old['class'] ) {
					delete_post_meta( (int) $id, 'mcrb_category_class' );
				} else {
					update_post_meta( (int) $id, 'mcrb_category_class', $old['class'] );
				}
			}
			clean_post_cache( (int) $id );
		}
		delete_option( MCRB_BIKE_TEMPLATES_BACKUP );
		/* translators: %d: pages. */
		return array( sprintf( __( 'Undone: %d pages have their old template back.', 'mcrb' ), count( $backup ) ) );
	}
	$done = 0;
	foreach ( mcrb_step4_template_rows() as $path => $row ) {
		$page = mcrb_step4_page( $path );
		if ( ! $page || mcrb_step4_row_done( $page, $row ) ) {
			continue;
		}
		if ( ! array_key_exists( $page->ID, $backup ) ) {
			$backup[ $page->ID ] = array(
				'template' => (string) get_post_meta( $page->ID, '_wp_page_template', true ),
				'class'    => metadata_exists( 'post', $page->ID, 'mcrb_category_class' ) ? (string) get_post_meta( $page->ID, 'mcrb_category_class', true ) : null,
			);
		}
		update_post_meta( $page->ID, '_wp_page_template', $row[0] );
		if ( '' !== $row[1] ) {
			update_post_meta( $page->ID, 'mcrb_category_class', $row[1] );
		}
		clean_post_cache( $page->ID );
		++$done;
	}
	update_option( MCRB_BIKE_TEMPLATES_BACKUP, $backup, false );
	/* translators: %d: pages. */
	return array( sprintf( __( 'Applied: %d pages changed (old templates saved for Undo).', 'mcrb' ), $done ) );
}

/**
 * The section on the Tools page.
 *
 * @param string[] $lines Result lines of the last action.
 */
function mcrb_bike_templates_section( $lines ) {
	$show   = $lines || isset( $_POST['mcrb_bike_tpl_preview'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view switch.
	$backup = get_option( MCRB_BIKE_TEMPLATES_BACKUP, array() );
	?>
	<hr>
	<h2 id="mcrb-bike-tpl"><?php esc_html_e( 'Step 4 page templates', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'The 22 bike pages get the "Bike page" template (photos, price cards, Book box, Specs, every word of the old text, the old homepage tagline); the 3 electric scooter pages and the 5 old bike pages not in the fleet the same template in "Not available right now" mode (notice + link to the Automatic scooters or Manual bikes page, no prices, no Book); Our Motorcycles and its class pages the "Bike category" template with their "Bikes shown" value. Only the template (and that value) changes: text, title, slug and SEO meta stay. Take a Cloudways backup first, then check each page with Page word check.', 'mcrb' ); ?></p>
	<?php if ( $lines ) : ?>
		<div class="notice notice-info inline">
			<?php foreach ( $lines as $mcrb_line ) : ?>
				<p><?php echo esc_html( $mcrb_line ); ?></p>
			<?php endforeach; ?>
			<p><strong><?php esc_html_e( 'Purge Breeze + Varnish + Object Cache now.', 'mcrb' ); ?></strong></p>
		</div>
	<?php endif; ?>
	<form method="post" action="#mcrb-bike-tpl">
		<?php wp_nonce_field( 'mcrb_bike_templates', 'mcrb_bike_tpl_nonce' ); ?>
		<?php if ( ! $show ) : ?>
			<?php submit_button( __( 'Show step 4 templates preview', 'mcrb' ), 'secondary', 'mcrb_bike_tpl_preview', false ); ?>
		<?php else : ?>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Page', 'mcrb' ); ?></th><th><?php esc_html_e( 'Becomes', 'mcrb' ); ?></th><th><?php esc_html_e( 'Template now', 'mcrb' ); ?></th><th><?php esc_html_e( 'After Apply', 'mcrb' ); ?></th><th><?php esc_html_e( 'Old homepage tagline', 'mcrb' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( mcrb_step4_template_rows() as $mcrb_path => $mcrb_row ) : ?>
						<?php $mcrb_page = mcrb_step4_page( $mcrb_path ); ?>
						<tr>
							<td><code>/<?php echo esc_html( $mcrb_path ); ?>/</code></td>
							<td><?php echo esc_html( $mcrb_row[2] ); ?></td>
							<?php if ( ! $mcrb_page ) : ?>
								<td colspan="3"><strong>✘ <?php esc_html_e( 'page not found', 'mcrb' ); ?></strong></td>
							<?php else : ?>
								<?php $mcrb_now = get_page_template_slug( $mcrb_page ); ?>
								<td><?php echo esc_html( ( $mcrb_now ? $mcrb_now : 'default' ) . ( '' !== $mcrb_row[1] ? ' · ' . (string) get_post_meta( $mcrb_page->ID, 'mcrb_category_class', true ) : '' ) ); ?></td>
								<td><?php echo mcrb_step4_row_done( $mcrb_page, $mcrb_row ) ? '✔ ' . esc_html__( 'already', 'mcrb' ) : esc_html( $mcrb_row[0] . ( '' !== $mcrb_row[1] ? ' · ' . $mcrb_row[1] : '' ) ); ?></td>
								<td><?php echo esc_html( MCRB_BIKE_TEMPLATE === $mcrb_row[0] ? mcrb_homepage_tagline( $mcrb_page ) : '' ); ?></td>
							<?php endif; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p>
				<?php submit_button( __( 'Apply', 'mcrb' ), 'primary', 'mcrb_bike_tpl_apply', false ); ?>
				<?php if ( $backup ) : ?>
					<?php submit_button( __( 'Undo (old templates back)', 'mcrb' ), 'secondary', 'mcrb_bike_tpl_undo', false ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</form>
	<?php
}
