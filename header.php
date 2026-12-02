<?php
/**
 * Site header template.
 *
 * Implements Forged-inspired minimalist fixed architectural bar, single H1 hierarchy,
 * conditional custom header banner, search popover, and keyboard-trapped mobile drawer.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_svg_allowed = komara_forged_allowed_svg_tags();
$komara_forged_is_home_h1  = ( is_home() && ! is_front_page() && ! is_paged() );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="kf-skip-link screen-reader-text" href="#kf-main"><?php esc_html_e( 'Skip to content', 'komara-forged' ); ?></a>

<header class="kf-header" id="kf-header" role="banner">
	<div class="kf-header-inner">
		<div class="kf-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="kf-custom-logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<?php if ( $komara_forged_is_home_h1 ) : ?>
					<h1 class="kf-site-title">
						<a class="kf-brand-link <?php echo is_front_page() ? 'is-home-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<span class="kf-brand-mark"><?php echo wp_kses( komara_forged_icon_svg( 'mark' ), $komara_forged_svg_allowed ); ?></span>
							<span class="kf-brand-text"><?php bloginfo( 'name' ); ?></span>
						</a>
					</h1>
				<?php else : ?>
					<p class="kf-site-title">
						<a class="kf-brand-link <?php echo is_front_page() ? 'is-home-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<span class="kf-brand-mark"><?php echo wp_kses( komara_forged_icon_svg( 'mark' ), $komara_forged_svg_allowed ); ?></span>
							<span class="kf-brand-text"><?php bloginfo( 'name' ); ?></span>
						</a>
					</p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<nav class="kf-nav" id="kf-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'komara-forged' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'kf-nav-list',
					'menu_id'        => 'kf-primary-menu',
					'depth'          => 3,
					'fallback_cb'    => 'komara_forged_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="kf-header-actions">
			<button
				type="button"
				class="kf-icon-btn"
				id="kf-search-toggle"
				aria-expanded="false"
				aria-controls="kf-search-popover"
				aria-label="<?php esc_attr_e( 'Toggle search', 'komara-forged' ); ?>"
			>
				<?php echo wp_kses( komara_forged_icon_svg( 'search' ), $komara_forged_svg_allowed ); ?>
			</button>

			<button
				type="button"
				class="kf-icon-btn kf-menu-toggle"
				id="kf-menu-toggle"
				aria-expanded="false"
				aria-controls="kf-primary-nav"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'komara-forged' ); ?>"
			>
				<?php echo wp_kses( komara_forged_icon_svg( 'menu' ), $komara_forged_svg_allowed ); ?>
			</button>
		</div>
	</div>

	<div class="kf-search-popover kf-surface" id="kf-search-popover" hidden>
		<div class="kf-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<?php if ( has_header_image() && ! is_front_page() ) : ?>
	<div class="kf-custom-header-banner">
		<?php the_header_image_tag( array( 'class' => 'kf-custom-header-img' ) ); ?>
	</div>
<?php endif; ?>
