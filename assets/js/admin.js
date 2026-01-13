jQuery(function ($) {
	function rebuildIndexes() {
		$('.bts-item').each(function (index) {
			$(this)
				.find('input, textarea')
				.each(function () {
					var name = $(this).attr('name');
					if (!name) {
						return;
					}
					var updated = name.replace(/\[items\]\[\d+\]/, '[items][' + index + ']');
					$(this).attr('name', updated);
				});
		});
	}

	$('.bts-add-item').on('click', function () {
		var $wrapper = $('.bts-items');
		var prototype = $wrapper.data('prototype');
		var nextIndex = $wrapper.find('.bts-item').length;
		var html = prototype.replace(/__INDEX__/g, nextIndex);
		$wrapper.append(html);
	});

	$(document).on('click', '.bts-remove-item', function () {
		$(this).closest('.bts-item').remove();
		rebuildIndexes();
	});

	$(document).on('click', '.bts-select-image', function (e) {
		e.preventDefault();
		var $button = $(this);
		var $input = $button.closest('label').find('.bts-image-url');
		var frame = wp.media({
			title: 'Select Image',
			button: { text: 'Use Image' },
			multiple: false
		});
		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$input.val(attachment.url).trigger('change');
		});
		frame.open();
	});

	$(document).on('click', '.bts-select-default-image', function (e) {
		e.preventDefault();
		var $button = $(this);
		var $input = $button.closest('td').find('.bts-default-image');
		var frame = wp.media({
			title: 'Select Default Image',
			button: { text: 'Use Image' },
			multiple: false
		});
		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$input.val(attachment.url).trigger('change');
		});
		frame.open();
	});
});
