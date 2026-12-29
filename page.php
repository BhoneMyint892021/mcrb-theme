<?php
/**
 * Normal pages (services, about, FAQ, SEO landing pages…): the standard
 * page design, see template-parts/standard-page.php. Bike, category and
 * contact pages use their own templates in templates/.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/standard-page' );
	}
	?>
</main>
<?php
get_footer();
