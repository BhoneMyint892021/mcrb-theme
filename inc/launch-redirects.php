<?php
/**
 * Tools > "MCRB tools" > "Launch redirects".
 *
 * MCRB (0.5.0): both lists are EMPTY (the project rules rule 1: every URL stays,
 * no redirect without the client's OK; emptying approved by client, 23 Nov 2026,
 * in mcrb-theme only: the MRB repo is never touched). The code is MRB's,
 * kept for launch.
 *
 * A fixed list of old pages (duplicates, old bikes, old landing pages, the
 * old blog) → their new page. Nothing happens until rows are ticked and
 * "Create selected" is clicked. For each created row, through the
 * Redirection plugin's own API (Red_Item::create), in its "Redirections"
 * group:
 * - a 301 for the path, with and without the trailing slash (Redirection's
 *   "ignore trailing slash" flag, case ignored, query string passed on);
 * - a 301 regex for the same path with a language prefix
 *   (/th/…, /fr/… … /my/…, TranslatePress) → the target with that prefix;
 * - the old page is set to Draft (never trashed).
 * The row then shows "Done" and an Undo button (deletes those redirects,
 * publishes the page again). A row whose source already has a redirect is
 * skipped and shows it. Existing redirects are never changed.
 *
 * Admins only, nonce-protected, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Language prefixes of the site (TranslatePress: English + Thai). */
define( 'MCRB_LANG_PREFIXES', 'th' );

/** Option holding what this tool created: source => [ids, page, status]. */
define( 'MCRB_REDIRECTS_OPTION', 'mcrb_launch_redirects' );

/**
 * The launch redirects: source path => target path.
 *
 * @return array<string,string>
 */
function mcrb_launch_redirect_rows() {
	// MCRB: empty (0.5.0). MRB's list redirected the 3 electric scooter
	// pages and the old bike pages (Fino, TTX, KSR, ZL 250), which MCRB
	// keeps at their URLs (the project rules rule 1: no redirect without the client's OK).
	// Add rows here only with the client's written OK.
	return array();
}

/**
 * Regex rows: pattern => target. The removed TranslatePress languages
 * (/fr/, /de/rent-honda-click-in-bangkok/, with or without the end slash)
 * go to the same path without the prefix. The existing 410 rule (e.g.
 * /fr/product/…) must stay before it in Redirection, so it still wins.
 *
 * @return array<string,string>
 */
function mcrb_launch_regex_rows() {
	// MCRB: empty (0.5.0). Other-language URLs (/fr/, /de/ …) are not
	// redirected or deleted until client decides (the project rules section 6.4).
	return array();
}

/**
 * Is the Redirection plugin loaded?
 *
 * @return bool
 */
function mcrb_redirection_ready() {
	return class_exists( 'Red_Item' ) && class_exists( 'Red_Group' );
}

/**
 * ID of Redirection's "Redirections" group, or 0.
 *
 * @return int
 */
function mcrb_redirection_group() {
	global $wpdb;
	$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$wpdb->prefix}redirection_groups WHERE name = %s ORDER BY id LIMIT 1", 'Redirections' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	return ( $id && false !== Red_Group::get( $id ) ) ? $id : 0;
}

/**
 * Language regex of a source path: "^/(th|fr|…)/honda-adv-350/?$".
 *
 * @param string $source Source path.
 * @return string
 */
function mcrb_redirect_lang_regex( $source ) {
	$path = trim( $source, '/' );
	return '^/(' . MCRB_LANG_PREFIXES . ')/' . preg_quote( $path ) . '/?$';
}

/**
 * Redirects that already exist for a source (plain or language regex).
 *
 * @param string $source Source path.
 * @return array<int,array{id:int,url:string,target:string,status:string}>
 */
