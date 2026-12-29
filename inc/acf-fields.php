<?php
/**
 * ACF field groups, registered in code (works with free ACF, no repeater).
 *
 * - "Bike" fields: shown on pages that use the "Bike page" template.
 * - "Homepage" fields: shown on the page set as the front page.
 *
 * If the site already has its own field group with these names, return
 * false from the 'mcrb_register_acf_fields' filter to skip this one.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', 'mcrb_register_acf_fields' );
/**
 * Registers the local field groups.
 */
function mcrb_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) || ! apply_filters( 'mcrb_register_acf_fields', true ) ) {
		return;
	}

	$f = mcrb_bike_field_names();

	acf_add_local_field_group(
		array(
			'key'                   => 'group_mcrb_bike',
			'title'                 => __( 'Bike', 'mcrb' ),
			'position'              => 'acf_after_title',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => MCRB_BIKE_TEMPLATE,
					),
				),
			),
			'fields'                => array(
				array(
					'key'          => 'field_mcrb_bike_name',
					'name'         => $f['name'],
					'label'        => __( 'Bike name (short)', 'mcrb' ),
					'type'         => 'text',
					'instructions' => __( 'Shown on cards and in the WhatsApp message, e.g. "Honda Click 125". Empty = page title.', 'mcrb' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_mcrb_bike_lead',
					'name'         => $f['lead'],
					'label'        => __( 'Short intro', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'One or two sentences under the title, e.g. "Light, easy and cheap on fuel." Only on this bike page (not a meta description: Rank Math does SEO). Empty = the default line of this bike, else the first real sentence of the page text.', 'mcrb' ),
				),
				array(
					'key'           => 'field_mcrb_bike_class',
					'name'          => $f['class'],
					'label'         => __( 'Class', 'mcrb' ),
					'type'          => 'select',
					'choices'       => mcrb_bike_classes(),
					'default_value' => 'scooter',
					'return_format' => 'value',
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'     => 'field_mcrb_engine_cc',
					'name'    => $f['engine_cc'],
					'label'   => __( 'Engine (cc)', 'mcrb' ),
					'type'    => 'number',
					'min'     => 0,
					'wrapper' => array( 'width' => '25' ),
				),
				array(
					'key'     => 'field_mcrb_price_day',
					'name'    => $f['price_day'],
					'label'   => __( 'Price per day (THB)', 'mcrb' ),
					'type'    => 'number',
					'min'     => 0,
					'wrapper' => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_mcrb_price_week',
					'name'         => $f['price_week'],
					'label'        => __( 'Price per week (THB)', 'mcrb' ),
					'type'         => 'number',
					'min'          => 0,
					'instructions' => __( 'Total for 7 days.', 'mcrb' ),
					'wrapper'      => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_mcrb_price_month',
					'name'         => $f['price_month'],
					'label'        => __( 'Price per month (THB)', 'mcrb' ),
					'type'         => 'number',
					'min'          => 0,
					'instructions' => __( 'Total for 30 days.', 'mcrb' ),
					'wrapper'      => array( 'width' => '25' ),
				),
				array(
					'key'     => 'field_mcrb_deposit',
					'name'    => $f['deposit'],
					'label'   => __( 'Deposit (THB)', 'mcrb' ),
					'type'    => 'number',
					'min'     => 0,
					'wrapper' => array( 'width' => '25' ),
				),
				array(
					'key'           => 'field_mcrb_bike_photo',
					'name'          => $f['photo'],
					'label'         => __( 'Photo', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Empty = featured image.', 'mcrb' ),
					'wrapper'       => array( 'width' => '40' ),
				),
				array(
					'key'     => 'field_mcrb_more_photos',
					'label'   => __( 'More photos', 'mcrb' ),
					'type'    => 'message',
					'message' => __( 'Shown in the bike page gallery after Photo, in this order (Photo 2, Photo 3, Photo 4, Photo 5).', 'mcrb' ),
				),
				array(
					'key'           => 'field_mcrb_bike_photo_2',
					'name'          => $f['photo_2'],
					'label'         => __( 'Photo 2', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'           => 'field_mcrb_bike_photo_3',
					'name'          => $f['photo_3'],
					'label'         => __( 'Photo 3', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'           => 'field_mcrb_bike_photo_4',
					'name'          => $f['photo_4'],
					'label'         => __( 'Photo 4', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'           => 'field_mcrb_bike_photo_5',
					'name'          => $f['photo_5'],
					'label'         => __( 'Photo 5', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'           => 'field_mcrb_bike_old_photos',
					'name'          => $f['old_photos'],
					'label'         => __( 'Photos from the old page text', 'mcrb' ),
					'type'          => 'select',
					'choices'       => array(
						'show' => __( 'Show', 'mcrb' ),
						'hide' => __( 'Hide', 'mcrb' ),
					),
					'default_value' => 'hide',
					'return_format' => 'value',
					'instructions'  => __( 'Hide (default) = the images of the old page text are shown nowhere: not in the gallery, not in the page text. Broken images (missing file) are always removed.', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_specs',
					'name'         => $f['specs'],
					'label'        => __( 'Specs', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 8,
					'new_lines'    => '',
					'instructions' => __( 'One per line, "Label: value". Example: "Fuel tank: 5.5 L".', 'mcrb' ),
					'wrapper'      => array( 'width' => '60' ),
				),
				array(
					'key'           => 'field_mcrb_hide_old_text',
					'name'          => $f['hide_text'],
					'label'         => __( 'Hide old page text', 'mcrb' ),
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 0,
					'instructions'  => __( 'On: the text written in the page editor (old Elementor text) is not shown on this bike page. Lines with prices are always hidden anyway.', 'mcrb' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_mcrb_home',
			'title'    => __( 'Homepage sections', 'mcrb' ),
			'position' => 'normal',
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'fields'   => array(
				array(
					'key'          => 'field_mcrb_home_hero_title',
					'name'         => 'mcrb_home_hero_title',
					'label'        => __( 'Hero title', 'mcrb' ),
					'type'         => 'text',
					'instructions' => __( 'Main H1 of the homepage. The part after "|" is orange. Empty = "Your motorbike in Bangkok,|sorted today."', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_home_hero_text',
					'name'         => 'mcrb_home_hero_text',
					'label'        => __( 'Hero text', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Empty = price line built from the bike prices ("Scooters from ฿300 a day…").', 'mcrb' ),
				),
				array(
					'key'           => 'field_mcrb_home_hero_video',
					'name'          => 'mcrb_home_hero_video',
					'label'         => __( 'Hero video (MP4)', 'mcrb' ),
					'type'          => 'file',
					'return_format' => 'url',
					'mime_types'    => 'mp4',
					'instructions'  => __( 'Optional: plays in the hero photo box instead of the photo. Keep it short, muted and small (about 3 MB). Only played on screens of 900px and more.', 'mcrb' ),
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_mcrb_home_hero_image',
					'name'          => 'mcrb_home_hero_image',
					'label'         => __( 'Hero image', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Replaces the theme shop photo in the hero box (and is the video poster). Landscape, 4:3.', 'mcrb' ),
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_mcrb_home_services',
					'name'         => 'mcrb_home_services',
					'label'        => __( 'Services', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 6,
					'instructions' => __( 'One service per line: "Title | Short text | link". The link is optional (adds "Learn more →"). Empty = default services.', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_home_reviews',
					'name'         => 'mcrb_home_reviews',
					'label'        => __( 'Reviews', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 8,
					'instructions' => __( 'Real customer reviews only. One review per block, blocks separated by an empty line. First line: "Name | Google | 5" (source, stars), next lines: the review. The first 3 are shown.', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_home_reviews_shortcode',
					'name'         => 'mcrb_home_reviews_shortcode',
					'label'        => __( 'Reviews shortcode', 'mcrb' ),
					'type'         => 'text',
					'instructions' => __( 'Optional, e.g. a Google reviews plugin shortcode. Shown instead of the reviews above.', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_home_faq',
					'name'         => 'mcrb_home_faq',
					'label'        => __( 'FAQ', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 10,
					'instructions' => __( 'One question per block, blocks separated by an empty line. First line = question, next lines = answer.', 'mcrb' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_mcrb_contact',
			'title'    => __( 'Contact page', 'mcrb' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => MCRB_CONTACT_TEMPLATE,
					),
				),
			),
			'fields'   => array(
				array(
					'key'          => 'field_mcrb_contact_title',
					'name'         => 'mcrb_contact_title',
					'label'        => __( 'Title (H1)', 'mcrb' ),
					'type'         => 'text',
					'instructions' => __( 'Empty = "Talk to us before you ride".', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_contact_intro',
					'name'         => 'mcrb_contact_intro',
					'label'        => __( 'Intro', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 3,
					'instructions' => __( 'Empty = default text. Address, hours, directions and payment are in Appearance > Customize > MCRB contact & shop.', 'mcrb' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_mcrb_jobs',
			'title'    => __( 'Work with us', 'mcrb' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => MCRB_JOBS_TEMPLATE,
					),
				),
			),
			'fields'   => array(
				array(
					'key'           => 'field_mcrb_jobs_roles',
					'name'          => 'mcrb_jobs_roles',
					'label'         => __( 'Roles', 'mcrb' ),
					'type'          => 'textarea',
					'rows'          => 4,
					'default_value' => mcrb_jobs_default_roles(),
					'instructions'  => __( 'One role per line: "Title · tag · tag" (e.g. "Scooter Driving Instructor · Freelance"). Each line is a card on the page and a choice in the form. Empty = "Scooter Driving Instructor · Freelance". H1 and intro: "Page header" fields (empty = "Work with us" and the default intro). Applications go to the "Job applications email" (Customize → MCRB contact & shop) and to Applications in the admin menu.', 'mcrb' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_mcrb_second_hand',
			'title'    => __( 'Second-hand page', 'mcrb' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => MCRB_SECOND_HAND_TEMPLATE,
					),
				),
			),
			'fields'   => array(
				array(
					'key'           => 'field_mcrb_sale_show_old_text',
					'name'          => 'mcrb_sale_show_old_text',
					'label'         => __( 'Show old page text', 'mcrb' ),
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 0,
					'instructions'  => __( 'Off (default): the text written in the page editor is not shown; the page shows "Every bike we sell comes from our own rental fleet…" instead. On: the old text is shown (without its lines about ownership transfer and documents).', 'mcrb' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_mcrb_page_header',
			'title'    => __( 'Page header', 'mcrb' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'page',
					),
					array(
						'param'    => 'page_type',
						'operator' => '!=',
						'value'    => 'front_page',
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => MCRB_BIKE_TEMPLATE,
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => MCRB_CONTACT_TEMPLATE,
					),
				),
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
			'fields'   => array(
				array(
					'key'          => 'field_mcrb_page_title',
					'name'         => 'mcrb_page_title',
					'label'        => __( 'H1 (optional)', 'mcrb' ),
					'type'         => 'text',
					'instructions' => __( 'Empty = page title (category pages: "Automatic scooter rental in Bangkok"...).', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_page_eyebrow',
					'name'         => 'mcrb_page_eyebrow',
					'label'        => __( 'Eyebrow (optional)', 'mcrb' ),
					'type'         => 'text',
					'instructions' => __( 'Yellow pill above the H1, e.g. "Driving classes".', 'mcrb' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_mcrb_page_chips',
					'name'         => 'mcrb_page_chips',
					'label'        => __( 'Chips (optional)', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 3,
					'instructions' => __( 'One per line, e.g. "2-hour lesson".', 'mcrb' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_mcrb_page_lead',
					'name'         => 'mcrb_page_lead',
					'label'        => __( 'Hero text', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Text under the H1. Empty = the first real sentence of the page text (8+ words; never old lines like "#1 motorbike rental…", "since 2013", "From 200THB / day"), else nothing. Category pages: empty = the short text of the bike class.', 'mcrb' ),
				),
				array(
					'key'           => 'field_mcrb_page_hero_image',
					'name'          => 'mcrb_page_hero_image',
					'label'         => __( 'Hero image (category and Second-hand pages)', 'mcrb' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Photo on the right of the dark hero. Empty = the best bike photo of the class (Second-hand page: of the touring and big scooter bikes), trimmed when possible, on a white card.', 'mcrb' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_mcrb_category',
			'title'    => __( 'Bike category', 'mcrb' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => MCRB_CATEGORY_TEMPLATE,
					),
				),
			),
			'fields'   => array(
				array(
					'key'           => 'field_mcrb_category_class',
					'name'          => 'mcrb_category_class',
					'label'         => __( 'Bikes shown', 'mcrb' ),
					'type'          => 'select',
					'choices'       => mcrb_bike_classes() + array( 'all' => __( 'All bikes (with tabs)', 'mcrb' ) ),
					'allow_null'    => 1, // No default: a default was saved / previewed as "scooter" on the big scooter page.
					'return_format' => 'value',
					'instructions'  => __( 'Empty = the class of the page URL (automatic-scooters, city-bikes, big-scooter-rental-bangkok, bangkok-big-bike-rentals, best-motorbikes-rentals-in-bangkok), else automatic scooters. Tools → MCRB tools → Assign page templates sets it.', 'mcrb' ),
				),
				array(
					'key'          => 'field_mcrb_category_faq',
					'name'         => 'mcrb_category_faq',
					'label'        => __( 'Quick answers', 'mcrb' ),
					'type'         => 'textarea',
					'rows'         => 8,
					'instructions' => __( 'One question per block, blocks separated by an empty line: first line = question, next lines = answer. Empty = the first 3 homepage FAQ items.', 'mcrb' ),
				),
			),
		)
	);
}
