<?php
/**
 * Tools > "MCRB tools" > "Pages audit": one table of every published
 * page with title, URL, template, word count (cleaned text), Rank Math
 * title and flags:
 * - "Old bike (not in the import)": a page about a bike that is not one of
 *   the bikes of the import list (mcrb_is_old_bike_page());
 * - "Duplicate of …": same bike name as a bike page (mcrb_bike_duplicate_of());
 * - "No links from menu / footer / cards": no menu (any menu), no footer
 *   link and no card (bike cards, service cards, category links, "More
 *   about us") points to it.
 * Nothing is changed. Admins only, loaded in the admin only.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * IDs of the pages the menus, the footer and the cards link to.
 *
 * @return array<int,true>
 */
function mcrb_audit_linked_pages() {
	$ids = array();
	$add = static function ( $url ) use ( &$ids ) {
		$page = '' !== (string) $url ? mcrb_link_page( $url ) : null;
		if ( $page ) {
			$ids[ (int) $page->ID ] = true;
		}
	};
	// Every menu (header, footer, others), with their sub-items.
	foreach ( wp_get_nav_menus() as $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
			if ( 'post_type' === $item->type && 'page' === $item->object ) {
				$ids[ (int) $item->object_id ] = true;
			} else {
				$add( $item->url );
			}
		}
	}
	// Footer: Motorbikes (category pages), Services, Why choose us, contact.
	foreach ( array_merge( array_keys( mcrb_bike_classes() ), array( 'all' ) ) as $class ) {
		$add( mcrb_category_page_url( $class ) );
	}
	foreach ( mcrb_home_services_list() as $service ) {
		$add( $service['link'] );
	}
	$why = mcrb_page_by_slug( MCRB_WHY_SLUG );
	if ( $why ) {
		$ids[ (int) $why->ID ] = true;
	}
	$add( mcrb_contact_page_url() );
	// Cards: bike cards, "More about us".
	foreach ( mcrb_get_bikes() as $bike ) {
		$ids[ (int) $bike['id'] ] = true;
	}
	$about = mcrb_page_by_slug( MCRB_ABOUT_SLUG );
	if ( $about ) {
		foreach ( get_pages( array( 'parent' => $about->ID, 'hierarchical' => false ) ) as $child ) {
			$ids[ (int) $child->ID ] = true;
		}
	}
	// Old bike pages: "No longer in our fleet" line on their group page (0.7.4).
	foreach ( mcrb_old_bike_pages() as $slug => $class ) {
		$old = mcrb_page_by_slug( $slug );
		if ( $old ) {
			$ids[ (int) $old->ID ] = true;
		}
	}
	// Blog page (All posts, breadcrumbs, More guides).
	if ( function_exists( 'mcrb_blog_page_id' ) && mcrb_blog_page_id() ) {
		$ids[ (int) mcrb_blog_page_id() ] = true;
	}
	return $ids;
}

/**
 * Runs the audit.
 *
 * @return array<int,array{id:int,template:string,words:int,rank_math:string,flags:string[]}>
 */
