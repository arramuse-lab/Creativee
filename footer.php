<?php
/**
 * Site footer template featuring Developed by Komara credit and native WordPress menus.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_svg_allowed = komara_forged_allowed_svg_tags();
$komara_forged_opts        = komara_forged_get_options();
?>

<footer class="kf-footer" id="kf-footer" role="contentinfo">
	<div class="kf-footer-inner">
		<div class="kf-footer-top">
			<div class="kf-footer-brand">
				<a class="kf-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="kf-brand-mark"><?php echo wp_kses( komara_forged_icon_svg( 'mark' ), $komara_forged_svg_allowed ); ?></span>
					<span class="kf-brand-text"><?php bloginfo( 'name' ); ?></span>
				</a>
				<p class="kf-footer-tagline">
					<?php echo esc_html( $komara_forged_opts['hero_subtitle'] ); ?>
				</p>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="kf-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'komara-forged' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'kf-footer-links',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<div class="kf-footer-social">
				<?php komara_forged_render_social_menu( 'outline' ); ?>
			</div>
		</div>

		<div class="kf-footer-bottom">
			<p class="kf-footer-copy">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: current year, 2: site name. */
						__( '© %1$s %2$s. All rights reserved.', 'komara-forged' ),
						wp_date( 'Y' ),
						get_bloginfo( 'name' )
					)
				);
				?>
			</p>
			<p class="kf-footer-credit" id="kf-developed-by">
				<?php esc_html_e( 'Developed by Komara', 'komara-forged' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
