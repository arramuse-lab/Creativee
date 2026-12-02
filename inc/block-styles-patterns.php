<?php
/**
 * Custom Block Styles and Block Patterns for seamless Block Editor parity.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles and prefixed block patterns on init.
 *
 * @return void
 */
function komara_forged_register_blocks() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/group',
			array(
				'name'  => 'komara-forged-obsidian-glass',
				'label' => __( 'Obsidian Studio Glass', 'komara-forged' ),
			)
		);

		register_block_style(
			'core/quote',
			array(
				'name'  => 'komara-forged-studio-quote',
				'label' => __( 'Forged Studio Callout', 'komara-forged' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'komara-forged',
			array(
				'label' => __( 'Komara Forged Studio', 'komara-forged' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern' ) ) {
		$hero_heading = esc_html__( 'Daihatsu Ayla X — Ice Blue Metallic', 'komara-forged' );
		$hero_copy    = esc_html__( 'Crafted inside a dark architectural lighting loft highlighting the chrome-framed trapezoidal grille, crystal multi-reflector headlamps, and 14-inch 6-spoke silver alloys.', 'komara-forged' );
		$hero_cta     = esc_html__( 'Explore Studio Specs', 'komara-forged' );

		register_block_pattern(
			'komara-forged/studio-hero-banner',
			array(
				'title'       => __( 'Forged Studio Feature Banner', 'komara-forged' ),
				'description' => __( 'Obsidian architectural glass hero callout designed for showcase features.', 'komara-forged' ),
				'categories'  => array( 'komara-forged' ),
				'content'     => '<!-- wp:group {"className":"is-style-komara-forged-obsidian-glass","layout":{"type":"constrained"}} -->'
					. '<div class="wp-block-group is-style-komara-forged-obsidian-glass">'
					. '<!-- wp:heading {"level":2} --><h2>' . $hero_heading . '</h2><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . $hero_copy . '</p><!-- /wp:paragraph -->'
					. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#kf-stage-specs">' . $hero_cta . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
					. '</div><!-- /wp:group -->',
			)
		);

		$spec_a_title = esc_html__( 'Chrome-Framed Fascia', 'komara-forged' );
		$spec_a_desc  = esc_html__( 'Trapezoidal multi-bar matte black grille framed by bright chrome surround and recessed round chrome fog lamps.', 'komara-forged' );
		$spec_b_title = esc_html__( '14-Inch 6-Spoke Alloys', 'komara-forged' );
		$spec_b_desc  = esc_html__( 'Precision silver star alloy wheels paired with horizontal chrome lower door molding and blacked-out B-pillars.', 'komara-forged' );

		register_block_pattern(
			'komara-forged/vehicle-spec-grid',
			array(
				'title'       => __( 'Vehicle Specification Columns', 'komara-forged' ),
				'description' => __( 'Two-column frosted obsidian specification highlight grid.', 'komara-forged' ),
				'categories'  => array( 'komara-forged' ),
				'content'     => '<!-- wp:columns -->'
					. '<div class="wp-block-columns">'
					. '<!-- wp:column --><div class="wp-block-column">'
					. '<!-- wp:group {"className":"is-style-komara-forged-obsidian-glass"} --><div class="wp-block-group is-style-komara-forged-obsidian-glass">'
					. '<!-- wp:heading {"level":3} --><h3>' . $spec_a_title . '</h3><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . $spec_a_desc . '</p><!-- /wp:paragraph -->'
					. '</div><!-- /wp:group --></div><!-- /wp:column -->'
					. '<!-- wp:column --><div class="wp-block-column">'
					. '<!-- wp:group {"className":"is-style-komara-forged-obsidian-glass"} --><div class="wp-block-group is-style-komara-forged-obsidian-glass">'
					. '<!-- wp:heading {"level":3} --><h3>' . $spec_b_title . '</h3><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . $spec_b_desc . '</p><!-- /wp:paragraph -->'
					. '</div><!-- /wp:group --></div><!-- /wp:column -->'
					. '</div><!-- /wp:columns -->',
			)
		);
	}
}
add_action( 'init', 'komara_forged_register_blocks' );