function mcrb_pages_audit() {
	$pages   = get_pages(
		array(
			'post_status' => 'publish',
			'sort_column' => 'post_title',
		)
	);
	$import  = function_exists( 'mcrb_import_rows' ) ? array_keys( mcrb_import_rows() ) : array();
	$linked  = mcrb_audit_linked_pages();
	$front   = (int) get_option( 'page_on_front' );
	$rows    = array();
	foreach ( $pages as $page ) {
		$flags = array();
		$bike  = mcrb_bike_duplicate_of( $page );
		if ( $bike ) {
			/* translators: 1: bike name, 2: URL of the bike page. */
			$flags[] = sprintf( __( 'Duplicate of %1$s (%2$s)', 'mcrb' ), $bike['name'], wp_make_link_relative( $bike['url'] ) );
		} elseif ( mcrb_is_old_bike_page( $page ) && ! in_array( $page->post_name, $import, true ) ) {
			$flags[] = __( 'Old bike (not in the import)', 'mcrb' );
		}
		if ( in_array( $page->post_name, $import, true ) && ! mcrb_is_bike_page( $page ) ) {
			$flags[] = __( 'In the import but not a Bike page yet: run the import', 'mcrb' );
		}
		if ( (int) $page->ID !== $front && ! isset( $linked[ (int) $page->ID ] ) ) {
			$flags[] = __( 'No links from menu / footer / cards', 'mcrb' );
		}
		// Rank Math meta description: 70–160 characters (empty = Rank Math's default, not flagged).
		$desc = trim( (string) get_post_meta( $page->ID, 'rank_math_description', true ) );
		$len  = function_exists( 'mb_strlen' ) ? mb_strlen( $desc ) : strlen( $desc );
		if ( '' !== $desc && $len > 160 ) {
			/* translators: %d: characters. */
			$flags[] = sprintf( __( 'Meta description too long (%d characters, max 160)', 'mcrb' ), $len );
		} elseif ( '' !== $desc && $len < 70 ) {
			/* translators: %d: characters. */
			$flags[] = sprintf( __( 'Meta description too short (%d characters, min 70)', 'mcrb' ), $len );
		}
		$rows[] = array(
			'id'        => (int) $page->ID,
			'template'  => mcrb_audit_template( $page ),
			'words'     => mcrb_elementor_words( $page ),
			'rank_math' => trim( (string) get_post_meta( $page->ID, 'rank_math_title', true ) ),
			'flags'     => $flags,
		);
	}
	return $rows;
}

/**
 * Template shown in the audit ("Bike page", "Standard page", or the old
 * template saved in the page, e.g. Elementor's "elementor_header_footer",
 * which falls back to the standard page).
 *
 * @param WP_Post $page Page.
 * @return string
 */
function mcrb_audit_template( $page ) {
	$file = get_page_template_slug( $page );
	if ( (int) get_option( 'page_on_front' ) === (int) $page->ID ) {
		return __( 'Homepage', 'mcrb' );
	}
	if ( (int) get_option( 'page_for_posts' ) === (int) $page->ID ) {
		return __( 'Blog (Posts page)', 'mcrb' );
	}
	if ( '' === $file || 'default' === $file ) {
		return __( 'Standard page', 'mcrb' );
	}
	if ( MCRB_CATEGORY_TEMPLATE === $file ) {
		return mcrb_template_label( $file ) . ' (' . mcrb_category_class( $page->ID ) . ')'; // The class it shows.
	}
	if ( 0 === strpos( $file, 'templates/' ) ) {
		return mcrb_template_label( $file );
	}
	/* translators: %s: template saved in the page. */
	return sprintf( __( 'Standard page (saved: %s)', 'mcrb' ), $file );
}

/**
 * Images the cleaner takes out of each bike page's text: all of them when
 * "Photos from the old page text" is Hide, and broken ones always (no src,
 * missing file; srcset files that do not exist).
 *
 * @return array<int,array{id:int,name:string,hidden:bool,images:array}>
 */
function mcrb_bike_images_report() {
	$rows = array();
	foreach ( mcrb_get_bikes() as $bike ) {
		$post = get_post( $bike['id'] );
		if ( ! $post ) {
			continue;
		}
		// The page text as the site shows it: Elementor's layout when the
		// page is built with it, else the saved text, with WordPress's own
		// image markup (srcset).
		$html = '';
		if ( class_exists( '\Elementor\Plugin' ) && 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true ) ) {
			try {
				$html = (string) \Elementor\Plugin::$instance->frontend->get_builder_content( $post->ID );
			} catch ( \Throwable $e ) {
				$html = '';
			}
		}
		if ( '' === trim( $html ) ) {
			$html = do_shortcode( wpautop( $post->post_content ) );
		}
		$html   = function_exists( 'wp_filter_content_tags' ) ? wp_filter_content_tags( $html ) : $html;
		$result = mcrb_clean_content( $html, mcrb_content_clean_args( $post ) );
		$rows[] = array(
			'id'     => (int) $post->ID,
			'name'   => $bike['name'],
			'hidden' => isset( $bike['old_photos'] ) && ! $bike['old_photos'],
			'images' => $result['dropped_images'],
		);
	}
	return $rows;
}

/**
 * The "Bike page images" table (Pages audit).
 */
