<?php
/**
 * Theme setup, supports, menus, widgets, asset enqueues, and presentational helpers.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set global content width early.
 *
 * @return void
 */
function creativee_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'creativee_content_width', 840 );
}
add_action( 'after_setup_theme', 'creativee_content_width', 0 );

/**
 * Register core WordPress theme supports, image sizes, and nav menus.
 *
 * @return void
 */
function creativee_setup() {
	load_theme_textdomain( 'creativee', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1440,
			'height'      => 320,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => '010508',
		)
	);

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'creativee-card', 640, 480, true );
	add_image_size( 'creativee-story', 540, 640, true );
	add_image_size( 'creativee-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'creativee' ),
			'social'  => __( 'Social Links Menu', 'creativee' ),
			'footer'  => __( 'Footer Navigation', 'creativee' ),
		)
	);
}
add_action( 'after_setup_theme', 'creativee_setup' );

/**
 * Register sidebar widget area.
 *
 * @return void
 */
function creativee_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Studio Sidebar', 'creativee' ),
			'id'            => 'creativee-sidebar',
			'description'   => __( 'Widgets rendered on blog, archive, search, and single article views.', 'creativee' ),
			'before_widget' => '<section id="%1$s" class="creativee-widget creativee-surface %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="creativee-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'creativee_widgets_init' );

/**
 * Enqueue front-end styles and deferred vanilla JS.
 *
 * @return void
 */
