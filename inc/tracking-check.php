<?php
/**
 * Tools > "MCRB tools" > Pages audit > "Tracking check": every place a
 * Meta Pixel (fbq, fbevents.js, facebook.com/tr) or a Google tag (gtag,
 * Google Tag Manager, Site Kit) can be printed, with the IDs found in it.
 * Nothing is removed: each row has a link to where it is set.
 *
 * Looked at: Pixel Cat's settings (option fca_pc), WPCode snippets (all of
 * them, active or not) and its global header / footer, GTM4WP, Site Kit,
 * every other option holding tracking code (header / footer script
 * options, widgets, theme mods), post content, the theme's own files, and
 * the published Google Tag Manager containers found (they can print a Meta
 * Pixel themselves: a pixel in both Pixel Cat and GTM is printed twice,
 * "Duplicate Pixel ID" in the console).
 *
 * Admins only, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tracking IDs in a text: Meta Pixel, GTM, Google tag / Analytics / Ads.
 *
 * @param string $text Text (HTML, JSON or serialized).
 * @return array{meta:string[],gtm:string[],google:string[],code:bool}
 */
function mcrb_tracking_ids( $text ) {
	$text = str_replace( '\\/', '/', (string) $text );
	$ids  = array(
		'meta'   => array(),
		'gtm'    => array(),
		'google' => array(),
		'code'   => (bool) preg_match( '/fbq\s*\(|fbevents\.js|facebook\.com\/tr|gtag\s*\(|googletagmanager\.com/i', $text ),
	);
	if ( preg_match_all( '/fbq\s*\(\s*\\\\?[\'"]init\\\\?[\'"]\s*,\s*\\\\?[\'"]?(\d{8,20})|facebook\.com\/tr\?id=(\d{8,20})/i', $text, $m ) ) {
		$ids['meta'] = array_merge( $m[1], $m[2] );
	}
	if ( preg_match_all( '/\bGTM-[A-Z0-9]{4,10}\b/', $text, $m ) ) {
		$ids['gtm'] = $m[0];
	}
	if ( preg_match_all( '/\b(?:G-[A-Z0-9]{6,12}|AW-\d{6,12}|UA-\d{4,10}-\d{1,4})\b/', $text, $m ) ) {
		$ids['google'] = $m[0];
	}
	foreach ( array( 'meta', 'gtm', 'google' ) as $key ) {
		$ids[ $key ] = array_values( array_unique( array_filter( $ids[ $key ] ) ) );
	}
	return $ids;
}

/**
 * The places, as rows.
 *
 * @return array<int,array{where:string,status:string,ids:array,edit:string}>
 */