function mcrb_bike_images_section() {
	$rows = mcrb_bike_images_report();
	$with = array_filter(
		$rows,
		static function ( $row ) {
			return (bool) $row['images'];
		}
	);
	?>
	<h3 id="mcrb-bike-images"><?php esc_html_e( 'Bike page images', 'mcrb' ); ?></h3>
	<p class="description"><?php esc_html_e( 'Images taken out of the bike page text (from the saved page text): every image when "Photos from the old page text" is Hide, broken ones always (no src, missing file: a broken image and a 404 in the console), and srcset files that do not exist. Nothing is changed in the pages.', 'mcrb' ); ?></p>
	<?php if ( ! $with ) : ?>
		<p><?php esc_html_e( 'No bike page text has images to take out.', 'mcrb' ); ?></p>
	<?php else : ?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Bike page', 'mcrb' ); ?></th><th><?php esc_html_e( 'Photos from the old page text', 'mcrb' ); ?></th><th><?php esc_html_e( 'Taken out', 'mcrb' ); ?></th><th><?php esc_html_e( 'Edit', 'mcrb' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $with as $mcrb_row ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $mcrb_row['name'] ); ?></strong><br><a href="<?php echo esc_url( get_permalink( $mcrb_row['id'] ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( wp_make_link_relative( get_permalink( $mcrb_row['id'] ) ) ); ?></a></td>
						<td><?php echo $mcrb_row['hidden'] ? esc_html__( 'Hide', 'mcrb' ) : esc_html__( 'Show', 'mcrb' ); ?></td>
						<td>
							<?php foreach ( $mcrb_row['images'] as $mcrb_img ) : ?>
								<code><?php echo esc_html( $mcrb_img['why'] ); ?></code> <?php echo esc_html( '' !== $mcrb_img['src'] ? wp_make_link_relative( $mcrb_img['src'] ) : '—' ); ?><br>
							<?php endforeach; ?>
						</td>
						<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $mcrb_row['id'] ) ); ?>"><?php esc_html_e( 'Edit', 'mcrb' ); ?></a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php
}

/**
 * The section on the Tools page.
 *
 * @param array|null $rows Result of mcrb_pages_audit(), null = not run.
 */
