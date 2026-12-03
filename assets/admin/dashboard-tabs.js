/* Dashboard resources: switch tabs in place, without a page reload. */
(function () {
	'use strict';

	function initTabs() {
		const container = document.getElementById('rayslead-dashboard-about-tabs');

		if (!container) {
			return;
		}

		const tabs = Array.from(container.querySelectorAll('[role="tab"]'));

		function selectTab(tab, focus) {
			if (!tab) {
				return;
			}

			tabs.forEach(function (item) {
				const selected = item === tab;
				const panel = document.getElementById(item.getAttribute('aria-controls'));

				item.classList.toggle('is-active', selected);
				item.setAttribute('aria-selected', selected ? 'true' : 'false');
				item.tabIndex = selected ? 0 : -1;

				if (panel) {
					panel.hidden = !selected;
				}
			});

			if (focus) {
				tab.focus();
			}
		}

		tabs.forEach(function (tab, index) {
			tab.addEventListener('click', function (event) {
				event.preventDefault();
				selectTab(tab, false);
				window.history.pushState({}, '', tab.href);
			});

			tab.addEventListener('keydown', function (event) {
				let next = index;

				if (event.key === 'ArrowRight') {
					next = (index + 1) % tabs.length;
				} else if (event.key === 'ArrowLeft') {
					next = (index - 1 + tabs.length) % tabs.length;
				} else if (event.key === 'Home') {
					next = 0;
				} else if (event.key === 'End') {
					next = tabs.length - 1;
				} else {
					return;
				}

				event.preventDefault();
				selectTab(tabs[next], true);
				window.history.pushState({}, '', tabs[next].href);
			});
		});

		window.addEventListener('popstate', function () {
			const currentUrl = new URL(window.location.href);
			const requested = currentUrl.searchParams.get('tab');
			const matching = tabs.find(function (item) {
				return new URL(item.href).searchParams.get('tab') === requested;
			});
			selectTab(matching || tabs[0], false);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initTabs);
	} else {
		initTabs();
	}
}());