function mcrb_redirect_existing( $source ) {
	global $wpdb;
	if ( isset( mcrb_launch_regex_rows()[ $source ] ) ) {
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, url, action_data, status FROM {$wpdb->prefix}redirection_items WHERE url = %s", $source ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$out  = array();
		foreach ( (array) $rows as $row ) {
			$data  = maybe_unserialize( $row->action_data );
			$out[] = array(
				'id'     => (int) $row->id,
				'url'    => (string) $row->url,
				'target' => is_array( $data ) ? (string) ( $data['url'] ?? '' ) : (string) $data,
				'status' => (string) $row->status,
			);
		}
		return $out;
	}
	$match = class_exists( 'Red_Url_Match' ) ? ( new Red_Url_Match( $source ) )->get_url() : strtolower( untrailingslashit( $source ) );
	$rows  = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT id, url, action_data, status FROM {$wpdb->prefix}redirection_items WHERE match_url IN (%s, %s) OR url IN (%s, %s, %s)",
			$match,
			untrailingslashit( $match ),
			trailingslashit( $source ),
			untrailingslashit( $source ),
			mcrb_redirect_lang_regex( $source )
		)
	);
	$out   = array();
	foreach ( (array) $rows as $row ) {
		$data   = maybe_unserialize( $row->action_data );
		$out[]  = array(
			'id'     => (int) $row->id,
			'url'    => (string) $row->url,
			'target' => is_array( $data ) ? (string) ( $data['url'] ?? '' ) : (string) $data,
			'status' => (string) $row->status,
		);
	}
	return $out;
}

/**
 * The old page of a source path (any status except trash), or null.
 *
 * @param string $source Source path.
 * @return WP_Post|null
 */
function mcrb_redirect_page( $source ) {
	$page = get_page_by_path( trim( $source, '/' ) );
	return ( $page && 'trash' !== $page->post_status ) ? $page : null;
}

/**
 * Does the target exist ("/" always; else a published page)?
 *
 * @param string $target Target path.
 * @return bool
 */
function mcrb_redirect_target_ok( $target ) {
	if ( '/' === $target ) {
		return true;
	}
	$page = get_page_by_path( trim( $target, '/' ) );
	return $page && 'publish' === $page->post_status;
}

/**
 * Creates the redirects of one row and sets the old page to Draft.
 *
 * @param string $source Source path.
 * @param string $target Target path.
 * @param int    $group  Redirection group ID.
 * @return string Result line.
 */
function mcrb_redirect_create( $source, $target, $group ) {
	$done = (array) get_option( MCRB_REDIRECTS_OPTION, array() );
	if ( isset( $done[ $source ] ) ) {
		return sprintf( /* translators: %s: path. */ __( '%s: already done.', 'mcrb' ), $source );
	}
	$existing = mcrb_redirect_existing( $source );
	if ( $existing ) {
		return sprintf( /* translators: 1: path, 2: redirect IDs. */ __( '%1$s: skipped, a redirect already exists (#%2$s).', 'mcrb' ), $source, implode( ', #', wp_list_pluck( $existing, 'id' ) ) );
	}
	if ( isset( mcrb_launch_regex_rows()[ $source ] ) ) {
		return mcrb_redirect_create_regex( $source, $target, $group, $done );
	}
	if ( ! mcrb_redirect_target_ok( $target ) ) {
		return sprintf( /* translators: 1: path, 2: target. */ __( '%1$s: skipped, the target %2$s is not a published page.', 'mcrb' ), $source, $target );
	}
	$base = array(
		'group_id'    => $group,
		'match_type'  => 'url',
		'action_type' => 'url',
		'action_code' => 301,
		'title'       => __( 'MCRB launch redirect', 'mcrb' ),
	);
	$plain = Red_Item::create(
		$base + array(
			'url'         => $source,
			'regex'       => 0,
			'match_data'  => array(
				'source' => array(
					'flag_regex'    => false,
					'flag_trailing' => true, // With and without the end slash.
					'flag_case'     => true,
					'flag_query'    => 'pass',
				),
			),
			'action_data' => array( 'url' => $target ),
		)
	);
	if ( is_wp_error( $plain ) ) {
		return sprintf( /* translators: 1: path, 2: error. */ __( '%1$s: not created (%2$s).', 'mcrb' ), $source, $plain->get_error_message() );
	}
	$ids  = array( (int) $plain->get_id() );
	$lang = Red_Item::create(
		$base + array(
			'url'         => mcrb_redirect_lang_regex( $source ),
			'regex'       => 1,
			'match_data'  => array(
				'source' => array(
					'flag_regex' => true,
					'flag_case'  => true,
					'flag_query' => 'pass',
				),
			),
			'action_data' => array( 'url' => '/$1' . ( '/' === $target ? '/' : $target ) ),
		)
	);
	$note = '';
	if ( is_wp_error( $lang ) ) {
		$note = ' ' . sprintf( /* translators: %s: error. */ __( 'Language redirect not created (%s).', 'mcrb' ), $lang->get_error_message() );
	} else {
		$ids[] = (int) $lang->get_id();
	}

	$page   = mcrb_redirect_page( $source );
	$status = $page ? $page->post_status : '';
	if ( $page && 'draft' !== $page->post_status ) {
		wp_update_post(
			array(
				'ID'          => $page->ID,
				'post_status' => 'draft',
			)
		);
	}
	$done[ $source ] = array(
		'ids'    => $ids,
		'page'   => $page ? (int) $page->ID : 0,
		'status' => $status,
		'target' => $target,
	);
	update_option( MCRB_REDIRECTS_OPTION, $done, false );
	return sprintf( /* translators: 1: path, 2: target. */ __( '%1$s → %2$s: done.', 'mcrb' ), $source, $target ) . ( $page ? ' ' . __( 'Old page set to Draft.', 'mcrb' ) : '' ) . $note;
}

