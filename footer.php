<?php
/**
 * Site footer template featuring Developed by Komara credit and native WordPress menus.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_svg_allowed = creativee_allowed_svg_tags();
$creativee_opts        = creativee_get_options();
?>

<footer class="creativee-footer" id="creativee-footer" role="contentinfo">
	<div class="creativee-footer-inner">
		<div class="creativee-footer-top">
			<div class="creativee-footer-brand">
				<a class="creativee-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="creativee-brand-mark"><?php echo wp_kses( creativee_icon_svg( 'mark' ), $creativee_svg_allowed ); ?></span>
					<span class="creativee-brand-text"><?php bloginfo( 'name' ); ?></span>
				</a>
				<p class="creativee-footer-tagline">
					<?php echo esc_html( $creativee_opts['hero_subtitle'] ); ?>
				</p>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="creativee-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'creativee' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'creativee-footer-links',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<div class="creativee-footer-social">
				<?php creativee_render_social_menu( 'outline' ); ?>
			</div>
		</div>

		<div class="creativee-footer-bottom">
			<p class="creativee-footer-copy">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: current year, 2: site name. */
						__( '© %1$s %2$s. All rights reserved.', 'creativee' ),
						wp_date( 'Y' ),
						get_bloginfo( 'name' )
					)
				);
				?>
			</p>
			<p class="creativee-footer-credit" id="creativee-developed-by">
				<?php esc_html_e( 'Developed by Komara', 'creativee' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
