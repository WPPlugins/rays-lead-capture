(function () {
	'use strict';

	document.addEventListener('click', function (event) {

		const link = event.target.closest('.rayscontact-delete-link');

		if (!link) {
			return;
		}

		const confirmed = window.confirm(
			'Are you sure you want to delete this submission? This action cannot be undone.'
		);

		if (!confirmed) {
			event.preventDefault();
		}
	});
})();