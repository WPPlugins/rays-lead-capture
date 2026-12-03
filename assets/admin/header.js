/**
 * Ray's Lead Capture admin navigation.
 *
 * @package RaysLead
 */

document.addEventListener('DOMContentLoaded', function () {
	const toggle = document.querySelector('.rayslead-admin-toggle');
	const nav = document.querySelector('.rayslead-admin-nav');

	if (!toggle || !nav) {
		return;
	}

	toggle.addEventListener('click', function () {
		const expanded = 'true' === toggle.getAttribute('aria-expanded');

		toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
		nav.classList.toggle('is-open', !expanded);
	});
});
