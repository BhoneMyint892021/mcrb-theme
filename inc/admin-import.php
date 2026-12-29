<?php
/**
 * Tools > "MCRB tools": one-time import of the bike data.
 *
 * For each page of the list below (matched by slug) it sets the template
 * to "Bike page" and fills bike_name, bike_class, engine_cc, price_day,
 * price_week, price_month and deposit. If bike_photo is empty it uses the
 * featured image, else the first image in the page content.
 *
 * A "Photo check" button lists bike photos with a dark background or a
 * small size (inc/photo-check.php), and "Trim photos" crops the photos on
 * a white background to the bike (inc/photo-trim.php).
 *
 * A second button, "Assign page templates", gives the category pages the
 * "Bike category" template (with their class) and the real contact page the
 * "Contact page" template.
 *
 * "Elementor leftovers check" lists the pages and posts whose Elementor
 * widgets show nothing without Elementor, and the pages with almost no text
 * (inc/elementor-check.php). "Pages audit" lists every published page with
 * its template, words, Rank Math title and flags (inc/pages-audit.php).
 * Nothing is changed by either. "Launch redirects" creates the ticked 301s
 * with the Redirection plugin and drafts the old pages, with Undo
 * (inc/launch-redirects.php). "SEO titles" previews and applies Rank Math
 * titles / descriptions / focus keywords, with Undo (inc/seo-titles.php).
 * "Apply Thai glossary" saves the theme's Thai wording into TranslatePress
 * (inc/thai-glossary.php).
 *
 * Admins only (manage_options), nonce-protected. Running both twice is
 * safe: values already right are left alone, a photo is only set when
 * empty, and the result tables say "No change".
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * The bikes to import: slug => [name, class, cc, day, week, month, deposit].
 *
 * @return array<string,array{0:string,1:string,2:int,3:int,4:int,5:int,6:int}>
 */
function mcrb_import_rows() {
	// MCRB slugs (staging page list, 20 Nov 2026); names, classes, prices
	// and deposits are MRB's (the project rules section 4). Not in the fleet, pages
	// kept as they are: rent-yamaha-fino-, rent-yamaha-ttx-,
	// rent-kawasaki-ksr-, rent-kawasaki-zl-, rent-yamaha-mio-in-bangkok
	// (the Mio is yamaha-mio-125) and the 3 electric scooter pages.
	return array(
		'rent-honda-click-in-bangkok'           => array( 'Honda Click 125', 'scooter', 125, 300, 1400, 3000, 2000 ),
		'rent-honda-scoopy-in-bangkok'          => array( 'Honda Scoopy', 'scooter', 110, 300, 1400, 3000, 2000 ),
		'rent-yamaha-gt-in-bangkok'             => array( 'Yamaha GT125', 'scooter', 125, 300, 1400, 3000, 2000 ),
		'rent-honda-zoomer-x-in-bangkok'        => array( 'Honda Zoomer-X', 'scooter', 110, 300, 1400, 3000, 2000 ),
		'yamaha-mio-125'                        => array( 'Yamaha Mio', 'scooter', 125, 300, 1400, 3000, 2000 ),
		'rent-honda-pcx-125-in-bangkok'         => array( 'Honda PCX 125', 'scooter', 125, 300, 1400, 3000, 2000 ),
		'rent-yamaha-tricity-in-bangkok'        => array( 'Yamaha Tricity', 'scooter', 125, 300, 1400, 3000, 2000 ),
		'rent-honda-pcx-150-in-bangkok'         => array( 'Honda PCX 150', 'scooter', 150, 400, 2000, 4000, 2000 ),
		'aerox'                                 => array( 'Yamaha Aerox 155', 'scooter', 155, 500, 2500, 6000, 2000 ),
		'yamaha-nmax-155'                       => array( 'Yamaha NMAX 155', 'scooter', 155, 500, 2500, 6000, 2000 ),
		'honda-pcx-160cc'                       => array( 'Honda PCX 160', 'scooter', 160, 500, 2500, 6000, 4000 ),
		'honda-adv-160cc'                       => array( 'Honda ADV 160', 'scooter', 160, 500, 2500, 6000, 4000 ),
		'rent-honda-msx-in-bangkok'             => array( 'Honda MSX 125', 'city', 125, 300, 1400, 3000, 2000 ),
		'kawasaki-z-250'                        => array( 'Kawasaki Z250 SL', 'city', 249, 600, 3000, 7000, 4000 ),
		'yamaha-xmax-300'                       => array( 'Yamaha XMAX 300', 'big-scooter', 300, 900, 3500, 9000, 4000 ),
		'honda-adv-350'                         => array( 'Honda ADV 350', 'big-scooter', 350, 900, 3500, 9000, 4000 ),
		'honda-forza-350'                       => array( 'Honda Forza 350', 'big-scooter', 350, 900, 3500, 9000, 4000 ),
		'x-adv-750'                             => array( 'Honda X-ADV 750', 'big-scooter', 750, 2700, 15000, 45000, 15000 ),
		'tmax-560'                              => array( 'Yamaha TMAX 560 Tech Max', 'big-scooter', 560, 3000, 17000, 45000, 15000 ),
		'rent-kawasaki-versys-in-bangkok'       => array( 'Kawasaki Versys 650', 'touring', 650, 2500, 14000, 40000, 10000 ),
		'rent-bmw-gs-1200-in-bangkok-2'         => array( 'BMW R 1200 GS (2013)', 'touring', 1200, 3300, 20000, 60000, 50000 ),
		'rent-bmw-gs-1200-adventure-in-bangkok' => array( 'BMW R 1200 GSA Adventure (2015)', 'touring', 1200, 3800, 23000, 65000, 50000 ),
	);
}

