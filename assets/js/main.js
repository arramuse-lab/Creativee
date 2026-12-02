/**
 * Creativee — Deferred Zero-jQuery Front-End Interaction & Studio FX Engine
 *
 * Handles:
 * 1. Accessible header search popover + mobile nav drawer with full Tab/Shift+Tab focus trap & Escape restore.
 * 2. Scroll-driven cinematic studio camera layer cross-fades & ScrollIndicator visibility.
 * 3. Smooth damped 3D pointer parallax & real-time Canvas specular clearcoat sweep + studio dust motes.
 * 4. Interactive camera angle selector, headlamps/fog lamps toggle, and real-time Shader Lab GUI.
 * 5. 6-point Daihatsu Ayla X exterior component hotspot inspector.
 * 6. Studio-vs-Original Photo optical comparison slider.
 * 7. Fullscreen WorkLightbox modal with keyboard navigation and focus restoration.
 */
(function () {
	'use strict';

	/* ----------------------------------------------------------------------
	   1. Accessible Header Navigation, Focus Trap & Search Popover
	   ---------------------------------------------------------------------- */
	var header = document.getElementById('creativee-header');
	var searchToggle = document.getElementById('creativee-search-toggle');
	var searchPopover = document.getElementById('creativee-search-popover');
	var menuToggle = document.getElementById('creativee-menu-toggle');
	var primaryNav = document.getElementById('creativee-primary-nav');

	function getFocusable(root) {
		if (!root) {
			return [];
		}
		return Array.prototype.slice.call(
			root.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')
		);
	}

	function closeSearch(restoreFocus) {
		if (!searchPopover || searchPopover.hidden) {
			return;
		}
		searchPopover.hidden = true;
		if (searchToggle) {
			searchToggle.setAttribute('aria-expanded', 'false');
			if (restoreFocus) {
				searchToggle.focus();
			}
		}
	}

	function closeMenu(restoreFocus) {
		if (!primaryNav || !primaryNav.classList.contains('is-open')) {
			return;
		}
		primaryNav.classList.remove('is-open');
		if (menuToggle) {
			menuToggle.setAttribute('aria-expanded', 'false');
			if (restoreFocus) {
				menuToggle.focus();
			}
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			var opening = searchPopover.hidden;
			closeMenu(false);
			searchPopover.hidden = !opening;
			searchToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
			if (opening) {
				var input = searchPopover.querySelector('input[type="search"]');
				if (input) {
					input.focus();
				}
			}
		});
	}

	if (menuToggle && primaryNav) {
		menuToggle.addEventListener('click', function () {
			var opening = !primaryNav.classList.contains('is-open');
			closeSearch(false);
			primaryNav.classList.toggle('is-open', opening);
			menuToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
			if (opening) {
				var items = getFocusable(primaryNav);
				if (items.length) {
					items[0].focus();
				}
			}
		});

		primaryNav.addEventListener('click', function (ev) {
			if (ev.target && ev.target.closest('a') && primaryNav.classList.contains('is-open')) {
				closeMenu(false);
			}
		});
	}

	document.addEventListener('keydown', function (ev) {
		if (ev.key === 'Escape') {
			if (searchPopover && !searchPopover.hidden) {
				closeSearch(true);
				return;
			}
			if (primaryNav && primaryNav.classList.contains('is-open')) {
				closeMenu(true);
				return;
			}
		}

		// Mobile nav Tab / Shift+Tab focus trap
		if (ev.key === 'Tab' && primaryNav && primaryNav.classList.contains('is-open') && menuToggle) {
			var focusables = getFocusable(primaryNav);
			if (!focusables.length) {
				return;
			}
			var first = focusables[0];
			var last = focusables[focusables.length - 1];
			if (ev.shiftKey) {
				if (document.activeElement === first) {
					ev.preventDefault();
					menuToggle.focus();
				} else if (document.activeElement === menuToggle) {
					ev.preventDefault();
					last.focus();
				}
			} else {
				if (document.activeElement === last) {
					ev.preventDefault();
					menuToggle.focus();
				} else if (document.activeElement === menuToggle) {
					ev.preventDefault();
					first.focus();
				}
			}
		}
	});

	document.addEventListener('click', function (ev) {
		var target = ev.target;
		if (searchPopover && !searchPopover.hidden && !searchPopover.contains(target) && searchToggle && !searchToggle.contains(target)) {
			closeSearch(false);
		}
		if (primaryNav && primaryNav.classList.contains('is-open') && !primaryNav.contains(target) && menuToggle && !menuToggle.contains(target)) {
			closeMenu(false);
		}
	});

	function updateHeaderScroll() {
		if (!header) {
			return;
		}
		header.classList.toggle('is-scrolled', window.scrollY > 36);
	}
	window.addEventListener('scroll', updateHeaderScroll, { passive: true });
	updateHeaderScroll();

	/* ----------------------------------------------------------------------
	   2. Creativee × Daihatsu Ayla X Interactive Studio Stage
	   ---------------------------------------------------------------------- */
	var experience = document.getElementById('creativee-studio-experience');
	if (!experience) {
		return;
	}

	var cameraEl = document.getElementById('creativee-stage-camera');
	var layers = Array.prototype.slice.call(experience.querySelectorAll('.creativee-stage-layer'));
	var angleBtns = Array.prototype.slice.call(experience.querySelectorAll('[data-set-angle]'));
	var lampsBtn = document.getElementById('creativee-toggle-lamps');
	var shaderToggle = document.getElementById('creativee-toggle-shader');
	var shaderDrawer = document.getElementById('creativee-shader-drawer');
	var shaderClose = document.getElementById('creativee-close-shader');
	var scrollIndicator = document.getElementById('creativee-scroll-indicator');
	var userLockedAngle = false;
	var currentAngle = 0;

	function setCameraAngle(idx, manual) {
		var targetIdx = Math.max(0, Math.min(layers.length - 1, idx));
		currentAngle = targetIdx;
		if (manual) {
			userLockedAngle = true;
		}
		experience.setAttribute('data-angle', String(targetIdx));
		layers.forEach(function (img, i) {
			img.classList.toggle('is-active', i === targetIdx);
		});
		angleBtns.forEach(function (btn) {
			btn.classList.toggle('is-active', Number(btn.getAttribute('data-set-angle')) === targetIdx);
		});
	}

	angleBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			setCameraAngle(Number(btn.getAttribute('data-set-angle')), true);
		});
	});

	// Scroll-driven studio camera transitions & nav active highlighting
	var navLinks = Array.prototype.slice.call(document.querySelectorAll('.creativee-nav-link[href^="#"]'));
	var sections = Array.prototype.slice.call(experience.querySelectorAll('[data-camera-section]'));

	function onStudioScroll() {
		var y = window.scrollY || 0;
		if (scrollIndicator) {
			scrollIndicator.classList.toggle('is-hidden', y > 140);
		}
		if (y < 80) {
			userLockedAngle = false;
		}
		if (cameraEl) {
			var progress = Math.min(1, y / Math.max(1, window.innerHeight * 2.5));
			cameraEl.style.setProperty('--creativee-zoom', (1.03 + progress * 0.055).toFixed(4));
		}

		var mid = window.innerHeight * 0.42;
		sections.forEach(function (sec) {
			var rect = sec.getBoundingClientRect();
			if (rect.top <= mid && rect.bottom >= mid) {
				if (!userLockedAngle) {
					var cam = Number(sec.getAttribute('data-camera-section'));
					if (cam !== currentAngle) {
						setCameraAngle(cam, false);
					}
				}
				var secId = sec.getAttribute('id');
				navLinks.forEach(function (link) {
					link.classList.toggle('is-active', link.getAttribute('href') === '#' + secId);
				});
			}
		});
	}
	window.addEventListener('scroll', onStudioScroll, { passive: true });
	onStudioScroll();

	// Headlamps & Chrome Fog Lamps Toggle
	if (lampsBtn) {
		lampsBtn.addEventListener('click', function () {
			var isOn = experience.getAttribute('data-lamps') === 'on';
			var next = !isOn;
			experience.setAttribute('data-lamps', next ? 'on' : 'off');
			lampsBtn.classList.toggle('is-active', next);
			lampsBtn.setAttribute('aria-pressed', next ? 'true' : 'false');
		});
	}

	// Real-Time Shader Lab Controls Drawer
	function toggleShader(open) {
		if (!shaderDrawer || !shaderToggle) {
			return;
		}
		shaderDrawer.hidden = !open;
		shaderToggle.classList.toggle('is-active', open);
		shaderToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}

	if (shaderToggle && shaderDrawer) {
		shaderToggle.addEventListener('click', function () {
			toggleShader(shaderDrawer.hidden);
		});
	}
	if (shaderClose) {
		shaderClose.addEventListener('click', function () {
			toggleShader(false);
			if (shaderToggle) {
				shaderToggle.focus();
			}
		});
	}

	var moodBtns = Array.prototype.slice.call(experience.querySelectorAll('[data-set-mood]'));
	moodBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var mood = btn.getAttribute('data-set-mood');
			experience.setAttribute('data-mood', mood);
			moodBtns.forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
			});
		});
	});

	var ctrlExposure = document.getElementById('creativee-ctrl-exposure');
	var ctrlGloss = document.getElementById('creativee-ctrl-gloss');
	var ctrlContrast = document.getElementById('creativee-ctrl-contrast');
	var outExposure = document.getElementById('creativee-out-exposure');
	var outGloss = document.getElementById('creativee-out-gloss');
	var outContrast = document.getElementById('creativee-out-contrast');

	if (ctrlExposure && cameraEl) {
		ctrlExposure.addEventListener('input', function () {
			var v = Number(ctrlExposure.value);
			cameraEl.style.setProperty('--creativee-exposure', (v / 100).toFixed(2));
			if (outExposure) {
				outExposure.textContent = v + '%';
			}
		});
	}
	if (ctrlGloss && cameraEl) {
		ctrlGloss.addEventListener('input', function () {
			var v = Number(ctrlGloss.value);
			cameraEl.style.setProperty('--creativee-gloss-alpha', (v / 100).toFixed(2));
			if (outGloss) {
				outGloss.textContent = v + '%';
			}
		});
	}
	if (ctrlContrast && cameraEl) {
		ctrlContrast.addEventListener('input', function () {
			var v = Number(ctrlContrast.value);
			cameraEl.style.setProperty('--creativee-contrast', (v / 100).toFixed(2));
			if (outContrast) {
				outContrast.textContent = v + '%';
			}
		});
	}

	/* ----------------------------------------------------------------------
	   3. Real-Time 3D Pointer Parallax & Specular Clearcoat Canvas FX
	   ---------------------------------------------------------------------- */
	var fxCanvas = document.getElementById('creativee-fx-canvas');
	var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var pointerTarget = { x: 0.5, y: 0.5 };
	var pointerSmooth = { x: 0.5, y: 0.5 };

	if (!prefersReducedMotion) {
		window.addEventListener(
			'pointermove',
			function (ev) {
				pointerTarget.x = ev.clientX / Math.max(1, window.innerWidth);
				pointerTarget.y = ev.clientY / Math.max(1, window.innerHeight);
			},
			{ passive: true }
		);
	}

	if (fxCanvas && !prefersReducedMotion) {
		var ctx = fxCanvas.getContext('2d');
		var particles = [];
		var i;
		for (i = 0; i < 28; i++) {
			particles.push({
				x: Math.random(),
				y: Math.random(),
				r: 0.8 + Math.random() * 1.8,
				vx: (Math.random() - 0.5) * 0.00018,
				vy: -0.00008 - Math.random() * 0.00022,
				a: 0.14 + Math.random() * 0.28
			});
		}

		function resizeFx() {
			var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
			fxCanvas.width = Math.floor(fxCanvas.clientWidth * dpr);
			fxCanvas.height = Math.floor(fxCanvas.clientHeight * dpr);
		}
		resizeFx();
		window.addEventListener('resize', resizeFx);

		var t0 = performance.now();
		function renderFx(now) {
			var dt = Math.min(50, now - t0);
			t0 = now;

			pointerSmooth.x += (pointerTarget.x - pointerSmooth.x) * 0.055;
			pointerSmooth.y += (pointerTarget.y - pointerSmooth.y) * 0.055;

			if (cameraEl) {
				var dx = (pointerSmooth.x - 0.5) * -22;
				var dy = (pointerSmooth.y - 0.5) * -14;
				cameraEl.style.setProperty('--creativee-px', dx.toFixed(2) + 'px');
				cameraEl.style.setProperty('--creativee-py', dy.toFixed(2) + 'px');
			}

			var w = fxCanvas.width;
			var h = fxCanvas.height;
			if (ctx && w > 0 && h > 0) {
				ctx.clearRect(0, 0, w, h);

				// Dynamic specular clearcoat light sweep tracking pointer ("fake tracing" highlight)
				var sx = pointerSmooth.x * w;
				var sy = pointerSmooth.y * h * 0.8 + h * 0.1;
				var grad = ctx.createRadialGradient(sx, sy, 0, sx, sy, w * 0.34);
				grad.addColorStop(0, 'rgba(187, 246, 226, 0.16)');
				grad.addColorStop(0.42, 'rgba(143, 175, 212, 0.09)');
				grad.addColorStop(1, 'rgba(143, 175, 212, 0)');
				ctx.fillStyle = grad;
				ctx.fillRect(0, 0, w, h);

				// Subtle drifting studio light motes
				for (var p = 0; p < particles.length; p++) {
					var pt = particles[p];
					pt.x += pt.vx * dt;
					pt.y += pt.vy * dt;
					if (pt.y < -0.02) {
						pt.y = 1.02;
						pt.x = Math.random();
					}
					if (pt.x < -0.02) pt.x = 1.02;
					if (pt.x > 1.02) pt.x = -0.02;

					ctx.beginPath();
					ctx.arc(pt.x * w, pt.y * h, pt.r, 0, Math.PI * 2);
					ctx.fillStyle = 'rgba(210, 232, 255,' + pt.a.toFixed(2) + ')';
					ctx.fill();
				}
			}

			window.requestAnimationFrame(renderFx);
		}
		window.requestAnimationFrame(renderFx);
	}

	/* ----------------------------------------------------------------------
	   4. 6-Point Daihatsu Ayla X Component Hotspot Inspector
	   ---------------------------------------------------------------------- */
	var hotspotData = [
		{
			key: 'emblem',
			idx: '01 / 06',
			title: 'Signature Oval Ayla Emblem',
			desc: 'Centered cleanly on the steeply raked Ice Blue Metallic hood nose, the chrome-finished stylized A badge anchors the twin converging hood character lines.',
			surface: 'Mirror Chrome Over Sculpted Steel Hood',
			code: 'CREATIVEE-X1 / FRONT-NOSE-01'
		},
		{
			key: 'grille',
			idx: '02 / 06',
			title: 'Chrome-Framed Trapezoidal Multi-Bar Grille',
			desc: 'Wide matte-black horizontal intake slats bordered along both flanks and lower chin by a continuous gleaming U-shaped chrome surround.',
			surface: 'Matte Black ABS Slats + U-Shaped Bright Chrome',
			code: 'CREATIVEE-X1 / INTAKE-GRILLE-02'
		},
		{
			key: 'headlamp',
			idx: '03 / 06',
			title: 'Swept Crystal Multi-Reflector Headlamps',
			desc: 'Angular teardrop crystal polycarbonate lenses housing high-clarity multi-reflector halogen beams, dark inner accent trim, and amber outer turn signals.',
			surface: 'Crystal Clear Polycarbonate + Smoked Inner Trim',
			code: 'CREATIVEE-X1 / OPTIC-HL-03'
		},
		{
			key: 'foglamp',
			idx: '04 / 06',
			title: 'Chrome-Bezel Recessed Front Fog Lamps',
			desc: 'Circular halogen fog lamps set into deeply sculpted black bumper pockets and ringed by precision mirror-chrome bezels.',
			surface: 'Recessed Matte Housing + Chrome Ring Bezel',
			code: 'CREATIVEE-X1 / OPTIC-FOG-04'
		},
		{
			key: 'alloy',
			idx: '05 / 06',
			title: '14-Inch 6-Spoke Silver Star Alloy Wheels',
			desc: 'Factory Type X cast silver 6-spoke star alloy rims with four-lug center hubs wrapped in 175/65 R14 low-rolling-resistance eco tires.',
			surface: 'Painted Silver Metallic Cast Alloy · 14×5J',
			code: 'CREATIVEE-X1 / WHEEL-6SPK-05'
		},
		{
			key: 'molding',
			idx: '06 / 06',
			title: 'Horizontal Chrome Side Molding & Flap Handles',
			desc: 'Straight horizontal chrome lower body-side molding accenting both front and rear doors beneath recessed dark lift-up flap handles and blacked-out B-pillars.',
			surface: 'Chrome Accent Strip Over Ice Blue Metallic',
			code: 'CREATIVEE-X1 / SIDE-TRIM-06'
		}
	];

	var pins = Array.prototype.slice.call(experience.querySelectorAll('.creativee-pin'));
	var hsIndex = document.getElementById('creativee-hs-index');
	var hsTitle = document.getElementById('creativee-hs-title');
	var hsDesc = document.getElementById('creativee-hs-desc');
	var hsSurface = document.getElementById('creativee-hs-surface');
	var hsCode = document.getElementById('creativee-hs-code');
	var activeHsIdx = 0;

	function renderHotspot(index) {
		activeHsIdx = (index + hotspotData.length) % hotspotData.length;
		var item = hotspotData[activeHsIdx];
		if (hsIndex) hsIndex.textContent = item.idx;
		if (hsTitle) hsTitle.textContent = item.title;
		if (hsDesc) hsDesc.textContent = item.desc;
		if (hsSurface) hsSurface.textContent = item.surface;
		if (hsCode) hsCode.textContent = item.code;

		pins.forEach(function (pin) {
			var isMatch = pin.getAttribute('data-hotspot') === item.key;
			pin.classList.toggle('is-active', isMatch);
			pin.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
		});
	}

	pins.forEach(function (pin) {
		pin.addEventListener('click', function () {
			var key = pin.getAttribute('data-hotspot');
			for (var k = 0; k < hotspotData.length; k++) {
				if (hotspotData[k].key === key) {
					renderHotspot(k);
					break;
				}
			}
		});
	});

	Array.prototype.slice.call(experience.querySelectorAll('[data-hs-step]')).forEach(function (btn) {
		btn.addEventListener('click', function () {
			renderHotspot(activeHsIdx + Number(btn.getAttribute('data-hs-step')));
		});
	});

	/* ----------------------------------------------------------------------
	   5. Exact Photo Match Optical Comparison Slider
	   ---------------------------------------------------------------------- */
	var compareRange = document.getElementById('creativee-compare-range');
	var compareReveal = document.getElementById('creativee-compare-reveal');
	var compareLine = document.getElementById('creativee-compare-line');

	function updateCompare() {
		if (!compareRange || !compareReveal || !compareLine) {
			return;
		}
		var pct = Number(compareRange.value);
		compareReveal.style.clipPath = 'inset(0 ' + (100 - pct) + '% 0 0)';
		compareLine.style.left = pct + '%';
	}

	if (compareRange) {
		compareRange.addEventListener('input', updateCompare);
		updateCompare();
	}

	/* ----------------------------------------------------------------------
	   6. Fullscreen WorkLightbox Modal
	   ---------------------------------------------------------------------- */
	var lightbox = document.getElementById('creativee-lightbox');
	var lbImg = document.getElementById('creativee-lb-img');
	var lbTitle = document.getElementById('creativee-lb-title');
	var lbCaption = document.getElementById('creativee-lb-caption');
	var lbClose = document.getElementById('creativee-lb-close');
	var lastTrigger = null;

	function closeLightbox() {
		if (!lightbox || lightbox.hidden) {
			return;
		}
		lightbox.hidden = true;
		document.body.style.overflow = '';
		if (lastTrigger) {
			lastTrigger.focus();
		}
	}

	Array.prototype.slice.call(experience.querySelectorAll('.creativee-media-trigger')).forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (!lightbox || !lbImg) {
				return;
			}
			lastTrigger = btn;
			lbImg.src = btn.getAttribute('data-lightbox-src') || '';
			lbImg.alt = btn.getAttribute('data-lightbox-title') || '';
			if (lbTitle) lbTitle.textContent = btn.getAttribute('data-lightbox-title') || '';
			if (lbCaption) lbCaption.textContent = btn.getAttribute('data-lightbox-caption') || '';
			lightbox.hidden = false;
			document.body.style.overflow = 'hidden';
			if (lbClose) {
				lbClose.focus();
			}
		});
	});

	if (lightbox) {
		lightbox.addEventListener('click', function (ev) {
			if (ev.target && ev.target.getAttribute('data-lb-close') === 'true') {
				closeLightbox();
			}
		});
	}
	if (lbClose) {
		lbClose.addEventListener('click', closeLightbox);
	}
	document.addEventListener('keydown', function (ev) {
		if (ev.key === 'Escape' && lightbox && !lightbox.hidden) {
			closeLightbox();
		}
	});

	/* ----------------------------------------------------------------------
	   7. ContactUI Interactive Studio Access Form
	   ---------------------------------------------------------------------- */
	var contactForm = document.getElementById('creativee-studio-contact-form');
	var contactFeedback = document.getElementById('creativee-form-feedback');

	if (contactForm && contactFeedback) {
		contactForm.addEventListener('submit', function (ev) {
			ev.preventDefault();
			var nameEl = document.getElementById('creativee-inquiry-name');
			var emailEl = document.getElementById('creativee-inquiry-email');
			var noteEl = document.getElementById('creativee-inquiry-note');
			var nameVal = nameEl ? nameEl.value.trim() : '';
			var emailVal = emailEl ? emailEl.value.trim() : '';
			var noteVal = noteEl ? noteEl.value.trim() : '';

			if (!nameVal || !emailVal || emailVal.indexOf('@') === -1 || !noteVal) {
				contactFeedback.textContent = 'Please complete your name, valid email address, and vehicle brief.';
				return;
			}
			contactFeedback.textContent = 'Thank you, ' + nameVal + '. Your Daihatsu Ayla X studio inquiry has been queued by Creativee.';
			contactForm.reset();
		});
	}
})();
