<?php
/**
 * WordPress Dashboard Theme Settings and dynamic :root CSS token engine.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return built-in 1-click design presets.
 *
 * @return array<string, array<string, mixed>>
 */
function komara_forged_get_presets() {
	return array(
		'forged-obsidian' => array(
			'label'        => __( 'Forged Obsidian (Default)', 'komara-forged' ),
			'description'  => __( 'Dark architectural workshop canvas matching Forged Studio & Ice Blue Metallic Daihatsu Ayla X.', 'komara-forged' ),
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
			'label'        => __( 'Ice Glass', 'komara-forged' ),
			'description'  => __( 'Translucent light showroom glass inspired by Ice Blue Metallic clearcoat.', 'komara-forged' ),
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
			'label'        => __( 'Default White', 'komara-forged' ),
			'description'  => __( 'Crisp architectural gallery white with high-contrast slate typography.', 'komara-forged' ),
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
			'label'        => __( 'Flat Box', 'komara-forged' ),
			'description'  => __( 'Sharp 0px geometric technical specification blueprint framing.', 'komara-forged' ),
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
function komara_forged_get_default_options() {
	$presets = komara_forged_get_presets();
	$base    = $presets['forged-obsidian'];

	return array(
		'preset'         => 'forged-obsidian',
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
		'hero_title'     => __( 'DAIHATSU AYLA X', 'komara-forged' ),
		'hero_subtitle'  => __( 'Ice Blue Metallic — Forged Architectural Studio Experience', 'komara-forged' ),
		'contact_email'  => 'studio@komara.build',
		'show_more_feed' => 1,
	);
}

/**
 * Retrieve merged theme options.
 *
 * @return array<string, mixed>
 */
function komara_forged_get_options() {
	$defaults = komara_forged_get_default_options();
	$saved    = get_option( 'komara_forged_options', array() );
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
function komara_forged_is_dark_canvas( $opts ) {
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
function komara_forged_hex_to_rgba( $hex, $alpha ) {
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
 * Sanitize Komara Forged theme options.
 *
 * @param mixed $input Raw option array.
 * @return array<string, mixed>
 */
function komara_forged_sanitize_options( $input ) {
	$defaults = komara_forged_get_default_options();
	$presets  = komara_forged_get_presets();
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
function komara_forged_register_settings() {
	register_setting(
		'komara_forged_settings_group',
		'komara_forged_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'komara_forged_sanitize_options',
			'default'           => komara_forged_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'komara_forged_register_settings' );

/**
 * Register Appearance -> Komara Forged Settings page.
 *
 * @return void
 */
function komara_forged_add_settings_page() {
	add_theme_page(
		__( 'Komara Forged Settings', 'komara-forged' ),
		__( 'Komara Forged Settings', 'komara-forged' ),
		'edit_theme_options',
		'komara-forged-settings',
		'komara_forged_render_settings_page'
	);
}
add_action( 'admin_menu', 'komara_forged_add_settings_page' );

/**
 * Enqueue scoped assets for the theme settings screen only.
 *
 * @param string $hook_suffix Current admin page hook.
 * @return void
 */
function komara_forged_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_komara-forged-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'komara-forged-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		KOMARA_FORGED_VERSION
	);

	wp_enqueue_script(
		'komara-forged-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		KOMARA_FORGED_VERSION,
		true
	);

	wp_localize_script(
		'komara-forged-admin',
		'komaraForgedAdmin',
		array(
			'presets' => komara_forged_get_presets(),
			'i18n'    => array(
				'applied' => __( 'Preset tokens loaded. Save Changes to publish.', 'komara-forged' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'komara_forged_enqueue_admin_assets' );

/**
 * Render the Appearance -> Komara Forged Settings admin screen.
 *
 * @return void
 */
function komara_forged_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$opts    = komara_forged_get_options();
	$presets = komara_forged_get_presets();
	?>
	<div class="wrap kf-admin-wrap">
		<header class="kf-admin-header">
			<div>
				<h1><?php esc_html_e( 'Komara Forged Studio Settings', 'komara-forged' ); ?></h1>
				<p class="kf-admin-subtitle"><?php esc_html_e( 'Configure visual presets, surface geometry, WCAG AA color tokens, sidebar layout, and Daihatsu Ayla X workshop presentation.', 'komara-forged' ); ?></p>
			</div>
			<span class="kf-admin-badge"><?php echo esc_html( sprintf( 'v%s', KOMARA_FORGED_VERSION ) ); ?></span>
		</header>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" class="kf-admin-form">
			<?php settings_fields( 'komara_forged_settings_group' ); ?>

			<section class="kf-admin-card">
				<h2><?php esc_html_e( '1. One-Click Design Presets', 'komara-forged' ); ?></h2>
				<p class="description" id="kf-preset-status" aria-live="polite"><?php esc_html_e( 'Choose a base studio visual style. All sliders and color pickers below synchronize automatically.', 'komara-forged' ); ?></p>
				<div class="kf-preset-grid" role="radiogroup" aria-label="<?php esc_attr_e( 'Design Presets', 'komara-forged' ); ?>">
					<?php foreach ( $presets as $preset_key => $preset_data ) : ?>
						<label class="kf-preset-tile <?php echo ( $opts['preset'] === $preset_key ) ? 'is-selected' : ''; ?>">
							<input
								type="radio"
								name="komara_forged_options[preset]"
								value="<?php echo esc_attr( $preset_key ); ?>"
								class="kf-preset-radio"
								<?php checked( $opts['preset'], $preset_key ); ?>
							/>
							<span class="kf-preset-swatches" aria-hidden="true">
								<span style="background:<?php echo esc_attr( $preset_data['canvas_bg'] ); ?>;"></span>
								<span style="background:<?php echo esc_attr( $preset_data['surface_bg'] ); ?>;"></span>
								<span style="background:<?php echo esc_attr( $preset_data['accent'] ); ?>;"></span>
							</span>
							<strong class="kf-preset-name"><?php echo esc_html( $preset_data['label'] ); ?></strong>
							<span class="kf-preset-desc"><?php echo esc_html( $preset_data['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="kf-admin-card">
				<h2><?php esc_html_e( '2. Layout, Glass & Surface Controls', 'komara-forged' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="kf-sidebar"><?php esc_html_e( 'Blog & Archive Sidebar', 'komara-forged' ); ?></label></th>
						<td>
							<select id="kf-sidebar" name="komara_forged_options[sidebar]">
								<option value="right" <?php selected( $opts['sidebar'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'komara-forged' ); ?></option>
								<option value="left" <?php selected( $opts['sidebar'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'komara-forged' ); ?></option>
								<option value="none" <?php selected( $opts['sidebar'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Single Column)', 'komara-forged' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Surface Framing', 'komara-forged' ); ?></th>
						<td>
							<label class="kf-check-row">
								<input type="checkbox" id="kf-borderless" name="komara_forged_options[borderless]" value="1" <?php checked( $opts['borderless'], 1 ); ?> />
								<?php esc_html_e( 'Enable Non-Border surface mode (retains accessible input borders)', 'komara-forged' ); ?>
							</label>
							<br />
							<label class="kf-check-row">
								<input type="checkbox" id="kf-ambient-glow" name="komara_forged_options[ambient_glow]" value="1" <?php checked( $opts['ambient_glow'], 1 ); ?> />
								<?php esc_html_e( 'Enable smooth radial ambient studio glow behind frosted glass', 'komara-forged' ); ?>
							</label>
							<br />
							<label class="kf-check-row">
								<input type="checkbox" id="kf-more-feed" name="komara_forged_options[show_more_feed]" value="1" <?php checked( $opts['show_more_feed'], 1 ); ?> />
								<?php esc_html_e( 'Show Editorial Stories showcase band above footer', 'komara-forged' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="kf-box-radius"><?php esc_html_e( 'Corner Radius', 'komara-forged' ); ?></label></th>
						<td>
							<div class="kf-range-row">
								<input type="range" id="kf-box-radius" name="komara_forged_options[box_radius]" min="0" max="24" value="<?php echo esc_attr( $opts['box_radius'] ); ?>" data-unit="px" />
								<output for="kf-box-radius"><?php echo esc_html( $opts['box_radius'] ); ?>px</output>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="kf-glass-alpha"><?php esc_html_e( 'Glass Surface Opacity', 'komara-forged' ); ?></label></th>
						<td>
							<div class="kf-range-row">
								<input type="range" id="kf-glass-alpha" name="komara_forged_options[glass_alpha]" min="5" max="100" value="<?php echo esc_attr( $opts['glass_alpha'] ); ?>" data-unit="%" />
								<output for="kf-glass-alpha"><?php echo esc_html( $opts['glass_alpha'] ); ?>%</output>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="kf-glass-blur"><?php esc_html_e( 'Backdrop Blur Strength', 'komara-forged' ); ?></label></th>
						<td>
							<div class="kf-range-row">
								<input type="range" id="kf-glass-blur" name="komara_forged_options[glass_blur]" min="0" max="32" value="<?php echo esc_attr( $opts['glass_blur'] ); ?>" data-unit="px" />
								<output for="kf-glass-blur"><?php echo esc_html( $opts['glass_blur'] ); ?>px</output>
							</div>
						</td>
					</tr>
				</table>
			</section>

			<section class="kf-admin-card">
				<h2><?php esc_html_e( '3. Color Tokens (WCAG AA Defaults)', 'komara-forged' ); ?></h2>
				<div class="kf-color-grid">
					<?php
					$color_fields = array(
						'canvas_bg'    => __( 'Canvas Background', 'komara-forged' ),
						'surface_bg'   => __( 'Surface / Glass Tint', 'komara-forged' ),
						'accent'       => __( 'Primary Accent', 'komara-forged' ),
						'accent_hover' => __( 'Hover / Metallic Accent', 'komara-forged' ),
						'heading'      => __( 'Heading Text', 'komara-forged' ),
						'body'         => __( 'Body Text', 'komara-forged' ),
						'muted'        => __( 'Muted Metadata Text', 'komara-forged' ),
					);
					foreach ( $color_fields as $ckey => $clabel ) :
						?>
						<div class="kf-color-item">
							<label for="kf-color-<?php echo esc_attr( $ckey ); ?>"><?php echo esc_html( $clabel ); ?></label>
							<input
								type="text"
								id="kf-color-<?php echo esc_attr( $ckey ); ?>"
								name="komara_forged_options[<?php echo esc_attr( $ckey ); ?>]"
								value="<?php echo esc_attr( $opts[ $ckey ] ); ?>"
								class="kf-color-field"
								data-color-key="<?php echo esc_attr( $ckey ); ?>"
							/>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="kf-admin-card">
				<h2><?php esc_html_e( '4. Studio Front Page Copy', 'komara-forged' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="kf-hero-title"><?php esc_html_e( 'Studio Hero Headline', 'komara-forged' ); ?></label></th>
						<td><input type="text" id="kf-hero-title" name="komara_forged_options[hero_title]" value="<?php echo esc_attr( $opts['hero_title'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="kf-hero-subtitle"><?php esc_html_e( 'Studio Hero Subtitle', 'komara-forged' ); ?></label></th>
						<td><input type="text" id="kf-hero-subtitle" name="komara_forged_options[hero_subtitle]" value="<?php echo esc_attr( $opts['hero_subtitle'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="kf-contact-email"><?php esc_html_e( 'Studio Contact Email', 'komara-forged' ); ?></label></th>
						<td><input type="email" id="kf-contact-email" name="komara_forged_options[contact_email]" value="<?php echo esc_attr( $opts['contact_email'] ); ?>" class="regular-text" /></td>
					</tr>
				</table>
			</section>

			<?php submit_button( __( 'Save Studio Settings', 'komara-forged' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Build dynamic @font-face and :root CSS custom properties string.
 *
 * @return string
 */
function komara_forged_build_dynamic_css() {
	$opts      = komara_forged_get_options();
	$font_base = esc_url( get_template_directory_uri() . '/assets/fonts/' );
	$is_dark   = komara_forged_is_dark_canvas( $opts );

	$alpha         = max( 0.05, min( 1.0, ( (int) $opts['glass_alpha'] ) / 100 ) );
	$surface_rgba  = komara_forged_hex_to_rgba( $opts['surface_bg'], $alpha );
	$surface_solid = $opts['surface_bg'];
	$border_col    = $is_dark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(15, 23, 42, 0.12)';
	$border_strong = $is_dark ? 'rgba(255, 255, 255, 0.24)' : 'rgba(15, 23, 42, 0.24)';
	$input_bg      = $is_dark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(15, 23, 42, 0.04)';
	$header_bg     = $is_dark ? 'rgba(1, 5, 8, 0.72)' : komara_forged_hex_to_rgba( $opts['surface_bg'], 0.86 );
	$shadow_col    = $is_dark ? 'rgba(0, 0, 0, 0.45)' : 'rgba(15, 23, 42, 0.08)';

	$css  = "@font-face{font-family:'Manrope';font-style:normal;font-weight:200 800;font-display:swap;src:url('{$font_base}manrope-variable-latin.woff2') format('woff2');}";
	$css .= "@font-face{font-family:'Unbounded';font-style:normal;font-weight:400 900;font-display:swap;src:url('{$font_base}unbounded-variable-latin.woff2') format('woff2');}";
	$css .= "@font-face{font-family:'Syne';font-style:normal;font-weight:400 800;font-display:swap;src:url('{$font_base}syne-variable-latin.woff2') format('woff2');}";

	$css .= sprintf(
		':root{--kf-canvas:%1$s;--kf-surface:%2$s;--kf-surface-solid:%3$s;--kf-header-bg:%4$s;--kf-accent:%5$s;--kf-accent-hover:%6$s;--kf-ice:#8fafd4;--kf-heading:%7$s;--kf-body:%8$s;--kf-muted:%9$s;--kf-border:%10$s;--kf-border-strong:%11$s;--kf-input-bg:%12$s;--kf-shadow:%13$s;--kf-radius:%14$dpx;--kf-blur:%15$dpx;--kf-font-display:\'Unbounded\',\'Syne\',sans-serif;--kf-font-body:\'Manrope\',system-ui,-apple-system,sans-serif;}',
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
