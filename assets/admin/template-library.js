/**

 * Template Library live filtering and preview lightbox.

 *

 * @package RaysLead

 */



(function () {

	'use strict';



	const STORAGE_COOKIE = 'rayslead_template_library_filters';

	const FILTER_NAMES = [

		's',

		'campaign_type',

		'industry',

		'occasion',

		'goal',

	];



	let activeRequest = null;
	let requestSequence = 0;

	let searchTimer = null;

	let returnFocus = null;



	const getFilterForm = () => {

		return document.querySelector(

			'[data-rayslead-template-filter-form]'

		);

	};



	const getResults = () => {

		return document.querySelector(

			'[data-rayslead-template-results]'

		);

	};



	const getModal = () => {

		return document.querySelector(

			'[data-rayslead-template-preview-modal]'

		);

	};



	const getFrame = () => {

		const modal = getModal();



		return modal

			? modal.querySelector(

				'[data-rayslead-template-preview-frame]'

			)

			: null;

	};



	const getCloseButton = () => {

		const modal = getModal();



		return modal

			? modal.querySelector(

				'.rayslead-builder-preview-modal-close'

			)

			: null;

	};



	const isPreviewOpen = () => {

		const modal = getModal();



		return Boolean(

			modal

			&& !modal.hidden

		);

	};



	const getModalFocusableElements = () => {
		const modal = getModal();
		if (!modal) {
			return [];
		}
		return Array.from(modal.querySelectorAll(
			'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), iframe, [tabindex]:not([tabindex="-1"])'
		)).filter((element) => !element.hidden && element.getClientRects().length > 0);
	};

	// A preview URL is a navigation sink, even when PHP generated the markup.
	const isSameOriginHttpUrl = (value) => {
		if (typeof value !== 'string' || !value.trim()) {
			return false;
		}

		try {
			const url = new URL(value, window.location.href);
			return ['http:', 'https:'].includes(url.protocol)
				&& url.origin === window.location.origin;
		} catch (error) {
			return false;
		}
	};

	const openPreview = (trigger) => {

		const modal = getModal();

		const frame = getFrame();

		const closeButton = getCloseButton();



		const previewUrl = trigger.getAttribute(

			'data-preview-url'

		) || '';



		if (

			!modal

			|| !frame

			|| !isSameOriginHttpUrl(previewUrl)

			|| isPreviewOpen()

		) {

			return;

		}



		returnFocus = document.activeElement;

		frame.src = previewUrl;



		modal.hidden = false;

		modal.setAttribute(

			'aria-hidden',

			'false'

		);



		document.body.classList.add(

			'rayslead-builder-preview-modal-open'

		);



		if (closeButton) {

			closeButton.focus();

		}

	};



	const closePreview = () => {

		const modal = getModal();

		const frame = getFrame();



		if (

			!modal

			|| modal.hidden

		) {

			return;

		}



		modal.hidden = true;

		modal.setAttribute(

			'aria-hidden',

			'true'

		);



		document.body.classList.remove(

			'rayslead-builder-preview-modal-open'

		);



		if (frame) {

			frame.src = 'about:blank';

		}



		if (

			returnFocus

			&& 'function' === typeof returnFocus.focus

		) {

			returnFocus.focus();

		}



		returnFocus = null;

	};



	const getFilterState = () => {

		const form = getFilterForm();

		const state = {

			search: '',

			campaign_type: 'popup',

			industry: '',

			occasion: '',

			goal: '',

		};



		if (!form) {

			return state;

		}



		const data = new FormData(form);



		state.search = String(

			data.get('s') || ''

		).trim();



		state.campaign_type = String(

			data.get('campaign_type') || 'popup'

		);



		state.industry = String(

			data.get('industry') || ''

		);



		state.occasion = String(

			data.get('occasion') || ''

		);



		state.goal = String(

			data.get('goal') || ''

		);



		return state;

	};



	const rememberFilters = (state) => {

		const value = encodeURIComponent(

			JSON.stringify(state)

		);



		document.cookie =

			STORAGE_COOKIE

			+ '='

			+ value

			+ '; path=/; max-age=31536000; SameSite=Lax';

	};



	const buildUrl = (pageNumber = 1) => {

		const form = getFilterForm();



		if (!form) {

			return null;

		}



		const url = new URL(

			form.action || window.location.href,

			window.location.href

		);



		// Never send admin credentials to a filtered/corrupted form action.
		if (!isSameOriginHttpUrl(url.href)) {
			return null;
		}

		const data = new FormData(form);



		url.searchParams.set(

			'page',

			'rayslead-template-library'

		);



		FILTER_NAMES.forEach((name) => {

			const value = String(

				data.get(name) || ''

			).trim();



			if (value) {

				url.searchParams.set(

					name,

					value

				);

			} else {

				url.searchParams.delete(

					name

				);

			}

		});



		if (pageNumber > 1) {

			url.searchParams.set(

				'paged',

				String(pageNumber)

			);

		} else {

			url.searchParams.delete(

				'paged'

			);

		}



		return url;

	};



	const setLoading = (loading) => {

		const results = getResults();



		if (!results) {

			return;

		}



		if (loading) {

			results.setAttribute(

				'aria-busy',

				'true'

			);

		} else {

			results.removeAttribute(

				'aria-busy'

			);

		}

	};



	/*
	 * The filtered catalogue is an HTML document, not a JSON API.
	 * Before adopting its nodes into wp-admin, discard executable content,
	 * event handlers and non-local navigation / preview URLs.
	 */
	const sanitizeTemplateResults = (root) => {
		const blockedTags = new Set([
			'script',
			'style',
			'link',
			'meta',
			'base',
			'object',
			'embed',
			'form',
			'input',
			'iframe',
			'template',
			'svg',
			'math',
		]);
		const urlAttributes = new Set(['href', 'src', 'data-preview-url']);

		Array.from(root.querySelectorAll('*')).forEach((element) => {
			if (
				element.namespaceURI !== 'http://www.w3.org/1999/xhtml'
				|| blockedTags.has(element.localName.toLowerCase())
			) {
				element.remove();
				return;
			}

			Array.from(element.attributes).forEach((attribute) => {
				const name = attribute.name.toLowerCase();

				if (
					name.startsWith('on')
					|| ['srcdoc', 'style', 'xlink:href', 'srcset', 'formaction'].includes(name)
				) {
					element.removeAttribute(attribute.name);
					return;
				}

				if (!urlAttributes.has(name)) {
					return;
				}

				if (
					name === 'src'
					&& element.localName.toLowerCase() === 'iframe'
					&& attribute.value === 'about:blank'
				) {
					return;
				}

				let url;
				try {
					url = new URL(attribute.value, window.location.href);
				} catch (error) {
					element.removeAttribute(attribute.name);
					return;
				}

				if (
					!['http:', 'https:'].includes(url.protocol)
					|| url.origin !== window.location.origin
				) {
					element.removeAttribute(attribute.name);
				}
			});
		});
	};

	const replaceResultsFromHtml = (html) => {

		const parser = new DOMParser();

		const documentFragment = parser.parseFromString(

			html,

			'text/html'

		);



		const nextResults = documentFragment.querySelector(

			'[data-rayslead-template-results]'

		);



		const currentResults = getResults();



		if (

			!nextResults

			|| !currentResults

		) {

			return false;

		}



		// Release observations of thumbnail nodes before replacing their markup.
		if (thumbnailResizeObserver) {
			thumbnailResizeObserver.disconnect();
		}

		sanitizeTemplateResults(nextResults);

		// Move the checked nodes rather than re-parsing an HTML string.
		currentResults.replaceChildren(...Array.from(nextResults.childNodes));



		window.requestAnimationFrame(

			observeTemplateThumbnails

		);



		return true;

	};



	const refreshTemplates = async (

		pageNumber = 1,

		pushHistory = false

	) => {

		const url = buildUrl(pageNumber);



		if (!url) {

			return;

		}



		const state = getFilterState();

		rememberFilters(state);



		if (activeRequest) {

			activeRequest.abort();

		}



		const controller = new AbortController();
		const sequence = ++requestSequence;
		activeRequest = controller;

		setLoading(true);



		try {

			const response = await fetch(

				url.toString(),

				{

					credentials: 'same-origin',

					signal: controller.signal,

					headers: {

						'X-Requested-With': 'XMLHttpRequest',

					},

				}

			);



			if (!response.ok) {

				throw new Error(

					'Template filtering request failed.'

				);

			}



			// Fetch may follow redirects; only adopt an HTML response from this origin.
			if (
				!isSameOriginHttpUrl(response.url)
				|| !/^text\/html(?:\s*;|\s*$)/i.test(response.headers.get('content-type') || '')
			) {
				throw new Error('Unexpected template response origin or content type.');
			}

			const html = await response.text();



			if (controller.signal.aborted || sequence !== requestSequence) {
				return;
			}

			if (!replaceResultsFromHtml(html)) {

				throw new Error(

					'Template results could not be updated.'

				);

			}



			const historyMethod = pushHistory

				? 'pushState'

				: 'replaceState';



			window.history[historyMethod](

				{},

				'',

				url.toString()

			);

		} catch (error) {

			if (
				'AbortError' !== error.name
				&& sequence === requestSequence
			) {

				window.location.assign(

					url.toString()

				);

			}

		} finally {

			if (sequence === requestSequence) {
				activeRequest = null;
				setLoading(false);
			}

		}

	};



	const clearOptionalFilters = () => {

		const form = getFilterForm();



		if (!form) {

			return;

		}



		const search = form.querySelector(

			'[name="s"]'

		);



		if (search) {

			search.value = '';

		}



		[

			'industry',

			'occasion',

			'goal',

		].forEach((name) => {

			const control = form.querySelector(

				'[name="' + name + '"]'

			);



			if (control) {

				control.value = '';

			}

		});



		refreshTemplates(

			1,

			true

		);

	};



	document.addEventListener(

		'change',

		(event) => {

			const form = event.target.closest(

				'[data-rayslead-template-filter-form]'

			);



			if (

				!form

				|| 'SELECT' !== event.target.tagName

			) {

				return;

			}



			refreshTemplates(

				1,

				true

			);

		}

	);



	document.addEventListener(

		'input',

		(event) => {

			if (

				!event.target.matches(

					'[data-rayslead-template-search]'

				)

			) {

				return;

			}



			window.clearTimeout(

				searchTimer

			);



			searchTimer = window.setTimeout(

				() => {

					refreshTemplates(

						1,

						true

					);

				},

				250

			);

		}

	);



	document.addEventListener(

		'submit',

		(event) => {

			const form = event.target.closest(

				'[data-rayslead-template-filter-form]'

			);



			if (!form) {

				return;

			}



			event.preventDefault();



			window.clearTimeout(

				searchTimer

			);



			refreshTemplates(

				1,

				true

			);

		}

	);



	document.addEventListener(

		'click',

		(event) => {

			const openTrigger = event.target.closest(

				'[data-rayslead-template-preview-open]'

			);



			if (openTrigger) {

				event.preventDefault();

				openPreview(openTrigger);

				return;

			}



			const closeTrigger = event.target.closest(

				'[data-rayslead-template-preview-close]'

			);



			if (closeTrigger) {

				event.preventDefault();

				closePreview();

				return;

			}



			const clearTrigger = event.target.closest(

				'.rayslead-template-library-clear'

			);



			if (clearTrigger) {

				event.preventDefault();

				clearOptionalFilters();

				return;

			}



			const paginationLink = event.target.closest(

				'.rayslead-template-library-pagination a'

			);



			if (paginationLink) {

				const pageUrl = new URL(

					paginationLink.href,

					window.location.href

				);



				const pageNumber = Number.parseInt(

					pageUrl.searchParams.get('paged') || '1',

					10

				);



				event.preventDefault();



				refreshTemplates(

					Number.isNaN(pageNumber)

						? 1

						: pageNumber,

					true

				);

			}

		}

	);



	document.addEventListener(

		'keydown',

		(event) => {

			if ('Escape' === event.key || 'Esc' === event.key) {
				if (isPreviewOpen()) {
					event.preventDefault();
					closePreview();
				}
				return;
			}

			if ('Tab' !== event.key || !isPreviewOpen()) {
				return;
			}

			const focusable = getModalFocusableElements();
			if (!focusable.length) {
				event.preventDefault();
				return;
			}

			const first = focusable[0];
			const last = focusable[focusable.length - 1];
			const outside = !getModal().contains(document.activeElement);
			if (event.shiftKey && (document.activeElement === first || outside)) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && (document.activeElement === last || outside)) {
				event.preventDefault();
				first.focus();
			}

		}

	);



	const scaleTemplateThumbnails = () => {

		const previewAreas = document.querySelectorAll(

			'.rayslead-template-card-preview'

		);



		previewAreas.forEach((previewArea) => {

			const frame = previewArea.querySelector(

				'.rayslead-template-card-preview-frame'

			);



			if (!frame) {

				return;

			}



			const scale = previewArea.clientWidth / 1280;



			frame.style.transform =

				'scale(' + scale + ')';

		});

	};



	const thumbnailResizeObserver = (

		'ResizeObserver' in window

	)

		? new ResizeObserver(() => {

			scaleTemplateThumbnails();

		})

		: null;



	const observeTemplateThumbnails = () => {

		const previewAreas = document.querySelectorAll(

			'.rayslead-template-card-preview'

		);



		previewAreas.forEach((previewArea) => {

			if (

				thumbnailResizeObserver

				&& !previewArea.dataset.raysleadThumbnailObserved

			) {

				thumbnailResizeObserver.observe(

					previewArea

				);



				previewArea.dataset.raysleadThumbnailObserved =

					'1';

			}

		});



		scaleTemplateThumbnails();

	};



	window.addEventListener('popstate', () => {
		window.location.reload();
	});

	window.addEventListener(

		'resize',

		scaleTemplateThumbnails

	);



	window.addEventListener(

		'load',

		observeTemplateThumbnails

	);



	observeTemplateThumbnails();



	/*

	 * Persist the server-resolved state immediately. On a later visit with no

	 * filter query string, PHP restores this cookie before the page is rendered.

	 */

	rememberFilters(

		getFilterState()

	);

})();

