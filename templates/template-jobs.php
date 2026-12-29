<?php
/**
 * Template Name: Work with us
 * Template Post Type: page
 *
 * "Work with us" page in the standard page design: dark hero (breadcrumb,
 * pill, H1 "Work with us", intro) → the role cards ("Roles" field, one per
 * line) and the application form (inc/jobs.php), with the WhatsApp side
 * card. The page's old editor text is not shown. The real page is
 * /for-performers/ (URL and Rank Math data kept; Tools > MCRB tools >
 * Assign page templates).
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();

$mcrb_id     = get_the_ID();
$mcrb_header = mcrb_page_header( $mcrb_id, mcrb_template_header_defaults( MCRB_JOBS_TEMPLATE ) );
$mcrb_crumbs = array();
foreach ( array_reverse( get_post_ancestors( $mcrb_id ) ) as $mcrb_parent ) {
	$mcrb_crumbs[] = array( mcrb_menu_label( $mcrb_parent, get_the_title( $mcrb_parent ) ), get_permalink( $mcrb_parent ) );
}
$mcrb_crumbs[] = array( mcrb_menu_label( $mcrb_id, $mcrb_header['title'] ), '' ); // The menu's label (client, 23 Nov 2026).
$mcrb_roles    = mcrb_jobs_roles( $mcrb_id );
$mcrb_email    = mcrb_jobs_email();
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'crumbs' => $mcrb_crumbs,
			'pill'   => $mcrb_header['pill'],
			'title'  => $mcrb_header['title'],
			'lead'   => $mcrb_header['lead'],
			'chips'  => $mcrb_header['chips'],
		)
	);
	?>

	<section class="container page-body page-body--standard jobs">
		<div class="page-body__main jobs__main">
			<?php if ( $mcrb_roles ) : ?>
				<div class="jobs__roles">
					<p class="eyebrow"><?php echo esc_html( _n( 'Open role', 'Open roles', count( $mcrb_roles ), 'mcrb' ) ); ?></p>
					<ul class="role-cards" role="list">
						<?php foreach ( $mcrb_roles as $mcrb_role ) : ?>
							<li class="role-card">
								<h2 class="role-card__title"><?php echo esc_html( $mcrb_role['title'] ); ?></h2>
								<?php if ( $mcrb_role['tags'] ) : ?>
									<ul class="role-card__tags" role="list">
										<?php foreach ( $mcrb_role['tags'] as $mcrb_tag ) : ?>
											<li><?php echo esc_html( $mcrb_tag ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<a class="role-card__link" href="#apply-form"><?php esc_html_e( 'Apply below ↓', 'mcrb' ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php mcrb_jobs_form( $mcrb_id ); ?>
		</div>

		<aside class="page-body__aside">
			<div class="side-card side-card--dark">
				<p class="eyebrow eyebrow--yellow"><?php esc_html_e( 'Questions?', 'mcrb' ); ?></p>
				<b class="side-card__title side-card__title--sm"><?php esc_html_e( 'Ask us first', 'mcrb' ); ?></b>
				<p class="side-card__text"><?php esc_html_e( 'Not sure the job is for you? Send us a message on WhatsApp, or email your CV.', 'mcrb' ); ?></p>
				<a class="btn btn--primary btn--block" href="<?php echo esc_attr( mcrb_whatsapp_url( mcrb_whatsapp_greeting() . "\nI have a question about working with you." ) ); ?>" target="_blank" rel="noopener">
					<?php echo mcrb_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php esc_html_e( 'Chat on WhatsApp', 'mcrb' ); ?>
				</a>
				<a class="btn btn--outline-light btn--block jobs__email email" href="<?php echo esc_url( 'mailto:' . $mcrb_email ); ?>"><?php echo mcrb_email_html( $mcrb_email ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped, <wbr> only. ?></a>
			</div>

			<div class="side-card card intern-card">
				<p class="eyebrow"><?php esc_html_e( 'Students', 'mcrb' ); ?></p>
				<b class="side-card__title side-card__title--sm"><?php esc_html_e( 'Scooter Intern programme', 'mcrb' ); ?></b>
				<p class="side-card__text"><?php esc_html_e( 'Want to learn the rental business in Bangkok? Join our internship programme.', 'mcrb' ); ?></p>
				<a class="btn btn--line btn--block" href="<?php echo esc_url( mcrb_internship_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Apply for the internship', 'mcrb' ); ?></a>
			</div>
		</aside>
	</section>
</main>
<?php
get_footer();
