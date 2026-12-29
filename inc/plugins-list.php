<?php
/**
 * Tools > "MCRB tools" > "Plugins list for client" (step 6, rule 16, 0.7.0).
 *
 * Read-only: every installed plugin (active or not) with its version, what
 * it does on MCRB (a short note for the known ones, else the plugin's own
 * description) and what we suggest (keep / ask client), plus every WPCode and
 * Code Snippets snippet with what it holds (tracking IDs, popup code).
 * Nothing is deactivated or deleted here: that happens only with the client's OK
 * (deactivate → test → delete, like MRB). CSV / text export for the report.
 *
 * Admins only, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * What a known plugin does on MCRB: folder => [what it does, suggestion].
 *
 * @return array<string,array{0:string,1:string}>
 */
function mcrb_plugin_notes() {
	$keep = __( 'Keep', 'mcrb' );
	$ask  = __( 'Ask client', 'mcrb' );
	$off  = __( 'Off since setup (Elementor pages converted): delete after launch, with client\'s OK', 'mcrb' );
	return array(
		'elementor'               => array( __( 'Old page builder. The theme no longer uses it.', 'mcrb' ), $off ),
		'elementor-pro'           => array( __( 'Old page builder (Pro). The theme no longer uses it.', 'mcrb' ), $off ),
		'translatepress-multilingual' => array( __( 'Thai version (/th/), free TranslatePress (client\'s Google key in its settings).', 'mcrb' ), $keep ),
		'seo-by-rank-math'        => array( __( 'SEO: titles, meta descriptions, sitemaps, schema, breadcrumbs schema (rule 3: never change its meta).', 'mcrb' ), $keep ),
		'seo-by-rank-math-pro'    => array( __( 'Rank Math Pro.', 'mcrb' ), $ask ),
		'breeze'                  => array( __( 'Cloudways cache (Purge All after each Pull).', 'mcrb' ), $keep ),
		'popup-maker'             => array( __( 'Night bot popup (18:00–09:30 and all day Sunday, Asia/Bangkok; client 27 Nov 2026).', 'mcrb' ), $keep ),
		'wp-whatsapp-chat'        => array( __( 'Social Chat: the floating WhatsApp "Contact Us" button (Thai on /th/ by the theme).', 'mcrb' ), $keep ),
		'advanced-custom-fields'  => array( __( 'Fields of the bike pages and page headers (the theme reads them).', 'mcrb' ), $keep ),
		'advanced-custom-fields-pro' => array( __( 'Fields of the bike pages and page headers (the theme reads them).', 'mcrb' ), $keep ),
		'contact-form-7'          => array( __( 'Old forms. The theme has its own contact form; check that no page still shows a CF7 form.', 'mcrb' ), $ask ),
		'insert-headers-and-footers' => array( __( 'WPCode: code snippets (night bot timer).', 'mcrb' ), $keep ),
		'code-snippets'           => array( __( 'Code Snippets: PHP / JS snippets (see the snippets below).', 'mcrb' ), $ask ),
		'facebook-conversion-pixel' => array( __( 'Pixel Cat: Meta Pixel (see Pages audit → Tracking check).', 'mcrb' ), $ask ),
		'google-site-kit'         => array( __( 'Google Site Kit: Analytics / Search Console tags.', 'mcrb' ), $ask ),
		'duracelltomi-google-tag-manager' => array( __( 'GTM4WP: Google Tag Manager container (tracking events, rule 13).', 'mcrb' ), $ask ),
		'wordfence'               => array( __( 'Security firewall and login protection.', 'mcrb' ), $keep ),
		'wp-mail-smtp'            => array( __( 'Sends the site\'s e-mails (contact form) through SMTP.', 'mcrb' ), $keep ),
		'classic-editor'          => array( __( 'Classic editor for pages.', 'mcrb' ), $ask ),
		'header-footer-elementor' => array( __( 'Elementor add-on (old header / footer).', 'mcrb' ), $off ),
		'essential-addons-for-elementor-lite' => array( __( 'Elementor add-on.', 'mcrb' ), $off ),
		'ultimate-elementor'      => array( __( 'Elementor add-on.', 'mcrb' ), $off ),
		// client, 24 Nov 2026: delete after launch.
		'woocommerce'             => array( __( 'WooCommerce: no shop on MCRB.', 'mcrb' ), __( 'Delete after launch (client, 24 Nov 2026)', 'mcrb' ) ),
		'mailchimp-for-wp'        => array( __( 'MC4WP: old newsletter sign-up.', 'mcrb' ), __( 'Delete after launch (client, 24 Nov 2026)', 'mcrb' ) ),
		'cmb2'                    => array( __( 'CMB2: fields of the old demo pages.', 'mcrb' ), __( 'Delete after launch with the 43 demo pages (client, 24 Nov 2026)', 'mcrb' ) ),
	);
}

