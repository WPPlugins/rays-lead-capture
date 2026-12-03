/**
 * Ray's Lead Capture frontend display tracking.
 *
 * Each actual display is a view. Unique visitors are calculated separately.
 *
 * @package RaysLead
 */

document.addEventListener( 'DOMContentLoaded', () => {

	if ( 'undefined' === typeof raysleadTracking || ! raysleadTracking.ajaxUrl ) {
		return;
	}

	const trackedElements = new WeakSet();

	const sendView = ( campaignId, element ) => {

		if ( ! campaignId || ! element || trackedElements.has( element ) ) {
			return;
		}

		trackedElements.add( element );

		const body = new URLSearchParams();
		body.set( 'action', 'rayslead_track_view' );
		body.set( 'nonce', raysleadTracking.nonce || '' );
		body.set( 'campaign_id', campaignId );
		body.set( 'page_url', window.location.href );

		window.fetch(
			raysleadTracking.ajaxUrl,
			{
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
				},
				body: body.toString(),
				keepalive: true,
			}
		).catch( () => {} );
	};

	document.addEventListener(
		'rayslead:campaign-view',
		( event ) => {
			const detail = event.detail || {};
			sendView( String( detail.campaignId || '' ), detail.element || null );
		}
	);


	const findCampaignRoot = ( element ) => {

		if ( ! element || ! element.closest ) {
			return null;
		}

		return element.closest(
			'[data-rayslead-campaign-id]'
		);
	};

	/**
	 * Execute a CTA action. A click is tracked separately from a conversion.
	 *
	 * @param {Element} cta Primary CTA element.
	 * @return {boolean} True when an action was handled.
	 */
	const handlePrimaryCtaAction = ( cta ) => {
		const action = cta.dataset.raysleadCtaAction || 'none';

		if ( 'open_url' === action ) {
			// The server records this campaign conversion before redirecting
			// to its saved CTA destination. Never construct a destination URL
			// from untrusted browser input.
			const conversionUrl = cta.dataset.raysleadCtaConversionUrl || '';
			let trackingDestination;

			try {
				trackingDestination = new URL( conversionUrl, window.location.href );
			} catch ( error ) {
				return false;
			}

			if (
				trackingDestination.origin !== window.location.origin
				|| ! /^https?:$/.test( trackingDestination.protocol )
			) {
				return false;
			}

			if ( 'new_window' === cta.dataset.raysleadCtaTarget ) {
				window.open( trackingDestination.href, '_blank', 'noopener,noreferrer' );
			} else {
				window.location.assign( trackingDestination.href );
			}
			return true;
		}

		if ( 'close_campaign' === action ) {
			const popup = cta.closest( '.rayslead-popup' );
			if ( popup ) {
				popup.classList.remove( 'rayslead-popup-active' );
				document.body.classList.remove( 'rayslead-popup-open' );
			} else {
				const campaign = findCampaignRoot( cta );
				if ( campaign ) {
					campaign.hidden = true;
				}
			}
			return true;
		}

		if ( 'scroll_to_element' === action ) {
			const selector = cta.dataset.raysleadCtaSelector || '';
			if ( ! selector ) {
				return false;
			}

			let target;
			try {
				target = document.querySelector( selector );
			} catch ( error ) {
				return false;
			}

			if ( ! target ) {
				return false;
			}

			const popup = cta.closest( '.rayslead-popup' );
			if ( popup ) {
				popup.classList.remove( 'rayslead-popup-active' );
				document.body.classList.remove( 'rayslead-popup-open' );
			}

			target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			return true;
		}

		return false;
	};

	document.addEventListener(
		'click',
		( event ) => {

			const clickedElement = event.target instanceof Element
				? event.target
				: null;

			if ( ! clickedElement ) {
				return;
			}

			const primaryCta = clickedElement.closest(
				'[data-rayslead-component="primary_cta"]'
			);

			if ( ! primaryCta || ! findCampaignRoot( primaryCta ) ) {
				return;
			}

			if ( handlePrimaryCtaAction( primaryCta ) ) {
				event.preventDefault();
			}
		},
		true
	);

	const inlineCampaigns = Array.from(
		document.querySelectorAll(
			'[data-rayslead-display-type="inline"][data-rayslead-campaign-id]'
		)
	);

	if ( ! ( 'IntersectionObserver' in window ) ) {
		inlineCampaigns.forEach( ( campaign ) => {
			sendView( campaign.dataset.raysleadCampaignId || '', campaign );
		} );
		return;
	}

	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( ! entry.isIntersecting ) {
					return;
				}

				const campaign = entry.target;
				sendView( campaign.dataset.raysleadCampaignId || '', campaign );
				observer.unobserve( campaign );
			} );
		},
		{ threshold: 0.1 }
	);

	inlineCampaigns.forEach( ( campaign ) => observer.observe( campaign ) );
} );
