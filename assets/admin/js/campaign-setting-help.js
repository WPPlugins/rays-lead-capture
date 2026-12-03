/* Contextual help for Campaign Builder Settings fields. */
( function () {
	'use strict';

	/*
	 * Upgrade legacy guidance in the Template, Content, Media and Theme tabs
	 * to the same help control already used by Campaign Settings.
	 * Retain informational blocks and dynamically updated descriptions.
	 */
	function createHelp( message ) {
		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'rayslead-setting-help';
		button.dataset.raysleadSettingHelp = message.trim();
		button.setAttribute( 'aria-label', document.querySelector( '.rayslead-setting-help[aria-label]' )?.getAttribute( 'aria-label' ) || window.raysleadSettingHelpI18n?.showFieldHelp || 'Show field help' );
		button.setAttribute( 'aria-expanded', 'false' );

		const mark = document.createElement( 'span' );
		mark.textContent = '?';
		mark.setAttribute( 'aria-hidden', 'true' );
		button.appendChild( mark );
		return button;
	}

	function attachDescription( description, target ) {
		if ( ! description || ! target || ! description.textContent.trim() ) {
			return;
		}

		const help = createHelp( description.textContent.replace( /\\s+/g, ' ' ) );
		const wrapper = document.createElement( 'span' );
		wrapper.className = 'rayslead-unified-help-label';
		target.parentNode.insertBefore( wrapper, target );
		wrapper.appendChild( target );
		wrapper.appendChild( help );
		description.remove();
	}

	// The Template tab previously used a browser-native title tooltip.
	document.querySelectorAll( '.rayslead-layout-help-icon[title]' ).forEach( function ( icon ) {
		const message = icon.getAttribute( 'title' );
		const heading = icon.parentElement;
		if ( ! message || ! heading ) {
			return;
		}
		const help = createHelp( message );
		icon.replaceWith( help );
		heading.classList.add( 'rayslead-unified-help-heading' );
		const description = heading.nextElementSibling;
		if ( description && description.matches( 'p.description' ) ) {
			help.dataset.raysleadSettingHelp += ' ' + description.textContent.trim();
			description.remove();
		}
	} );

	// Field guidance in the Template tab's Layout Style / Width controls.
	document.querySelectorAll( '.rayslead-builder-field > p.description' ).forEach( function ( description ) {
		const field = description.parentElement;
		const label = field && field.querySelector( 'label' );
		attachDescription( description, label );
	} );

	// Field guidance in the Theme tab's design controls.
	document.querySelectorAll( '.rayslead-template-design tr td p.description' ).forEach( function ( description ) {
		const row = description.closest( 'tr' );
		attachDescription( description, row && row.querySelector( 'th label' ) );
	} );

	// Media tab: background option and alternative text help.
	document.querySelectorAll( '.rayslead-media-background-option > p.description' ).forEach( function ( description ) {
		const label = description.parentElement.querySelector( 'label' );
		if ( label ) {
			const help = createHelp( description.textContent );
			label.insertAdjacentElement( 'afterend', help );
			description.remove();
		}
	} );
	document.querySelectorAll( '.rayslead-template-media p.description' ).forEach( function ( description ) {
		if ( description.closest( '.rayslead-media-image-guidance' ) ) {
			return;
		}
		if ( description.parentElement.querySelector( 'label[for="rayslead-template-image-alt"]' ) &&
			description.previousElementSibling?.matches( 'input#rayslead-template-image-alt' ) ) {
			attachDescription( description, description.parentElement.querySelector( 'label[for="rayslead-template-image-alt"]' ) );
		}
	} );

	// Section-level explanatory text in Content, Media and Theme tabs.
	document.querySelectorAll(
		'.rayslead-template-content > h2 + p.description, ' +
		'.rayslead-template-media > h2 + p.description, ' +
		'.rayslead-template-design > h2 + p.description, ' +
		'.rayslead-template-theme > h2 + p.description'
	).forEach( function ( description ) {
		attachDescription( description, description.previousElementSibling );
	} );

	const buttons = document.querySelectorAll( '.rayslead-setting-help' );

	if ( ! buttons.length ) {
		return;
	}

	const tooltip = document.createElement( 'div' );
	tooltip.className = 'rayslead-setting-help-popover';
	tooltip.id = 'rayslead-setting-help-popover';
	tooltip.setAttribute( 'role', 'tooltip' );
	tooltip.hidden = true;
	document.body.appendChild( tooltip );

	let activeButton = null;

	function reposition() {
		if ( ! activeButton || tooltip.hidden ) {
			return;
		}

		const rect = activeButton.getBoundingClientRect();
		const margin = 12;
		const width = Math.min( 300, window.innerWidth - ( margin * 2 ) );

		tooltip.style.width = width + 'px';
		tooltip.style.left = Math.max(
			margin,
			Math.min( rect.left, window.innerWidth - width - margin )
		) + 'px';

		const tooltipHeight = tooltip.offsetHeight;
		const below = rect.bottom + 8;
		const above = rect.top - tooltipHeight - 8;

		tooltip.style.top = (
			below + tooltipHeight <= window.innerHeight - margin || above < margin
				? below
				: above
		) + 'px';
	}

	function hide() {
		if ( activeButton ) {
			activeButton.setAttribute( 'aria-expanded', 'false' );
			activeButton.removeAttribute( 'aria-describedby' );
		}

		activeButton = null;
		tooltip.hidden = true;
	}

	function show( button ) {
		if ( activeButton && activeButton !== button ) {
			hide();
		}

		activeButton = button;
		tooltip.textContent = button.dataset.raysleadSettingHelp || '';
		tooltip.hidden = false;
		button.setAttribute( 'aria-expanded', 'true' );
		button.setAttribute( 'aria-describedby', tooltip.id );
		reposition();
	}

	buttons.forEach( function ( button ) {
		button.addEventListener( 'mouseenter', function () {
			show( button );
		} );
		button.addEventListener( 'mouseleave', function () {
			if ( activeButton === button && document.activeElement !== button ) {
				hide();
			}
		} );
		button.addEventListener( 'focus', function () {
			show( button );
		} );
		button.addEventListener( 'blur', function () {
			if ( activeButton === button ) {
				hide();
			}
		} );
		button.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			if ( activeButton === button && ! tooltip.hidden && button.dataset.raysleadClicked === '1' ) {
				button.dataset.raysleadClicked = '';
				hide();
			} else {
				button.dataset.raysleadClicked = '1';
				show( button );
			}
		} );
	} );

	document.addEventListener( 'pointerdown', function ( event ) {
		if ( activeButton && ! activeButton.contains( event.target ) ) {
			hide();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			hide();
		}
	} );

	window.addEventListener( 'resize', reposition );
	window.addEventListener( 'scroll', reposition, true );
}() );