// MCRB: the MRB tools page is off; Tools → MCRB tools is inc/admin-tools.php.
// add_action( 'admin_menu', 'mcrb_import_menu' );
/**
 * Adds Tools > MCRB tools.
 */
function mcrb_import_menu() {
	add_management_page(
		__( 'MCRB tools', 'mcrb' ),
		__( 'MCRB tools', 'mcrb' ),
		'manage_options',
		'mcrb-bike-import',
		'mcrb_import_page'
	);
}

/**
 * The admin page: explanation, Run button, result table.
 */
function mcrb_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do this.', 'mcrb' ) );
	}

	$results   = null;
	$templates = null;
	if ( isset( $_POST['mcrb_import_run'] ) ) {
		check_admin_referer( 'mcrb_bike_import', 'mcrb_import_nonce' );
		$results = mcrb_run_bike_import();
	}
	$photos  = null;
	$reading = array();
	if ( isset( $_POST['mcrb_photo_run'] ) ) {
		check_admin_referer( 'mcrb_photo_check', 'mcrb_photo_nonce' );
		$photos = mcrb_photo_check_bikes();
	}
	$trims = null;
	$undo  = null;
	if ( isset( $_POST['mcrb_trim_run'] ) ) {
		check_admin_referer( 'mcrb_photo_trim', 'mcrb_trim_nonce' );
		$trims = mcrb_photo_trim_bikes();
	}
	$refreshed = null;
	if ( isset( $_POST['mcrb_trim_refresh'] ) ) {
		check_admin_referer( 'mcrb_photo_trim_refresh', 'mcrb_trim_refresh_nonce' );
		$refreshed = mcrb_photo_trim_refresh();
	}
	if ( isset( $_POST['mcrb_trim_undo'], $_POST['mcrb_trim_bike'], $_POST['mcrb_trim_source'] ) ) {
		check_admin_referer( 'mcrb_photo_trim_undo', 'mcrb_trim_undo_nonce' );
		$mcrb_undo_id = absint( $_POST['mcrb_trim_bike'] );
		if ( $mcrb_undo_id && mcrb_photo_trim_undo( $mcrb_undo_id, absint( $_POST['mcrb_trim_source'] ) ) ) {
			$undo = get_the_title( $mcrb_undo_id );
		}
	}
	$redirect_lines = mcrb_launch_redirects_handle();
	$seo_lines      = mcrb_seo_handle();
	$faq_lines      = mcrb_faq_answers_handle();
	$why_lines      = mcrb_why_handle();
	$tf_lines       = mcrb_text_fix_handle();
	$thai_fix_lines = mcrb_thai_fix_handle();
	$glossary       = null;
	if ( isset( $_POST['mcrb_glossary_run'] ) ) {
		check_admin_referer( 'mcrb_thai_glossary', 'mcrb_glossary_nonce' );
		$glossary = mcrb_apply_thai_glossary();
	}
	$audit          = null;
	if ( isset( $_POST['mcrb_audit_run'] ) ) {
		check_admin_referer( 'mcrb_pages_audit', 'mcrb_audit_nonce' );
		$audit = mcrb_pages_audit();
	}
	$elementor = null;
	if ( isset( $_POST['mcrb_elementor_run'] ) ) {
		check_admin_referer( 'mcrb_elementor_check', 'mcrb_elementor_nonce' );
		$elementor = mcrb_elementor_check();
	}
	if ( isset( $_POST['mcrb_templates_run'] ) ) {
		check_admin_referer( 'mcrb_assign_templates', 'mcrb_templates_nonce' );
		$templates = mcrb_run_template_assign();
		$reading   = mcrb_assign_reading_settings();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MCRB tools', 'mcrb' ); ?></h1>
		<p>
			<?php
			printf(
				/* translators: %d: number of bikes. */
				esc_html__( 'Sets the "Bike page" template and fills name, class, engine cc, day / week / month prices and deposit on %d bike pages, matched by slug. If the bike photo is empty, the featured image is used, else the first image in the page content.', 'mcrb' ),
				count( mcrb_import_rows() )
			);
			?>
		</p>
		<p><?php esc_html_e( 'Safe to run again: values that are already right are not touched, and a photo is only set when the field is empty. Page URLs are not changed.', 'mcrb' ); ?></p>

		<form method="post">
			<?php wp_nonce_field( 'mcrb_bike_import', 'mcrb_import_nonce' ); ?>
			<?php submit_button( __( 'Run import', 'mcrb' ), 'primary', 'mcrb_import_run', false ); ?>
		</form>

		<?php if ( null !== $results ) : ?>
			<?php
			$found   = count( wp_list_filter( $results, array( 'found' => true ) ) );
			$updated = count(
				array_filter(
					$results,
					static function ( $row ) {
						return ! empty( $row['changes'] );
					}
				)
			);
			?>
			<h2><?php esc_html_e( 'Result', 'mcrb' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: 1: found, 2: not found, 3: updated. */
					esc_html__( '%1$d found · %2$d not found · %3$d updated', 'mcrb' ),
					(int) $found,
					count( $results ) - $found,
					(int) $updated
				);
				?>
			</p>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Slug', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Bike', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Found', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Updated', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Photo', 'mcrb' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $results as $mcrb_slug => $mcrb_row ) : ?>
						<tr>
							<td><code><?php echo esc_html( $mcrb_slug ); ?></code></td>
							<td>
								<?php if ( $mcrb_row['found'] ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $mcrb_row['id'] ) ); ?>"><?php echo esc_html( $mcrb_row['name'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $mcrb_row['name'] ); ?>
								<?php endif; ?>
							</td>
							<td><?php echo $mcrb_row['found'] ? esc_html__( 'Found', 'mcrb' ) : '<strong>' . esc_html__( 'Not found', 'mcrb' ) . '</strong>'; ?></td>
							<td><?php echo $mcrb_row['found'] ? esc_html( $mcrb_row['changes'] ? implode( ', ', $mcrb_row['changes'] ) : __( 'No change', 'mcrb' ) ) : '—'; ?></td>
							<td><?php echo esc_html( $mcrb_row['photo'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<hr>
		<h2><?php esc_html_e( 'Assign page templates', 'mcrb' ); ?></h2>
		<p><?php esc_html_e( 'Gives these pages (matched by slug) their template and class. Draft pages are skipped (except the big scooter page, which always gets the Bike category template and the big-scooter class). Page URLs and titles are not changed. Safe to run again.', 'mcrb' ); ?></p>
		<ul class="ul-disc">
			<?php foreach ( mcrb_template_rows() as $mcrb_slug => $mcrb_row ) : ?>
				<li><code><?php echo esc_html( $mcrb_slug ); ?></code> → <?php echo esc_html( mcrb_template_label( $mcrb_row[0] ) . ( $mcrb_row[1] ? ', ' . $mcrb_row[1] : '' ) ); ?></li>
			<?php endforeach; ?>
			<li>
				<?php
				/* translators: %s: page slug. */
				echo esc_html( sprintf( __( 'Settings → Reading: "Your homepage displays" = a static page (the current homepage is kept), Posts page = the page "%s" (the blog).', 'mcrb' ), MCRB_BLOG_SLUG ) );
				?>
			</li>
			<li>
				<?php
				/* translators: %s: page slug. */
				echo esc_html( sprintf( __( 'If no page has the big-scooter class: a DRAFT page "Big scooter rental in Bangkok" (%s) is created. Its text is filled while it is empty (it stays a draft). The footer "Big scooters" link points to it once it is published.', 'mcrb' ), MCRB_BIG_SCOOTER_SLUG ) );
				?>
			</li>
		</ul>
		<form method="post">
			<?php wp_nonce_field( 'mcrb_assign_templates', 'mcrb_templates_nonce' ); ?>
			<?php submit_button( __( 'Assign page templates', 'mcrb' ), 'secondary', 'mcrb_templates_run', false ); ?>
		</form>

		<?php if ( null !== $templates ) : ?>
			<div class="notice notice-warning inline"><p><strong><?php esc_html_e( 'Purge Breeze + Varnish + Object Cache now.', 'mcrb' ); ?></strong></p></div>
			<?php if ( $reading ) : ?>
				<h2><?php esc_html_e( 'Settings → Reading', 'mcrb' ); ?></h2>
				<ul class="ul-disc">
					<?php foreach ( $reading as $mcrb_line ) : ?>
						<li><?php echo esc_html( $mcrb_line ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<h2><?php esc_html_e( 'Result', 'mcrb' ); ?></h2>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Slug', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Page', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Found', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Template', 'mcrb' ); ?></th>
						<th><?php esc_html_e( 'Updated', 'mcrb' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $templates as $mcrb_slug => $mcrb_row ) : ?>
						<tr>
							<td><code><?php echo esc_html( $mcrb_slug ); ?></code></td>
							<td>
								<?php if ( $mcrb_row['found'] ) : ?>
									<a href="<?php echo esc_url( get_permalink( $mcrb_row['id'] ) ); ?>"><?php echo esc_html( get_the_title( $mcrb_row['id'] ) ); ?></a>
								<?php else : ?>
									—
								<?php endif; ?>
							</td>
							<td><?php echo $mcrb_row['found'] ? esc_html__( 'Found', 'mcrb' ) : '<strong>' . esc_html__( 'Not found', 'mcrb' ) . '</strong>'; ?></td>
							<td><?php echo esc_html( $mcrb_row['template'] ); ?></td>
							<td><?php echo $mcrb_row['found'] ? esc_html( $mcrb_row['changes'] ? implode( ', ', $mcrb_row['changes'] ) : __( 'No change', 'mcrb' ) ) : '—'; ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<?php mcrb_photo_check_section( $photos ); ?>
		<?php mcrb_photo_trim_section( $trims, $undo, $refreshed ); ?>
		<?php mcrb_elementor_check_section( $elementor ); ?>
		<?php mcrb_pages_audit_section( $audit ); ?>
		<?php mcrb_launch_redirects_section( $redirect_lines ); ?>
		<?php mcrb_seo_section( $seo_lines ); ?>
		<?php mcrb_faq_answers_section( $faq_lines ); ?>
		<?php mcrb_why_section( $why_lines ); ?>
		<?php mcrb_text_fix_section( $tf_lines ); ?>
		<?php mcrb_thai_glossary_section( $glossary ); ?>
		<?php mcrb_thai_fix_section( $thai_fix_lines ); ?>
		<?php mcrb_thai_leftovers_section(); ?>
	</div>
	<?php
}

/**
 * Pages to give a template: slug => [template file, category class or ''].
 *
 * @return array<string,array{0:string,1:string}>
 */
function mcrb_template_rows() {
	return array(
		'automatic-scooters'                 => array( MCRB_CATEGORY_TEMPLATE, 'scooter' ),
		'city-bikes'                         => array( MCRB_CATEGORY_TEMPLATE, 'city' ),
		'bangkok-big-bike-rentals'           => array( MCRB_CATEGORY_TEMPLATE, 'touring' ),
		'touring-bikes'                      => array( MCRB_CATEGORY_TEMPLATE, 'touring' ),
		'best-motorbikes-rentals-in-bangkok' => array( MCRB_CATEGORY_TEMPLATE, 'all' ),
		'best-motorbike-rental-in-bangkok-2' => array( MCRB_CONTACT_TEMPLATE, '' ),
		'rent-motorbike-in-bangkok'          => array( MCRB_FAQ_TEMPLATE, '' ),
		MCRB_JOBS_SLUG                        => array( MCRB_JOBS_TEMPLATE, '' ),
		'motorbike-rental-services'          => array( MCRB_SERVICES_TEMPLATE, '' ),
		'second-hand-motorbikes'             => array( MCRB_SECOND_HAND_TEMPLATE, '' ),
	);
}

/**
 * Makes sure the big scooter page exists and shows the big scooters: the
 * page with slug big-scooter-rental-bangkok (draft or published; else a
 * "Bike category" page whose class is big-scooter) always gets the "Bike
 * category" template and the class big-scooter (it once showed the
 * scooters: ACF's default "scooter" was read / saved when the value was
 * missing). No such page: a DRAFT "Big scooter rental in Bangkok" is
 * created. Its text is filled while empty. Safe to run twice.
 *
 * @return array{found:bool,id:int,template:string,changes:string[]}
 */
function mcrb_ensure_big_scooter_page() {
	$result = array(
		'found'    => false,
		'id'       => 0,
		'template' => mcrb_template_label( MCRB_CATEGORY_TEMPLATE ) . ' (big-scooter)',
		'changes'  => array(),
	);
	$page = mcrb_import_find_page( MCRB_BIG_SCOOTER_SLUG );
	if ( ! $page ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'posts_per_page' => -1,
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => MCRB_CATEGORY_TEMPLATE, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		foreach ( $pages as $candidate ) {
			if ( 'big-scooter' === (string) get_post_meta( $candidate->ID, 'mcrb_category_class', true ) ) {
				$page = $candidate;
				break;
			}
		}
	}
	if ( $page ) {
		$result['found'] = true;
		$result['id']    = (int) $page->ID;
		if ( get_page_template_slug( $page ) !== MCRB_CATEGORY_TEMPLATE ) {
			update_post_meta( $page->ID, '_wp_page_template', MCRB_CATEGORY_TEMPLATE );
			$result['changes'][] = __( 'template', 'mcrb' );
		}
		$saved = (string) get_post_meta( $page->ID, 'mcrb_category_class', true );
		if ( 'big-scooter' !== $saved ) {
			mcrb_set_category_class( $page->ID, 'big-scooter' );
			/* translators: %s: class saved before. */
			$result['changes'][] = sprintf( __( 'class set to big-scooter (was "%s")', 'mcrb' ), '' !== $saved ? $saved : __( 'empty', 'mcrb' ) );
		}
		if ( mcrb_fill_big_scooter_text( $page ) ) {
			$result['changes'][] = __( 'page text added (it was empty)', 'mcrb' );
		}
		if ( 'publish' !== $page->post_status ) {
			$result['changes'][] = __( 'still a draft: publish it', 'mcrb' );
		}
		return $result;
	}
	$id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'draft',
			'post_title'  => __( 'Big scooter rental in Bangkok', 'mcrb' ),
			'post_name'   => MCRB_BIG_SCOOTER_SLUG,
			'meta_input'  => array( '_wp_page_template' => MCRB_CATEGORY_TEMPLATE ),
		),
		true
	);
	if ( is_wp_error( $id ) || ! $id ) {
		$result['changes'][] = __( 'Could not create the draft page', 'mcrb' );
		return $result;
	}
	mcrb_set_category_class( $id, 'big-scooter' );
	$result['found']     = true;
	$result['id']        = (int) $id;
	$result['changes'][] = __( 'Created as a DRAFT: publish it when ready', 'mcrb' );
	if ( mcrb_fill_big_scooter_text( get_post( $id ) ) ) {
		$result['changes'][] = __( 'page text added', 'mcrb' );
	}
	return $result;
}