/**
 * Every plugin: rows for the table.
 *
 * @return array<int,array{name:string,folder:string,version:string,active:bool,does:string,suggest:string}>
 */
function mcrb_plugins_list() {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	$notes = mcrb_plugin_notes();
	$rows  = array();
	foreach ( get_plugins() as $file => $data ) {
		$folder = false !== strpos( $file, '/' ) ? dirname( $file ) : basename( $file, '.php' );
		$note   = $notes[ $folder ] ?? null;
		if ( ! $note && false !== stripos( $data['Name'] . ' ' . $data['Description'], 'elementor' ) ) {
			$note = array( __( 'Elementor add-on.', 'mcrb' ), $notes['elementor'][1] );
		}
		$rows[] = array(
			'name'    => (string) $data['Name'],
			'folder'  => $folder,
			'version' => (string) $data['Version'],
			'active'  => is_plugin_active( $file ),
			'does'    => $note ? $note[0] : wp_trim_words( wp_strip_all_tags( (string) $data['Description'] ), 25 ),
			'suggest' => $note ? $note[1] : __( 'Ask client (what it does on MCRB is not known yet)', 'mcrb' ),
		);
	}
	usort(
		$rows,
		static function ( $a, $b ) {
			return array( ! $a['active'], strtolower( $a['name'] ) ) <=> array( ! $b['active'], strtolower( $b['name'] ) );
		}
	);
	return $rows;
}

/**
 * What a snippet holds: tracking IDs, popup code.
 *
 * @param string $code Code.
 * @return string
 */
function mcrb_snippet_holds( $code ) {
	$out = array();
	if ( function_exists( 'mcrb_tracking_ids' ) ) {
		$ids = mcrb_tracking_ids( $code );
		foreach ( array( 'meta' => 'Meta Pixel', 'gtm' => 'GTM', 'google' => 'Google tag' ) as $key => $label ) {
			if ( $ids[ $key ] ) {
				$out[] = $label . ' ' . implode( ', ', array_unique( $ids[ $key ] ) );
			}
		}
		if ( ! $out && $ids['code'] ) {
			$out[] = __( 'tracking code (no ID found)', 'mcrb' );
		}
	}
	if ( preg_match( '/popup|pum[-_]|modal|lightbox/i', $code ) ) {
		$out[] = __( 'popup code', 'mcrb' );
	}
	if ( preg_match( '/wa\.me|whatsapp/i', $code ) ) {
		$out[] = 'WhatsApp';
	}
	return $out ? implode( ' · ', $out ) : __( 'other code', 'mcrb' );
}

/**
 * WPCode and Code Snippets snippets: [plugin, title, active, holds, edit link].
 *
 * @return array<int,array{0:string,1:string,2:bool,3:string,4:string}>
 */
function mcrb_snippets_list() {
	global $wpdb;
	$rows = array();
	// WPCode: post type "wpcode" (published = active).
	if ( post_type_exists( 'wpcode' ) || (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'wpcode'" ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $wpdb->get_results( "SELECT ID, post_title, post_status, post_content FROM {$wpdb->posts} WHERE post_type = 'wpcode' AND post_status IN ('publish','draft','private')" ) as $p ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$rows[] = array( 'WPCode', (string) $p->post_title, 'publish' === $p->post_status, mcrb_snippet_holds( (string) $p->post_content ), admin_url( 'admin.php?page=wpcode-snippet-manager&snippet_id=' . (int) $p->ID ) );
		}
	}
	// WPCode global header / footer.
	foreach ( array( 'ihaf_insert_header' => 'WPCode header', 'ihaf_insert_footer' => 'WPCode footer', 'ihaf_insert_body' => 'WPCode body' ) as $option => $label ) {
		$code = (string) get_option( $option, '' );
		if ( '' !== trim( $code ) ) {
			$rows[] = array( 'WPCode', $label, true, mcrb_snippet_holds( $code ), admin_url( 'admin.php?page=wpcode-headers-footers' ) );
		}
	}
	// Code Snippets: table {prefix}snippets.
	$table = $wpdb->prefix . 'snippets';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $wpdb->get_results( 'SELECT id, name, code, active FROM `' . esc_sql( $table ) . '`' ) as $s ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
			$rows[] = array( 'Code Snippets', (string) $s->name, (bool) $s->active, mcrb_snippet_holds( (string) $s->code ), admin_url( 'admin.php?page=edit-snippet&id=' . (int) $s->id ) );
		}
	}
	return $rows;
}

