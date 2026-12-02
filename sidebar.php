<?php
/**
 * Optional sidebar template.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_opts = komara_forged_get_options();
if ( 'none' === $komara_forged_opts['sidebar'] ) {
	return;
}
?>
<aside class="kf-sidebar" id="kf-sidebar" aria-label="<?php esc_attr_e( 'Studio Sidebar', 'komara-forged' ); ?>">
	<?php if ( is_active_sidebar( 'komara-forged-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'komara-forged-sidebar' ); ?>
	<?php else : ?>
		<section class="kf-widget kf-surface">
			<h2 class="kf-widget-title"><?php esc_html_e( 'Studio Specification', 'komara-forged' ); ?></h2>
			<p class="kf-widget-copy"><?php esc_html_e( 'Daihatsu Ayla Type X — Ice Blue Metallic with chrome-framed multi-bar grille, crystal halogen headlamps, and 14-inch 6-spoke silver alloys.', 'komara-forged' ); ?></p>
		</section>
		<section class="kf-widget kf-surface">
			<h2 class="kf-widget-title"><?php esc_html_e( 'Search Archive', 'komara-forged' ); ?></h2>
			<?php get_search_form(); ?>
		</section>
	<?php endif; ?>
</aside>