/**
 * Text of the big scooter page (written only while its text is empty).
 *
 * @return string HTML.
 */
function mcrb_big_scooter_text() {
	return '<h2>Why rent a big scooter?</h2>' . "\n"
		. '<p>A big scooter gives you more power, a bigger seat and more storage, but it is still automatic, so there are no gears to learn. It is the comfortable choice for two people, for longer rides across Bangkok and for day trips out of the city.</p>' . "\n"
		. '<ul><li>Automatic and easy in traffic</li><li>Comfortable for two, even on longer rides</li><li>Storage under the seat</li><li>Stable and relaxed on main roads</li></ul>' . "\n"
		. '<h2>Which big scooter is right for you?</h2>' . "\n"
		. '<p><strong>Yamaha XMAX 300, Honda Forza 350 and Honda ADV 350</strong> are great all-rounders: comfortable, easy to ride and good for two. The ADV 350 has longer suspension for rough roads.</p>' . "\n"
		. '<p><strong>Honda X-ADV 750</strong> has the look and power of an adventure bike, with no gears to change.</p>' . "\n"
		. '<p><strong>Yamaha TMAX 560 Tech Max</strong> is the premium sport scooter, with cruise control and an electric windscreen.</p>' . "\n"
		. '<h2>Good to know</h2>' . "\n"
		. '<p>Bring your passport (we only take a copy) and the deposit. Two helmets and a phone holder are free with every bike. Weekly and monthly rentals cost less per day. Not sure which one to pick? Message us on WhatsApp and we will help.</p>';
}

