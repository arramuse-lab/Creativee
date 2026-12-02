<?php
/**
 * Full Creativee interactive Daihatsu Ayla X 3D Architectural Studio Showcase.
 *
 * Renders the fixed parallax studio stage, real-time specular FX canvas, interactive
 * headlamp/lighting/shader controls, component hotspots, exact photo fidelity slider,
 * WorkDetail split showcase with fullscreen WorkLightbox, specifications ledger, and ContactUI.
 *
 * @package Creativee
 */

defined( 'ABSPATH' ) || exit;

$creativee_opts        = creativee_get_options();
$creativee_img_base    = get_template_directory_uri() . '/assets/images/';
$creativee_svg_allowed = creativee_allowed_svg_tags();

$creativee_gallery = array(
	array(
		'id'      => 'loft',
		'chapter' => '01',
		'title'   => __( 'Architectural Loft Establishing Bay', 'creativee' ),
		'caption' => __( 'Ice Blue Metallic Daihatsu Ayla X centered on the illuminated ice-blue studio pad beneath overhead softboxes and hexagonal wall LEDs.', 'creativee' ),
		'src'     => $creativee_img_base . 'studio-hero.webp',
		'width'   => 1376,
		'height'  => 768,
	),
	array(
		'id'      => 'fascia',
		'chapter' => '02',
		'title'   => __( 'Chrome-Framed Trapezoidal Grille & Crystal Optics', 'creativee' ),
		'caption' => __( 'Low-angle macro inspection of the matte-black multi-bar grille, gleaming U-shaped chrome surround, oval Ayla badge, crystal halogen headlamps, and recessed chrome fog lamps.', 'creativee' ),
		'src'     => $creativee_img_base . 'detail-fascia.webp',
		'width'   => 800,
		'height'  => 600,
	),
	array(
		'id'      => 'front34',
		'chapter' => '03',
		'title'   => __( 'Sculpted Front Three-Quarter Presence', 'creativee' ),
		'caption' => __( 'Twin hood character creases catching overhead linear studio illumination while hexagonal LED reflections glide across the Ice Blue Metallic doors.', 'creativee' ),
		'src'     => $creativee_img_base . 'studio-front.webp',
		'width'   => 1376,
		'height'  => 768,
	),
	array(
		'id'      => 'wheel',
		'chapter' => '04',
		'title'   => __( '14-Inch 6-Spoke Silver Star Alloy & Lower Molding', 'creativee' ),
		'caption' => __( 'Signature Type X 6-spoke silver alloy wheels aligned with the crisp horizontal chrome lower body-side molding strip and sculpted wheel arch.', 'creativee' ),
		'src'     => $creativee_img_base . 'detail-wheel.webp',
		'width'   => 800,
		'height'  => 600,
	),
	array(
		'id'      => 'profile',
		'chapter' => '05',
		'title'   => __( 'Compact Five-Door Hatchback Silhouette', 'creativee' ),
		'caption' => __( 'Full side studio elevation highlighting the blacked-out B-pillars, body-colored wing mirrors, dark recessed lift-up door handles, and integrated rear roof spoiler.', 'creativee' ),
		'src'     => $creativee_img_base . 'studio-profile.webp',
		'width'   => 1376,
		'height'  => 768,
	),
	array(
		'id'      => 'cabin',
		'chapter' => '06',
		'title'   => __( 'Greenhouse Geometry & Rear Aero Spoiler', 'creativee' ),
		'caption' => __( 'Upward-tapering rear quarter glass, slim matte-black window surrounds, and body-colored upper tailgate spoiler framed by studio hex illumination.', 'creativee' ),
		'src'     => $creativee_img_base . 'detail-cabin.webp',
		'width'   => 800,
		'height'  => 600,
	),
);
?>

