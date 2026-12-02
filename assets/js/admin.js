/**
 * Komara Forged — Scoped WP Dashboard Settings Interaction
 */
(function ($) {
	'use strict';

	$(function () {
		var presets = (window.komaraForgedAdmin && window.komaraForgedAdmin.presets) || {};
		var i18n = (window.komaraForgedAdmin && window.komaraForgedAdmin.i18n) || {};

		$('.kf-color-field').wpColorPicker();

		$('.kf-range-row input[type="range"]').on('input change', function () {
			var unit = $(this).data('unit') || '';
			$(this).siblings('output').text($(this).val() + unit);
		});

		$('.kf-preset-radio').on('change', function () {
			var key = $(this).val();
			var data = presets[key];
			$('.kf-preset-tile').removeClass('is-selected');
			$(this).closest('.kf-preset-tile').addClass('is-selected');

			if (!data) {
				return;
			}

			$('#kf-borderless').prop('checked', !!data.borderless);
			$('#kf-ambient-glow').prop('checked', !!data.ambient_glow);
			$('#kf-box-radius').val(data.box_radius).trigger('input');
			$('#kf-glass-alpha').val(data.glass_alpha).trigger('input');
			$('#kf-glass-blur').val(data.glass_blur).trigger('input');

			var colorKeys = ['canvas_bg', 'surface_bg', 'accent', 'accent_hover', 'heading', 'body', 'muted'];
			$.each(colorKeys, function (_, ckey) {
				if (data[ckey]) {
					$('#kf-color-' + ckey).wpColorPicker('color', data[ckey]);
				}
			});

			if (i18n.applied) {
				$('#kf-preset-status').text(i18n.applied);
			}
		});
	});
})(jQuery);
