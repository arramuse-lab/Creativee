<?php
/**
 * WordPress Dashboard Theme Settings and dynamic :root CSS token engine.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return built-in 1-click design presets.
 *
 * @return array<string, array<string, mixed>>
 */
function creativee_get_presets() {
	return array(
		'creativee-obsidian' => array(
			'label'        => __( 'Creativee Obsidian (Default)', 'creativee' ),
			'description'  => __( 'Dark architectural workshop canvas matching Creativee Studio & Ice Blue Metallic Daihatsu Ayla X.', 'creativee' ),
			'is_dark'      => 1,
			'borderless'   => 0,
			'ambient_glow' => 1,
			'box_radius'   => 8,
			'glass_alpha'  => 62,
			'glass_blur'   => 20,
			'canvas_bg'    => '#010508',
			'surface_bg'   => '#060e14',
			'accent'       => '#bbf6e2',
			'accent_hover' => '#8fafd4',
			'heading'      => '#f8fafc',
			'body'         => '#cbd5e1',
			'muted'        => '#94a3b8',
		),
		'ice-glass'       => array(
			'label'        => __( 'Ice Glass', 'creativee' ),
			'description'  => __( 'Translucent light showroom glass inspired by Ice Blue Metallic clearcoat.', 'creativee' ),
			'is_dark'      => 0,
			'borderless'   => 1,
			'ambient_glow' => 1,
			'box_radius'   => 6,
			'glass_alpha'  => 24,
			'glass_blur'   => 18,
			'canvas_bg'    => '#edf2f8',
			'surface_bg'   => '#ffffff',
			'accent'       => '#2563eb',
			'accent_hover' => '#1d4ed8',
			'heading'      => '#0f172a',
			'body'         => '#334155',
			'muted'        => '#475569',
		),
		'default-white'   => array(
			'label'        => __( 'Default White', 'creativee' ),
			'description'  => __( 'Crisp architectural gallery white with high-contrast slate typography.', 'creativee' ),
			'is_dark'      => 0,
			'borderless'   => 0,
			'ambient_glow' => 0,
			'box_radius'   => 12,
			'glass_alpha'  => 100,
			'glass_blur'   => 0,
			'canvas_bg'    => '#ffffff',
			'surface_bg'   => '#f8fafc',
			'accent'       => '#1e40af',
			'accent_hover' => '#1e3a8a',
			'heading'      => '#0f172a',
			'body'         => '#334155',
			'muted'        => '#475569',
		),
		'flat-box'        => array(
			'label'        => __( 'Flat Box', 'creativee' ),
			'description'  => __( 'Sharp 0px geometric technical specification blueprint framing.', 'creativee' ),
			'is_dark'      => 0,
			'borderless'   => 0,
			'ambient_glow' => 0,
			'box_radius'   => 0,
			'glass_alpha'  => 100,
			'glass_blur'   => 0,
			'canvas_bg'    => '#f1f5f9',
			'surface_bg'   => '#ffffff',
			'accent'       => '#0f172a',
			'accent_hover' => '#334155',
			'heading'      => '#0f172a',
			'body'         => '#1e293b',
			'muted'        => '#475569',
		),
	);
}

/**
 * Return default option values.
 *
 * @return array<string, mixed>
 */
function creativee_get_default_options() {
	$presets = creativee_get_presets();
	$base    = $presets['creativee-obsidian'];

	return array(
		'preset'         => 'creativee-obsidian',
		'sidebar'        => 'right',
		'borderless'     => $base['borderless'],
		'ambient_glow'   => $base['ambient_glow'],
		'box_radius'     => $base['box_radius'],
		'glass_alpha'    => $base['glass_alpha'],
		'glass_blur'     => $base['glass_blur'],
		'canvas_bg'      => $base['canvas_bg'],
		'surface_bg'     => $base['surface_bg'],
		'accent'         => $base['accent'],
		'accent_hover'   => $base['accent_hover'],
		'heading'        => $base['heading'],
		'body'           => $base['body'],
		'muted'          => $base['muted'],
		'hero_title'     => __( 'DAIHATSU AYLA X', 'creativee' ),
		'hero_subtitle'  => __( 'Ice Blue Metallic — Creativee Architectural Studio Experience', 'creativee' ),
		'contact_email'  => 'studio@creativee.build',
		'show_more_feed' => 1,
	);
}