<div class="creativee-studio-experience" id="creativee-studio-experience" data-mood="creativee-loft" data-lamps="on" data-angle="0">

	<!-- Fixed Cinematic 3D Studio Backdrop -->
	<div class="creativee-stage-backdrop" id="creativee-stage-backdrop" aria-hidden="true">
		<div class="creativee-stage-camera" id="creativee-stage-camera">
			<img
				class="creativee-stage-layer is-active"
				data-layer="0"
				src="<?php echo esc_url( $creativee_img_base . 'studio-hero.webp' ); ?>"
				alt=""
				width="1376"
				height="768"
				loading="eager"
				decoding="sync"
				fetchpriority="high"
			/>
			<img
				class="creativee-stage-layer"
				data-layer="1"
				src="<?php echo esc_url( $creativee_img_base . 'studio-front.webp' ); ?>"
				alt=""
				width="1376"
				height="768"
				loading="lazy"
				decoding="async"
			/>
			<img
				class="creativee-stage-layer"
				data-layer="2"
				src="<?php echo esc_url( $creativee_img_base . 'studio-profile.webp' ); ?>"
				alt=""
				width="1376"
				height="768"
				loading="lazy"
				decoding="async"
			/>
			<div class="creativee-lamps-overlay" id="creativee-lamps-overlay"></div>
			<canvas class="creativee-fx-canvas" id="creativee-fx-canvas"></canvas>
		</div>
		<div class="creativee-stage-vignette"></div>
	</div>

	<!-- Chapter 01: Full-Viewport Studio Hero -->
	<section class="creativee-hero-stage" id="creativee-stage-studio" data-camera-section="0" aria-labelledby="creativee-hero-heading">
		<div class="creativee-hero-overlay">
			<div class="creativee-hero-copy">
				<span class="creativee-eyebrow"><?php esc_html_e( '01 / CREATIVEE ARCHITECTURAL WORKSHOP', 'creativee' ); ?></span>
				<h1 class="creativee-hero-title" id="creativee-hero-heading"><?php echo esc_html( $creativee_opts['hero_title'] ); ?></h1>
				<p class="creativee-hero-subtitle"><?php echo esc_html( $creativee_opts['hero_subtitle'] ); ?></p>

				<dl class="creativee-hero-telemetry">
					<div>
						<dt><?php esc_html_e( 'FINISH', 'creativee' ); ?></dt>
						<dd><?php esc_html_e( 'Ice Blue Metallic', 'creativee' ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'TRIM', 'creativee' ); ?></dt>
						<dd><?php esc_html_e( 'Type X 5-Door', 'creativee' ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'WHEELS', 'creativee' ); ?></dt>
						<dd><?php esc_html_e( '14" 6-Spoke Alloy', 'creativee' ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'ENGINE', 'creativee' ); ?></dt>
						<dd><?php esc_html_e( '998cc 1KR-DE DOHC', 'creativee' ); ?></dd>
					</div>
				</dl>
			</div>

			<!-- Studio Interactive Dock -->
			<div class="creativee-studio-dock creativee-surface" role="toolbar" aria-label="<?php esc_attr_e( 'Workshop Camera and Lighting Controls', 'creativee' ); ?>">
				<div class="creativee-dock-group" role="group" aria-label="<?php esc_attr_e( 'Camera Angles', 'creativee' ); ?>">
					<button type="button" class="creativee-dock-btn is-active" data-set-angle="0"><?php esc_html_e( '01 LOFT', 'creativee' ); ?></button>
					<button type="button" class="creativee-dock-btn" data-set-angle="1"><?php esc_html_e( '02 FASCIA', 'creativee' ); ?></button>
					<button type="button" class="creativee-dock-btn" data-set-angle="2"><?php esc_html_e( '03 PROFILE', 'creativee' ); ?></button>
				</div>
				<span class="creativee-dock-divider" aria-hidden="true"></span>
				<div class="creativee-dock-group">
					<button type="button" class="creativee-dock-btn is-active" id="creativee-toggle-lamps" aria-pressed="true">
						<?php echo wp_kses( creativee_icon_svg( 'lamp' ), $creativee_svg_allowed ); ?>
						<span><?php esc_html_e( 'LAMPS', 'creativee' ); ?></span>
					</button>
					<button type="button" class="creativee-dock-btn" id="creativee-toggle-shader" aria-expanded="false" aria-controls="creativee-shader-drawer">
						<?php echo wp_kses( creativee_icon_svg( 'sliders' ), $creativee_svg_allowed ); ?>
						<span><?php esc_html_e( 'SHADER LAB', 'creativee' ); ?></span>
					</button>
				</div>
			</div>
		</div>

		<!-- Creativee Animated Scroll Indicator -->
		<a class="creativee-scroll-indicator" id="creativee-scroll-indicator" href="#creativee-stage-exterior" aria-label="<?php esc_attr_e( 'Scroll to Exterior Inspection', 'creativee' ); ?>">
			<span class="creativee-scroll-pill" aria-hidden="true">
				<span class="creativee-scroll-chevron"></span>
			</span>
			<span class="creativee-scroll-label"><?php esc_html_e( 'SCROLL', 'creativee' ); ?></span>
		</a>
	</section>

	<!-- In-App Real-Time Shader & Lighting Control Drawer -->
	<aside class="creativee-shader-drawer creativee-surface" id="creativee-shader-drawer" hidden aria-label="<?php esc_attr_e( 'Real-Time Studio Shader Controls', 'creativee' ); ?>">
		<div class="creativee-shader-head">
			<h2><?php esc_html_e( 'STUDIO SHADER LAB', 'creativee' ); ?></h2>
			<button type="button" class="creativee-icon-btn" id="creativee-close-shader" aria-label="<?php esc_attr_e( 'Close Shader Lab', 'creativee' ); ?>">
				<?php echo wp_kses( creativee_icon_svg( 'close' ), $creativee_svg_allowed ); ?>
			</button>
		</div>

		<div class="creativee-shader-section">
			<span class="creativee-shader-label"><?php esc_html_e( 'LIGHTING ENVIRONMENT', 'creativee' ); ?></span>
			<div class="creativee-mood-grid">
				<button type="button" class="creativee-mood-btn is-active" data-set-mood="creativee-loft"><?php esc_html_e( 'Creativee Loft', 'creativee' ); ?></button>
				<button type="button" class="creativee-mood-btn" data-set-mood="ice-showroom"><?php esc_html_e( 'Ice Showroom', 'creativee' ); ?></button>
				<button type="button" class="creativee-mood-btn" data-set-mood="midnight-blue"><?php esc_html_e( 'Midnight Blue', 'creativee' ); ?></button>
				<button type="button" class="creativee-mood-btn" data-set-mood="warm-studio"><?php esc_html_e( 'Amber Loft', 'creativee' ); ?></button>
			</div>
		</div>

		<div class="creativee-shader-section">
			<label class="creativee-slider-row" for="creativee-ctrl-exposure">
				<span><?php esc_html_e( 'Studio Exposure', 'creativee' ); ?></span>
				<output id="creativee-out-exposure">100%</output>
			</label>
			<input type="range" id="creativee-ctrl-exposure" min="75" max="130" value="100" />

			<label class="creativee-slider-row" for="creativee-ctrl-gloss">
				<span><?php esc_html_e( 'Clearcoat Specular', 'creativee' ); ?></span>
				<output id="creativee-out-gloss">80%</output>
			</label>
			<input type="range" id="creativee-ctrl-gloss" min="0" max="100" value="80" />

			<label class="creativee-slider-row" for="creativee-ctrl-contrast">
				<span><?php esc_html_e( 'Metallic Depth', 'creativee' ); ?></span>
				<output id="creativee-out-contrast">104%</output>
			</label>
			<input type="range" id="creativee-ctrl-contrast" min="85" max="125" value="104" />
		</div>
	</aside>

	<!-- Chapter 02: Interactive Exterior Component Inspector -->
	<section class="creativee-band creativee-exterior-band" id="creativee-stage-exterior" data-camera-section="1" aria-labelledby="creativee-exterior-heading">
		<div class="creativee-container">
			<div class="creativee-section-head">
				<span class="creativee-eyebrow"><?php esc_html_e( '02 / EXTERIOR ARCHITECTURE', 'creativee' ); ?></span>
				<h2 class="creativee-section-title" id="creativee-exterior-heading"><?php esc_html_e( 'Every Line Preserved From The Original Ayla X', 'creativee' ); ?></h2>
				<p class="creativee-section-lead"><?php esc_html_e( 'Select any marker across the Ice Blue Metallic bodywork to inspect factory geometry, chrome detailing, lighting optics, and wheel stance.', 'creativee' ); ?></p>
			</div>

			<div class="creativee-hotspot-grid">
				<div class="creativee-hotspot-stage creativee-surface" id="creativee-hotspot-stage">
					<img
						src="<?php echo esc_url( $creativee_img_base . 'studio-front.webp' ); ?>"
						alt="<?php esc_attr_e( 'Ice Blue Metallic Daihatsu Ayla X front three-quarter workshop view', 'creativee' ); ?>"
						width="1376"
						height="768"
						loading="lazy"
						decoding="async"
						class="creativee-hotspot-img"
					/>
					<button type="button" class="creativee-pin is-active" style="left:29.8%;top:37.2%;" data-hotspot="emblem" aria-pressed="true" aria-label="<?php esc_attr_e( 'Inspect Ayla Oval Emblem', 'creativee' ); ?>"><span>01</span></button>
					<button type="button" class="creativee-pin" style="left:28.5%;top:56%;" data-hotspot="grille" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Chrome-Framed Trapezoidal Grille', 'creativee' ); ?>"><span>02</span></button>
					<button type="button" class="creativee-pin" style="left:51.8%;top:36.8%;" data-hotspot="headlamp" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Crystal Halogen Headlamps', 'creativee' ); ?>"><span>03</span></button>
					<button type="button" class="creativee-pin" style="left:51.8%;top:60.8%;" data-hotspot="foglamp" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Chrome-Bezel Fog Lamps', 'creativee' ); ?>"><span>04</span></button>
					<button type="button" class="creativee-pin" style="left:66.2%;top:68.5%;" data-hotspot="alloy" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect 14-Inch 6-Spoke Silver Alloys', 'creativee' ); ?>"><span>05</span></button>
					<button type="button" class="creativee-pin" style="left:79.5%;top:57.5%;" data-hotspot="molding" aria-pressed="false" aria-label="<?php esc_attr_e( 'Inspect Horizontal Chrome Side Molding', 'creativee' ); ?>"><span>06</span></button>
				</div>

				<div class="creativee-hotspot-readout creativee-surface" id="creativee-hotspot-readout" aria-live="polite">
					<span class="creativee-readout-index" id="creativee-hs-index">01 / 06</span>
					<h3 class="creativee-readout-title" id="creativee-hs-title"><?php esc_html_e( 'Signature Oval Ayla Emblem', 'creativee' ); ?></h3>
					<p class="creativee-readout-desc" id="creativee-hs-desc"><?php esc_html_e( 'Centered cleanly on the steeply raked Ice Blue Metallic hood nose, the chrome-finished stylized A badge anchors the twin converging hood character lines.', 'creativee' ); ?></p>
					<dl class="creativee-readout-meta">
						<div>
							<dt><?php esc_html_e( 'SURFACE', 'creativee' ); ?></dt>
							<dd id="creativee-hs-surface"><?php esc_html_e( 'Mirror Chrome Over Sculpted Steel Hood', 'creativee' ); ?></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'SPEC CODE', 'creativee' ); ?></dt>
							<dd id="creativee-hs-code"><?php esc_html_e( 'CREATIVEE-X1 / FRONT-NOSE-01', 'creativee' ); ?></dd>
						</div>
					</dl>
					<div class="creativee-hs-nav">
						<button type="button" class="creativee-btn-ghost" data-hs-step="-1"><?php esc_html_e( 'Previous', 'creativee' ); ?></button>
						<button type="button" class="creativee-btn-primary" data-hs-step="1">
							<span><?php esc_html_e( 'Next Detail', 'creativee' ); ?></span>
							<?php echo wp_kses( creativee_icon_svg( 'arrow-r' ), $creativee_svg_allowed ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 03: Studio vs Original Reference Photo Comparison -->
	<section class="creativee-band creativee-compare-band" id="creativee-stage-compare" data-camera-section="2" aria-labelledby="creativee-compare-heading">
		<div class="creativee-container">
			<div class="creativee-section-head">
				<span class="creativee-eyebrow"><?php esc_html_e( '03 / VISUAL FIDELITY VERIFICATION', 'creativee' ); ?></span>
				<h2 class="creativee-section-title" id="creativee-compare-heading"><?php esc_html_e( 'Studio Render vs. Reference Vehicle', 'creativee' ); ?></h2>
				<p class="creativee-section-lead"><?php esc_html_e( 'Drag the optical divider across the frame to verify exact paint hue, front grille proportion, chrome door molding, and 6-spoke wheel fidelity against the source Daihatsu Ayla X.', 'creativee' ); ?></p>
			</div>

			<div class="creativee-compare-wrap creativee-surface" id="creativee-compare-wrap">
				<div class="creativee-compare-stage">
					<img
						src="<?php echo esc_url( $creativee_img_base . 'ayla-reference.webp' ); ?>"
						alt="<?php esc_attr_e( 'Original reference photo of Ice Blue Metallic Daihatsu Ayla X', 'creativee' ); ?>"
						width="1020"
						height="675"
						loading="lazy"
						decoding="async"
						class="creativee-compare-base"
					/>
					<div class="creativee-compare-reveal" id="creativee-compare-reveal">
						<img
							src="<?php echo esc_url( $creativee_img_base . 'studio-hero.webp' ); ?>"
							alt="<?php esc_attr_e( 'Creativee architectural loft studio render of Ice Blue Metallic Daihatsu Ayla X', 'creativee' ); ?>"
							width="1376"
							height="768"
							loading="lazy"
							decoding="async"
							class="creativee-compare-top"
						/>
					</div>
					<div class="creativee-compare-line" id="creativee-compare-line" aria-hidden="true">
						<span class="creativee-compare-knob">↔</span>
					</div>
					<span class="creativee-compare-tag creativee-compare-tag-left"><?php esc_html_e( 'CREATIVEE LOFT STUDIO', 'creativee' ); ?></span>
					<span class="creativee-compare-tag creativee-compare-tag-right"><?php esc_html_e( 'ORIGINAL AYLA X PHOTO', 'creativee' ); ?></span>
					<input
						type="range"
						class="creativee-compare-range"
						id="creativee-compare-range"
						min="5"
						max="95"
						value="56"
						aria-label="<?php esc_attr_e( 'Slide to compare Creativee Studio render with Original Daihatsu Ayla X photo', 'creativee' ); ?>"
					/>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 04: Creativee WorkDetail Asymmetric Split Showcase -->
	<section class="creativee-band creativee-work-band" id="creativee-stage-craft" data-camera-section="2" aria-labelledby="creativee-craft-heading">
		<div class="creativee-container">
			<div class="creativee-work-split">
				<div class="creativee-work-sticky creativee-surface">
					<span class="creativee-eyebrow"><?php esc_html_e( '04 / WORK DETAIL & MACRO CRAFT', 'creativee' ); ?></span>
					<h2 class="creativee-section-title" id="creativee-craft-heading"><?php esc_html_e( 'Precision Lighting Meets Everyday Iconography', 'creativee' ); ?></h2>
					<p class="creativee-work-copy">
						<?php esc_html_e( 'Translated into an obsidian architectural workshop, the Ice Blue Metallic Daihatsu Ayla Type X transforms under baked warm loft indirect light and razor-clean specular softbox ribbons. Every panel gap, chrome strip, and alloy spoke is documented in full studio resolution.', 'creativee' ); ?>
					</p>

					<dl class="creativee-work-meta">
						<div class="creativee-work-meta-row">
							<dt><?php esc_html_e( 'VEHICLE', 'creativee' ); ?></dt>
							<dd><?php esc_html_e( 'Daihatsu Ayla Type X (Gen-1)', 'creativee' ); ?></dd>
						</div>
						<div class="creativee-work-meta-row">
							<dt><?php esc_html_e( 'EXTERIOR PAINT', 'creativee' ); ?></dt>
							<dd><?php esc_html_e( 'Light Ice Blue Metallic', 'creativee' ); ?></dd>
						</div>
						<div class="creativee-work-meta-row">
							<dt><?php esc_html_e( 'ENVIRONMENT', 'creativee' ); ?></dt>
							<dd><?php esc_html_e( 'Obsidian Concrete Loft + Hex LED Array', 'creativee' ); ?></dd>
						</div>
						<div class="creativee-work-meta-row">
							<dt><?php esc_html_e( 'DIRECTION', 'creativee' ); ?></dt>
							<dd><?php esc_html_e( 'Creativee Studio', 'creativee' ); ?></dd>
						</div>
					</dl>
				</div>

				<div class="creativee-work-media-col">
					<?php foreach ( $creativee_gallery as $creativee_gidx => $creativee_frame ) : ?>
						<figure class="creativee-media-card creativee-surface">
							<button
								type="button"
								class="creativee-media-trigger"
								data-lightbox-index="<?php echo esc_attr( (string) $creativee_gidx ); ?>"
								data-lightbox-src="<?php echo esc_url( $creativee_frame['src'] ); ?>"
								data-lightbox-title="<?php echo esc_attr( $creativee_frame['title'] ); ?>"
								data-lightbox-caption="<?php echo esc_attr( $creativee_frame['caption'] ); ?>"
								aria-label="<?php echo esc_attr( sprintf( __( 'Inspect %s fullscreen', 'creativee' ), $creativee_frame['title'] ) ); ?>"
							>
								<img
									src="<?php echo esc_url( $creativee_frame['src'] ); ?>"
									alt="<?php echo esc_attr( $creativee_frame['title'] ); ?>"
									width="<?php echo esc_attr( (string) $creativee_frame['width'] ); ?>"
									height="<?php echo esc_attr( (string) $creativee_frame['height'] ); ?>"
									loading="lazy"
									decoding="async"
								/>
								<span class="creativee-media-expand" aria-hidden="true">
									<?php echo wp_kses( creativee_icon_svg( 'expand' ), $creativee_svg_allowed ); ?>
								</span>
							</button>
							<figcaption class="creativee-media-caption">
								<span class="creativee-media-num"><?php echo esc_html( $creativee_frame['chapter'] ); ?></span>
								<div>
									<strong><?php echo esc_html( $creativee_frame['title'] ); ?></strong>
									<p><?php echo esc_html( $creativee_frame['caption'] ); ?></p>
								</div>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 05: Technical Specifications Ledger -->
	<section class="creativee-band creativee-specs-band" id="creativee-stage-specs" data-camera-section="0" aria-labelledby="creativee-specs-heading">
		<div class="creativee-container">
			<div class="creativee-section-head">
				<span class="creativee-eyebrow"><?php esc_html_e( '05 / TECHNICAL SPECIFICATION LEDGER', 'creativee' ); ?></span>
				<h2 class="creativee-section-title" id="creativee-specs-heading"><?php esc_html_e( 'Daihatsu Ayla Type X — Engineering Sheet', 'creativee' ); ?></h2>
			</div>

			<div class="creativee-specs-grid">
				<div class="creativee-spec-group creativee-surface">
					<h3><?php esc_html_e( 'Powertrain & Efficiency', 'creativee' ); ?></h3>
					<dl class="creativee-spec-list">
						<div><dt><?php esc_html_e( 'Engine Code', 'creativee' ); ?></dt><dd>1KR-DE, 3-Cylinder Inline DOHC</dd></div>
						<div><dt><?php esc_html_e( 'Displacement', 'creativee' ); ?></dt><dd>998 cc</dd></div>
						<div><dt><?php esc_html_e( 'Max Output', 'creativee' ); ?></dt><dd>65 PS @ 6,000 rpm</dd></div>
						<div><dt><?php esc_html_e( 'Max Torque', 'creativee' ); ?></dt><dd>86 Nm @ 3,600 rpm</dd></div>
						<div><dt><?php esc_html_e( 'Fuel System', 'creativee' ); ?></dt><dd>Electronic Fuel Injection (EFI)</dd></div>
						<div><dt><?php esc_html_e( 'Transmission', 'creativee' ); ?></dt><dd>5-Speed Manual / 4-Speed Automatic</dd></div>
					</dl>
				</div>

				<div class="creativee-spec-group creativee-surface">
					<h3><?php esc_html_e( 'Exterior & Dimensions', 'creativee' ); ?></h3>
					<dl class="creativee-spec-list">
						<div><dt><?php esc_html_e( 'L × W × H', 'creativee' ); ?></dt><dd>3,600 × 1,600 × 1,520 mm</dd></div>
						<div><dt><?php esc_html_e( 'Wheelbase', 'creativee' ); ?></dt><dd>2,450 mm</dd></div>
						<div><dt><?php esc_html_e( 'Ground Clearance', 'creativee' ); ?></dt><dd>180 mm</dd></div>
						<div><dt><?php esc_html_e( 'Front Grille', 'creativee' ); ?></dt><dd><?php esc_html_e( 'Black Multi-Bar with Chrome U-Frame', 'creativee' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Wheels & Tires', 'creativee' ); ?></dt><dd>14" 6-Spoke Alloy · 175/65 R14</dd></div>
						<div><dt><?php esc_html_e( 'Signature Trim', 'creativee' ); ?></dt><dd><?php esc_html_e( 'Chrome Side Molding, Fog Lamps, Roof Spoiler', 'creativee' ); ?></dd></div>
					</dl>
				</div>
			</div>
		</div>
	</section>

	<!-- Chapter 06: Creativee ContactUI Studio Access -->
	<section class="creativee-band creativee-contact-band" id="creativee-stage-contact" data-camera-section="0" aria-labelledby="creativee-contact-heading">
		<div class="creativee-container">
			<div class="creativee-contact-card creativee-surface">
				<div class="creativee-contact-left">
					<span class="creativee-eyebrow"><?php esc_html_e( '06 / STUDIO ACCESS', 'creativee' ); ?></span>
					<h2 class="creativee-contact-title" id="creativee-contact-heading"><?php esc_html_e( 'Commission a Custom Digital Showroom', 'creativee' ); ?></h2>
					<p class="creativee-contact-desc">
						<?php esc_html_e( 'Bring cinematic automotive lighting, bespoke vehicle fidelity, and tactile real-time web presentation to your brand or dealership.', 'creativee' ); ?>
					</p>
					<div class="creativee-contact-direct">
						<a class="creativee-email-link" href="mailto:<?php echo esc_attr( $creativee_opts['contact_email'] ); ?>">
							<?php echo esc_html( $creativee_opts['contact_email'] ); ?>
						</a>
					</div>
				</div>

				<form class="creativee-contact-form" id="creativee-studio-contact-form" novalidate>
					<div class="creativee-field-group">
						<label for="creativee-inquiry-name"><?php esc_html_e( 'Your Name', 'creativee' ); ?></label>
						<input type="text" id="creativee-inquiry-name" name="name" placeholder="<?php esc_attr_e( 'Creativee Client', 'creativee' ); ?>" required />
					</div>
					<div class="creativee-field-group">
						<label for="creativee-inquiry-email"><?php esc_html_e( 'Email Address', 'creativee' ); ?></label>
						<input type="email" id="creativee-inquiry-email" name="email" placeholder="you@domain.com" required />
					</div>
					<div class="creativee-field-group">
						<label for="creativee-inquiry-note"><?php esc_html_e( 'Vehicle / Project Brief', 'creativee' ); ?></label>
						<textarea id="creativee-inquiry-note" name="note" rows="3" placeholder="<?php esc_attr_e( 'Tell us about your vehicle showcase or studio build…', 'creativee' ); ?>" required></textarea>
					</div>
					<button type="submit" class="creativee-btn-primary creativee-submit-btn">
						<span><?php esc_html_e( 'Request Studio Access', 'creativee' ); ?></span>
						<?php echo wp_kses( creativee_icon_svg( 'arrow-r' ), $creativee_svg_allowed ); ?>
					</button>
					<p class="creativee-form-feedback" id="creativee-form-feedback" role="status" aria-live="polite"></p>
				</form>
			</div>
		</div>
	</section>

	<!-- Fullscreen WorkLightbox Modal -->
	<div class="creativee-lightbox" id="creativee-lightbox" role="dialog" aria-modal="true" aria-labelledby="creativee-lb-title" hidden>
		<div class="creativee-lightbox-backdrop" data-lb-close="true"></div>
		<div class="creativee-lightbox-dialog creativee-surface">
			<button type="button" class="creativee-close-pill" id="creativee-lb-close" aria-label="<?php esc_attr_e( 'Close lightbox', 'creativee' ); ?>">
				<?php echo wp_kses( creativee_icon_svg( 'close' ), $creativee_svg_allowed ); ?>
				<span><?php esc_html_e( 'CLOSE', 'creativee' ); ?></span>
			</button>
			<figure class="creativee-lb-figure">
				<img id="creativee-lb-img" src="" alt="" />
				<figcaption class="creativee-lb-meta">
					<strong id="creativee-lb-title"></strong>
					<p id="creativee-lb-caption"></p>
				</figcaption>
			</figure>
		</div>
	</div>
</div>
