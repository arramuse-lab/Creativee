<?php
/**
 * Presentational Core Web Vitals preloading for local WOFF2 fonts and above-the-fold LCP media.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emit preload link tags for local variable fonts and above-the-fold LCP imagery.
 *
 * @return void
 */
function komara_forged_preload_critical_assets() {
	$theme_uri = get_template_directory_uri();

	printf(
		"<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
		esc_url( $theme_uri . '/assets/fonts/manrope-variable-latin.woff2' )
	);
	printf(
		"<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
		esc_url( $theme_uri . '/assets/fonts/unbounded-variable-latin.woff2' )
	);

	if ( is_404() ) {
		return;
	}

	if ( is_front_page() ) {
		printf(
			"<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\">\n",
			esc_url( $theme_uri . '/assets/images/studio-hero.webp' )
		);
		return;
	}

	$thumb_id = 0;
	$size     = 'large';

	if ( is_singular() && has_post_thumbnail() ) {
		$thumb_id = (int) get_post_thumbnail_id();
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) && has_post_thumbnail( $wp_query->posts[0]->ID ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$size     = 'komara-forged-card';
		}
	}

	if ( $thumb_id > 0 ) {
		$img_src = wp_get_attachment_image_url( $thumb_id, $size );
		if ( $img_src ) {
			$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
			$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );
			echo '<link rel="preload" as="image" href="' . esc_url( $img_src ) . '" fetchpriority="high"';
			if ( $srcset ) {
				echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
			}
			if ( $sizes ) {
				echo ' imagesizes="' . esc_attr( $sizes ) . '"';
			}
			echo ">\n";
		}
	}
}
add_action( 'wp_head', 'komara_forged_preload_critical_assets', 1 );