/**
 * Creates a regex row (one 301, no page to draft).
 *
 * @param string $source Regex.
 * @param string $target Target with $1.
 * @param int    $group  Redirection group ID.
 * @param array  $done   Rows done so far (option).
 * @return string Result line.
 */
function mcrb_redirect_create_regex( $source, $target, $group, $done ) {
	$item = Red_Item::create(
		array(
			'group_id'    => $group,
			'match_type'  => 'url',
			'action_type' => 'url',
			'action_code' => 301,
			'title'       => false !== strpos( $source, 'blog-2' ) ? __( 'MCRB launch redirect: Thai old blog page', 'mcrb' ) : __( 'MCRB launch redirect: removed languages', 'mcrb' ),
			'url'         => $source,
			'regex'       => 1,
			'match_data'  => array(
				'source' => array(
					'flag_regex' => true,
					'flag_case'  => true,
				),
			),
			'action_data' => array( 'url' => $target ),
		)
	);
	if ( is_wp_error( $item ) ) {
		return sprintf( /* translators: 1: pattern, 2: error. */ __( '%1$s: not created (%2$s).', 'mcrb' ), $source, $item->get_error_message() );
	}
	$done[ $source ] = array(
		'ids'    => array( (int) $item->get_id() ),
		'page'   => 0,
		'status' => '',
		'target' => $target,
	);
	update_option( MCRB_REDIRECTS_OPTION, $done, false );
	return sprintf( /* translators: 1: pattern, 2: target. */ __( '%1$s → %2$s: done. Check in Tools → Redirection that the 410 rule is above the language rules.', 'mcrb' ), $source, $target );
}

/**
 * Undo of one row: deletes its redirects, publishes the page again.
 *
 * @param string $source Source path.
 * @return string Result line.
 */
