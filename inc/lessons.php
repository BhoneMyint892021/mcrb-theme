<?php
/**
 * Riding lesson prices (Appearance > Customize > "Riding lessons"):
 * private 1-on-1 lessons, bike and helmet included, automatic or manual:
 * 1 hour, the 3-hour package and the price per hour from the 4th hour.
 *
 * Shown on the driving class page (/motorbike-driving-class-in-bangkok/,
 * mcrb_lesson_prices_block(), right after the hero), as "from ฿1,500 /
 * hour" on the Services page card "Riding lessons & test prep", and in the
 * FAQ answer "How much is a riding lesson?" (Update FAQ answers). The
 * "Book a lesson on WhatsApp" buttons send whatsapp_click with
 * click_location "lesson_prices" (data-mcrb-location).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/** Slug of the driving class page. */
define( 'MCRB_LESSON_SLUG', 'motorcycle-driving-lesson-in-bangkok' );

/**
 * The price fields: key => [default, label].
 *
 * @return array<string,array{0:int,1:string}>
 */
function mcrb_lesson_fields() {
	return array(
		'mcrb_lesson_auto_1h'     => array( 1500, __( 'Automatic: 1 hour (THB)', 'mcrb' ) ),
		'mcrb_lesson_auto_3h'     => array( 3600, __( 'Automatic: 3-hour package (THB)', 'mcrb' ) ),
		'mcrb_lesson_auto_more'   => array( 1200, __( 'Automatic: per hour from the 4th hour (THB)', 'mcrb' ) ),
		'mcrb_lesson_manual_1h'   => array( 1800, __( 'Manual: 1 hour (THB)', 'mcrb' ) ),
		'mcrb_lesson_manual_3h'   => array( 4500, __( 'Manual: 3-hour package (THB)', 'mcrb' ) ),
		'mcrb_lesson_manual_more' => array( 1500, __( 'Manual: per hour from the 4th hour (THB)', 'mcrb' ) ),
	);
}

/**
 * One lesson price (Customizer value or default).
 *
 * @param string $type auto|manual.
 * @param string $what 1h|3h|more.
 * @return float
 */
function mcrb_lesson_price( $type, $what ) {
	$key    = 'mcrb_lesson_' . ( 'manual' === $type ? 'manual' : 'auto' ) . '_' . $what;
	$fields = mcrb_lesson_fields();
	$value  = get_theme_mod( $key, $fields[ $key ][0] ?? 0 );
	$value  = is_numeric( $value ) ? (float) $value : (float) ( $fields[ $key ][0] ?? 0 );
	return max( 0, $value );
}

/**
 * FAQ answer "How much is a riding lesson?", from the prices (English: the
 * FAQ page text is English, TranslatePress translates it).
 *
 * @return string
 */
function mcrb_lesson_faq_answer() {
	return sprintf(
		'Automatic: %1$s for 1 hour or %2$s for 3 hours. Manual: %3$s for 1 hour or %4$s for 3 hours. Extra hours after that cost %5$s (automatic) or %6$s (manual).',
		mcrb_price( mcrb_lesson_price( 'auto', '1h' ) ),
		mcrb_price( mcrb_lesson_price( 'auto', '3h' ) ),
		mcrb_price( mcrb_lesson_price( 'manual', '1h' ) ),
		mcrb_price( mcrb_lesson_price( 'manual', '3h' ) ),
		mcrb_price( mcrb_lesson_price( 'auto', 'more' ) ),
		mcrb_price( mcrb_lesson_price( 'manual', 'more' ) )
	);
}

/**
 * The same answer in Thai (Thai glossary).
 *
 * @return string
 */
function mcrb_lesson_faq_answer_thai() {
	return sprintf(
		'เกียร์ออโต้: %1$s ต่อ 1 ชั่วโมง หรือ %2$s ต่อ 3 ชั่วโมง เกียร์ธรรมดา: %3$s ต่อ 1 ชั่วโมง หรือ %4$s ต่อ 3 ชั่วโมง ชั่วโมงต่อจากนั้น %5$s (เกียร์ออโต้) หรือ %6$s (เกียร์ธรรมดา)',
		mcrb_price( mcrb_lesson_price( 'auto', '1h' ) ),
		mcrb_price( mcrb_lesson_price( 'auto', '3h' ) ),
		mcrb_price( mcrb_lesson_price( 'manual', '1h' ) ),
		mcrb_price( mcrb_lesson_price( 'manual', '3h' ) ),
		mcrb_price( mcrb_lesson_price( 'auto', 'more' ) ),
		mcrb_price( mcrb_lesson_price( 'manual', 'more' ) )
	);
}

