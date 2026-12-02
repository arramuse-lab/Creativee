<?php
/**
 * Optional sidebar template.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_opts = creativee_get_options();
if ( 'none' === $creativee_opts['sidebar'] ) {
	return;
}
?>
<aside class="creativee-sidebar" id="creativee-sidebar" aria-label="<?php esc_attr_e( 'Studio Sidebar', 'creativee' ); ?>">
	<?php if ( is_active_sidebar( 'creativee-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'creativee-sidebar' ); ?>
	<?php else : ?>
		<section class="creativee-widget creativee-surface">
			<h2 class="creativee-widget-title"><?php esc_html_e( 'Studio Specification', 'creativee' ); ?></h2>
			<p class="creativee-widget-copy"><?php esc_html_e( 'Daihatsu Ayla Type X — Ice Blue Metallic with chrome-framed multi-bar grille, crystal halogen headlamps, and 14-inch 6-spoke silver alloys.', 'creativee' ); ?></p>
		</section>
		<section class="creativee-widget creativee-surface">
			<h2 class="creativee-widget-title"><?php esc_html_e( 'Search Archive', 'creativee' ); ?></h2>
			<?php get_search_form(); ?>
		</section>
	<?php endif; ?>
</aside>