/**
 * Fills the big scooter page (slug MCRB_BIG_SCOOTER_SLUG) with
 * mcrb_big_scooter_text() when its text is empty. The status is not
 * changed (a draft stays a draft).
 *
 * @param WP_Post|null $page Page.
 * @return bool True when the text was added.
 */
function mcrb_fill_big_scooter_text( $page ) {
	if ( ! $page || MCRB_BIG_SCOOTER_SLUG !== $page->post_name || '' !== trim( wp_strip_all_tags( (string) $page->post_content ) ) ) {
		return false;
	}
	$id = wp_update_post(
		wp_slash(
			array(
				'ID'           => $page->ID,
				'post_content' => mcrb_big_scooter_text(),
			)
		),
		true
	);
	return ! is_wp_error( $id ) && $id;
}

/**
 * Human name of a template file.
 *
 * @param string $file Template file.
 * @return string
 */
function mcrb_template_label( $file ) {
	$labels = array(
		MCRB_CATEGORY_TEMPLATE => __( 'Bike category', 'mcrb' ),
		MCRB_CONTACT_TEMPLATE  => __( 'Contact page', 'mcrb' ),
		MCRB_FAQ_TEMPLATE      => __( 'FAQ page', 'mcrb' ),
		MCRB_JOBS_TEMPLATE     => __( 'Work with us', 'mcrb' ),
		MCRB_SERVICES_TEMPLATE => __( 'Services', 'mcrb' ),
		MCRB_SECOND_HAND_TEMPLATE => __( 'Second-hand', 'mcrb' ),
		MCRB_BIKE_TEMPLATE     => __( 'Bike page', 'mcrb' ),
	);
	return $labels[ $file ] ?? $file;
}

