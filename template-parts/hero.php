<?php
/**
 * Homepage hero (approved design, board "Home"): dark band with the teal
 * ring, the pill ("#1 motorcycle rental in Bangkok since 2013"), the H1
 * "Bangkok Motorcycle Rental" with its teal second line, the lead, the
 * price line, a rounded photo / video box on the right, and the white
 * booking card under both.
 *
 * The pill and the H1 are lines of the old homepage text, shown here word
 * for word (inc/old-text.php, mcrb_old_text_moved()).
 *
 * Media: the front page field "Hero video (MP4)" plays in the box (poster
 * first, main.js attaches it after "load", 900px+ only); else the "Hero
 * image" field; else the theme's shop photo (big bikes in the courtyard).
 * 0.9.36: without a video, on desktop the photo is followed by the 3 old
 * slider photos in a crossfade (mcrb_hero_slides(), main.js part 16,
 * added after "load": the first photo stays the LCP).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

$mcrb_since = mcrb_contact( 'mcrb_since' );

/* translators: %s: year. */
$mcrb_pill  = mcrb_old_text_moved( 'hero_pill', 'title', sprintf( __( '#1 motorcycle rental in Bangkok since %s', 'mcrb' ), $mcrb_since ) );
$mcrb_field = mcrb_home_field( 'mcrb_home_hero_title' );
if ( '' !== $mcrb_field ) {
	$mcrb_title = array_map( 'trim', explode( '|', $mcrb_field, 2 ) );
} else {
	$mcrb_title = array( mcrb_old_text_moved( 'hero_title', 'title', __( 'Bangkok Motorcycle Rental', 'mcrb' ) ), __( 'big bikes, scooters & riding lessons', 'mcrb' ) );
}

// Media: video field, else image field, else the theme shop photo.
$mcrb_front  = (int) get_option( 'page_on_front' );
$mcrb_video  = $mcrb_front ? mcrb_field( 'mcrb_home_hero_video', $mcrb_front ) : '';
$mcrb_video  = is_array( $mcrb_video ) ? ( $mcrb_video['url'] ?? '' ) : ( is_numeric( $mcrb_video ) ? wp_get_attachment_url( (int) $mcrb_video ) : (string) $mcrb_video );
$mcrb_poster = mcrb_hero_poster();
$mcrb_slides = '' === $mcrb_video && function_exists( 'mcrb_hero_slides' ) ? mcrb_hero_slides() : array();
// 0.9.43 (developer, 2 Dec 2026): the slideshow opens on the first slider
// photo and the courtyard photo comes last. Done here only (no code in the
// page head, unlike 0.9.39). 0.9.44 (client, 2 Dec 2026): phones too.
$mcrb_hero_first = $mcrb_slides ? $mcrb_slides[0] : null;
if ( $mcrb_hero_first ) {
	$mcrb_slides   = array_slice( $mcrb_slides, 1 );
	$mcrb_slides[] = array(
		'src'    => $mcrb_poster['jpg'],
		'srcset' => $mcrb_poster['srcset'],
	);
}

// Prices: lowest real prices, the design values as fallback.
$mcrb_from_scooter = mcrb_bikes_from_price( 'day', 'scooter' ) ?: 300;
$mcrb_from_big     = mcrb_bikes_from_price( 'day', 'big-scooter' ) ?: 900;
$mcrb_custom       = mcrb_home_field( 'mcrb_home_hero_text' );
$mcrb_fleet        = mcrb_fleet_size( mcrb_is_thai() ); // Thai: "รถมากกว่า 60 คัน" (no "+").
?>
<section class="hero hero--mcrb" aria-labelledby="hero-title">
	<span class="hero__ring" aria-hidden="true"></span>

	<div class="container hero__grid">
		<div class="hero__text">
			<p class="pill pill--solid"><?php echo esc_html( $mcrb_pill ); ?></p>

			<h1 class="hero__title" id="hero-title">
				<?php echo esc_html( $mcrb_title[0] ); ?>
				<?php if ( ! empty( $mcrb_title[1] ) ) : ?>
					<span class="hero__accent"><?php echo esc_html( $mcrb_title[1] ); ?></span>
				<?php endif; ?>
			</h1>

			<?php if ( '' !== $mcrb_custom ) : ?>
				<p class="hero__lead"><?php echo esc_html( $mcrb_custom ); ?></p>
			<?php else : ?>
				<p class="hero__lead">
					<?php
					/* translators: %s: fleet size ("60+"). */
					echo esc_html( sprintf( __( '%s bikes from our shop on Sukhumvit 26. Two helmets and a phone holder come free with every bike.', 'mcrb' ), $mcrb_fleet ) );
					?>
				</p>
			<?php endif; ?>

			<p class="hero__prices">
				<?php
				// One sentence, the prices as placeholders (never translated).
				printf(
					/* translators: 1: scooter price a day, 2: big scooter price a day. */
					esc_html__( 'Scooters from %1$s / day · big scooters from %2$s / day', 'mcrb' ),
					'<b data-no-translation>' . esc_html( mcrb_price( $mcrb_from_scooter ) ) . '</b>', // phpcs:ignore WordPress.Security.EscapeOutput -- escaped.
					'<b data-no-translation>' . esc_html( mcrb_price( $mcrb_from_big ) ) . '</b>' // phpcs:ignore WordPress.Security.EscapeOutput -- escaped.
				);
				?>
			</p>
		</div>

		<div class="hero__media"<?php echo $mcrb_slides ? ' data-hero-slides="' . esc_attr( wp_json_encode( $mcrb_slides ) ) . '"' : ''; ?>>
			<?php if ( '' !== $mcrb_video ) : ?>
				<video class="hero__video" muted autoplay loop playsinline disablepictureinpicture preload="none" tabindex="-1" aria-hidden="true" poster="<?php echo esc_url( $mcrb_poster['jpg'] ); ?>" data-hero-video>
					<source data-src="<?php echo esc_url( $mcrb_video ); ?>" type="video/mp4" media="(min-width: 900px)">
				</video>
			<?php else : ?>
				<picture class="hero__pic">
				<?php if ( $mcrb_hero_first ) : ?>
					<source srcset="<?php echo esc_attr( '' !== $mcrb_hero_first['srcset'] ? $mcrb_hero_first['srcset'] : $mcrb_hero_first['src'] ); ?>" sizes="(max-width: 899px) 92vw, 600px">
				<?php endif; ?>
				<img class="hero__img" src="<?php echo esc_url( $mcrb_poster['jpg'] ); ?>"<?php echo '' !== $mcrb_poster['srcset'] ? ' srcset="' . esc_attr( $mcrb_poster['srcset'] ) . '" sizes="(max-width: 899px) 92vw, 600px"' : ''; ?> width="1200" height="900" alt="<?php echo esc_attr( $mcrb_poster['alt'] ); ?>" fetchpriority="high" decoding="async">
				</picture>
			<?php endif; ?>
		</div>
	</div>

	<div class="container hero__book">
		<?php get_template_part( 'template-parts/booking-bar' ); ?>
	</div>
</section>
