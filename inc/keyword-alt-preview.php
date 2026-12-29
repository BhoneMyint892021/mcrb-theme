<?php
/**
 * Tools → MCRB tools → "Keyword alts (preview)" (0.9.31, read-only): every
 * published page and post, every photo the keyword-alt rule looks at, with
 * its alt today and its alt after 0.9.31 (inc/keyword-alt.php), so client
 * can see that only the photos whose Media Library alt starts with the
 * page's focus keyword + ":" change (0.9.32). Nothing is written.
 *
 * @package mcrb
 */

defined( 'ABSPATH' ) || exit;

/**
 * Old hero alt (theme text before 0.9.31), for the "today" column.
 */
const MCRB_HERO_ALT_BEFORE = 'Big bikes and scooters in the courtyard of our shop on Sukhumvit 26';

/**
 * Rows of one page: [where, thumb URL, file, alt today, alt after].
 *
 * @param WP_Post $post Page or post.
 * @return array<int,array{0:string,1:string,2:string,3:string,4:string}>
 */
function mcrb_keyword_alt_rows( $post ) {
	$rows  = array();
	$thumb = function ( $id, $src ) {
		$url = $id ? (string) wp_get_attachment_image_url( $id, 'thumbnail' ) : (string) $src;
		$file = $id ? wp_basename( (string) get_attached_file( $id ) ) : wp_basename( strtok( (string) $src, '?' ) );
		return array( $url, $file );
	};

	// Homepage hero (theme photo: theme text; Hero image field: its Media Library alt, unchanged).
	if ( (int) get_option( 'page_on_front' ) === (int) $post->ID && function_exists( 'mcrb_hero_poster' ) ) {
		$hero   = mcrb_hero_poster();
		$theme  = false !== strpos( (string) $hero['jpg'], '/assets/images/' );
		$rows[] = array( __( 'Homepage hero', 'mcrb' ), (string) $hero['jpg'], wp_basename( strtok( (string) $hero['jpg'], '?' ) ), $theme ? MCRB_HERO_ALT_BEFORE : (string) $hero['alt'], (string) $hero['alt'] );
	}

	if ( function_exists( 'mcrb_price_page' ) ) {
		mcrb_price_page( $post );
	}
	$GLOBALS['mcrb_hidden_claims_log'] = array();
	$html = wpautop( strip_shortcodes( (string) $post->post_content ) );
	if ( function_exists( 'mcrb_extras_prep' ) ) {
		$html = mcrb_extras_prep( $html, $post->ID, true );
	}
	try {
		$result = mcrb_clean_content( $html, mcrb_content_clean_args( $post ) );
	} catch ( Throwable $e ) {
		return array( array( __( 'Error', 'mcrb' ), '', '', $e->getMessage(), '' ) );
	}

	// Bike pages: the main photo (first gallery photo; greyed old photo on "not available" pages).
	if ( 'page' === $post->post_type && mcrb_is_bike_page( $post ) ) {
		$bike   = mcrb_get_bike( $post );
		$photos = mcrb_bike_gallery( $bike, $result['images'] );
		if ( function_exists( 'mcrb_unavailable_page' ) && mcrb_unavailable_page( $post ) && function_exists( 'mcrb_off_page_photos' ) ) {
			$photos = mcrb_off_page_photos( $post, $bike, $photos );
		}
		if ( $photos ) {
			$after  = mcrb_keyword_first_photo( $photos, $post->ID );
			$t      = $thumb( (int) $photos[0]['id'], (string) $photos[0]['src'] );
			$rows[] = array( __( 'Bike main photo', 'mcrb' ), $t[0], $t[1], (string) $photos[0]['alt'], (string) $after[0]['alt'] );
		}
	}

	// Old page photos in the text.
	foreach ( (array) ( $result['alts'] ?? array() ) as $img ) {
		$t      = $thumb( (int) $img['id'], (string) $img['src'] );
		$rows[] = array( $img['id'] ? __( 'Photo in the text (Media Library)', 'mcrb' ) : __( 'Photo in the text (not in Media Library)', 'mcrb' ), $t[0], $t[1], (string) $img['before'], (string) $img['after'] );
	}
	return $rows;
}

/**
 * The section on the Tools page.
 */
