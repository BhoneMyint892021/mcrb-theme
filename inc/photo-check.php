<?php
/**
 * Photo check (Tools > MCRB tools): finds bike photos that will not
 * look right in the white 4:3 card box.
 *
 * For each bike photo, the 4 corners are sampled with GD (a 6×6 px block
 * in each corner, transparent pixels count as white):
 * - "dark / not white background" when the corner average is under 200
 *   (0 = black, 255 = white);
 * - "very small" when the image is under 600 px wide.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Corner brightness under this = dark / not white background. */
const MCRB_PHOTO_MIN_CORNER = 200;

/** Width under this = very small. */
const MCRB_PHOTO_MIN_WIDTH = 600;

/**
 * Analyses one image file.
 *
 * @param string $file Path to the image.
 * @return array{ok:bool,width:int,height:int,corner:int|null,flags:string[],error:string}
 */
function mcrb_photo_check_file( $file ) {
	$result = array(
		'ok'     => false,
		'width'  => 0,
		'height' => 0,
		'corner' => null,
		'flags'  => array(),
		'error'  => '',
	);
	if ( ! $file || ! is_readable( $file ) ) {
		$result['error'] = __( 'File not found', 'mcrb' );
		return $result;
	}
	$size = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $size ) {
		$result['error'] = __( 'Not an image', 'mcrb' );
		return $result;
	}
	$result['width']  = (int) $size[0];
	$result['height'] = (int) $size[1];
	if ( $result['width'] < MCRB_PHOTO_MIN_WIDTH ) {
		$result['flags'][] = __( 'very small', 'mcrb' );
	}

	if ( ! function_exists( 'imagecreatefromstring' ) ) {
		$result['error'] = __( 'GD is not available: background not checked', 'mcrb' );
		$result['ok']    = ! $result['flags'];
		return $result;
	}
	// Flattened onto white: transparent corners count as white.
	$image = mcrb_image_load_flat( $file );
	if ( ! $image ) {
		$result['error'] = __( 'Could not read the image', 'mcrb' );
		return $result;
	}

	$w      = imagesx( $image );
	$h      = imagesy( $image );
	$block  = max( 1, min( 6, (int) floor( min( $w, $h ) / 4 ) ) );
	$starts = array(
		array( 0, 0 ),
		array( $w - $block, 0 ),
		array( 0, $h - $block ),
		array( $w - $block, $h - $block ),
	);
	$sum    = 0;
	$count  = 0;
	foreach ( $starts as $start ) {
		for ( $x = $start[0]; $x < $start[0] + $block; $x++ ) {
			for ( $y = $start[1]; $y < $start[1] + $block; $y++ ) {
				$rgba  = imagecolorsforindex( $image, imagecolorat( $image, $x, $y ) );
				$alpha = $rgba['alpha'] / 127; // 1 = fully transparent: shows as white on the card.
				$value = ( $rgba['red'] + $rgba['green'] + $rgba['blue'] ) / 3;
				$sum  += $value * ( 1 - $alpha ) + 255 * $alpha;
				++$count;
			}
		}
	}
	imagedestroy( $image );

	$result['corner'] = (int) round( $sum / max( 1, $count ) );
	if ( $result['corner'] < MCRB_PHOTO_MIN_CORNER ) {
		array_unshift( $result['flags'], __( 'dark / not white background', 'mcrb' ) );
	}
	$result['ok'] = ! $result['flags'];
	return $result;
}

/**
 * Checks Photo and Photo 2–5 of every bike page (the trimmed copy when
 * there is one: that is the image the site shows).
 *
 * @return array<int,array{bike:array,field:string,photo:int,check:array|null}>
 */
function mcrb_photo_check_bikes() {
	$rows = array();
	foreach ( mcrb_get_bikes() as $bike ) {
		$photos = mcrb_bike_photos( $bike['id'] );
		if ( ! $photos ) {
			$rows[] = array(
				'bike'  => $bike,
				'field' => __( 'Photo', 'mcrb' ),
				'photo' => 0,
				'check' => null,
			);
			continue;
		}
		// Photo 2–5 that look like an earlier photo of the same bike were
		// hidden from the gallery before part 18b; they are always shown now.
		$hashes = array();
		foreach ( $photos as $photo ) {
			$hash = function_exists( 'mcrb_image_hash' ) ? mcrb_image_hash( $photo['id'] ) : '';
			$was  = false;
			foreach ( $hashes as $other ) {
				if ( '' !== $hash && mcrb_image_hash_close( $hash, $other ) ) {
					$was = true;
					break;
				}
			}
			if ( '' !== $hash ) {
				$hashes[] = $hash;
			}
			$rows[] = array(
				'bike'       => $bike,
				'field'      => $photo['field'],
				'photo'      => $photo['id'],
				'check'      => mcrb_photo_check_file( get_attached_file( $photo['id'] ) ),
				'was_hidden' => $was,
			);
		}
	}
	return $rows;
}

