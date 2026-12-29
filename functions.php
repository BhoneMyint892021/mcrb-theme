<?php
/**
 * MCRB theme bootstrap.
 *
 * Only loads the files in /inc. Each file has one job, see README.md.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

define( 'MCRB_DIR', get_template_directory() );
define( 'MCRB_URI', get_template_directory_uri() );

/** Page template used by every bike page (relative to the theme folder). */
define( 'MCRB_BIKE_TEMPLATE', 'templates/template-bike.php' );

/** Contact page slug (/rent-a-motorcycle-now/) and its template. */
define( 'MCRB_CONTACT_SLUG', 'rent-a-motorcycle-now' );
define( 'MCRB_CONTACT_TEMPLATE', 'templates/template-contact.php' );

/** Slug of the big scooter category page (created as a draft if missing). */
define( 'MCRB_BIG_SCOOTER_SLUG', 'big-scooter' ); // /motorcycle-rental-in-bangkok/big-scooter/

/** Page template of the FAQ page. */
define( 'MCRB_FAQ_TEMPLATE', 'templates/template-faq.php' );
define( 'MCRB_BLOG_SLUG', 'blog' );

/** Page template of the bike category pages. */
define( 'MCRB_CATEGORY_TEMPLATE', 'templates/template-category.php' );

/** Page template of the "Work with us" page, and that page's slug (kept). */
define( 'MCRB_JOBS_TEMPLATE', 'templates/template-jobs.php' );
define( 'MCRB_JOBS_SLUG', 'for-performers' );

/** Templates of the Services page and the Second-hand page. */
define( 'MCRB_SERVICES_TEMPLATE', 'templates/template-services.php' );
define( 'MCRB_SECOND_HAND_TEMPLATE', 'templates/template-second-hand.php' );

require MCRB_DIR . '/inc/gettext-guard.php'; // First: translations with broken placeholders never reach sprintf().
require MCRB_DIR . '/inc/setup.php';
require MCRB_DIR . '/inc/assets.php';
require MCRB_DIR . '/inc/contact-settings.php';
require MCRB_DIR . '/inc/helpers.php';
require MCRB_DIR . '/inc/bikes.php';
require MCRB_DIR . '/inc/content-cleaner.php';
require MCRB_DIR . '/inc/keyword-alt.php'; // 0.9.31: main photo alt = Media Library alt only when it holds the focus keyword.
require MCRB_DIR . '/inc/comparison.php'; // 0.8.5: comparison table (Why choose us / top motorcycle), staging only until client OKs.
require MCRB_DIR . '/inc/hidden-claims.php'; // 0.9.22: hidden claims (approved exception, client 27 Nov 2026).
require MCRB_DIR . '/inc/layouts.php'; // 0.8.0: old text layouts (cards, intro blocks, rental options), every word kept.
require MCRB_DIR . '/inc/faq.php';
require MCRB_DIR . '/inc/blog.php';
require MCRB_DIR . '/inc/about.php';
require MCRB_DIR . '/inc/services.php';
require MCRB_DIR . '/inc/second-hand.php';
require MCRB_DIR . '/inc/internal-links.php';
require MCRB_DIR . '/inc/languages.php';
require MCRB_DIR . '/inc/acf-fields.php';
require MCRB_DIR . '/inc/contact-form.php';
require MCRB_DIR . '/inc/jobs.php';
require MCRB_DIR . '/inc/cf7.php'; // Contact Form 7 + reCAPTCHA only on pages with a CF7 form.
require MCRB_DIR . '/inc/shop-photos.php';
require MCRB_DIR . '/inc/speed.php'; // Speed clean-up: unused plugin files not loaded (Customizer switch).
require MCRB_DIR . '/inc/lessons.php'; // Riding lesson prices (Customizer "Riding lessons").
require MCRB_DIR . '/inc/rank-math.php';
require MCRB_DIR . '/inc/old-text.php'; // Homepage: every word of the old homepage text.
require MCRB_DIR . '/inc/home-sections.php'; // Homepage: Media Library photos by upload path, homepage map.
require MCRB_DIR . '/inc/elementor-extras.php'; // Step 5: old Elementor text and photos missing from the page text (sliders, carousels), shown under the old text.
require MCRB_DIR . '/inc/social-chat.php'; // Social Chat plugin (floating WhatsApp "Contact Us" button) in Thai on Thai pages.
require MCRB_DIR . '/inc/svg.php'; // SVG uploads for admins (logos), cleaned on upload.

if ( is_admin() ) {
	require MCRB_DIR . '/inc/admin-import.php';
	require MCRB_DIR . '/inc/photo-check.php';
	require MCRB_DIR . '/inc/photo-trim.php';
	require MCRB_DIR . '/inc/elementor-check.php';
	require MCRB_DIR . '/inc/pages-audit.php';
	require MCRB_DIR . '/inc/launch-redirects.php';
	require MCRB_DIR . '/inc/seo-titles.php';
	require MCRB_DIR . '/inc/rank-math-analysis.php';
	require MCRB_DIR . '/inc/thai-glossary.php';
	require MCRB_DIR . '/inc/faq-answers.php';
	require MCRB_DIR . '/inc/why-page.php';
	require MCRB_DIR . '/inc/page-word-check.php';
	require MCRB_DIR . '/inc/bike-templates.php';
	require MCRB_DIR . '/inc/step5-pages.php'; // Tools → MCRB tools → Step 5 page templates (Preview → Apply → Undo). // Tools → MCRB tools → Bike page templates (Preview → Apply → Undo). // Tools → MCRB tools → Page word check, Find a page (read-only).
	require MCRB_DIR . '/inc/home-reviews.php'; // Tools → MCRB tools → Homepage reviews (Preview → Apply → Undo).
	require MCRB_DIR . '/inc/text-fixes.php';
	require MCRB_DIR . '/inc/tracking-check.php';
	require MCRB_DIR . '/inc/url-check.php'; // Step 6: URL check, live vs staging (read-only).
	require MCRB_DIR . '/inc/plugins-list.php'; // Step 6: plugins list for client (read-only).
	require MCRB_DIR . '/inc/find-text.php'; // Find text everywhere (read-only).
	require MCRB_DIR . '/inc/keyword-alt-preview.php'; // 0.9.31: Keyword alts preview (read-only).
	require MCRB_DIR . '/inc/bike-data.php'; // Tools → MCRB tools → Bike data (Preview → Apply → Undo).
	require MCRB_DIR . '/inc/admin-tools.php'; // Tools → MCRB tools (the MRB tools page is off).
}
