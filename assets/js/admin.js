/**
 * Creativee — Scoped WP Dashboard Settings Interaction
 */
(function ($) {
	'use strict';

	$(function () {
		var presets = (window.creativeeAdmin && window.creativeeAdmin.presets) || {};
		var i18n = (window.creativeeAdmin && window.creativeeAdmin.i18n) || {};

		$('.creativee-color-field').wpColorPicker();

		$('.creativee-range-row input[type="range"]').on('input change', function () {
			var unit = $(this).data('unit') || '';
			$(this).siblings('output').text($(this).val() + unit);
		});

		$('.creativee-preset-radio').on('change', function () {
			var key = $(this).val();
			var data = presets[key];
			$('.creativee-preset-tile').removeClass('is-selected');
			$(this).closest('.creativee-preset-tile').addClass('is-selected');

			if (!data) {
				return;
			}

			$('#creativee-borderless').prop('checked', !!data.borderless);
			$('#creativee-ambient-glow').prop('checked', !!data.ambient_glow);
			$('#creativee-box-radius').val(data.box_radius).trigger('input');
			$('#creativee-glass-alpha').val(data.glass_alpha).trigger('input');
			$('#creativee-glass-blur').val(data.glass_blur).trigger('input');

			var colorKeys = ['canvas_bg', 'surface_bg', 'accent', 'accent_hover', 'heading', 'body', 'muted'];
			$.each(colorKeys, function (_, ckey) {
				if (data[ckey]) {
					$('#creativee-color-' + ckey).wpColorPicker('color', data[ckey]);
				}
			});

			if (i18n.applied) {
				$('#creativee-preset-status').text(i18n.applied);
			}
		});
	});
})(jQuery);
