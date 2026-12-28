import 'jquery';
import 'jquery-ui';

$('.campaigns-field-calendar-start,.campaigns-field-calendar-end').datepicker('option', 'onSelect', function (dateText, instance) {
	if ($(this).is('.elgg-input-timestamp')) {
		let timestamp = Date.UTC(instance.selectedYear, instance.selectedMonth, instance.selectedDay);
		timestamp = timestamp / 1000;
		$('input[rel="' + this.id + '"]').val(timestamp);
	}
	if (dateText !== instance.lastVal) {
		// trigger change event
		$(this).change();
	}

	const $form = $(this).closest('form');
	const $startDate = $('.campaigns-field-calendar-start', $form);
	const $endDate = $('.campaigns-field-calendar-end', $form);
	const startDate = $startDate.val();
	const endDate = $endDate.val();

	if ($(this).is('.campaigns-field-calendar-start')) {
		if (Date.parse(startDate) > Date.parse(endDate)) {
			$endDate.val(startDate);
		}
		$endDate.datepicker('option', 'minDate', startDate);
	} else if ($(this).is('.campaigns-field-calendar-end')) {
		if (Date.parse(endDate) < Date.parse(startDate)) {
			$startDate.val(endDate);
		}
		$startDate.datepicker('option', 'maxDate', startDate);
	}
});

$(document).on('change', 'input[name="model"]', function () {
	const $form = $(this).closest('form');
	if ($(this).val() === 'relief') {
		$('.campaigns-field-monetary', $form).addClass('hidden').find('.elgg-field-required').find('input,textarea').prop('required', false);
		$('.campaigns-field-relief', $form).removeClass('hidden').find('.elgg-field-required').find('input,textarea').prop('required', true);
	} else {
		$('.campaigns-field-monetary', $form).removeClass('hidden').find('.elgg-field-required').find('input,textarea').prop('required', true);
		$('.campaigns-field-relief', $form).addClass('hidden').find('.elgg-field-required').find('input,textarea').prop('required', false);
	}
});

// make required hidden fields not required
$('input,textarea').not(':visible').prop('required', false);
