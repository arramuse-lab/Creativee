<?php
/**
 * 404 Not Found template.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="creativee-main" class="creativee-main creativee-main-editorial" role="main" tabindex="-1">
	<div class="creativee-container">
		<section class="creativee-404-card creativee-surface">
			<span class="creativee-eyebrow"><?php esc_html_e( 'ERROR 404 / BAY NOT FOUND', 'creativee' ); ?></span>
			<h1 class="creativee-page-title"><?php esc_html_e( 'This workshop bay is empty', 'creativee' ); ?></h1>
			<p class="creativee-section-lead">
				<?php esc_html_e( 'The page you requested has moved or no longer exists. Search the studio archive or return to the Daihatsu Ayla X showroom.', 'creativee' ); ?>
			</p>
			<div class="creativee-404-actions">
				<?php get_search_form(); ?>
				<a class="creativee-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return to Studio', 'creativee' ); ?>
				</a>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
