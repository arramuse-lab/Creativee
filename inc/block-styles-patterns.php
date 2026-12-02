<?php
/**
 * Custom Block Styles and Block Patterns for seamless Block Editor parity.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles and prefixed block patterns on init.
 *
 * @return void
 */
function creativee_register_blocks() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/group',
			array(
				'name'  => 'creativee-obsidian-glass',
				'label' => __( 'Creativee Obsidian Glass', 'creativee' ),
			)
		);

		register_block_style(
			'core/quote',
			array(
				'name'  => 'creativee-studio-quote',
				'label' => __( 'Creativee Studio Callout', 'creativee' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'creativee',
			array(
				'label' => __( 'Creativee Studio', 'creativee' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern' ) ) {
		$hero_heading = esc_html__( 'Daihatsu Ayla X — Ice Blue Metallic', 'creativee' );
		$hero_copy    = esc_html__( 'Crafted inside a dark architectural lighting loft highlighting the chrome-framed trapezoidal grille, crystal multi-reflector headlamps, and 14-inch 6-spoke silver alloys.', 'creativee' );
		$hero_cta     = esc_html__( 'Explore Studio Specs', 'creativee' );

		register_block_pattern(
			'creativee/studio-hero-banner',
			array(
				'title'       => __( 'Creativee Studio Feature Banner', 'creativee' ),
				'description' => __( 'Obsidian architectural glass hero callout designed for showcase features.', 'creativee' ),
				'categories'  => array( 'creativee' ),
				'content'     => '<!-- wp:group {"className":"is-style-creativee-obsidian-glass","layout":{"type":"constrained"}} -->'
					. '<div class="wp-block-group is-style-creativee-obsidian-glass">'
					. '<!-- wp:heading {"level":2} --><h2>' . $hero_heading . '</h2><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . $hero_copy . '</p><!-- /wp:paragraph -->'
					. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#creativee-stage-specs">' . $hero_cta . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
					. '</div><!-- /wp:group -->',
			)
		);

		$spec_a_title = esc_html__( 'Chrome-Framed Fascia', 'creativee' );
		$spec_a_desc  = esc_html__( 'Trapezoidal multi-bar matte black grille framed by bright chrome surround and recessed round chrome fog lamps.', 'creativee' );
		$spec_b_title = esc_html__( '14-Inch 6-Spoke Alloys', 'creativee' );
		$spec_b_desc  = esc_html__( 'Precision silver star alloy wheels paired with horizontal chrome lower door molding and blacked-out B-pillars.', 'creativee' );

		register_block_pattern(
			'creativee/vehicle-spec-grid',
			array(
				'title'       => __( 'Vehicle Specification Columns', 'creativee' ),
				'description' => __( 'Two-column frosted obsidian specification highlight grid.', 'creativee' ),
				'categories'  => array( 'creativee' ),
				'content'     => '<!-- wp:columns -->'
					. '<div class="wp-block-columns">'
					. '<!-- wp:column --><div class="wp-block-column">'
					. '<!-- wp:group {"className":"is-style-creativee-obsidian-glass"} --><div class="wp-block-group is-style-creativee-obsidian-glass">'
					. '<!-- wp:heading {"level":3} --><h3>' . $spec_a_title . '</h3><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . $spec_a_desc . '</p><!-- /wp:paragraph -->'
					. '</div><!-- /wp:group --></div><!-- /wp:column -->'
					. '<!-- wp:column --><div class="wp-block-column">'
					. '<!-- wp:group {"className":"is-style-creativee-obsidian-glass"} --><div class="wp-block-group is-style-creativee-obsidian-glass">'
					. '<!-- wp:heading {"level":3} --><h3>' . $spec_b_title . '</h3><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . $spec_b_desc . '</p><!-- /wp:paragraph -->'
					. '</div><!-- /wp:group --></div><!-- /wp:column -->'
					. '</div><!-- /wp:columns -->',
			)
		);
	}
}
add_action( 'init', 'creativee_register_blocks' );