/**
 * Retrieve merged theme options.
 *
 * @return array<string, mixed>
 */
function creativee_get_options() {
	$defaults = creativee_get_default_options();
	$saved    = get_option( 'creativee_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Determine if current palette uses a dark surface canvas.
 *
 * @param array<string, mixed> $opts Theme options.
 * @return bool
 */
function creativee_is_dark_canvas( $opts ) {
	$hex = ltrim( (string) $opts['canvas_bg'], '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return true;
	}
	$r   = hexdec( substr( $hex, 0, 2 ) );
	$g   = hexdec( substr( $hex, 2, 2 ) );
	$b   = hexdec( substr( $hex, 4, 2 ) );
	$lum = ( 0.2126 * $r + 0.7152 * $g + 0.0722 * $b ) / 255;

	return $lum < 0.42;
}

/**
 * Convert a 6-digit hex color to an rgba() CSS string.
 *
 * @param string $hex   Hex color string.
 * @param float  $alpha Opacity between 0 and 1.
 * @return string
 */
function creativee_hex_to_rgba( $hex, $alpha ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	if ( 6 !== strlen( $clean ) ) {
		$clean = '060e14';
	}
	$r = hexdec( substr( $clean, 0, 2 ) );
	$g = hexdec( substr( $clean, 2, 2 ) );
	$b = hexdec( substr( $clean, 4, 2 ) );
	$a = max( 0.0, min( 1.0, (float) $alpha ) );

	return sprintf( 'rgba(%d, %d, %d, %.3f)', $r, $g, $b, $a );
}

/**
 * Sanitize Creativee theme options.
 *
 * @param mixed $input Raw option array.
 * @return array<string, mixed>
 */
function creativee_sanitize_options( $input ) {
	$defaults = creativee_get_default_options();
	$presets  = creativee_get_presets();
	$raw      = is_array( $input ) ? $input : array();
	$out      = array();

	$preset        = isset( $raw['preset'] ) ? sanitize_key( $raw['preset'] ) : $defaults['preset'];
	$out['preset'] = array_key_exists( $preset, $presets ) ? $preset : $defaults['preset'];

	$sidebar        = isset( $raw['sidebar'] ) ? sanitize_key( $raw['sidebar'] ) : $defaults['sidebar'];
	$out['sidebar'] = in_array( $sidebar, array( 'right', 'left', 'none' ), true ) ? $sidebar : $defaults['sidebar'];

	$out['borderless']     = ! empty( $raw['borderless'] ) ? 1 : 0;
	$out['ambient_glow']   = ! empty( $raw['ambient_glow'] ) ? 1 : 0;
	$out['show_more_feed'] = ! empty( $raw['show_more_feed'] ) ? 1 : 0;

	$out['box_radius']  = isset( $raw['box_radius'] ) ? max( 0, min( 24, (int) $raw['box_radius'] ) ) : $defaults['box_radius'];
	$out['glass_alpha'] = isset( $raw['glass_alpha'] ) ? max( 5, min( 100, (int) $raw['glass_alpha'] ) ) : $defaults['glass_alpha'];
	$out['glass_blur']  = isset( $raw['glass_blur'] ) ? max( 0, min( 32, (int) $raw['glass_blur'] ) ) : $defaults['glass_blur'];

	$color_keys = array( 'canvas_bg', 'surface_bg', 'accent', 'accent_hover', 'heading', 'body', 'muted' );
	foreach ( $color_keys as $key ) {
		$val         = isset( $raw[ $key ] ) ? sanitize_hex_color( $raw[ $key ] ) : '';
		$out[ $key ] = $val ? $val : $defaults[ $key ];
	}

	$out['hero_title']    = isset( $raw['hero_title'] ) ? sanitize_text_field( $raw['hero_title'] ) : $defaults['hero_title'];
	$out['hero_subtitle'] = isset( $raw['hero_subtitle'] ) ? sanitize_text_field( $raw['hero_subtitle'] ) : $defaults['hero_subtitle'];

	$email                = isset( $raw['contact_email'] ) ? sanitize_email( $raw['contact_email'] ) : '';
	$out['contact_email'] = $email ? $email : $defaults['contact_email'];

	return $out;
}

/**
 * Register settings via the WordPress Settings API.
 *
 * @return void
 */
function creativee_register_settings() {
	register_setting(
		'creativee_settings_group',
		'creativee_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'creativee_sanitize_options',
			'default'           => creativee_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'creativee_register_settings' );

/**
 * Register Appearance -> Creativee Settings page.
 *
 * @return void
 */
function creativee_add_settings_page() {
	add_theme_page(
		__( 'Creativee Settings', 'creativee' ),
		__( 'Creativee Settings', 'creativee' ),
		'edit_theme_options',
		'creativee-settings',
		'creativee_render_settings_page'
	);
}
add_action( 'admin_menu', 'creativee_add_settings_page' );

/**
 * Enqueue scoped assets for the theme settings screen only.
 *
 * @param string $hook_suffix Current admin page hook.
 * @return void
 */
function creativee_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_creativee-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'creativee-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		CREATIVEE_VERSION
	);

	wp_enqueue_script(
		'creativee-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		CREATIVEE_VERSION,
		true
	);

	wp_localize_script(
		'creativee-admin',
		'creativeeAdmin',
		array(
			'presets' => creativee_get_presets(),
			'i18n'    => array(
				'applied' => __( 'Preset tokens loaded. Save Changes to publish.', 'creativee' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'creativee_enqueue_admin_assets' );

/**
 * Render the Appearance -> Creativee Settings admin screen.
 *
 * @return void
 */
function creativee_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$opts    = creativee_get_options();
	$presets = creativee_get_presets();
	?>
	<div class="wrap creativee-admin-wrap">
		<header class="creativee-admin-header">
			<div>
				<h1><?php esc_html_e( 'Creativee Studio Settings', 'creativee' ); ?></h1>
				<p class="creativee-admin-subtitle"><?php esc_html_e( 'Configure visual presets, surface geometry, WCAG AA color tokens, sidebar layout, and Daihatsu Ayla X workshop presentation.', 'creativee' ); ?></p>
			</div>
			<span class="creativee-admin-badge"><?php echo esc_html( sprintf( 'v%s', CREATIVEE_VERSION ) ); ?></span>
		</header>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" class="creativee-admin-form">
			<?php settings_fields( 'creativee_settings_group' ); ?>

			<section class="creativee-admin-card">
				<h2><?php esc_html_e( '1. One-Click Design Presets', 'creativee' ); ?></h2>
				<p class="description" id="creativee-preset-status" aria-live="polite"><?php esc_html_e( 'Choose a base studio visual style. All sliders and color pickers below synchronize automatically.', 'creativee' ); ?></p>
				<div class="creativee-preset-grid" role="radiogroup" aria-label="<?php esc_attr_e( 'Design Presets', 'creativee' ); ?>">
					<?php foreach ( $presets as $preset_key => $preset_data ) : ?>
						<label class="creativee-preset-tile <?php echo ( $opts['preset'] === $preset_key ) ? 'is-selected' : ''; ?>">
							<input
								type="radio"
								name="creativee_options[preset]"
								value="<?php echo esc_attr( $preset_key ); ?>"
								class="creativee-preset-radio"
								<?php checked( $opts['preset'], $preset_key ); ?>
							/>
							<span class="creativee-preset-swatches" aria-hidden="true">
								<span style="background:<?php echo esc_attr( $preset_data['canvas_bg'] ); ?>;"></span>
								<span style="background:<?php echo esc_attr( $preset_data['surface_bg'] ); ?>;"></span>
								<span style="background:<?php echo esc_attr( $preset_data['accent'] ); ?>;"></span>
							</span>
							<strong class="creativee-preset-name"><?php echo esc_html( $preset_data['label'] ); ?></strong>
							<span class="creativee-preset-desc"><?php echo esc_html( $preset_data['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="creativee-admin-card">
				<h2><?php esc_html_e( '2. Layout, Glass & Surface Controls', 'creativee' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="creativee-sidebar"><?php esc_html_e( 'Blog & Archive Sidebar', 'creativee' ); ?></label></th>
						<td>
							<select id="creativee-sidebar" name="creativee_options[sidebar]">
								<option value="right" <?php selected( $opts['sidebar'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'creativee' ); ?></option>
								<option value="left" <?php selected( $opts['sidebar'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'creativee' ); ?></option>
								<option value="none" <?php selected( $opts['sidebar'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Single Column)', 'creativee' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Surface Framing', 'creativee' ); ?></th>
						<td>
							<label class="creativee-check-row">
								<input type="checkbox" id="creativee-borderless" name="creativee_options[borderless]" value="1" <?php checked( $opts['borderless'], 1 ); ?> />
								<?php esc_html_e( 'Enable Non-Border surface mode (retains accessible input borders)', 'creativee' ); ?>
							</label>
							<br />
							<label class="creativee-check-row">
								<input type="checkbox" id="creativee-ambient-glow" name="creativee_options[ambient_glow]" value="1" <?php checked( $opts['ambient_glow'], 1 ); ?> />
								<?php esc_html_e( 'Enable smooth radial ambient studio glow behind frosted glass', 'creativee' ); ?>
							</label>
							<br />
							<label class="creativee-check-row">
								<input type="checkbox" id="creativee-more-feed" name="creativee_options[show_more_feed]" value="1" <?php checked( $opts['show_more_feed'], 1 ); ?> />
								<?php esc_html_e( 'Show Editorial Stories showcase band above footer', 'creativee' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="creativee-box-radius"><?php esc_html_e( 'Corner Radius', 'creativee' ); ?></label></th>
						<td>
							<div class="creativee-range-row">
								<input type="range" id="creativee-box-radius" name="creativee_options[box_radius]" min="0" max="24" value="<?php echo esc_attr( $opts['box_radius'] ); ?>" data-unit="px" />
								<output for="creativee-box-radius"><?php echo esc_html( $opts['box_radius'] ); ?>px</output>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="creativee-glass-alpha"><?php esc_html_e( 'Glass Surface Opacity', 'creativee' ); ?></label></th>
						<td>
							<div class="creativee-range-row">
								<input type="range" id="creativee-glass-alpha" name="creativee_options[glass_alpha]" min="5" max="100" value="<?php echo esc_attr( $opts['glass_alpha'] ); ?>" data-unit="%" />
								<output for="creativee-glass-alpha"><?php echo esc_html( $opts['glass_alpha'] ); ?>%</output>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="creativee-glass-blur"><?php esc_html_e( 'Backdrop Blur Strength', 'creativee' ); ?></label></th>
						<td>
							<div class="creativee-range-row">
								<input type="range" id="creativee-glass-blur" name="creativee_options[glass_blur]" min="0" max="32" value="<?php echo esc_attr( $opts['glass_blur'] ); ?>" data-unit="px" />
								<output for="creativee-glass-blur"><?php echo esc_html( $opts['glass_blur'] ); ?>px</output>
							</div>
						</td>
					</tr>
				</table>
			</section>

			<section class="creativee-admin-card">
				<h2><?php esc_html_e( '3. Color Tokens (WCAG AA Defaults)', 'creativee' ); ?></h2>
				<div class="creativee-color-grid">
					<?php
					$color_fields = array(
						'canvas_bg'    => __( 'Canvas Background', 'creativee' ),
						'surface_bg'   => __( 'Surface / Glass Tint', 'creativee' ),
						'accent'       => __( 'Primary Accent', 'creativee' ),
						'accent_hover' => __( 'Hover / Metallic Accent', 'creativee' ),
						'heading'      => __( 'Heading Text', 'creativee' ),
						'body'         => __( 'Body Text', 'creativee' ),
						'muted'        => __( 'Muted Metadata Text', 'creativee' ),
					);
					foreach ( $color_fields as $ckey => $clabel ) :
						?>
						<div class="creativee-color-item">
							<label for="creativee-color-<?php echo esc_attr( $ckey ); ?>"><?php echo esc_html( $clabel ); ?></label>
							<input
								type="text"
								id="creativee-color-<?php echo esc_attr( $ckey ); ?>"
								name="creativee_options[<?php echo esc_attr( $ckey ); ?>]"
								value="<?php echo esc_attr( $opts[ $ckey ] ); ?>"
								class="creativee-color-field"
								data-color-key="<?php echo esc_attr( $ckey ); ?>"
							/>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="creativee-admin-card">
				<h2><?php esc_html_e( '4. Studio Front Page Copy', 'creativee' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="creativee-hero-title"><?php esc_html_e( 'Studio Hero Headline', 'creativee' ); ?></label></th>
						<td><input type="text" id="creativee-hero-title" name="creativee_options[hero_title]" value="<?php echo esc_attr( $opts['hero_title'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="creativee-hero-subtitle"><?php esc_html_e( 'Studio Hero Subtitle', 'creativee' ); ?></label></th>
						<td><input type="text" id="creativee-hero-subtitle" name="creativee_options[hero_subtitle]" value="<?php echo esc_attr( $opts['hero_subtitle'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="creativee-contact-email"><?php esc_html_e( 'Studio Contact Email', 'creativee' ); ?></label></th>
						<td><input type="email" id="creativee-contact-email" name="creativee_options[contact_email]" value="<?php echo esc_attr( $opts['contact_email'] ); ?>" class="regular-text" /></td>
					</tr>
				</table>
			</section>

			<?php submit_button( __( 'Save Studio Settings', 'creativee' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Build dynamic @font-face and :root CSS custom properties string.
 *
 * @return string
 */
function creativee_build_dynamic_css() {
	$opts      = creativee_get_options();
	$font_base = esc_url( get_template_directory_uri() . '/assets/fonts/' );
	$is_dark   = creativee_is_dark_canvas( $opts );

	$alpha         = max( 0.05, min( 1.0, ( (int) $opts['glass_alpha'] ) / 100 ) );
	$surface_rgba  = creativee_hex_to_rgba( $opts['surface_bg'], $alpha );
	$surface_solid = $opts['surface_bg'];
	$border_col    = $is_dark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(15, 23, 42, 0.12)';
	$border_strong = $is_dark ? 'rgba(255, 255, 255, 0.24)' : 'rgba(15, 23, 42, 0.24)';
	$input_bg      = $is_dark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(15, 23, 42, 0.04)';
	$header_bg     = $is_dark ? 'rgba(1, 5, 8, 0.72)' : creativee_hex_to_rgba( $opts['surface_bg'], 0.86 );
	$shadow_col    = $is_dark ? 'rgba(0, 0, 0, 0.45)' : 'rgba(15, 23, 42, 0.08)';

	$css  = "@font-face{font-family:'Manrope';font-style:normal;font-weight:200 800;font-display:swap;src:url('{$font_base}manrope-variable-latin.woff2') format('woff2');}";
	$css .= "@font-face{font-family:'Unbounded';font-style:normal;font-weight:400 900;font-display:swap;src:url('{$font_base}unbounded-variable-latin.woff2') format('woff2');}";
	$css .= "@font-face{font-family:'Syne';font-style:normal;font-weight:400 800;font-display:swap;src:url('{$font_base}syne-variable-latin.woff2') format('woff2');}";

	$css .= sprintf(
		':root{--creativee-canvas:%1$s;--creativee-surface:%2$s;--creativee-surface-solid:%3$s;--creativee-header-bg:%4$s;--creativee-accent:%5$s;--creativee-accent-hover:%6$s;--creativee-ice:#8fafd4;--creativee-heading:%7$s;--creativee-body:%8$s;--creativee-muted:%9$s;--creativee-border:%10$s;--creativee-border-strong:%11$s;--creativee-input-bg:%12$s;--creativee-shadow:%13$s;--creativee-radius:%14$dpx;--creativee-blur:%15$dpx;--creativee-font-display:\'Unbounded\',\'Syne\',sans-serif;--creativee-font-body:\'Manrope\',system-ui,-apple-system,sans-serif;}',
		esc_attr( $opts['canvas_bg'] ),
		$surface_rgba,
		esc_attr( $surface_solid ),
		$header_bg,
		esc_attr( $opts['accent'] ),
		esc_attr( $opts['accent_hover'] ),
		esc_attr( $opts['heading'] ),
		esc_attr( $opts['body'] ),
		esc_attr( $opts['muted'] ),
		$border_col,
		$border_strong,
		$input_bg,
		$shadow_col,
		(int) $opts['box_radius'],
		(int) $opts['glass_blur']
	);

	return $css;
}
