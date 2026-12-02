<?php
/**
 * 404 Not Found template.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="kf-main" class="kf-main kf-main-editorial" role="main" tabindex="-1">
	<div class="kf-container">
		<section class="kf-404-card kf-surface">
			<span class="kf-eyebrow"><?php esc_html_e( 'ERROR 404 / BAY NOT FOUND', 'komara-forged' ); ?></span>
			<h1 class="kf-page-title"><?php esc_html_e( 'This workshop bay is empty', 'komara-forged' ); ?></h1>
			<p class="kf-section-lead">
				<?php esc_html_e( 'The page you requested has moved or no longer exists. Search the studio archive or return to the Daihatsu Ayla X showroom.', 'komara-forged' ); ?>
			</p>
			<div class="kf-404-actions">
				<?php get_search_form(); ?>
				<a class="kf-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return to Studio', 'komara-forged' ); ?>
				</a>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