/**
 * Assigns the templates of mcrb_template_rows().
 *
 * @return array<string,array{found:bool,id:int,template:string,changes:string[]}> By slug.
 */
function mcrb_run_template_assign() {
	$results = array();

	// The big scooter page: template + class big-scooter, draft or published.
	$results[ MCRB_BIG_SCOOTER_SLUG ] = mcrb_ensure_big_scooter_page();

	// Why choose us and the Scooter intern page: the standard page design
	// (an old Elementor page template such as elementor_header_footer is
	// replaced by the default template; URLs are kept).
	$standard = array_filter( array( mcrb_import_find_page( MCRB_WHY_SLUG ), function_exists( 'mcrb_intern_page' ) ? mcrb_intern_page() : null ) );
	foreach ( $standard as $page ) {
		$file   = get_page_template_slug( $page );
		$result = array(
			'found'    => true,
			'id'       => (int) $page->ID,
			'template' => __( 'Standard page', 'mcrb' ),
			'changes'  => array(),
		);
		if ( '' !== $file && 'default' !== $file && 0 !== strpos( $file, 'templates/' ) ) {
			update_post_meta( $page->ID, '_wp_page_template', 'default' );
			/* translators: %s: old template. */
			$result['changes'][] = sprintf( __( 'template (was %s)', 'mcrb' ), $file );
		}
		$results[ $page->post_name ] = $result;
	}

	foreach ( mcrb_template_rows() as $slug => $row ) {
		$page   = mcrb_import_find_page( $slug );
		$result = array(
			'found'    => (bool) $page,
			'id'       => $page ? $page->ID : 0,
			'template' => mcrb_template_label( $row[0] ) . ( $row[1] ? ' (' . $row[1] . ')' : '' ),
			'changes'  => array(),
		);
		if ( $page && 'draft' === $page->post_status ) {
			// A drafted page (e.g. /touring-bikes/ after its launch redirect) is left alone.
			$result['changes'][] = __( 'Draft: skipped', 'mcrb' );
		} elseif ( $page ) {
			if ( get_page_template_slug( $page ) !== $row[0] ) {
				update_post_meta( $page->ID, '_wp_page_template', $row[0] );
				$result['changes'][] = __( 'template', 'mcrb' );
			}
			if ( '' !== $row[1] && (string) get_post_meta( $page->ID, 'mcrb_category_class', true ) !== $row[1] ) {
				mcrb_set_category_class( $page->ID, $row[1] );
				$result['changes'][] = __( 'class', 'mcrb' );
			}
		}
		$results[ $slug ] = $result;
	}
	return $results;
}

