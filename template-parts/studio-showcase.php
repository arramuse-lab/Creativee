<?php
/**
 * Full Forged-inspired interactive Daihatsu Ayla X 3D Architectural Studio Showcase.
 *
 * Renders the fixed parallax studio stage, real-time specular FX canvas, interactive
 * headlamp/lighting/shader controls, component hotspots, exact photo fidelity slider,
 * WorkDetail split showcase with fullscreen WorkLightbox, specifications ledger, and ContactUI.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

$komara_forged_opts        = komara_forged_get_options();
$komara_forged_img_base    = get_template_directory_uri() . '/assets/images/';
$komara_forged_svg_allowed = komara_forged_allowed_svg_tags();

$komara_forged_gallery = array(
	array(
		'id'      => 'loft',
		'chapter' => '01',
		'title'   => __( 'Architectural Loft Establishing Bay', 'komara-forged' ),
		'caption' => __( 'Ice Blue Metallic Daihatsu Ayla X centered on the illuminated ice-blue studio pad beneath overhead softboxes and hexagonal wall LEDs.', 'komara-forged' ),
		'src'     => $komara_forged_img_base . 'studio-hero.webp',
		'width'   => 1376,
		'height'  => 768,
	),
	array(
		'id'      => 'fascia',
		'chapter' => '02',
		'title'   => __( 'Chrome-Framed Trapezoidal Grille & Crystal Optics', 'komara-forged' ),
		'caption' => __( 'Low-angle macro inspection of the matte-black multi-bar grille, gleaming U-shaped chrome surround, oval Ayla badge, crystal halogen headlamps, and recessed chrome fog lamps.', 'komara-forged' ),
		'src'     => $komara_forged_img_base . 'detail-fascia.webp',
		'width'   => 800,
		'height'  => 600,
	),
	array(
		'id'      => 'front34',
		'chapter' => '03',
		'title'   => __( 'Sculpted Front Three-Quarter Presence', 'komara-forged' ),
		'caption' => __( 'Twin hood character creases catching overhead linear studio illumination while hexagonal LED reflections glide across the Ice Blue Metallic doors.', 'komara-forged' ),
		'src'     => $komara_forged_img_base . 'studio-front.webp',
		'width'   => 1376,
		'height'  => 768,
	),
	array(
		'id'      => 'wheel',
		'chapter' => '04',
		'title'   => __( '14-Inch 6-Spoke Silver Star Alloy & Lower Molding', 'komara-forged' ),
		'caption' => __( 'Signature Type X 6-spoke silver alloy wheels aligned with the crisp horizontal chrome lower body-side molding strip and sculpted wheel arch.', 'komara-forged' ),
		'src'     => $komara_forged_img_base . 'detail-wheel.webp',
		'width'   => 800,
		'height'  => 600,
	),
	array(
		'id'      => 'profile',
		'chapter' => '05',
		'title'   => __( 'Compact Five-Door Hatchback Silhouette', 'komara-forged' ),
		'caption' => __( 'Full side studio elevation highlighting the blacked-out B-pillars, body-colored wing mirrors, dark recessed lift-up door handles, and integrated rear roof spoiler.', 'komara-forged' ),
		'src'     => $komara_forged_img_base . 'studio-profile.webp',
		'width'   => 1376,
		'height'  => 768,
	),
	array(
		'id'      => 'cabin',
		'chapter' => '06',
		'title'   => __( 'Greenhouse Geometry & Rear Aero Spoiler', 'komara-forged' ),
		'caption' => __( 'Upward-tapering rear quarter glass, slim matte-black window surrounds, and body-colored upper tailgate spoiler framed by studio hex illumination.', 'komara-forged' ),
		'src'     => $komara_forged_img_base . 'detail-cabin.webp',
		'width'   => 800,
		'height'  => 600,
	),
);
?>

<div class="kf-studio-experience" id="kf-studio-experience" data-mood="forged-loft" data-lamps="on" data-angle="0">

	<!-- Fixed Cinematic 3D Studio Backdrop -->
	<div class="kf-stage-backdrop" id="kf-stage-backdrop" aria-hidden="true">
		<div class="kf-stage-camera" id="kf-stage-camera">
			<img
				class="kf-stage-layer is-active"
				data-layer="0"
				src="<?php echo esc_url( $komara_forged_img_base . 'studio-hero.webp' ); ?>"
				alt=""
				width="1376"
				height="768"
				loading="eager"
				decoding="sync"
				fetchpriority="high"
			/>
			<img
				class="kf-stage-layer"
				data-layer="1"
				src="<?php echo esc_url( $komara_forged_img_base . 'studio-front.webp' ); ?>"
				alt=""
				width="1376"
				height="768"
				loading="lazy"
				decoding="async"
			/>
			<img
				class="kf-stage-layer"
				data-layer="2"
				src="<?php echo esc_url( $komara_forged_img_base . 'studio-profile.webp' ); ?>"
				alt=""
				width="1376"
				height="768"
				loading="lazy"
				decoding="async"
			/>
			<div class="kf-lamps-overlay" id="kf-lamps-overlay"></div>
			<canvas class="kf-fx-canvas" id="kf-fx-canvas"></canvas>
		</div>
		<div class="kf-stage-vignette"></div>
	</div>

	<!-- Chapter 01: Full-Viewport Studio Hero -->
	<section class="kf-hero-stage" id="kf-stage-studio" data-camera-section="0" aria-labelledby="kf-hero-heading">
		<div class="kf-hero-overlay">
			<div class="kf-hero-copy">
				<span class="kf-eyebrow"><?php esc_html_e( '01 / ARCHITECTURAL GARAGE WORKSHOP', 'komara-forged' ); ?></span>
				<h1 class="kf-hero-title" id="kf-hero-heading"><?php echo esc_html( $komara_forged_opts['hero_title'] ); ?></h1>
				<p class="kf-hero-subtitle"><?php echo esc_html( $komara_forged_opts['hero_subtitle'] ); ?></p>

				<dl class="kf-hero-telemetry">
					<div>
						<dt><?php esc_html_e( 'FINISH', 'komara-forged' ); ?></dt>
						<dd><?php esc_html_e( 'Ice Blue Metallic', 'komara-forged' ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'TRIM', 'komara-forged' ); ?></dt>
						<dd><?php esc_html_e( 'Type X 5-Door', 'komara-forged' ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'WHEELS', 'komara-forged' ); ?></dt>
						<dd><?php esc_html_e( '14" 6-Spoke Alloy', 'komara-forged' ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'ENGINE', 'komara-forged' ); ?></dt>
						<dd><?php esc_html_e( '998cc 1KR-DE DOHC', 'komara-forged' ); ?></dd>
					</div>
				</dl>
			</div>

			<!-- Studio Interactive Dock -->
			<div class="kf-studio-dock kf-surface" role="toolbar" aria-label="<?php esc_attr_e( 'Workshop Camera and Lighting Controls', 'komara-forged' ); ?>">
				<div class="kf-dock-group" role="group" aria-label="<?php esc_attr_e( 'Camera Angles', 'komara-forged' ); ?>">
					<button type="button" class="kf-dock-btn is-active" data-set-angle="0"><?php esc_html_e( '01 LOFT', 'komara-forged' ); ?></button>
					<button type="button" class="kf-dock-btn" data-set-angle="1"><?php esc_html_e( '02 FASCIA', 'komara-forged' ); ?></button>
					<button type="button" class="kf-dock-btn" data-set-angle="2"><?php esc_html_e( '03 PROFILE', 'komara-forged' ); ?></button>
				</div>
				<span class="kf-dock-divider" aria-hidden="true"></span>
				<div class="kf-dock-group">
					<button type="button" class="kf-dock-btn is-active" id="kf-toggle-lamps" aria-pressed="true">
						<?php echo wp_kses( komara_forged_icon_svg( 'lamp' ), $komara_forged_svg_allowed ); ?>
						<span><?php esc_html_e( 'LAMPS', 'komara-forged' ); ?></span>
					</button>
					<button type="button" class="kf-dock-btn" id="kf-toggle-shader" aria-expanded="false" aria-controls="kf-shader-drawer">
						<?php echo wp_kses( komara_forged_icon_svg( 'sliders' ), $komara_forged_svg_allowed ); ?>
						<span><?php esc_html_e( 'SHADER LAB', 'komara-forged' ); ?></span>
					</button>
				</div>
			</div>
		</div>

		<!-- Forged-Style Animated Scroll Indicator -->
		<a class="kf-scroll-indicator" id="kf-scroll-indicator" href="#kf-stage-exterior" aria-label="<?php esc_attr_e( 'Scroll to Exterior Inspection', 'komara-forged' ); ?>">
			<span class="kf-scroll-pill" aria-hidden="true">
				<span class="kf-scroll-chevron"></span>
			</span>
			<span class="kf-scroll-label"><?php esc_html_e( 'SCROLL', 'komara-forged' ); ?></span>
		</a>
	</section>

	<!-- In-App Real-Time Shader & Lighting Control Drawer -->
	<aside class="kf-shader-drawer kf-surface" id="kf-shader-drawer" hidden aria-label="<?php esc_attr_e( 'Real-Time Studio Shader Controls', 'komara-forged' ); ?>">
		<div class="kf-shader-head">
			<h2><?php esc_html_e( 'STUDIO SHADER LAB', 'komara-forged' ); ?></h2>
			<button type="button" class="kf-icon-btn" id="kf-close-shader" aria-label="<?php esc_attr_e( 'Close Shader Lab', 'komara-forged' ); ?>">
				<?php echo wp_kses( komara_forged_icon_svg( 'close' ), $komara_forged_svg_allowed ); ?>
			</button>
		</div>

		<div class="kf-shader-section">
			<span class="kf-shader-label"><?php esc_html_e( 'LIGHTING ENVIRONMENT', 'komara-forged' ); ?></span>
			<div class="kf-mood-grid">
				<button type="button" class="kf-mood-btn is-active" data-set-mood="forged-loft"><?php esc_html_e( 'Forged Loft', 'komara-forged' ); ?></button>
				<button type="button" class="kf-mood-btn" data-set-mood="ice-showroom"><?php esc_html_e( 'Ice Showroom', 'komara-forged' ); ?></button>
				<button type="button" class="kf-mood-btn" data-set-mood="midnight-blue"><?php esc_html_e( 'Midnight Blue', 'komara-forged' ); ?></button>
				<button type="button" class="kf-mood-btn" data-set-mood="warm-studio"><?php esc_html_e( 'Amber Loft', 'komara-forged' ); ?></button>
			</div>
		</div>

		<div class="kf-shader-section">
			<label class="kf-slider-row" for="kf-ctrl-exposure">
				<span><?php esc_html_e( 'Studio Exposure', 'komara-forged' ); ?></span>
				<output id="kf-out-exposure">100%</output>
			</label>
			<input type="range" id="kf-ctrl-exposure" min="75" max="130" value="100" />

			<label class="kf-slider-row" for="kf-ctrl-gloss">
				<span><?php esc_html_e( 'Clearcoat Specular', 'komara-forged' ); ?></span>
				<output id="kf-out-gloss">80%</output>
			</label>
			<input type="range" id="kf-ctrl-gloss" min="0" max="100" value="80" />

			<label class="kf-slider-row" for="kf-ctrl-contrast">
				<span><?php esc_html_e( 'Metallic Depth', 'komara-forged' ); ?></span>
				<output id="kf-out-contrast">104%</output>
			</label>
			<input type="range" id="kf-ctrl-contrast" min="85" max="125" value="104" />
		</div>
	</aside>

	<!-- Chapter 02: Interactive Exterior Component Inspector -->
	<section class="kf-band kf-exterior-band" id="kf-stage-exterior" data-camera-section="1" aria-labelledby="kf-exterior-heading">
		<div class="kf-container">
			<div class="kf-section-head">
				<span class="kf-eyebrow"><?php esc_html_e( '02 / EXTERIOR ARCHITECTURE', 'komara-forged' ); ?></span>
				<h2 class="kf-section-title" id="kf-exterior-heading"><?php esc_html_e( 'Every Line Preserved From The Original Ayla X', 'komara-forged' ); ?></h2>
				<p class="kf-section-lead"><?php esc_html_e( 'Select any marker across the Ice Blue Metallic bodywork to inspect factory geometry, chrome detailing, lighting optics, and wheel stance.', 'komara-forged' ); ?></p>
			</div>

			<div class="kf-hotspot-grid">
				<div class="kf-hotspot-stage kf-surface" id="kf-hotspot-stage">
					<img
						src="<?php echo esc_url( $komara_forged_img_base . 'studio-front.webp' ); ?>"
						alt="<?php esc_attr_e( 'Ice Blue Metallic Daihatsu Ayla X front three-quarter workshop view', 'komara-forged' ); ?>"
						width="1376"
						height="768"
						loading="lazy"
						decoding="async"
						class="kf-hotspot-img"
					/>
					<button type="button" class="kf-pin is-active" style="left:29.8%;top:37.2%;" data-hotspot="emblem" aria-pressed="true" aria-label="<?php esc_attr_e( 'Inspect Ayla Oval Emblem', 'komara-forged' ); ?>"><span>01</span></button>
					<button type="button" class="kf-pin" style="left:28.5%;top:56%;" data-hotspot="grille" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Chrome-Framed Trapezoidal Grille', 'komara-forged' ); ?>"><span>02</span></button>
					<button type="button" class="kf-pin" style="left:51.8%;top:36.8%;" data-hotspot="headlamp" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Crystal Halogen Headlamps', 'komara-forged' ); ?>"><span>03</span></button>
					<button type="button" class="kf-pin" style="left:51.8%;top:60.8%;" data-hotspot="foglamp" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Chrome-Bezel Fog Lamps', 'komara-forged' ); ?>"><span>04</span></button>
					<button type="button" class="kf-pin" style="left:66.2%;top:68.5%;" data-hotspot="alloy" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect 14-Inch 6-Spoke Silver Alloys', 'komara-forged' ); ?>"><span>05</span></button>
					<button type="button" class="kf-pin" style="left:79.5%;top:57.5%;" data-hotspot="molding" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Horizontal Chrome Side Molding', 'komara-forged' ); ?>"><span>06</span></button>
				</div>

				<div class="kf-hotspot-readout kf-surface" id="kf-hotspot-readout" aria-live="polite">
					<span class="kf-readout-index" id="kf-hs-index">01 / 06</span>
					<h3 class="kf-readout-title" id="kf-hs-title"><?php esc_html_e( 'Signature Oval Ayla Emblem', 'komara-forged' ); ?></h3>
					<p class="kf-readout-desc" id="kf-hs-desc"><?php esc_html_e( 'Centered cleanly on the steeply raked Ice Blue Metallic hood nose, the chrome-finished stylized A badge anchors the twin converging hood character lines.', 'komara-forged' ); ?></p>
					<dl class="kf-readout-meta">
						<div>
							<dt><?php esc_html_e( 'SURFACE', 'komara-forged' ); ?></dt>
							<dd id="kf-hs-surface"><?php esc_html_e( 'Mirror Chrome Over Sculpted Steel Hood', 'komara-forged' ); ?></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'SPEC CODE', 'komara-forged' ); ?></dt>
							<dd id="kf-hs-code"><?php esc_html_e( 'AYLA-X1 / FRONT-NOSE-01', 'komara-forged' ); ?></dd>
						</div>
					</dl>
					<div class="kf-hs-nav">
						<button type="button" class="kf-btn-ghost" data-hs-step="-1"><?php esc_html_e( 'Previous', 'komara-forged' ); ?></button>
						<button type="button" class="kf-btn-primary" data-hs-step="1">
							<span><?php esc_html_e( 'Next Detail', 'komara-forged' ); ?></span>
							<?php echo wp_kses( komara_forged_icon_svg( 'arrow-r' ), $komara_forged_svg_allowed ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 03: Studio vs Original Reference Photo Comparison -->
	<section class="kf-band kf-compare-band" id="kf-stage-compare" data-camera-section="2" aria-labelledby="kf-compare-heading">
		<div class="kf-container">
			<div class="kf-section-head">
				<span class="kf-eyebrow"><?php esc_html_e( '03 / VISUAL FIDELITY VERIFICATION', 'komara-forged' ); ?></span>
				<h2 class="kf-section-title" id="kf-compare-heading"><?php esc_html_e( 'Studio Render vs. Reference Vehicle', 'komara-forged' ); ?></h2>
				<p class="kf-section-lead"><?php esc_html_e( 'Drag the optical divider across the frame to verify exact paint hue, front grille proportion, chrome door molding, and 6-spoke wheel fidelity against the source Daihatsu Ayla X.', 'komara-forged' ); ?></p>
			</div>

			<div class="kf-compare-wrap kf-surface" id="kf-compare-wrap">
				<div class="kf-compare-stage">
					<img
						src="<?php echo esc_url( $komara_forged_img_base . 'ayla-reference.webp' ); ?>"
						alt="<?php esc_attr_e( 'Original reference photo of Ice Blue Metallic Daihatsu Ayla X', 'komara-forged' ); ?>"
						width="1020"
						height="675"
						loading="lazy"
						decoding="async"
						class="kf-compare-base"
					/>
					<div class="kf-compare-reveal" id="kf-compare-reveal">
						<img
							src="<?php echo esc_url( $komara_forged_img_base . 'studio-hero.webp' ); ?>"
							alt="<?php esc_attr_e( 'Forged architectural loft studio render of Ice Blue Metallic Daihatsu Ayla X', 'komara-forged' ); ?>"
							width="1376"
							height="768"
							loading="lazy"
							decoding="async"
							class="kf-compare-top"
						/>
					</div>
					<div class="kf-compare-line" id="kf-compare-line" aria-hidden="true">
						<span class="kf-compare-knob">↔</span>
					</div>
					<span class="kf-compare-tag kf-compare-tag-left"><?php esc_html_e( 'FORGED LOFT STUDIO', 'komara-forged' ); ?></span>
					<span class="kf-compare-tag kf-compare-tag-right"><?php esc_html_e( 'ORIGINAL AYLA X PHOTO', 'komara-forged' ); ?></span>
					<input
						type="range"
						class="kf-compare-range"
						id="kf-compare-range"
						min="5"
						max="95"
						value="56"
						aria-label="<?php esc_attr_e( 'Slide to compare Forged Studio render with Original Daihatsu Ayla X photo', 'komara-forged' ); ?>"
					/>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 04: Forged WorkDetail Asymmetric Split Showcase -->
	<section class="kf-band kf-work-band" id="kf-stage-craft" data-camera-section="2" aria-labelledby="kf-craft-heading">
		<div class="kf-container">
			<div class="kf-work-split">
				<div class="kf-work-sticky kf-surface">
					<span class="kf-eyebrow"><?php esc_html_e( '04 / WORK DETAIL & MACRO CRAFT', 'komara-forged' ); ?></span>
					<h2 class="kf-section-title" id="kf-craft-heading"><?php esc_html_e( 'Precision Lighting Meets Everyday Iconography', 'komara-forged' ); ?></h2>
					<p class="kf-work-copy">
						<?php esc_html_e( 'Translated into an obsidian architectural workshop, the Ice Blue Metallic Daihatsu Ayla Type X transforms under baked warm loft indirect light and razor-clean specular softbox ribbons. Every panel gap, chrome strip, and alloy spoke is documented in full studio resolution.', 'komara-forged' ); ?>
					</p>

					<dl class="kf-work-meta">
						<div class="kf-work-meta-row">
							<dt><?php esc_html_e( 'VEHICLE', 'komara-forged' ); ?></dt>
							<dd><?php esc_html_e( 'Daihatsu Ayla Type X (Gen-1)', 'komara-forged' ); ?></dd>
						</div>
						<div class="kf-work-meta-row">
							<dt><?php esc_html_e( 'EXTERIOR PAINT', 'komara-forged' ); ?></dt>
							<dd><?php esc_html_e( 'Light Ice Blue Metallic', 'komara-forged' ); ?></dd>
						</div>
						<div class="kf-work-meta-row">
							<dt><?php esc_html_e( 'ENVIRONMENT', 'komara-forged' ); ?></dt>
							<dd><?php esc_html_e( 'Obsidian Concrete Loft + Hex LED Array', 'komara-forged' ); ?></dd>
						</div>
						<div class="kf-work-meta-row">
							<dt><?php esc_html_e( 'DIRECTION', 'komara-forged' ); ?></dt>
							<dd><?php esc_html_e( 'Komara Creative Studio', 'komara-forged' ); ?></dd>
						</div>
					</dl>
				</div>

				<div class="kf-work-media-col">
					<?php foreach ( $komara_forged_gallery as $komara_forged_gidx => $komara_forged_frame ) : ?>
						<figure class="kf-media-card kf-surface">
							<button
								type="button"
								class="kf-media-trigger"
								data-lightbox-index="<?php echo esc_attr( (string) $komara_forged_gidx ); ?>"
								data-lightbox-src="<?php echo esc_url( $komara_forged_frame['src'] ); ?>"
								data-lightbox-title="<?php echo esc_attr( $komara_forged_frame['title'] ); ?>"
								data-lightbox-caption="<?php echo esc_attr( $komara_forged_frame['caption'] ); ?>"
								aria-label="<?php echo esc_attr( sprintf( __( 'Inspect %s fullscreen', 'komara-forged' ), $komara_forged_frame['title'] ) ); ?>"
							>
								<img
									src="<?php echo esc_url( $komara_forged_frame['src'] ); ?>"
									alt="<?php echo esc_attr( $komara_forged_frame['title'] ); ?>"
									width="<?php echo esc_attr( (string) $komara_forged_frame['width'] ); ?>"
									height="<?php echo esc_attr( (string) $komara_forged_frame['height'] ); ?>"
									loading="lazy"
									decoding="async"
								/>
								<span class="kf-media-expand" aria-hidden="true">
									<?php echo wp_kses( komara_forged_icon_svg( 'expand' ), $komara_forged_svg_allowed ); ?>
								</span>
							</button>
							<figcaption class="kf-media-caption">
								<span class="kf-media-num"><?php echo esc_html( $komara_forged_frame['chapter'] ); ?></span>
								<div>
									<strong><?php echo esc_html( $komara_forged_frame['title'] ); ?></strong>
									<p><?php echo esc_html( $komara_forged_frame['caption'] ); ?></p>
								</div>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 05: Technical Specifications Ledger -->
	<section class="kf-band kf-specs-band" id="kf-stage-specs" data-camera-section="0" aria-labelledby="kf-specs-heading">
		<div class="kf-container">
			<div class="kf-section-head">
				<span class="kf-eyebrow"><?php esc_html_e( '05 / TECHNICAL SPECIFICATION LEDGER', 'komara-forged' ); ?></span>
				<h2 class="kf-section-title" id="kf-specs-heading"><?php esc_html_e( 'Daihatsu Ayla Type X — Engineering Sheet', 'komara-forged' ); ?></h2>
			</div>

			<div class="kf-specs-grid">
				<div class="kf-spec-group kf-surface">
					<h3><?php esc_html_e( 'Powertrain & Efficiency', 'komara-forged' ); ?></h3>
					<dl class="kf-spec-list">
						<div><dt><?php esc_html_e( 'Engine Code', 'komara-forged' ); ?></dt><dd>1KR-DE, 3-Cylinder Inline DOHC</dd></div>
						<div><dt><?php esc_html_e( 'Displacement', 'komara-forged' ); ?></dt><dd>998 cc</dd></div>
						<div><dt><?php esc_html_e( 'Max Output', 'komara-forged' ); ?></dt><dd>65 PS @ 6,000 rpm</dd></div>
						<div><dt><?php esc_html_e( 'Max Torque', 'komara-forged' ); ?></dt><dd>86 Nm @ 3,600 rpm</dd></div>
						<div><dt><?php esc_html_e( 'Fuel System', 'komara-forged' ); ?></dt><dd>Electronic Fuel Injection (EFI)</dd></div>
						<div><dt><?php esc_html_e( 'Transmission', 'komara-forged' ); ?></dt><dd>5-Speed Manual / 4-Speed Automatic</dd></div>
					</dl>
				</div>

				<div class="kf-spec-group kf-surface">
					<h3><?php esc_html_e( 'Exterior & Dimensions', 'komara-forged' ); ?></h3>
					<dl class="kf-spec-list">
						<div><dt><?php esc_html_e( 'L × W × H', 'komara-forged' ); ?></dt><dd>3,600 × 1,600 × 1,520 mm</dd></div>
						<div><dt><?php esc_html_e( 'Wheelbase', 'komara-forged' ); ?></dt><dd>2,450 mm</dd></div>
						<div><dt><?php esc_html_e( 'Ground Clearance', 'komara-forged' ); ?></dt><dd>180 mm</dd></div>
						<div><dt><?php esc_html_e( 'Front Grille', 'komara-forged' ); ?></dt><dd><?php esc_html_e( 'Black Multi-Bar with Chrome U-Frame', 'komara-forged' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Wheels & Tires', 'komara-forged' ); ?></dt><dd>14" 6-Spoke Alloy · 175/65 R14</dd></div>
						<div><dt><?php esc_html_e( 'Signature Trim', 'komara-forged' ); ?></dt><dd><?php esc_html_e( 'Chrome Side Molding, Fog Lamps, Roof Spoiler', 'komara-forged' ); ?></dd></div>
					</dl>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 06: Forged ContactUI Studio Access -->
	<section class="kf-band kf-contact-band" id="kf-stage-contact" data-camera-section="0" aria-labelledby="kf-contact-heading">
		<div class="kf-container">
			<div class="kf-contact-card kf-surface">
				<div class="kf-contact-left">
					<span class="kf-eyebrow"><?php esc_html_e( '06 / STUDIO ACCESS', 'komara-forged' ); ?></span>
					<h2 class="kf-contact-title" id="kf-contact-heading"><?php esc_html_e( 'Commission a Custom Digital Showroom', 'komara-forged' ); ?></h2>
					<p class="kf-contact-desc">
						<?php esc_html_e( 'Bring cinematic automotive lighting, bespoke vehicle fidelity, and tactile real-time web presentation to your brand or dealership.', 'komara-forged' ); ?>
					</p>
					<div class="kf-contact-direct">
						<a class="kf-email-link" href="mailto:<?php echo esc_attr( $komara_forged_opts['contact_email'] ); ?>">
							<?php echo esc_html( $komara_forged_opts['contact_email'] ); ?>
						</a>
					</div>
				</div>

				<form class="kf-contact-form" id="kf-studio-contact-form" novalidate>
					<div class="kf-field-group">
						<label for="kf-inquiry-name"><?php esc_html_e( 'Your Name', 'komara-forged' ); ?></label>
						<input type="text" id="kf-inquiry-name" name="name" placeholder="<?php esc_attr_e( 'Komara Client', 'komara-forged' ); ?>" required />
					</div>
					<div class="kf-field-group">
						<label for="kf-inquiry-email"><?php esc_html_e( 'Email Address', 'komara-forged' ); ?></label>
						<input type="email" id="kf-inquiry-email" name="email" placeholder="you@domain.com" required />
					</div>
					<div class="kf-field-group">
						<label for="kf-inquiry-note"><?php esc_html_e( 'Vehicle / Project Brief', 'komara-forged' ); ?></label>
						<textarea id="kf-inquiry-note" name="note" rows="3" placeholder="<?php esc_attr_e( 'Tell us about your vehicle showcase or studio build…', 'komara-forged' ); ?>" required></textarea>
					</div>
					<button type="submit" class="kf-btn-primary kf-submit-btn">
						<span><?php esc_html_e( 'Request Studio Access', 'komara-forged' ); ?></span>
						<?php echo wp_kses( komara_forged_icon_svg( 'arrow-r' ), $komara_forged_svg_allowed ); ?>
					</button>
					<p class="kf-form-feedback" id="kf-form-feedback" role="status" aria-live="polite"></p>
				</form>
			</div>
		</div>
	</section>

	<!-- Fullscreen WorkLightbox Modal -->
	<div class="kf-lightbox" id="kf-lightbox" role="dialog" aria-modal="true" aria-labelledby="kf-lb-title" hidden>
		<div class="kf-lightbox-backdrop" data-lb-close="true"></div>
		<div class="kf-lightbox-dialog kf-surface">
			<button type="button" class="kf-close-pill" id="kf-lb-close" aria-label="<?php esc_attr_e( 'Close lightbox', 'komara-forged' ); ?>">
				<?php echo wp_kses( komara_forged_icon_svg( 'close' ), $komara_forged_svg_allowed ); ?>
				<span><?php esc_html_e( 'CLOSE', 'komara-forged' ); ?></span>
			</button>
			<figure class="kf-lb-figure">
				<img id="kf-lb-img" src="" alt="" />
				<figcaption class="kf-lb-meta">
					<strong id="kf-lb-title"></strong>
					<p id="kf-lb-caption"></p>
				</figcaption>
			</figure>
		</div>
	</div>
</div>
