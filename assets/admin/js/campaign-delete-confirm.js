/* global raysleadDeleteConfirm */
( () => {
	'use strict';

	const strings = raysleadDeleteConfirm;
	let dialog = null;
	let returnFocus = null;
	let pendingAction = null;

	const createDialog = () => {
		if ( dialog ) {
			return dialog;
		}

		dialog = document.createElement( 'div' );
		dialog.className = 'rayslead-delete-overlay';
		dialog.hidden = true;
		dialog.innerHTML = `
			<section class="rayslead-delete-dialog" role="alertdialog" aria-modal="true"
				aria-labelledby="rayslead-delete-title" aria-describedby="rayslead-delete-description">
				<div class="rayslead-delete-dialog__bar"></div>
				<div class="rayslead-delete-dialog__body">
					<button type="button" class="rayslead-delete-dialog__close"
						data-rlc-delete-cancel></button>
					<div class="rayslead-delete-dialog__symbol" aria-hidden="true">!</div>
					<h2 id="rayslead-delete-title"></h2>
					<p id="rayslead-delete-description"></p>
					<p class="rayslead-delete-dialog__note"></p>
					<div class="rayslead-delete-dialog__actions">
						<button type="button" class="rayslead-delete-dialog__cancel"
							data-rlc-delete-cancel></button>
						<button type="button" class="rayslead-delete-dialog__confirm"
							data-rlc-delete-confirm></button>
					</div>
				</div>
			</section>`;

		dialog.querySelector( 'h2' ).textContent = strings.title;
		dialog.querySelector( '#rayslead-delete-description' ).textContent = strings.message;
		dialog.querySelector( '.rayslead-delete-dialog__note' ).textContent = strings.preservation;
		dialog.querySelector( '.rayslead-delete-dialog__cancel' ).textContent = strings.cancel;
		dialog.querySelector( '.rayslead-delete-dialog__confirm' ).textContent = strings.confirm;
		dialog.querySelector( '.rayslead-delete-dialog__close' ).setAttribute( 'aria-label', strings.close );
		dialog.querySelector( '.rayslead-delete-dialog__close' ).textContent = '×';

		dialog.addEventListener( 'click', ( event ) => {
			if ( event.target === dialog || event.target.closest( '[data-rlc-delete-cancel]' ) ) {
				closeDialog();
			}
			if ( event.target.closest( '[data-rlc-delete-confirm]' ) ) {
				const action = pendingAction;
				closeDialog( false );
				if ( action ) {
					action();
				}
			}
		} );

		dialog.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' ) {
				event.preventDefault();
				closeDialog();
			}
			if ( event.key === 'Tab' ) {
				const focusables = Array.from( dialog.querySelectorAll( 'button' ) );
				const index = focusables.indexOf( document.activeElement );
				if ( event.shiftKey && index === 0 ) {
					event.preventDefault();
					focusables[ focusables.length - 1 ].focus();
				} else if ( ! event.shiftKey && index === focusables.length - 1 ) {
					event.preventDefault();
					focusables[ 0 ].focus();
				}
			}
		} );

		document.body.appendChild( dialog );
		return dialog;
	};

	function openDialog( action ) {
		createDialog();
		pendingAction = action;
		returnFocus = document.activeElement;
		dialog.hidden = false;
		document.body.classList.add( 'rayslead-delete-dialog-open' );
		dialog.querySelector( '[data-rlc-delete-cancel]' ).focus();
	}

	function closeDialog( restoreFocus = true ) {
		if ( ! dialog ) {
			return;
		}
		dialog.hidden = true;
		document.body.classList.remove( 'rayslead-delete-dialog-open' );
		pendingAction = null;
		if ( restoreFocus && returnFocus && returnFocus.isConnected ) {
			returnFocus.focus();
		}
	}

	document.addEventListener( 'click', ( event ) => {
		const target = event.target.closest( '.rayslead-confirm-permanent-delete' );
		if ( ! target ) {
			return;
		}
		event.preventDefault();
		const url = target.href;
		openDialog( () => {
			window.location.assign( url );
		} );
	} );

	document.addEventListener( 'submit', ( event ) => {
		const form = event.target;
		if ( ! form.matches( '.rayslead-admin-page form' ) ) {
			return;
		}
		const action = [ form.querySelector( '[name="action"]' ), form.querySelector( '[name="action2"]' ) ]
			.find( ( field ) => field && field.value === 'delete' );
		if ( ! action ) {
			return;
		}
		event.preventDefault();
		const submitter = event.submitter;
		openDialog( () => {
			// Calling the native submit bypasses this handler, preserving the existing nonce.
			if ( submitter && submitter.name ) {
				const hidden = document.createElement( 'input' );
				hidden.type = 'hidden';
				hidden.name = submitter.name;
				hidden.value = submitter.value;
				form.appendChild( hidden );
			}
			HTMLFormElement.prototype.submit.call( form );
		} );
	} );
} )();