/**
 * Settings → Reading: the homepage stays a static page (the current one),
 * the Posts page becomes the page with slug "blogs".
 *
 * @return string[] What was done, one line each.
 */
function mcrb_assign_reading_settings() {
	$lines = array();
	$front = (int) get_option( 'page_on_front' );
	if ( ! $front || 'publish' !== get_post_status( $front ) ) {
		$home  = mcrb_import_find_page( 'home' );
		$front = $home ? (int) $home->ID : 0;
	}
	$blog = mcrb_import_find_page( MCRB_BLOG_SLUG );
	if ( $blog && 'publish' !== $blog->post_status ) {
		$blog = null;
	}

	if ( ! $front ) {
		$lines[] = __( 'No homepage found: "Your homepage displays" was not changed. Pick the homepage in Settings → Reading.', 'mcrb' );
	} else {
		if ( 'page' !== get_option( 'show_on_front' ) || (int) get_option( 'page_on_front' ) !== $front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front );
			/* translators: %s: page title. */
			$lines[] = sprintf( __( 'Your homepage displays: a static page, "%s".', 'mcrb' ), get_the_title( $front ) );
		} else {
			/* translators: %s: page title. */
			$lines[] = sprintf( __( 'Homepage: already the static page "%s", no change.', 'mcrb' ), get_the_title( $front ) );
		}
	}

	if ( ! $blog ) {
		/* translators: %s: page slug. */
		$lines[] = sprintf( __( 'No published page with slug "%s" found: Posts page was not changed.', 'mcrb' ), MCRB_BLOG_SLUG );
	} elseif ( (int) $blog->ID === $front ) {
		$lines[] = __( 'The blog page is the homepage: Posts page was not changed.', 'mcrb' );
	} elseif ( (int) get_option( 'page_for_posts' ) !== (int) $blog->ID ) {
		update_option( 'page_for_posts', (int) $blog->ID );
		/* translators: %s: page title. */
		$lines[] = sprintf( __( 'Posts page: "%s". It now shows the new blog layout (its old page text is no longer shown).', 'mcrb' ), get_the_title( $blog ) );
	} else {
		/* translators: %s: page title. */
		$lines[] = sprintf( __( 'Posts page: already "%s", no change.', 'mcrb' ), get_the_title( $blog ) );
	}
	return $lines;
}

