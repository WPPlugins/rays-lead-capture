/**
 * Ray's Lead Capture popup behavior.
 *
 * @package RaysLead
 */

document.addEventListener( 'DOMContentLoaded', () => {

	const popups = Array.from(
		document.querySelectorAll(
			'.rayslead-popup'
		)
	);

	if ( 0 === popups.length ) {
		return;
	}

	const getCookie = ( name ) => {

		const prefix = `${ name }=`;
		const cookies = document.cookie.split( ';' );

		for (
			let index = 0;
			index < cookies.length;
			index++
		) {

			const cookie = cookies[ index ].trim();

			if ( 0 === cookie.indexOf( prefix ) ) {
				return decodeURIComponent(
					cookie.substring( prefix.length )
				);
			}
		}

		return '';
	};

	const setCookie = ( name, value, days ) => {

		const maxAge =
			Math.max( 1, days )
			* 24
			* 60
			* 60;

		document.cookie =
			`${ encodeURIComponent( name ) }=` +
			`${ encodeURIComponent( value ) }; ` +
			`max-age=${ maxAge }; ` +
			'path=/; samesite=lax';
	};

	popups.forEach( ( popup ) => {

		/*
		 * Move the popup directly below <body>.
		 *
		 * A fixed-position element can be constrained by an ancestor that
		 * establishes a containing block through transform, filter,
		 * perspective, or similar CSS. Mounting the lightbox at document
		 * level guarantees that inset: 0 refers to the full viewport.
		 */
		if ( popup.parentElement !== document.body ) {
			document.body.appendChild(
				popup
			);
		}

		const campaignId =
			popup.dataset.campaignId || '';

		const showOnce =
			'1' === popup.dataset.showOnce;

		const cookieDays = Number.parseInt(
			popup.dataset.cookieDays || '30',
			10
		);

		const storageKey =
			`rayslead_popup_${ campaignId }`;

		const delay = Number.parseInt(
			popup.dataset.delay || '5',
			10
		);

		const closeOnOverlay =
			'1' === popup.dataset.closeOnOverlay;

		const closeButton = popup.querySelector(
			'.rayslead-popup-close'
		);

		const overlay = popup.querySelector(
			'.rayslead-popup-overlay'
		);

		/*
		 * The popup wrapper owns the functional close button, while the
		 * rendered campaign owns the visual popup shell. Move the single
		 * close control into that shell so top/right positioning is
		 * relative to the actual template instead of the outer wrapper.
		 *
		 * Adding the campaign close class also lets the active theme style
		 * the control consistently. The existing click listener remains
		 * attached after appendChild().
		 */
		const campaignInner = popup.querySelector(
			'.rayslead-campaign__inner'
		);

		if (
			closeButton
			&& campaignInner
		) {
			closeButton.classList.add(
				'rayslead-campaign__close'
			);

			campaignInner.appendChild(
				closeButton
			);
		}

		if (
			showOnce
			&& getCookie( storageKey )
		) {
			return;
		}

		const openPopup = () => {

			popup.classList.add(
				'rayslead-popup-active'
			);

			document.body.classList.add(
				'rayslead-popup-open'
			);

			if ( showOnce ) {
				setCookie(
					storageKey,
					'1',
					cookieDays
				);
			}

			document.dispatchEvent(
				new CustomEvent(
					'rayslead:campaign-view',
					{ detail: { campaignId, element: popup } }
				)
			);
		};

		const closePopup = () => {

			popup.classList.remove(
				'rayslead-popup-active'
			);

			document.body.classList.remove(
				'rayslead-popup-open'
			);
		};

		window.setTimeout(
			openPopup,
			Math.max( 0, delay ) * 1000
		);

		if ( closeButton ) {
			closeButton.addEventListener(
				'click',
				closePopup
			);
		}

		if (
			overlay
			&& closeOnOverlay
		) {
			overlay.addEventListener(
				'click',
				closePopup
			);
		}

		document.addEventListener(
			'keydown',
			( event ) => {

				if (
					'Escape' === event.key
					&& popup.classList.contains(
						'rayslead-popup-active'
					)
				) {
					closePopup();
				}
			}
		);
	} );
} );