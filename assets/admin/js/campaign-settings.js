/**
 * Campaign Editor settings behavior.
 *
 * @package RaysLead
 */

( () => {
	'use strict';

	const initializeCampaignSettings = () => {

		const displayTypeField = document.querySelector(
			'#display_type'
		);

		const popupSettingRows = Array.from(
			document.querySelectorAll(
				'.rayslead-popup-settings, [data-rayslead-popup-setting]'
			)
		);

		if (
			! displayTypeField
			|| 0 === popupSettingRows.length
		) {
			return;
		}

		const synchronizePopupSettings = () => {

			const isPopup =
				'popup' === displayTypeField.value;

			popupSettingRows.forEach( ( row ) => {

				row.hidden = ! isPopup;

				row.style.display = isPopup
					? ''
					: 'none';
			} );
		};

		displayTypeField.addEventListener(
			'change',
			synchronizePopupSettings
		);

		synchronizePopupSettings();
		const formShortcodeField = document.querySelector( '#shortcode' );
		const ctaActionField = document.querySelector( '[data-rayslead-cta-action]' );
		const ctaActionRow = document.querySelector( '[data-rayslead-cta-action-row]' );
		const thankYouRow = document.querySelector( '[data-rayslead-thank-you-row]' );
		const ctaSettingRows = Array.from(
			document.querySelectorAll( '[data-rayslead-cta-setting]' )
		);
		const ctaUrlField = document.querySelector( '#cta_url' );
		const ctaSelectorField = document.querySelector( '#cta_selector' );

		/**
		 * A saved form shortcode replaces the template CTA. Keep existing field
		 * values intact when hidden so switching modes does not discard settings.
		 */
		const synchronizeConversionFields = () => {
			const isFormMode = Boolean(
				formShortcodeField && formShortcodeField.value.trim()
			);
			const action = ctaActionField ? ctaActionField.value : 'none';
			const showCta = ! isFormMode;
			const showThankYou = isFormMode
				|| ( 'open_url' !== action && 'scroll_to_element' !== action );

			if ( ctaActionRow ) {
				ctaActionRow.hidden = ! showCta;
				ctaActionRow.style.display = showCta ? '' : 'none';
			}

			if ( thankYouRow ) {
				thankYouRow.hidden = ! showThankYou;
				thankYouRow.style.display = showThankYou ? '' : 'none';
			}

			ctaSettingRows.forEach( ( row ) => {
				const visible = showCta
					&& row.dataset.raysleadCtaSetting === action;
				row.hidden = ! visible;
				row.style.display = visible ? '' : 'none';
			} );

			if ( ctaUrlField ) {
				ctaUrlField.required = showCta && 'open_url' === action;
			}

			if ( ctaSelectorField ) {
				ctaSelectorField.required = showCta && 'scroll_to_element' === action;
			}
		};

		if ( ctaActionField ) {
			ctaActionField.addEventListener( 'change', synchronizeConversionFields );
		}

		if ( formShortcodeField ) {
			formShortcodeField.addEventListener( 'input', synchronizeConversionFields );
			formShortcodeField.addEventListener( 'change', synchronizeConversionFields );
		}

		synchronizeConversionFields();
	};

	if ( 'loading' === document.readyState ) {

		document.addEventListener(
			'DOMContentLoaded',
			initializeCampaignSettings
		);

	} else {

		initializeCampaignSettings();
	}
} )();