/**
 * Runs the import.
 *
 * @return array<string,array{found:bool,id:int,name:string,changes:string[],photo:string}> By slug.
 */
function mcrb_run_bike_import() {
	$results = array();
	$keys    = array( 'name', 'class', 'engine_cc', 'price_day', 'price_week', 'price_month', 'deposit' );

	foreach ( mcrb_import_rows() as $slug => $row ) {
		$page   = mcrb_import_find_page( $slug );
		$result = array(
			'found'   => (bool) $page,
			'id'      => $page ? $page->ID : 0,
			'name'    => $row[0],
			'changes' => array(),
			'photo'   => '—',
		);
		if ( ! $page ) {
			$results[ $slug ] = $result;
			continue;
		}

		if ( MCRB_BIKE_TEMPLATE !== get_page_template_slug( $page ) ) {
			update_post_meta( $page->ID, '_wp_page_template', MCRB_BIKE_TEMPLATE );
			$result['changes'][] = __( 'template', 'mcrb' );
		}

		foreach ( $keys as $i => $key ) {
			if ( mcrb_import_set( $page->ID, $key, $row[ $i ] ) ) {
				$result['changes'][] = mcrb_bike_field_names()[ $key ];
			}
		}

		$result['photo'] = mcrb_import_photo( $page, $result['changes'] );
		$results[ $slug ] = $result;
	}

	return $results;
}