function mcrb_tracking_check() {
	global $wpdb;
	$rows = array();
	$add  = static function ( $where, $status, $ids, $edit = '' ) use ( &$rows ) {
		if ( $ids['code'] || $ids['meta'] || $ids['gtm'] || $ids['google'] ) {
			$rows[] = compact( 'where', 'status', 'ids', 'edit' );
		}
	};
	$none = array(
		'meta'   => array(),
		'gtm'    => array(),
		'google' => array(),
		'code'   => false,
	);

	// 1. Pixel Cat (its pixels: JSON entries in option fca_pc).
	$pc = get_option( 'fca_pc', null );
	if ( is_array( $pc ) ) {
		$ids = $none;
		foreach ( (array) ( $pc['pixels'] ?? array() ) as $pixel ) {
			$pixel = is_string( $pixel ) ? json_decode( $pixel, true ) : (array) $pixel;
			$id    = is_array( $pixel ) ? trim( (string) ( $pixel['pixel'] ?? '' ) ) : '';
			if ( '' === $id ) {
				continue;
			}
			$type = (string) ( $pixel['type'] ?? '' );
			$key  = false !== stripos( $type, 'facebook' ) || false !== stripos( $type, 'meta' ) || false !== stripos( $type, 'conversions' ) ? 'meta' : 'google';
			$ids[ $key ][] = $id . ( '' !== $type ? ' (' . $type . ( empty( $pixel['paused'] ) ? '' : ', paused' ) . ')' : '' );
		}
		foreach ( array( 'id', 'ids' ) as $old ) {
			foreach ( (array) ( $pc[ $old ] ?? array() ) as $id ) {
				if ( '' !== trim( (string) $id ) ) {
					$ids['meta'][] = trim( (string) $id ) . ' (old setting)';
				}
			}
		}
		$rows[] = array(
			'where'  => __( 'Pixel Cat settings (option fca_pc)', 'mcrb' ),
			'status' => ( $ids['meta'] || $ids['google'] ) ? __( 'pixel set', 'mcrb' ) : __( 'no pixel ID: Pixel Cat prints nothing (its files are not loaded with Speed clean-up on)', 'mcrb' ),
			'ids'    => $ids,
			'edit'   => admin_url( 'admin.php?page=fca_pc_settings_page' ),
		);
	}

	// 2. WPCode snippets, active (publish) or not.
	$snippets = get_posts(
		array(
			'post_type'      => 'wpcode',
			'post_status'    => array( 'publish', 'draft', 'private', 'pending', 'future' ),
			'posts_per_page' => 300,
			'no_found_rows'  => true,
		)
	);
	foreach ( $snippets as $snippet ) {
		$add(
			/* translators: %s: snippet title. */
			sprintf( __( 'WPCode snippet "%s"', 'mcrb' ), get_the_title( $snippet ) ?: '#' . $snippet->ID ),
			'publish' === $snippet->post_status ? __( 'active', 'mcrb' ) : __( 'inactive', 'mcrb' ),
			mcrb_tracking_ids( $snippet->post_content ),
			admin_url( 'admin.php?page=wpcode-snippet-manager&snippet_id=' . $snippet->ID )
		);
	}

	// 3. Options: WPCode global header / footer, GTM4WP, Site Kit, header /
	// footer script plugins, widgets, theme mods… (not transients).
	$named = array( 'ihaf_insert_header', 'ihaf_insert_body', 'ihaf_insert_footer', 'gtm4wp-options', 'googlesitekit_analytics-4_settings', 'googlesitekit_tagmanager_settings', 'googlesitekit_ads_settings' );
	$like  = array( '%fbq(%', '%fbevents%', '%facebook.com/tr%', '%facebook.com\\\\/tr%', '%gtag(%', '%googletagmanager%', '%GTM-%' );
	$where = implode( ' OR ', array_fill( 0, count( $like ), 'option_value LIKE %s' ) );
	$in    = implode( ',', array_fill( 0, count( $named ), '%s' ) );
	$opts  = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name NOT LIKE %s AND option_name NOT LIKE %s AND option_name <> 'fca_pc' AND ( option_name IN ($in) OR $where ) LIMIT 200", array_merge( array( '\\_transient%', '\\_site\\_transient%' ), $named, $like ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	foreach ( (array) $opts as $opt ) {
		$name = (string) $opt->option_name;
		if ( 0 === strpos( $name, 'ihaf_' ) ) {
			$label = __( 'WPCode global header / footer', 'mcrb' ) . ' (' . $name . ')';
			$edit  = admin_url( 'admin.php?page=wpcode-headers-footers' );
		} elseif ( 'gtm4wp-options' === $name ) {
			$label = __( 'GTM4WP (Google Tag Manager for WordPress)', 'mcrb' );
			$edit  = admin_url( 'options-general.php?page=gtm4wp-settings' );
		} elseif ( 0 === strpos( $name, 'googlesitekit_' ) ) {
			$label = __( 'Site Kit by Google', 'mcrb' ) . ' (' . $name . ')';
			$edit  = admin_url( 'admin.php?page=googlesitekit-settings' );
		} elseif ( 0 === strpos( $name, 'theme_mods_' ) ) {
			$label = __( 'Theme mods (Customizer)', 'mcrb' ) . ' (' . $name . ')';
			$edit  = admin_url( 'customize.php' );
		} elseif ( 0 === strpos( $name, 'widget_' ) ) {
			$label = __( 'Widget', 'mcrb' ) . ' (' . $name . ')';
			$edit  = admin_url( 'widgets.php' );
		} else {
			$label = __( 'Option', 'mcrb' ) . ' ' . $name;
			$edit  = '';
		}
		$add( $label, __( 'saved setting', 'mcrb' ), mcrb_tracking_ids( $opt->option_value ), $edit );
	}

	// 4. Post content (pages, posts, popups, templates…).
	$like  = array( '%fbq(%', '%fbevents%', '%facebook.com/tr%', '%gtag(%', '%googletagmanager%' );
	$where = implode( ' OR ', array_fill( 0, count( $like ), 'post_content LIKE %s' ) );
	$posts = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_title, post_type, post_status, post_content FROM {$wpdb->posts} WHERE post_type NOT IN ('revision','wpcode','customize_changeset') AND post_status NOT IN ('trash','auto-draft','inherit') AND ( $where ) LIMIT 100", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	foreach ( (array) $posts as $post ) {
		$add(
			/* translators: 1: post type, 2: title. */
			sprintf( __( '%1$s "%2$s" (content)', 'mcrb' ), $post->post_type, $post->post_title ?: '#' . $post->ID ),
			$post->post_status,
			mcrb_tracking_ids( $post->post_content ),
			(string) get_edit_post_link( (int) $post->ID, 'raw' )
		);
	}

	// 5. The theme's own files (none expected).
	$files = array_merge( glob( MCRB_DIR . '/*.php' ) ?: array(), glob( MCRB_DIR . '/inc/*.php' ) ?: array(), glob( MCRB_DIR . '/template-parts/*.php' ) ?: array(), glob( MCRB_DIR . '/templates/*.php' ) ?: array(), glob( MCRB_DIR . '/assets/js/*.js' ) ?: array() );
	$found = array();
	foreach ( $files as $file ) {
		if ( __FILE__ === $file ) {
			continue; // This file names the patterns.
		}
		$ids = mcrb_tracking_ids( (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- theme file.
		if ( $ids['code'] || $ids['meta'] ) {
			$found[] = str_replace( MCRB_DIR . '/', '', $file );
		}
	}
	$rows[] = array(
		'where'  => __( 'Theme files', 'mcrb' ),
		'status' => $found ? implode( ', ', $found ) : __( 'none: the theme prints no pixel or Google tag', 'mcrb' ),
		'ids'    => $none,
		'edit'   => '',
	);

	// 6. The published GTM containers found above (cached one hour).
	$containers = array();
	foreach ( $rows as $row ) {
		$containers = array_merge( $containers, $row['ids']['gtm'] );
	}
	foreach ( array_unique( $containers ) as $gtm ) {
		$key  = 'mcrb_gtm_' . strtolower( $gtm );
		$body = get_transient( $key );
		if ( false === $body ) {
			$response = wp_remote_get( 'https://www.googletagmanager.com/gtm.js?id=' . rawurlencode( $gtm ), array( 'timeout' => 8 ) );
			$body     = is_wp_error( $response ) ? '' : (string) wp_remote_retrieve_body( $response );
			set_transient( $key, $body, HOUR_IN_SECONDS );
		}
		$ids = '' !== $body ? mcrb_tracking_ids( $body ) : $none;
		$rows[] = array(
			/* translators: %s: container ID. */
			'where'  => sprintf( __( 'Google Tag Manager container %s (its published tags)', 'mcrb' ), $gtm ),
			'status' => '' === $body ? __( 'could not be read', 'mcrb' ) : ( $ids['meta'] ? __( 'prints a Meta Pixel itself', 'mcrb' ) : __( 'no Meta Pixel inside', 'mcrb' ) ),
			'ids'    => array_merge( $ids, array( 'gtm' => array( $gtm ) ) ),
			'edit'   => 'https://tagmanager.google.com/',
		);
	}
	return $rows;
}

/**
 * The "Tracking check" table (Pages audit).
 */
function mcrb_tracking_section() {
	$rows  = mcrb_tracking_check();
	$metas = array();
	foreach ( $rows as $row ) {
		foreach ( $row['ids']['meta'] as $id ) {
			$metas[ preg_replace( '/\D.*$/', '', $id ) ][] = $row['where'];
		}
	}
	?>
	<h3 id="mcrb-tracking-check"><?php esc_html_e( 'Tracking check', 'mcrb' ); ?></h3>
	<p class="description"><?php esc_html_e( 'Every place a Meta Pixel (fbq, fbevents.js, facebook.com/tr) or a Google tag (gtag, Google Tag Manager, Site Kit) is set, with the IDs found. Nothing is removed. A pixel ID listed in two places is printed twice ("Duplicate Pixel ID" in the console).', 'mcrb' ); ?></p>
	<?php foreach ( $metas as $id => $places ) : ?>
		<?php if ( count( array_unique( $places ) ) > 1 ) : ?>
			<div class="notice notice-warning inline"><p>
				<?php
				/* translators: 1: pixel ID, 2: places. */
				echo esc_html( sprintf( __( 'Meta Pixel %1$s is set in %2$s: it is printed more than once.', 'mcrb' ), $id, implode( ' + ', array_unique( $places ) ) ) );
				?>
			</p></div>
		<?php endif; ?>
	<?php endforeach; ?>
	<table class="widefat striped">
		<thead><tr><th><?php esc_html_e( 'Where', 'mcrb' ); ?></th><th><?php esc_html_e( 'Status', 'mcrb' ); ?></th><th><?php esc_html_e( 'Meta Pixel', 'mcrb' ); ?></th><th><?php esc_html_e( 'Google Tag Manager', 'mcrb' ); ?></th><th><?php esc_html_e( 'Google tag / Analytics / Ads', 'mcrb' ); ?></th><th><?php esc_html_e( 'Edit', 'mcrb' ); ?></th></tr></thead>
		<tbody>
			<?php foreach ( $rows as $mcrb_row ) : ?>
				<tr>
					<td><strong><?php echo esc_html( $mcrb_row['where'] ); ?></strong></td>
					<td><?php echo esc_html( $mcrb_row['status'] ); ?></td>
					<td><?php echo esc_html( implode( ', ', $mcrb_row['ids']['meta'] ) ?: ( $mcrb_row['ids']['code'] ? __( 'code, no ID found', 'mcrb' ) : '—' ) ); ?></td>
					<td><?php echo esc_html( implode( ', ', $mcrb_row['ids']['gtm'] ) ?: '—' ); ?></td>
					<td><?php echo esc_html( implode( ', ', $mcrb_row['ids']['google'] ) ?: '—' ); ?></td>
					<td><?php echo '' !== $mcrb_row['edit'] ? '<a class="button button-small" href="' . esc_url( $mcrb_row['edit'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'Edit', 'mcrb' ) . '</a>' : '—'; ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}