function mcrb_pages_audit_section( $rows ) {
	?>
	<hr>
	<h2 id="mcrb-pages-audit"><?php esc_html_e( 'Pages audit', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'Every published page: template, words of the cleaned text, Rank Math title, and flags: old bike (not in the import), duplicate of a bike page (same bike name), no links from the menus, the footer or the cards. Nothing is changed.', 'mcrb' ); ?></p>
	<form method="post" action="#mcrb-pages-audit">
		<?php wp_nonce_field( 'mcrb_pages_audit', 'mcrb_audit_nonce' ); ?>
		<?php submit_button( __( 'Run pages audit', 'mcrb' ), 'secondary', 'mcrb_audit_run', false ); ?>
	</form>
	<?php
	// Menu items to the internship site (the right page is /apply-now/).
	$mcrb_intern_items = array();
	foreach ( wp_get_nav_menus() as $mcrb_menu ) {
		foreach ( (array) wp_get_nav_menu_items( $mcrb_menu->term_id ) as $mcrb_item ) {
			if ( false !== stripos( (string) $mcrb_item->url, 'internships-thailand.com' ) ) {
				$mcrb_intern_items[] = array( $mcrb_menu->name, $mcrb_item->title, (string) $mcrb_item->url );
			}
		}
	}
	?>
	<h3 id="mcrb-intern-links"><?php esc_html_e( 'Menu links to the internship site', 'mcrb' ); ?></h3>
	<?php if ( ! $mcrb_intern_items ) : ?>
		<p><?php esc_html_e( 'No menu item links to internships-thailand.com.', 'mcrb' ); ?></p>
	<?php else : ?>
		<ul class="ul-disc">
			<?php foreach ( $mcrb_intern_items as $mcrb_item ) : ?>
				<li>
					<?php echo esc_html( $mcrb_item[0] . ' → "' . $mcrb_item[1] . '": ' . $mcrb_item[2] ); ?>
					<?php if ( false === stripos( $mcrb_item[2], '/apply-now' ) ) : ?>
						<strong><?php esc_html_e( '(not /apply-now/: change the link in Appearance → Menus)', 'mcrb' ); ?></strong>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php $mcrb_cf7 = function_exists( 'mcrb_cf7_pages' ) ? mcrb_cf7_pages() : array(); ?>
	<h3 id="mcrb-cf7-pages"><?php esc_html_e( 'Pages still using Contact Form 7', 'mcrb' ); ?></h3>
	<?php if ( ! $mcrb_cf7 ) : ?>
		<p><?php esc_html_e( 'No page uses Contact Form 7 — it can be deactivated after launch.', 'mcrb' ); ?></p>
	<?php else : ?>
		<p class="description"><?php esc_html_e( 'Published pages, posts and popups with a Contact Form 7 shortcode, block or Elementor widget. CF7 and Google reCAPTCHA load only on these (on every page when a popup is listed); the theme’s Contact and Work with us forms do not use CF7.', 'mcrb' ); ?></p>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Title', 'mcrb' ); ?></th><th><?php esc_html_e( 'Type', 'mcrb' ); ?></th><th><?php esc_html_e( 'URL', 'mcrb' ); ?></th><th><?php esc_html_e( 'Edit', 'mcrb' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $mcrb_cf7 as $mcrb_item ) : ?>
					<tr>
						<td><strong><?php echo esc_html( get_the_title( $mcrb_item ) ?: __( '(no title)', 'mcrb' ) ); ?></strong></td>
						<td><?php echo esc_html( $mcrb_item->post_type ); ?></td>
						<td><?php echo 'popup' === $mcrb_item->post_type ? '—' : '<a href="' . esc_url( get_permalink( $mcrb_item ) ) . '" target="_blank" rel="noopener">' . esc_html( wp_make_link_relative( get_permalink( $mcrb_item ) ) ) . '</a>'; ?></td>
						<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $mcrb_item->ID ) ); ?>"><?php esc_html_e( 'Edit', 'mcrb' ); ?></a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php
	if ( null === $rows ) {
		return;
	}
	mcrb_bike_images_section();
	if ( function_exists( 'mcrb_tracking_section' ) ) {
		mcrb_tracking_section();
	}
	$flagged = count(
		array_filter(
			$rows,
			static function ( $row ) {
				return (bool) $row['flags'];
			}
		)
	);
	?>
	<p>
		<?php
		/* translators: 1: pages, 2: flagged pages. */
		echo esc_html( sprintf( __( '%1$d published pages · %2$d with a flag', 'mcrb' ), count( $rows ), $flagged ) );
		?>
	</p>
	<table class="widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Title', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'URL', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Template', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Words', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Rank Math title', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Flags', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Edit', 'mcrb' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $rows as $mcrb_row ) : ?>
				<?php $mcrb_url = get_permalink( $mcrb_row['id'] ); ?>
				<tr>
					<td><strong><?php echo esc_html( get_the_title( $mcrb_row['id'] ) ?: __( '(no title)', 'mcrb' ) ); ?></strong></td>
					<td><a href="<?php echo esc_url( $mcrb_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( wp_make_link_relative( $mcrb_url ) ); ?></a></td>
					<td><?php echo esc_html( $mcrb_row['template'] ); ?></td>
					<td><?php echo $mcrb_row['words'] < MCRB_SHORT_PAGE_WORDS ? '<strong>' . esc_html( $mcrb_row['words'] ) . '</strong>' : esc_html( $mcrb_row['words'] ); ?></td>
					<td><?php echo '' !== $mcrb_row['rank_math'] ? esc_html( $mcrb_row['rank_math'] ) : '<span class="description">' . esc_html__( '(default)', 'mcrb' ) . '</span>'; ?></td>
					<td><?php echo $mcrb_row['flags'] ? '<strong>' . implode( '</strong><br><strong>', array_map( 'esc_html', $mcrb_row['flags'] ) ) . '</strong>' : '—'; ?></td>
					<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $mcrb_row['id'] ) ); ?>"><?php esc_html_e( 'Edit', 'mcrb' ); ?></a></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}