/**
 * The section on the Tools page.
 */
function mcrb_plugins_list_section() {
	$show = isset( $_GET['mcrb_plugins'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view switch.
	?>
	<hr>
	<h2 id="mcrb-plugins"><?php esc_html_e( 'Plugins list for client (rule 16)', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'Every installed plugin with what it does on MCRB and a suggestion, then every WPCode / Code Snippets snippet with what it holds. Read-only: nothing is deactivated or deleted (only with client\'s OK: deactivate → test → delete, like MRB).', 'mcrb' ); ?></p>
	<?php if ( ! $show ) : ?>
		<p><a class="button" href="<?php echo esc_url( add_query_arg( 'mcrb_plugins', 1, admin_url( 'tools.php?page=mcrb-tools' ) ) . '#mcrb-plugins' ); ?>"><?php esc_html_e( 'Show the plugins list', 'mcrb' ); ?></a></p>
		<?php
		return;
	endif;
	$plugins  = mcrb_plugins_list();
	$snippets = mcrb_snippets_list();
	$q        = static function ( $c ) {
		return '"' . str_replace( '"', '""', (string) $c ) . '"';
	};
	$csv      = '"Plugin","Version","Active","What it does on MCRB","Suggestion"' . "\n";
	foreach ( $plugins as $p ) {
		$csv .= implode( ',', array_map( $q, array( $p['name'], $p['version'], $p['active'] ? 'yes' : 'no', $p['does'], $p['suggest'] ) ) ) . "\n";
	}
	$csv .= "\n" . '"Snippet plugin","Snippet","Active","Holds"' . "\n";
	foreach ( $snippets as $s ) {
		$csv .= implode( ',', array_map( $q, array( $s[0], $s[1], $s[2] ? 'yes' : 'no', $s[3] ) ) ) . "\n";
	}
	?>
	<table class="widefat striped">
		<thead><tr><th><?php esc_html_e( 'Plugin', 'mcrb' ); ?></th><th><?php esc_html_e( 'Version', 'mcrb' ); ?></th><th><?php esc_html_e( 'Active', 'mcrb' ); ?></th><th><?php esc_html_e( 'What it does on MCRB', 'mcrb' ); ?></th><th><?php esc_html_e( 'Suggestion', 'mcrb' ); ?></th></tr></thead>
		<tbody>
			<?php foreach ( $plugins as $mcrb_p ) : ?>
				<tr>
					<td><b><?php echo esc_html( $mcrb_p['name'] ); ?></b><br><code><?php echo esc_html( $mcrb_p['folder'] ); ?></code></td>
					<td><?php echo esc_html( $mcrb_p['version'] ); ?></td>
					<td><?php echo $mcrb_p['active'] ? '✔' : '—'; ?></td>
					<td><?php echo esc_html( $mcrb_p['does'] ); ?></td>
					<td><?php echo esc_html( $mcrb_p['suggest'] ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<h3><?php esc_html_e( 'WPCode and Code Snippets', 'mcrb' ); ?> (<?php echo (int) count( $snippets ); ?>)</h3>
	<?php if ( ! $snippets ) : ?>
		<p><?php esc_html_e( 'No snippets found.', 'mcrb' ); ?></p>
	<?php else : ?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Plugin', 'mcrb' ); ?></th><th><?php esc_html_e( 'Snippet', 'mcrb' ); ?></th><th><?php esc_html_e( 'Active', 'mcrb' ); ?></th><th><?php esc_html_e( 'Holds', 'mcrb' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $snippets as $mcrb_s ) : ?>
					<tr><td><?php echo esc_html( $mcrb_s[0] ); ?></td><td><a href="<?php echo esc_url( $mcrb_s[4] ); ?>"><?php echo esc_html( '' !== $mcrb_s[1] ? $mcrb_s[1] : '(no title)' ); ?></a></td><td><?php echo $mcrb_s[2] ? '✔' : '—'; ?></td><td><?php echo esc_html( $mcrb_s[3] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<p><a class="button" download="mcrb-plugins.csv" href="<?php echo esc_attr( 'data:text/csv;charset=utf-8,' . rawurlencode( "\xEF\xBB\xBF" . $csv ) ); ?>"><?php esc_html_e( 'Download CSV', 'mcrb' ); ?></a></p>
	<p><label for="mcrb-plugins-text"><?php esc_html_e( 'Or copy this text:', 'mcrb' ); ?></label></p>
	<textarea id="mcrb-plugins-text" class="large-text code" rows="8" readonly onclick="this.select()"><?php echo esc_textarea( $csv ); ?></textarea>
	<?php
}
