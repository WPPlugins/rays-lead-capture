/**
 * Copy campaign shortcodes and conversion URLs with accessible feedback.
 *
 * @package RaysLead
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		const messages = window.raysleadCopyMessages || {};
		const copied = messages.copied || 'Copied';
		const failed = messages.failed || 'Could not copy. Select and copy the value manually.';

		document.querySelectorAll('.rayslead-copy-shortcode').forEach(function (button) {
			const originalText = button.textContent;
			const status = document.createElement('span');
			status.className = 'screen-reader-text';
			status.setAttribute('role', 'status');
			status.setAttribute('aria-live', 'polite');
			button.insertAdjacentElement('afterend', status);

			let resetTimer = null;

			button.addEventListener('click', async function () {
				const selector = button.getAttribute('data-copy-target');
				const source = selector ? document.querySelector(selector) : null;
				if (!source || typeof source.value !== 'string') {
					return;
				}

				let success = false;
				try {
					if (navigator.clipboard && navigator.clipboard.writeText) {
						await navigator.clipboard.writeText(source.value);
						success = true;
					} else {
						source.focus();
						source.select();
						success = document.execCommand('copy');
					}
				} catch (error) {
					source.focus();
					source.select();
				}

				window.clearTimeout(resetTimer);
				button.textContent = success ? copied : originalText;
				status.textContent = success ? copied : failed;
				resetTimer = window.setTimeout(function () {
					button.textContent = originalText;
					status.textContent = '';
				}, 2000);
			});
		});
	});
}());