function mcrb_keyword_alt_section() {
	$run  = isset( $_GET['mcrb_kwalt'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view.
	$only = isset( $_GET['mcrb_kwalt_changes'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view.
	$base = admin_url( 'tools.php?page=mcrb-tools' );
	?>
	<hr>
	<h2 id="mcrb-kwalt"><?php esc_html_e( 'Keyword alts (preview, read-only)', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( '0.9.31 / 0.9.32 (client): the bike main photo (also the greyed photo of "not available" pages) and the old photos in the page text use their Media Library alt ONLY when it STARTS with the page\'s Rank Math focus keyword (the first one) followed right away by a colon, not case-sensitive (0.9.32, e.g. "Rent Honda Click in Bangkok: white …"); an alt that only contains the keyword elsewhere does not count; every other alt stays as it was. Homepage hero (theme photo): new alt text. Thumbnails, bike cards and other photos are not listed: they do not change. Nothing is written.', 'mcrb' ); ?></p>
	<p>
		<a class="button" href="<?php echo esc_url( add_query_arg( 'mcrb_kwalt', '1', $base ) . '#mcrb-kwalt' ); ?>"><?php esc_html_e( 'Preview every page', 'mcrb' ); ?></a>
		<a class="button" href="<?php echo esc_url( add_query_arg( array( 'mcrb_kwalt' => '1', 'mcrb_kwalt_changes' => '1' ), $base ) . '#mcrb-kwalt' ); ?>"><?php esc_html_e( 'Only the photos that change', 'mcrb' ); ?></a>
	</p>
	<?php
	if ( ! $run ) {
		return;
	}
	$posts = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array( 'type' => 'ASC', 'title' => 'ASC' ),
		)
	);
	$total   = 0;
	$changed = 0;
	$body    = '';
	foreach ( $posts as $post ) {
		$keyword = function_exists( 'mcrb_focus_keyword' ) ? mcrb_focus_keyword( $post->ID ) : '';
		foreach ( mcrb_keyword_alt_rows( $post ) as $row ) {
			++$total;
			$diff = $row[3] !== $row[4];
			if ( $diff ) {
				++$changed;
			}
			if ( $only && ! $diff ) {
				continue;
			}
			$body .= '<tr' . ( $diff ? ' style="background:#fff8e5"' : '' ) . '>'
				. '<td><a href="' . esc_url( get_permalink( $post ) ) . '" target="_blank" rel="noopener">' . esc_html( get_the_title( $post ) ) . '</a><br><code>' . esc_html( $post->post_name ) . '</code></td>'
				. '<td>' . esc_html( '' !== $keyword ? $keyword : '—' ) . '</td>'
				. '<td>' . esc_html( $row[0] ) . '</td>'
				. '<td>' . ( '' !== $row[1] ? '<img src="' . esc_url( $row[1] ) . '" alt="" width="60" style="height:auto;max-height:60px;object-fit:contain"><br>' : '' ) . '<code>' . esc_html( $row[2] ) . '</code></td>'
				. '<td>' . esc_html( $row[3] ) . '</td>'
				. '<td>' . ( $diff ? '<strong>' . esc_html( $row[4] ) . '</strong>' : esc_html( $row[4] ) ) . '</td>'
				. '<td>' . ( $diff ? '<strong>' . esc_html__( 'changes', 'mcrb' ) . '</strong>' : esc_html__( 'same', 'mcrb' ) ) . '</td>'
				. '</tr>';
		}
	}
	?>
	<p><strong>
		<?php
		/* translators: 1: pages, 2: photos, 3: photos that change. */
		echo esc_html( sprintf( __( '%1$d published pages and posts, %2$d photos: %3$d change, every other alt stays the same.', 'mcrb' ), count( $posts ), $total, $changed ) );
		?>
	</strong></p>
	<table class="widefat striped">
		<thead><tr><th><?php esc_html_e( 'Page', 'mcrb' ); ?></th><th><?php esc_html_e( 'Focus keyword', 'mcrb' ); ?></th><th><?php esc_html_e( 'Where', 'mcrb' ); ?></th><th><?php esc_html_e( 'Photo', 'mcrb' ); ?></th><th><?php esc_html_e( 'Alt today', 'mcrb' ); ?></th><th><?php esc_html_e( 'Alt after 0.9.31', 'mcrb' ); ?></th><th></th></tr></thead>
		<tbody><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></tbody>
	</table>
	<?php
}