/**
 * Hero lead of the driving class page while its "Hero text" field is empty
 * (instead of the first sentence of the old text, "How and where can I
 * learn to drive a motorbike, sulky, bike, or cruiser?…").
 *
 * @return string
 */
function mcrb_lesson_lead() {
	return __( 'Private 1-on-1 riding lessons in Bangkok, on automatic or manual bikes. Learn the basics or get ready for your practical riding test.', 'mcrb' );
}

/**
 * Prints the lesson price block (driving class page).
 */
function mcrb_lesson_prices_block() {
	$types = array(
		'auto'   => array( __( 'Automatic motorbike', 'mcrb' ), 'automatic' ),
		'manual' => array( __( 'Manual motorbike', 'mcrb' ), 'manual' ),
	);
	?>
	<section class="container lesson-prices" aria-labelledby="lesson-prices-title">
		<p class="eyebrow"><?php esc_html_e( 'Riding lessons', 'mcrb' ); ?></p>
		<h2 class="section-title section-title--sm" id="lesson-prices-title"><?php esc_html_e( 'Lesson prices', 'mcrb' ); ?></h2>
		<p class="lesson-prices__lead"><?php esc_html_e( 'Private 1-on-1 riding lessons, bike and helmet included.', 'mcrb' ); ?></p>
		<ul class="lesson-cards" role="list">
			<?php foreach ( $types as $mcrb_type => $mcrb_info ) : ?>
				<?php
				$mcrb_1h   = mcrb_lesson_price( $mcrb_type, '1h' );
				$mcrb_3h   = mcrb_lesson_price( $mcrb_type, '3h' );
				$mcrb_more = mcrb_lesson_price( $mcrb_type, 'more' );
				// WhatsApp message: the greeting, then English (the team reads English).
				$mcrb_message = mcrb_whatsapp_greeting() . "\nI'd like to book a riding lesson (" . $mcrb_info[1] . ').';
				?>
				<li class="lesson-card card">
					<h3 class="lesson-card__title"><?php echo esc_html( $mcrb_info[0] ); ?></h3>
					<ul class="lesson-card__rows" role="list">
						<li class="lesson-card__row">
							<span><?php esc_html_e( '1 hour', 'mcrb' ); ?></span>
							<b><?php echo mcrb_nt( esc_html( mcrb_price( $mcrb_1h ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b>
						</li>
						<li class="lesson-card__row lesson-card__row--best">
							<span>
								<?php esc_html_e( '3-hour package', 'mcrb' ); ?>
								<em class="lesson-card__badge"><?php esc_html_e( 'Best value', 'mcrb' ); ?></em>
								<small>
									<?php
									/* translators: %s: price per hour. */
									echo esc_html( sprintf( __( '%s / hour', 'mcrb' ), mcrb_price( round( $mcrb_3h / 3 ) ) ) );
									?>
								</small>
							</span>
							<b><?php echo mcrb_nt( esc_html( mcrb_price( $mcrb_3h ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?></b>
						</li>
						<li class="lesson-card__row">
							<span><?php esc_html_e( 'From the 4th hour', 'mcrb' ); ?></span>
							<b><?php echo mcrb_nt( esc_html( mcrb_price( $mcrb_more ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped. ?><span class="lesson-card__unit"><?php esc_html_e( '/ hour', 'mcrb' ); ?></span></b>
						</li>
					</ul>
					<a class="btn btn--primary btn--block" data-mcrb-location="lesson_prices" href="<?php echo esc_attr( mcrb_whatsapp_url( $mcrb_message ) ); ?>" target="_blank" rel="noopener">
						<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'Book a lesson on WhatsApp', 'mcrb' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="lesson-prices__note"><?php esc_html_e( 'Private 1-on-1 lessons. Bike and helmet included. We help you prepare for the practical riding test; we don’t handle licence applications.', 'mcrb' ); ?></p>
	</section>
	<?php
}

add_action( 'customize_register', 'mcrb_lesson_customize' );
/**
 * Customizer section "Riding lessons".
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function mcrb_lesson_customize( $wp_customize ) {
	$wp_customize->add_section(
		'mcrb_lessons',
		array(
			'title'       => __( 'Riding lessons', 'mcrb' ),
			'description' => __( 'Private 1-on-1 riding lessons, bike and helmet included. Prices in baht, numbers only. Shown on the driving class page, the Services page card and the FAQ answer (Tools → MCRB tools → Update FAQ answers writes the new prices into the FAQ page).', 'mcrb' ),
			'priority'    => 34,
		)
	);
	foreach ( mcrb_lesson_fields() as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $field[0],
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $field[1],
				'section' => 'mcrb_lessons',
				'type'    => 'number',
			)
		);
	}
}

/**
 * The riding school's OWN Google profile (0.9.46, client 11 Dec 2026):
 * "Motorcycle Driving Lessons - Bangkok", Customizer → "Riding lessons on
 * Google" (mcrb_lp_* fields). A second profile, never mixed with the shop's
 * (Our shop on Google, 4.8 · 741): only this box uses these fields, and it
 * is shown ONLY on the driving lesson page (template-parts/standard-page.php,
 * after the lesson prices). No review schema is printed (the theme prints
 * none anywhere), so the 5.0 never becomes the shop's rating.
 *
 * Same style as the shop's rating box (.rating-box, stars from
 * mcrb_rating_stars()). The profile name is never translated
 * (data-no-translation); "%s Google reviews", "Read all reviews on Google"
 * and "Leave a review" come from the Thai glossary. Tracking: the same as
 * the shop's review links (no dataLayer event of their own; GTM can count
 * the outbound clicks), plus data-mcrb-location="lessons_google_profile"
 * so any later event knows the box.
 *
 * Empty link field = that button is hidden; empty name = no box.
 */
function mcrb_lessons_profile_block() {
	$name   = trim( mcrb_contact( 'mcrb_lp_name' ) );
	$value  = str_replace( ',', '.', trim( mcrb_contact( 'mcrb_lp_rating' ) ) );
	$rating = is_numeric( $value ) ? max( 0, min( 5, (float) $value ) ) : 0.0;
	$count  = trim( mcrb_contact( 'mcrb_lp_count' ) );
	$all    = trim( mcrb_contact( 'mcrb_lp_reviews_url' ) );
	$leave  = trim( mcrb_contact( 'mcrb_lp_review_url' ) );
	if ( '' === $name ) {
		return;
	}
	?>
	<section class="container lesson-profile" data-mcrb-location="lessons_google_profile" aria-labelledby="lesson-profile-name">
		<div class="rating-box lesson-profile__box">
			<?php if ( $rating ) : ?>
				<span class="rating-box__number"><?php echo esc_html( number_format_i18n( $rating, 1 ) ); ?></span>
				<?php echo mcrb_rating_stars( $rating, 'rating-stars--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from numbers. ?>
			<?php endif; ?>
			<span class="rating-box__text">
				<strong id="lesson-profile-name" data-no-translation><?php echo esc_html( $name ); ?></strong>
				<?php if ( '' !== $count ) : ?>
					<span>
						<?php
						/* translators: %s: number of reviews. */
						echo esc_html( sprintf( __( '%s Google reviews', 'mcrb' ), $count ) );
						?>
					</span>
				<?php endif; ?>
			</span>
		</div>
		<?php if ( '' !== $all || '' !== $leave ) : ?>
			<p class="lesson-profile__actions">
				<?php if ( '' !== $all ) : ?>
					<a class="btn btn--primary" href="<?php echo esc_url( $all ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read all reviews on Google', 'mcrb' ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== $leave ) : ?>
					<a class="btn btn--line" href="<?php echo esc_url( $leave ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Leave a review', 'mcrb' ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</section>
	<?php
}