/**
 * Finds a page by its slug (any status except trash).
 *
 * @param string $slug Slug.
 * @return WP_Post|null
 */
function mcrb_import_find_page( $slug ) {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => $slug,
			'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);
	return $pages ? $pages[0] : null;
}

/**
 * Writes one bike field if its value differs. Uses the ACF field key when
 * the theme's field group is registered (so ACF knows the field), plain
 * post meta otherwise.
 *
 * @param int    $post_id Page ID.
 * @param string $key     Key of mcrb_bike_field_names().
 * @param mixed  $value   New value.
 * @return bool True when the value was changed.
 */
function mcrb_import_set( $post_id, $key, $value ) {
	$acf_keys = array(
		'name'        => 'field_mcrb_bike_name',
		'class'       => 'field_mcrb_bike_class',
		'engine_cc'   => 'field_mcrb_engine_cc',
		'price_day'   => 'field_mcrb_price_day',
		'price_week'  => 'field_mcrb_price_week',
		'price_month' => 'field_mcrb_price_month',
		'deposit'     => 'field_mcrb_deposit',
		'photo'       => 'field_mcrb_bike_photo',
	);
	$name    = mcrb_bike_field_names()[ $key ];
	$current = get_post_meta( $post_id, $name, true );

	if ( (string) $current === (string) $value ) {
		return false;
	}

	if ( function_exists( 'update_field' ) && function_exists( 'acf_get_field' ) && acf_get_field( $acf_keys[ $key ] ) ) {
		update_field( $acf_keys[ $key ], $value, $post_id );
	} else {
		update_post_meta( $post_id, $name, $value );
	}
	return true;
}

/**
 * Sets bike_photo when it is empty: featured image first, else the first
 * image of the page content.
 *
 * @param WP_Post  $page    Page.
 * @param string[] $changes Changes list (appended to).
 * @return string What happened, for the result table.
 */
function mcrb_import_photo( $page, &$changes ) {
	$current = mcrb_image_id( get_post_meta( $page->ID, mcrb_bike_field_names()['photo'], true ) );
	if ( $current ) {
		return __( 'Already set', 'mcrb' );
	}

	$source = __( 'featured image', 'mcrb' );
	$id     = (int) get_post_thumbnail_id( $page );
	if ( ! $id ) {
		$source = __( 'first image in content', 'mcrb' );
		$id     = mcrb_import_first_content_image( $page->post_content );
	}
	if ( ! $id ) {
		return __( 'No image found', 'mcrb' );
	}

	mcrb_import_set( $page->ID, 'photo', $id );
	$changes[] = mcrb_bike_field_names()['photo'];
	/* translators: %s: where the photo comes from. */
	return sprintf( __( 'Set from %s', 'mcrb' ), $source );
}

/**
 * First image of some HTML that is in the media library, or 0.
 * Reads the "wp-image-123" class first, then the image URL (with and
 * without the "-300x200" size suffix).
 *
 * @param string $html Page content.
 * @return int Attachment ID.
 */
function mcrb_import_first_content_image( $html ) {
	if ( ! preg_match_all( '/<img\b[^>]*>/i', (string) $html, $imgs ) ) {
		return 0;
	}
	foreach ( $imgs[0] as $img ) {
		if ( preg_match( '/\bwp-image-(\d+)\b/', $img, $m ) && wp_attachment_is_image( (int) $m[1] ) ) {
			return (int) $m[1];
		}
		if ( preg_match( '/\bsrc=["\']([^"\']+)["\']/i', $img, $m ) ) {
			$url = html_entity_decode( $m[1] );
			$id  = attachment_url_to_postid( $url );
			if ( ! $id ) {
				$id = attachment_url_to_postid( preg_replace( '/-\d+x\d+(?=\.[a-z0-9]+$)/i', '', $url ) );
			}
			if ( $id && wp_attachment_is_image( $id ) ) {
				return (int) $id;
			}
		}
	}
	return 0;
}