function mcrb_redirect_undo( $source ) {
	$done = (array) get_option( MCRB_REDIRECTS_OPTION, array() );
	if ( ! isset( $done[ $source ] ) ) {
		return sprintf( /* translators: %s: path. */ __( '%s: nothing to undo.', 'mcrb' ), $source );
	}
	foreach ( (array) $done[ $source ]['ids'] as $id ) {
		$item = Red_Item::get_by_id( (int) $id );
		if ( $item ) {
			$item->delete();
		}
	}
	$page_id = (int) $done[ $source ]['page'];
	$status  = (string) $done[ $source ]['status'];
	if ( $page_id && get_post( $page_id ) && '' !== $status && 'draft' !== $status ) {
		wp_update_post(
			array(
				'ID'          => $page_id,
				'post_status' => $status,
			)
		);
	}
	unset( $done[ $source ] );
	update_option( MCRB_REDIRECTS_OPTION, $done, false );
	return sprintf( /* translators: %s: path. */ __( '%s: undone (redirects deleted, page published again).', 'mcrb' ), $source );
}

/**
 * Handles the section's buttons (called by the Tools page).
 *
 * @return string[] Result lines.
 */
function mcrb_launch_redirects_handle() {
	if ( ! isset( $_POST['mcrb_redirects_create'] ) && ! isset( $_POST['mcrb_redirect_undo'] ) ) {
		return array();
	}
	check_admin_referer( 'mcrb_launch_redirects', 'mcrb_redirects_nonce' );
	if ( ! mcrb_redirection_ready() ) {
		return array( __( 'The Redirection plugin is not active: nothing was done.', 'mcrb' ) );
	}
	$rows = mcrb_launch_redirect_rows() + mcrb_launch_regex_rows();
	if ( isset( $_POST['mcrb_redirect_undo'] ) ) {
		$source = sanitize_text_field( wp_unslash( $_POST['mcrb_redirect_undo'] ) );
		return isset( $rows[ $source ] ) ? array( mcrb_redirect_undo( $source ) ) : array();
	}
	$group = mcrb_redirection_group();
	if ( ! $group ) {
		return array( __( 'Redirection group "Redirections" not found: nothing was done.', 'mcrb' ) );
	}
	$lines = array();
	foreach ( (array) wp_unslash( $_POST['mcrb_redirect'] ?? array() ) as $source ) {
		$source = sanitize_text_field( $source );
		if ( isset( $rows[ $source ] ) ) {
			$lines[] = mcrb_redirect_create( $source, $rows[ $source ], $group );
		}
	}
	return $lines ? $lines : array( __( 'No row ticked: nothing was done.', 'mcrb' ) );
}

/**
 * The section on the Tools page.
 *
 * @param string[] $lines Result lines of the last action.
 */
