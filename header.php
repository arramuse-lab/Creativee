<?php
/**
 * Site header template.
 *
 * Implements Creativee minimalist fixed architectural bar, single H1 hierarchy,
 * conditional custom header banner, search popover, and keyboard-trapped mobile drawer.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_svg_allowed = creativee_allowed_svg_tags();
$creativee_is_home_h1  = ( is_home() && ! is_front_page() && ! is_paged() );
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

<a class="creativee-skip-link screen-reader-text" href="#creativee-main"><?php esc_html_e( 'Skip to content', 'creativee' ); ?></a>

<header class="creativee-header" id="creativee-header" role="banner">
	<div class="creativee-header-inner">
		<div class="creativee-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="creativee-custom-logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<?php if ( $creativee_is_home_h1 ) : ?>
					<h1 class="creativee-site-title">
						<a class="creativee-brand-link <?php echo is_front_page() ? 'is-home-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<span class="creativee-brand-mark"><?php echo wp_kses( creativee_icon_svg( 'mark' ), $creativee_svg_allowed ); ?></span>
							<span class="creativee-brand-text"><?php bloginfo( 'name' ); ?></span>
						</a>
					</h1>
				<?php else : ?>
					<p class="creativee-site-title">
						<a class="creativee-brand-link <?php echo is_front_page() ? 'is-home-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<span class="creativee-brand-mark"><?php echo wp_kses( creativee_icon_svg( 'mark' ), $creativee_svg_allowed ); ?></span>
							<span class="creativee-brand-text"><?php bloginfo( 'name' ); ?></span>
						</a>
					</p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<nav class="creativee-nav" id="creativee-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'creativee' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'creativee-nav-list',
					'menu_id'        => 'creativee-primary-menu',
					'depth'          => 3,
					'fallback_cb'    => 'creativee_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="creativee-header-actions">
			<button
				type="button"
				class="creativee-icon-btn"
				id="creativee-search-toggle"
				aria-expanded="false"
				aria-controls="creativee-search-popover"
				aria-label="<?php esc_attr_e( 'Toggle search', 'creativee' ); ?>"
			>
				<?php echo wp_kses( creativee_icon_svg( 'search' ), $creativee_svg_allowed ); ?>
			</button>

			<button
				type="button"
				class="creativee-icon-btn creativee-menu-toggle"
				id="creativee-menu-toggle"
				aria-expanded="false"
				aria-controls="creativee-primary-nav"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'creativee' ); ?>"
			>
				<?php echo wp_kses( creativee_icon_svg( 'menu' ), $creativee_svg_allowed ); ?>
			</button>
		</div>
	</div>

	<div class="creativee-search-popover creativee-surface" id="creativee-search-popover" hidden>
		<div class="creativee-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<?php if ( has_header_image() && ! is_front_page() ) : ?>
	<div class="creativee-custom-header-banner">
		<?php the_header_image_tag( array( 'class' => 'creativee-custom-header-img' ) ); ?>
	</div>
<?php endif; ?>