function creativee_enqueue_assets() {
	wp_enqueue_style(
		'creativee-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		CREATIVEE_VERSION
	);

	wp_add_inline_style( 'creativee-theme', creativee_build_dynamic_css() );

	wp_enqueue_script(
		'creativee-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		CREATIVEE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'creativee_enqueue_assets' );

/**
 * Append layout, surface mode, and color scheme classes to <body>.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function creativee_body_classes( $classes ) {
	$opts = creativee_get_options();

	$classes[] = 'creativee-preset-' . sanitize_html_class( $opts['preset'] );
	$classes[] = 'creativee-sidebar-' . sanitize_html_class( $opts['sidebar'] );
	$classes[] = creativee_is_dark_canvas( $opts ) ? 'creativee-scheme-dark' : 'creativee-scheme-light';

	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'creativee-borderless';
	}
	if ( ! empty( $opts['ambient_glow'] ) ) {
		$classes[] = 'creativee-ambient-glow';
	}
	if ( is_front_page() ) {
		$classes[] = 'creativee-studio-home';
	}

	return $classes;
}
add_filter( 'body_class', 'creativee_body_classes' );

/**
 * Return post title with accessible fallback for untitled posts.
 *
 * @param int|WP_Post|null $post Optional post ID or object.
 * @return string
 */
function creativee_get_post_title( $post = null ) {
	$title = get_the_title( $post );
	$plain = trim( wp_strip_all_tags( (string) $title ) );

	if ( '' === $plain ) {
		return __( '(Untitled)', 'creativee' );
	}

	return $title;
}

/**
 * Return strict wp_kses allowlist for inline SVG icons.
 *
 * @return array<string, array<string, bool>>
 */
function creativee_allowed_svg_tags() {
	return array(
		'svg'      => array(
			'xmlns'       => true,
			'viewbox'     => true,
			'width'       => true,
			'height'      => true,
			'fill'        => true,
			'stroke'      => true,
			'aria-hidden' => true,
			'focusable'   => true,
			'class'       => true,
			'role'        => true,
		),
		'path'     => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle'   => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'     => array(
			'x'            => true,
			'y'            => true,
			'width'        => true,
			'height'       => true,
			'rx'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'line'     => array(
			'x1'           => true,
			'y1'           => true,
			'x2'           => true,
			'y2'           => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polygon'  => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polyline' => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
	);
}

/**
 * Return original inline SVG icon markup by name.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function creativee_icon_svg( $name ) {
	$icons = array(
		'mark'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 28" width="28" height="22" fill="currentColor" aria-hidden="true" focusable="false"><path d="M10 0h24l-3 6H13L8 14l5 8h18l3 6H10L1 14 10 0z"/></svg>',
		'search'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7" stroke-width="1.8"/><line x1="20" y1="20" x2="16.2" y2="16.2" stroke-width="1.8"/></svg>',
		'menu'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><line x1="3" y1="7" x2="21" y2="7" stroke-width="1.8"/><line x1="3" y1="12" x2="21" y2="12" stroke-width="1.8"/><line x1="3" y1="17" x2="21" y2="17" stroke-width="1.8"/></svg>',
		'close'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><line x1="6" y1="6" x2="18" y2="18" stroke-width="1.8"/><line x1="18" y1="6" x2="6" y2="18" stroke-width="1.8"/></svg>',
		'arrow-r'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/><polyline points="13,6 19,12 13,18" stroke-width="1.8"/></svg>',
		'lamp'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4" stroke-width="1.8"/><line x1="12" y1="2" x2="12" y2="5" stroke-width="1.8"/><line x1="12" y1="19" x2="12" y2="22" stroke-width="1.8"/><line x1="2" y1="12" x2="5" y2="12" stroke-width="1.8"/><line x1="19" y1="12" x2="22" y2="12" stroke-width="1.8"/></svg>',
		'sliders'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><line x1="4" y1="7" x2="20" y2="7" stroke-width="1.8"/><circle cx="9" cy="7" r="2.2" fill="currentColor"/><line x1="4" y1="17" x2="20" y2="17" stroke-width="1.8"/><circle cx="15" cy="17" r="2.2" fill="currentColor"/></svg>',
		'expand'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><polyline points="15,3 21,3 21,9" stroke-width="1.8"/><polyline points="9,21 3,21 3,15" stroke-width="1.8"/><line x1="21" y1="3" x2="14" y2="10" stroke-width="1.8"/><line x1="3" y1="21" x2="10" y2="14" stroke-width="1.8"/></svg>',
		'facebook'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v6h3v-6h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg>',
		'x'         => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.2 3h3l-6.6 7.5L22 21h-6l-4.7-6.1L6 21H3l7-8L2.8 3h6.1l4.2 5.6L18.2 3z"/></svg>',
		'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke-width="1.8"/><circle cx="17.4" cy="6.6" r="1" fill="currentColor"/></svg>',
		'youtube'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4" stroke-width="1.8"/><polygon points="10,9 16,12 10,15" fill="currentColor"/></svg>',
		'github'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.8c-2.8.6-3.4-1.2-3.4-1.2-.5-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.4 1.1 3 .8.1-.7.4-1.1.6-1.4-2.2-.3-4.6-1.1-4.6-5a3.9 3.9 0 0 1 1-2.7c-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1a9.6 9.6 0 0 1 5 0c2-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7a3.9 3.9 0 0 1 1 2.7c0 3.9-2.4 4.7-4.6 5 .4.3.7.9.7 1.9V21c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/></svg>',
		'linkedin'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M6 9H3v12h3V9zm-1.5-6a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6zM21 14.5c0-3.2-1.7-5.5-4.7-5.5-1.8 0-2.9 1-3.3 1.8V9h-3v12h3v-6.2c0-1.6.9-2.8 2.4-2.8 1.4 0 2.1 1 2.1 2.8V21H21v-6.5z"/></svg>',
		'link'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1.5 1.5" stroke-width="1.8"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1.5-1.5" stroke-width="1.8"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['link'];
}

/**
 * Render the native WordPress Social Links Menu with automatic host-matched SVG icons.
 *
 * @param string $variant Visual variant: orb|outline|pill.
 * @return void
 */
function creativee_render_social_menu( $variant = 'orb' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['social'] ) ) {
		return;
	}

	$items = wp_get_nav_menu_items( $locations['social'] );
	if ( empty( $items ) || is_wp_error( $items ) ) {
		return;
	}

	$allowed  = creativee_allowed_svg_tags();
	$host_map = array(
		'facebook.com'  => 'facebook',
		'fb.com'        => 'facebook',
		'x.com'         => 'x',
		'twitter.com'   => 'x',
		'instagram.com' => 'instagram',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'github.com'    => 'github',
		'linkedin.com'  => 'linkedin',
	);

	echo '<ul class="creativee-social-list creativee-social-' . esc_attr( sanitize_html_class( $variant ) ) . '" aria-label="' . esc_attr__( 'Social Links', 'creativee' ) . '">';
	foreach ( $items as $item ) {
		$host = (string) wp_parse_url( $item->url, PHP_URL_HOST );
		$host = strtolower( preg_replace( '/^www\./', '', $host ) );
		$icon = isset( $host_map[ $host ] ) ? $host_map[ $host ] : 'link';

		echo '<li><a class="creativee-social-link" href="' . esc_url( $item->url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $item->title ) . '">';
		echo wp_kses( creativee_icon_svg( $icon ), $allowed );
		echo '</a></li>';
	}
	echo '</ul>';
}

/**
 * Render clean fallback primary navigation when no custom menu is assigned.
 *
 * @return void
 */
function creativee_fallback_nav() {
	echo '<ul id="creativee-primary-menu" class="creativee-nav-list">';
	if ( is_front_page() ) {
		echo '<li class="creativee-nav-item"><a class="creativee-nav-link is-active" href="#creativee-stage-studio">' . esc_html__( 'STUDIO', 'creativee' ) . '</a></li>';
		echo '<li class="creativee-nav-sep" aria-hidden="true"></li>';
		echo '<li class="creativee-nav-item"><a class="creativee-nav-link" href="#creativee-stage-exterior">' . esc_html__( 'EXTERIOR', 'creativee' ) . '</a></li>';
		echo '<li class="creativee-nav-sep" aria-hidden="true"></li>';
		echo '<li class="creativee-nav-item"><a class="creativee-nav-link" href="#creativee-stage-craft">' . esc_html__( 'CRAFT', 'creativee' ) . '</a></li>';
		echo '<li class="creativee-nav-sep" aria-hidden="true"></li>';
		echo '<li class="creativee-nav-item"><a class="creativee-nav-link" href="#creativee-stage-specs">' . esc_html__( 'SPECS', 'creativee' ) . '</a></li>';
		echo '<li class="creativee-nav-sep" aria-hidden="true"></li>';
		echo '<li class="creativee-nav-item"><a class="creativee-nav-link" href="#creativee-stage-contact">' . esc_html__( 'CONTACT', 'creativee' ) . '</a></li>';
	} else {
		echo '<li class="creativee-nav-item"><a class="creativee-nav-link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'STUDIO', 'creativee' ) . '</a></li>';
		$pages = get_pages(
			array(
				'number'      => 5,
				'sort_column' => 'menu_order,post_title',
			)
		);
		foreach ( $pages as $page ) {
			echo '<li class="creativee-nav-sep" aria-hidden="true"></li>';
			echo '<li class="creativee-nav-item"><a class="creativee-nav-link" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( creativee_get_post_title( $page ) ) . '</a></li>';
		}
	}
	echo '</ul>';
}