function mcrb_launch_redirects_section( $lines ) {
	$ready = mcrb_redirection_ready();
	$done  = (array) get_option( MCRB_REDIRECTS_OPTION, array() );
	?>
	<hr>
	<h2 id="mcrb-launch-redirects"><?php esc_html_e( 'Launch redirects', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'Old pages → their new page, with the Redirection plugin (group "Redirections"). For each ticked row: a 301 for the path with and without the end slash, a 301 for the same path with a language prefix (/th/, /fr/ … /my/ → the target with that prefix), and the old page is set to Draft (not trashed). Rows that already have a redirect are skipped. Existing redirects are never changed. Each done row has an Undo button.', 'mcrb' ); ?></p>
	<?php if ( ! $ready ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'The Redirection plugin is not active.', 'mcrb' ); ?></p></div>
	<?php elseif ( ! mcrb_redirection_group() ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'Redirection group "Redirections" not found.', 'mcrb' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $lines ) : ?>
		<div class="notice notice-info inline">
			<?php foreach ( $lines as $mcrb_line ) : ?>
				<p><?php echo esc_html( $mcrb_line ); ?></p>
			<?php endforeach; ?>
			<p><strong><?php esc_html_e( 'Purge Breeze + Varnish + Object Cache now.', 'mcrb' ); ?></strong></p>
		</div>
	<?php endif; ?>
	<form method="post" action="#mcrb-launch-redirects">
		<?php wp_nonce_field( 'mcrb_launch_redirects', 'mcrb_redirects_nonce' ); ?>
		<table class="widefat striped">
			<thead>
				<tr>
					<td class="check-column"></td>
					<th><?php esc_html_e( 'Old URL', 'mcrb' ); ?></th>
					<th><?php esc_html_e( 'New URL', 'mcrb' ); ?></th>
					<th><?php esc_html_e( 'Old page', 'mcrb' ); ?></th>
					<th><?php esc_html_e( 'Status', 'mcrb' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( mcrb_launch_redirect_rows() + mcrb_launch_regex_rows() as $mcrb_source => $mcrb_target ) : ?>
					<?php
					$mcrb_regex    = isset( mcrb_launch_regex_rows()[ $mcrb_source ] );
					$mcrb_done     = isset( $done[ $mcrb_source ] );
					$mcrb_existing = ( $ready && ! $mcrb_done ) ? mcrb_redirect_existing( $mcrb_source ) : array();
					$mcrb_page     = $mcrb_regex ? null : mcrb_redirect_page( $mcrb_source );
					$mcrb_target_ok = $mcrb_regex || mcrb_redirect_target_ok( $mcrb_target );
					$mcrb_can      = $ready && ! $mcrb_done && ! $mcrb_existing && $mcrb_target_ok;
					?>
					<tr>
						<th scope="row" class="check-column">
							<?php if ( $mcrb_can ) : ?>
								<input type="checkbox" name="mcrb_redirect[]" value="<?php echo esc_attr( $mcrb_source ); ?>" aria-label="<?php echo esc_attr( $mcrb_source ); ?>">
							<?php endif; ?>
						</th>
						<td><code><?php echo esc_html( $mcrb_source ); ?></code></td>
						<td><code><?php echo esc_html( $mcrb_target ); ?></code><?php echo $mcrb_target_ok ? '' : ' <strong>' . esc_html__( '(not a published page)', 'mcrb' ) . '</strong>'; ?></td>
						<td>
							<?php if ( $mcrb_regex ) : ?>
								<span class="description"><?php echo false !== strpos( $mcrb_source, 'blog-2' ) ? esc_html__( 'Regex: the old blog page in Thai → the Thai blog.', 'mcrb' ) : esc_html__( 'Regex: every URL of the removed languages (fr, es, de, it, hi, ar, my) → the same path without the prefix. Keep the 410 rule above it.', 'mcrb' ); ?></span>
							<?php elseif ( $mcrb_page ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $mcrb_page->ID ) ); ?>"><?php echo esc_html( get_the_title( $mcrb_page ) ?: $mcrb_page->post_name ); ?></a>
								<span class="description">(<?php echo esc_html( get_post_status_object( $mcrb_page->post_status )->label ?? $mcrb_page->post_status ); ?>)</span>
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
						<td>
							<?php if ( $mcrb_done ) : ?>
								<strong><?php esc_html_e( 'Done', 'mcrb' ); ?></strong>
								<span class="description">(#<?php echo esc_html( implode( ', #', (array) $done[ $mcrb_source ]['ids'] ) ); ?>)</span>
								<button type="submit" class="button button-small" name="mcrb_redirect_undo" value="<?php echo esc_attr( $mcrb_source ); ?>"><?php esc_html_e( 'Undo', 'mcrb' ); ?></button>
							<?php elseif ( $mcrb_existing ) : ?>
								<?php esc_html_e( 'Skipped, a redirect exists:', 'mcrb' ); ?>
								<?php foreach ( $mcrb_existing as $mcrb_item ) : ?>
									<br><span class="description">#<?php echo esc_html( $mcrb_item['id'] . ' ' . $mcrb_item['url'] . ' → ' . $mcrb_item['target'] . ( 'enabled' !== $mcrb_item['status'] ? ' (' . $mcrb_item['status'] . ')' : '' ) ); ?></span>
								<?php endforeach; ?>
							<?php else : ?>
								<?php esc_html_e( 'Not created', 'mcrb' ); ?>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p><?php submit_button( __( 'Create selected', 'mcrb' ), 'primary', 'mcrb_redirects_create', false, $ready ? array() : array( 'disabled' => 'disabled' ) ); ?></p>
	</form>
	<?php
}