/**
 * Prints the "Photo check" section of Tools > MCRB tools.
 *
 * @param array|null $rows Result of mcrb_photo_check_bikes(), or null before the check.
 */
function mcrb_photo_check_section( $rows ) {
	?>
	<hr>
	<h2><?php esc_html_e( 'Photo check', 'mcrb' ); ?></h2>
	<p>
		<?php
		printf(
			/* translators: 1: corner brightness limit, 2: width limit. */
			esc_html__( 'Bike cards show every photo in a white 4:3 box. This check samples the 4 corners of each bike photo: a corner average under %1$d means a dark or coloured background (replace it with a white-background photo); photos under %2$d px wide look blurry.', 'mcrb' ),
			(int) MCRB_PHOTO_MIN_CORNER,
			(int) MCRB_PHOTO_MIN_WIDTH
		);
		?>
	</p>
	<form method="post">
		<?php wp_nonce_field( 'mcrb_photo_check', 'mcrb_photo_nonce' ); ?>
		<?php submit_button( __( 'Run photo check', 'mcrb' ), 'secondary', 'mcrb_photo_run', false ); ?>
	</form>
	<?php if ( null === $rows ) : ?>
		<?php return; ?>
	<?php endif; ?>
	<?php
	$flagged = count(
		array_filter(
			$rows,
			static function ( $row ) {
				return ! $row['check'] || ! $row['check']['ok'];
			}
		)
	);
	?>
	<p>
		<?php
		/* translators: 1: photos to replace, 2: bikes checked. */
		printf( esc_html__( '%1$d of %2$d photos need a look.', 'mcrb' ), (int) $flagged, count( $rows ) );
		?>
	</p>
	<?php
	$mcrb_more = array();
	foreach ( $rows as $mcrb_row ) {
		if ( ! empty( $mcrb_row['was_hidden'] ) ) {
			$mcrb_more[ $mcrb_row['bike']['name'] ] = ( $mcrb_more[ $mcrb_row['bike']['name'] ] ?? 0 ) + 1;
		}
	}
	?>
	<?php if ( $mcrb_more ) : ?>
		<p>
			<strong><?php esc_html_e( 'Bike pages that now show more photos:', 'mcrb' ); ?></strong>
			<?php
			echo esc_html(
				implode(
					', ',
					array_map(
						static function ( $name, $n ) {
							return $name . ' (+' . $n . ')';
						},
						array_keys( $mcrb_more ),
						$mcrb_more
					)
				)
			);
			?>
		</p>
	<?php endif; ?>
	<table class="widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Photo', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Bike', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Field', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Size', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Corners', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Result', 'mcrb' ); ?></th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $rows as $mcrb_row ) : ?>
				<?php
				$mcrb_bike  = $mcrb_row['bike'];
				$mcrb_check = $mcrb_row['check'];
				$mcrb_edit  = get_edit_post_link( $mcrb_bike['id'] );
				?>
				<tr>
					<td style="width:96px">
						<?php
						echo $mcrb_row['photo']
							? wp_get_attachment_image( $mcrb_row['photo'], array( 88, 66 ), false, array( 'style' => 'width:88px;height:66px;object-fit:contain;background:#fff;border:1px solid #ddd' ) )
							: '—';
						?>
					</td>
					<td><?php echo esc_html( $mcrb_bike['name'] ); ?></td>
					<td><?php echo esc_html( $mcrb_row['field'] ); ?></td>
					<td><?php echo $mcrb_check && $mcrb_check['width'] ? esc_html( $mcrb_check['width'] . ' × ' . $mcrb_check['height'] ) : '—'; ?></td>
					<td><?php echo $mcrb_check && null !== $mcrb_check['corner'] ? esc_html( $mcrb_check['corner'] . ' / 255' ) : '—'; ?></td>
					<td>
						<?php
						if ( ! $mcrb_check ) {
							echo '<strong>' . esc_html__( 'No photo', 'mcrb' ) . '</strong>';
						} elseif ( $mcrb_check['ok'] ) {
							echo esc_html__( 'OK', 'mcrb' );
						} else {
							echo '<strong>' . esc_html( implode( ', ', $mcrb_check['flags'] ) ) . '</strong>';
						}
						if ( $mcrb_check && '' !== $mcrb_check['error'] ) {
							echo '<br><small>' . esc_html( $mcrb_check['error'] ) . '</small>';
						}
						if ( ! empty( $mcrb_row['was_hidden'] ) ) {
							echo '<br><em>' . esc_html__( 'Now shown in the gallery (was hidden as a look-alike of an earlier photo).', 'mcrb' ) . '</em>';
						}
						?>
					</td>
					<td>
						<?php if ( ! $mcrb_check || ! $mcrb_check['ok'] ) : ?>
							<a href="<?php echo esc_url( $mcrb_edit ); ?>"><?php esc_html_e( 'Replace this photo', 'mcrb' ); ?></a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}
