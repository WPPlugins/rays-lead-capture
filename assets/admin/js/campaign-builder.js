/**
 * Campaign Builder navigation.
 *
 * Handles step navigation, URL hash synchronization, basic step validation,
 * preview device selection, fullscreen mode, and full-size campaign preview
 * for the Ray's Lead Capture Campaign Builder.
 *
 * @package RaysLead
 */

document.addEventListener( 'DOMContentLoaded', () => {

	/*
	 * Locate the Campaign Builder.
	 *
	 * Exit immediately on admin pages where the builder is not present.
	 */
	const builder = document.querySelector( '[data-rayslead-campaign-builder]' );

	if ( ! builder ) {
		return;
	}

	/*
	 * Collect the primary Campaign Builder elements.
	 */
	const form = builder.closest( 'form' );

	const stepButtons = Array.from(
		builder.querySelectorAll( '[data-rayslead-builder-step]' )
	);

	const panels = Array.from(
		builder.querySelectorAll( '[data-rayslead-builder-panel]' )
	);

	const backButton = builder.querySelector(
		'[data-rayslead-builder-back]'
	);

	const nextButton = builder.querySelector(
		'[data-rayslead-builder-next]'
	);

	const previewCanvas = builder.querySelector(
		'[data-rayslead-preview-canvas]'
	);

	const deviceButtons = Array.from(
    	builder.querySelectorAll( '[data-rayslead-preview-device]' )
    );
    
    const fullscreenToggle = builder.querySelector(
    	'[data-rayslead-fullscreen-toggle]'
    );
    
    const previewOpenButton = builder.querySelector(
    	'[data-rayslead-builder-preview-open]'
    );
    
    const previewModal = builder.querySelector(
    	'[data-rayslead-builder-preview-modal]'
    );
    
    const previewModalBackdrop = builder.querySelector(
    	'[data-rayslead-builder-preview-modal-backdrop]'
    );
    
    const previewModalContent = builder.querySelector(
    	'[data-rayslead-builder-preview-modal-content]'
    );
    
    const previewModalClose = builder.querySelector(
    	'[data-rayslead-builder-preview-close]'
    );

	const closeOnOverlayField = builder.querySelector(
		'input[name="close_on_overlay"]'
	);

	const displayTypeField = builder.querySelector(
		'#display_type'
	);

	/*
	 * Storage key used to preserve the user's Campaign Builder display mode.
	 */
	const fullscreenStorageKey = 'raysleadCampaignBuilderFullscreen';

	/*
	 * Keep the normal admin-mode builder exactly inside the remaining
	 * browser viewport.
	 *
	 * The plugin header sits above the Campaign Builder, so a fixed
	 * "100vh - 32px" calculation can extend below the viewport and hide
	 * the persistent footer. Measuring builder.getBoundingClientRect().top
	 * gives us the real remaining space regardless of WordPress/plugin
	 * header heights.
	 */
	const updateBuilderViewportHeight = () => {

		if (
			document.body.classList.contains(
				'rayslead-campaign-builder-fullscreen'
			)
		) {
			builder.style.removeProperty(
				'--rayslead-builder-available-height'
			);

			return;
		}

		const rect = builder.getBoundingClientRect();

		const availableHeight = Math.max(
			320,
			window.innerHeight - Math.max( 0, rect.top )
		);

		builder.style.setProperty(
			'--rayslead-builder-available-height',
			availableHeight + 'px'
		);
	};

	window.addEventListener(
		'resize',
		updateBuilderViewportHeight
	);

	updateBuilderViewportHeight();

	/*
	 * Build the ordered list of step identifiers from the navigation.
	 *
	 * Keeping this order in the DOM allows PHP to remain the canonical source
	 * for the Campaign Builder workflow.
	 */
	const steps = stepButtons
		.map( ( button ) => button.dataset.raysleadBuilderStep )
		.filter( Boolean );

	if ( ! steps.length ) {
		return;
	}

	/*
	 * Track the currently active step.
	 */
	let currentStep = steps[ 0 ];

	/*
	 * Track whether the form contains unsaved changes.
	 *
	 * This helps protect users from accidentally leaving during
	 * customization.
	 */
	let isDirty = false;
	
	/*
     * Track the original location of the rendered preview while the full-size
     * preview lightbox is open.
     */
    let previewStagePlaceholder = null;
    let previewStage = null;
    let previewReturnFocus = null;
    let previewStageHadBuilderClass = false;
    let previewStageOriginalWidth = '';

	/**
	 * Determine whether a step exists.
	 *
	 * @param {string} step Step identifier.
	 * @return {boolean} Whether the step exists.
	 */
	const isValidStep = ( step ) => {
		return steps.includes( step );
	};

	/**
	 * Get the panel belonging to a step.
	 *
	 * @param {string} step Step identifier.
	 * @return {HTMLElement|null} Matching panel.
	 */
	const getPanel = ( step ) => {
		return builder.querySelector(
			`[data-rayslead-builder-panel="${ step }"]`
		);
	};

	/**
	 * Get the navigation button belonging to a step.
	 *
	 * @param {string} step Step identifier.
	 * @return {HTMLElement|null} Matching navigation button.
	 */
	const getStepButton = ( step ) => {
		return builder.querySelector(
			`[data-rayslead-builder-step="${ step }"]`
		);
	};

	/**
	 * Determine whether fullscreen builder mode is active.
	 *
	 * @return {boolean} Whether fullscreen mode is active.
	 */
	const isFullscreen = () => {
		return document.body.classList.contains(
			'rayslead-campaign-builder-fullscreen'
		);
	};

	/**
	 * Update the fullscreen toggle button.
	 *
	 * The translated button labels are provided by PHP through data
	 * attributes so JavaScript does not need to own translatable strings.
	 *
	 * @return {void}
	 */
	const updateFullscreenToggle = () => {

		if ( ! fullscreenToggle ) {
			return;
		}

		const fullscreen = isFullscreen();

		const enterLabel = fullscreenToggle.dataset.enterLabel
			|| 'Enter Fullscreen';

		const exitLabel = fullscreenToggle.dataset.exitLabel
			|| 'Exit Fullscreen';

		fullscreenToggle.textContent = fullscreen
			? exitLabel
			: enterLabel;

		fullscreenToggle.setAttribute(
			'aria-pressed',
			fullscreen ? 'true' : 'false'
		);
	};

	/**
	 * Save the user's fullscreen preference.
	 *
	 * localStorage access can fail in restricted browser environments, so
	 * storage failures are intentionally ignored. Fullscreen mode itself
	 * continues to function without persistence.
	 *
	 * @param {boolean} fullscreen Fullscreen state to persist.
	 * @return {void}
	 */
	const saveFullscreenPreference = ( fullscreen ) => {

		try {
			window.localStorage.setItem(
				fullscreenStorageKey,
				fullscreen ? '1' : '0'
			);
		} catch ( error ) {
			/*
			 * Persistence is optional. No action is required when localStorage
			 * is unavailable.
			 */
		}
	};

	/**
	 * Resolve the user's saved fullscreen preference.
	 *
	 * The Campaign Builder defaults to fullscreen when no preference has yet
	 * been stored.
	 *
	 * @return {boolean} Initial fullscreen state.
	 */
	const getInitialFullscreenState = () => {

		try {

			const storedValue = window.localStorage.getItem(
				fullscreenStorageKey
			);

			if ( '0' === storedValue ) {
				return false;
			}

			if ( '1' === storedValue ) {
				return true;
			}

		} catch ( error ) {
			/*
			 * Storage is optional. Fall through to the default state.
			 */
		}

		return true;
	};

	/**
     * Apply Campaign Builder fullscreen mode.
     *
     * Application fullscreen hides WordPress/plugin chrome, while the browser
     * Fullscreen API removes browser tabs and address controls when supported.
     *
     * @param {boolean} fullscreen Whether fullscreen mode should be active.
     * @param {boolean} persist Whether the preference should be persisted.
     * @return {Promise<void>}
     */
    const setFullscreen = async (
    	fullscreen,
    	persist = true
    ) => {
    
    	if ( fullscreen ) {
    
    		document.body.classList.add(
    			'rayslead-campaign-builder-fullscreen'
    		);
    
    		document.documentElement.classList.add(
    			'rayslead-campaign-builder-fullscreen'
    		);
    
    		if ( ! document.fullscreenElement ) {
    
    			try {
    				await document.documentElement.requestFullscreen();
    			} catch ( error ) {
    				/*
    				 * Browser fullscreen can be blocked by browser policy.
    				 * Application fullscreen still remains active.
    				 */
    			}
    		}
    
    	} else {
    
    		if ( document.fullscreenElement ) {
    
    			try {
    				await document.exitFullscreen();
    			} catch ( error ) {
    				/*
    				 * Continue restoring application layout even if the browser
    				 * refuses the fullscreen exit request.
    				 */
    			}
    		}
    
    		document.body.classList.remove(
    			'rayslead-campaign-builder-fullscreen'
    		);
    
    		document.documentElement.classList.remove(
    			'rayslead-campaign-builder-fullscreen'
    		);
    	}
    
    	updateFullscreenToggle();
    
    	if ( persist ) {
    		saveFullscreenPreference( fullscreen );
    	}
    
    	builder.dispatchEvent(
    		new CustomEvent( 'rayslead:builder-fullscreen-changed', {
    			detail: {
    				fullscreen,
    			},
    		} )
    	);
    
    	window.dispatchEvent(
    		new Event( 'resize' )
    	);
    };
	
	/*
     * Keep the Campaign Builder synchronized when browser fullscreen changes.
     *
     * This also handles the user pressing Escape to leave native fullscreen.
     */
    document.addEventListener( 'fullscreenchange', () => {
    
    	if ( document.fullscreenElement ) {
    		return;
    	}
    
    	document.body.classList.remove(
    		'rayslead-campaign-builder-fullscreen'
    	);
    
    	document.documentElement.classList.remove(
    		'rayslead-campaign-builder-fullscreen'
    	);
    
    	updateFullscreenToggle();
    
    	saveFullscreenPreference( false );
    
    	builder.dispatchEvent(
    		new CustomEvent( 'rayslead:builder-fullscreen-changed', {
    			detail: {
    				fullscreen: false,
    			},
    		} )
    	);
    
    	window.dispatchEvent(
    		new Event( 'resize' )
    	);
    } );
	
	/**
     * Determine whether the full-size preview modal is currently open.
     *
     * @return {boolean} Whether the preview modal is open.
     */
    const isPreviewModalOpen = () => {
    	return Boolean(
    		previewModal
    		&& ! previewModal.hidden
    	);
    };
    
    /**
     * Open the full-size campaign preview.
     *
     * The existing server-rendered preview stage is moved into the modal rather
     * than cloned. This preserves unsaved live-preview state and avoids
     * maintaining a second campaign rendering implementation.
     *
     * @return {void}
     */
    const openPreviewModal = () => {
    
    	if (
    		! previewModal
    		|| ! previewModalContent
    	) {
    		return;
    	}
    
    	previewStage = builder.querySelector(
    		'.rayslead-campaign-preview-stage'
    	);
    
    	if ( ! previewStage ) {
    		return;
    	}
    
    	if ( isPreviewModalOpen() ) {
    		return;
    	}
    
    	if ( ! previewStage.parentNode ) {
        	return;
        }
        
        previewReturnFocus = document.activeElement;

        /*
         * Remember whether this element originally used the Campaign Builder
         * preview-stage class.
         */
        previewStageHadBuilderClass = previewStage.classList.contains(
        	'rayslead-campaign-preview-stage'
        );
        
        /*
         * Remove builder-only preview presentation while the campaign is shown
         * full-size. This allows the actual campaign/theme stylesheet to control
         * its live appearance.
         */
        previewStage.classList.remove(
        	'rayslead-campaign-preview-stage'
        );
        
        previewStage.classList.add(
        	'rayslead-campaign-live-preview'
        );

        /*
         * Render the campaign at its exact assigned Template Width.
         *
         * Without this explicit stage width, the moved flex item can
         * shrink-to-fit and make a 700px campaign appear around 515px.
         */
        previewStageOriginalWidth = previewStage.style.width;
        const previewCampaign = previewStage.querySelector(
        	'.rayslead-campaign'
        );

        const previewInner = previewStage.querySelector(
        	'.rayslead-campaign__inner'
        );

        let assignedWidth = 680;

        if ( previewCampaign ) {
        	const declaredWidth = window
        		.getComputedStyle( previewCampaign )
        		.getPropertyValue( '--rayslead-campaign-width' );

        	const parsedWidth = Number.parseInt(
        		declaredWidth,
        		10
        	);

        	if ( ! Number.isNaN( parsedWidth ) ) {
        		assignedWidth = parsedWidth;
        	}
        } else if ( previewInner ) {
        	assignedWidth = Math.round(
        		previewInner.getBoundingClientRect().width
        	);
        }

        previewStage.style.width = `${ assignedWidth }px`;
        previewStage.style.maxWidth = 'none';
        previewStage.style.flex = '0 0 auto';

/*
         * Preserve the exact original location of the live preview.
         */
        previewStagePlaceholder = document.createComment(
        	'rayslead-campaign-preview-stage'
        );
        
        previewStage.parentNode.insertBefore(
        	previewStagePlaceholder,
        	previewStage
        );
    
    	/*
    	 * Move the actual rendered campaign into the lightbox.
    	 */
    	previewModalContent.appendChild(
    		previewStage
    	);
    
    	previewModal.hidden = false;
    
    	previewModal.setAttribute(
    		'aria-hidden',
    		'false'
    	);
    
    	document.body.classList.add(
    		'rayslead-builder-preview-modal-open'
    	);
    
    	if ( previewModalClose ) {
    		previewModalClose.focus();
    	}
    
    	builder.dispatchEvent(
    		new CustomEvent( 'rayslead:preview-modal-opened' )
    	);
    };
    
    /**
     * Determine whether clicking outside the rendered campaign should close
     * the full-size Preview.
     *
     * Reads the current Campaign Builder checkbox live, so saving is not
     * required. This behavior applies only to Popup campaigns.
     *
     * @return {boolean} Whether outside-click closing is enabled.
     */
    const shouldClosePreviewOnOverlay = () => {

    	if (
    		! closeOnOverlayField
    		|| ! closeOnOverlayField.checked
    	) {
    		return false;
    	}

    	if (
    		displayTypeField
    		&& 'popup' !== displayTypeField.value
    	) {
    		return false;
    	}

    	return true;
    };

    /**
     * Close the full-size campaign preview.
     *
     * The rendered campaign is returned to its original location inside the
     * Campaign Builder preview canvas.
     *
     * @return {void}
     */
    const closePreviewModal = () => {
    
    	if (
    		! previewModal
    		|| ! isPreviewModalOpen()
    	) {
    		return;
    	}
    
    	/*
    	 * Restore the real preview stage to its original builder location.
    	 */
    	if (
        	previewStage
        	&& previewStagePlaceholder
        	&& previewStagePlaceholder.parentNode
        ) {
        
        	/*
        	 * Restore the builder preview class before putting the rendered
        	 * campaign back into the editor.
        	 */
        	previewStage.classList.remove(
        		'rayslead-campaign-live-preview'
        	);

        	previewStage.style.width = previewStageOriginalWidth;
        	previewStage.style.maxWidth = '';
        	previewStage.style.flex = '';

        
        	if ( previewStageHadBuilderClass ) {
        		previewStage.classList.add(
        			'rayslead-campaign-preview-stage'
        		);
        	}
        
        	previewStagePlaceholder.parentNode.insertBefore(
        		previewStage,
        		previewStagePlaceholder
        	);
        
        	previewStagePlaceholder.remove();
        }
    
    	previewStagePlaceholder = null;
    	previewStage = null;
    	previewStageHadBuilderClass = false;
    
    	previewModal.hidden = true;
    
    	previewModal.setAttribute(
    		'aria-hidden',
    		'true'
    	);
    
    	document.body.classList.remove(
    		'rayslead-builder-preview-modal-open'
    	);
    
    	if (
    		previewReturnFocus
    		&& 'function' === typeof previewReturnFocus.focus
    	) {
    		previewReturnFocus.focus();
    	}
    
    	previewReturnFocus = null;
    
    	builder.dispatchEvent(
    		new CustomEvent( 'rayslead:preview-modal-closed' )
    	);
    };

	/**
	 * Validate the currently visible builder step.
	 *
	 * Native browser validation is reused where possible so required fields,
	 * URLs, numbers, and other constraints behave consistently with normal
	 * WordPress forms.
	 *
	 * @param {string} step Step identifier.
	 * @return {boolean} Whether the step is valid.
	 */
	const validateStep = ( step ) => {

		const panel = getPanel( step );

		if ( ! panel ) {
			return true;
		}

		/*
		 * Validate only enabled controls in the current panel.
		 *
		 * Disabled Pro controls and controls belonging to other hidden steps
		 * are intentionally ignored.
		 */
		const fields = Array.from(
			panel.querySelectorAll(
				'input:not([disabled]), select:not([disabled]), textarea:not([disabled])'
			)
		);

		for ( const field of fields ) {

			if ( ! field.checkValidity() ) {

				/*
				 * Let the browser display its normal validation feedback.
				 */
				field.reportValidity();

				/*
				 * Bring the invalid field into view and focus it so the user
				 * can immediately correct the issue.
				 */
				field.scrollIntoView( {
					behavior: 'smooth',
					block: 'center',
				} );

				field.focus( {
					preventScroll: true,
				} );

				return false;
			}
		}

		return true;
	};

	/**
	 * Update the Back and Next controls for the active step.
	 *
	 * @return {void}
	 */
	const updateFooterNavigation = () => {

		const currentIndex = steps.indexOf( currentStep );

		if ( backButton ) {
			backButton.disabled = currentIndex <= 0;
		}

		if ( ! nextButton ) {
			return;
		}

		/*
		 * The Review step is the end of the navigation sequence.
		 *
		 * Saving/publishing is handled through the campaign form rather than
		 * navigating beyond the final step.
		 */
		if ( currentIndex >= steps.length - 1 ) {
			nextButton.hidden = true;
			return;
		}

		nextButton.hidden = false;

		/*
		 * Give the transition into Review a more descriptive label while
		 * retaining a simple Next label on earlier steps.
		 */
		const nextStep = steps[ currentIndex + 1 ];

		nextButton.textContent = 'review' === nextStep
			? ( window.raysleadBuilderI18n?.review || 'Review' )
			: ( window.raysleadBuilderI18n?.next || 'Next' );
	};

	/**
	 * Update all navigation buttons to reflect the active step.
	 *
	 * @return {void}
	 */
	const updateStepButtons = () => {

		stepButtons.forEach( ( button ) => {

			const step = button.dataset.raysleadBuilderStep;
			const isActive = step === currentStep;

			button.classList.toggle(
				'is-active',
				isActive
			);

			if ( isActive ) {
				button.setAttribute(
					'aria-current',
					'step'
				);
			} else {
				button.removeAttribute(
					'aria-current'
				);
			}
		} );
	};

	/**
	 * Show the current panel and hide every other builder panel.
	 *
	 * @return {void}
	 */
	const updatePanels = () => {

		panels.forEach( ( panel ) => {

			const step = panel.dataset.raysleadBuilderPanel;
			const isActive = step === currentStep;

			panel.hidden = ! isActive;

			panel.classList.toggle(
				'is-active',
				isActive
			);
		} );
	};

	/**
	 * Synchronize the current builder step with the URL.
	 *
	 * A hash such as #content or #design makes refreshes and browser
	 * Back/Forward navigation much more predictable.
	 *
	 * @param {string} step Step identifier.
	 * @param {boolean} replace Whether the current history entry is replaced.
	 * @return {void}
	 */
	const updateUrl = (
		step,
		replace = false
	) => {

		const url = new URL(
			window.location.href
		);

		url.hash = step;

		if ( replace ) {

			window.history.replaceState(
				{
					raysleadBuilderStep: step,
				},
				'',
				url
			);

			return;
		}

		window.history.pushState(
			{
				raysleadBuilderStep: step,
			},
			'',
			url
		);
	};

	/**
	 * Activate a Campaign Builder step.
	 *
	 * @param {string} step Step identifier.
	 * @param {Object} options Navigation options.
	 * @param {boolean} options.updateHistory Whether the URL should update.
	 * @param {boolean} options.replaceHistory Whether history should replace.
	 * @param {boolean} options.focusNavigation Whether the step tab is focused.
	 * @return {void}
	 */
	const activateStep = (
		step,
		{
			updateHistory = true,
			replaceHistory = false,
			focusNavigation = false,
		} = {}
	) => {

		if ( ! isValidStep( step ) ) {
			return;
		}

		currentStep = step;

		updatePanels();
		updateStepButtons();
		updateFooterNavigation();

		if ( updateHistory ) {
			updateUrl(
				step,
				replaceHistory
			);
		}

		/*
		 * Keep the left editor workspace at a predictable position after
		 * changing slides.
		 */
		const controls = builder.querySelector(
			'.rayslead-builder-controls'
		);

		if ( controls ) {
			controls.scrollTo( {
				top: 0,
				behavior: 'smooth',
			} );
		}

		/*
		 * Keyboard-driven navigation returns focus to the active step tab.
		 */
		if ( focusNavigation ) {

			const button = getStepButton( step );

			if ( button ) {
				button.focus();
			}
		}

		/*
		 * Notify future Campaign Builder modules that the active step changed.
		 *
		 * Preview, analytics, autosave, or other modules can listen for this
		 * event without becoming coupled to the navigation implementation.
		 */
		builder.dispatchEvent(
			new CustomEvent( 'rayslead:builder-step-changed', {
				detail: {
					step,
					index: steps.indexOf( step ),
				},
			} )
		);
	};

	/**
	 * Navigate to the next Campaign Builder step.
	 *
	 * @return {void}
	 */
	const goNext = () => {

		const currentIndex = steps.indexOf(
			currentStep
		);

		if (
			currentIndex < 0
			|| currentIndex >= steps.length - 1
		) {
			return;
		}

		/*
		 * Do not allow the user to advance when the current step contains an
		 * invalid required field.
		 */
		if ( ! validateStep( currentStep ) ) {
			return;
		}

		activateStep(
			steps[ currentIndex + 1 ]
		);
	};

	/**
	 * Navigate to the previous Campaign Builder step.
	 *
	 * Going backward does not require validation because users must always be
	 * able to return and change earlier customization choices.
	 *
	 * @return {void}
	 */
	const goBack = () => {

		const currentIndex = steps.indexOf(
			currentStep
		);

		if ( currentIndex <= 0 ) {
			return;
		}

		activateStep(
			steps[ currentIndex - 1 ]
		);
	};

	/**
	 * Resolve the initial step from the current URL.
	 *
	 * @return {string} Initial Campaign Builder step.
	 */
	const getInitialStep = () => {

		const hash = window.location.hash
			.replace( '#', '' )
			.trim()
			.toLowerCase();

		if ( isValidStep( hash ) ) {
			return hash;
		}

		return steps[ 0 ];
	};

	/**
	 * Activate a preview device.
	 *
	 * @param {string} device Device identifier.
	 * @return {void}
	 */
	const activatePreviewDevice = ( device ) => {

		if ( ! device ) {
			return;
		}

		deviceButtons.forEach( ( button ) => {

			const buttonDevice = button.dataset.raysleadPreviewDevice;
			const isActive = buttonDevice === device;

			button.classList.toggle(
				'is-active',
				isActive
			);

			button.setAttribute(
				'aria-pressed',
				isActive ? 'true' : 'false'
			);
		} );

		if ( previewCanvas ) {
			previewCanvas.dataset.raysleadPreviewDevice = device;
		}

		/*
		 * Notify the preview module that the selected viewport changed.
		 */
		builder.dispatchEvent(
			new CustomEvent( 'rayslead:preview-device-changed', {
				detail: {
					device,
				},
			} )
		);
	};

	/*
	 * Allow direct navigation through the step buttons.
	 */
	stepButtons.forEach( ( button ) => {

		button.addEventListener( 'click', () => {

			const step = button.dataset.raysleadBuilderStep;

			if (
				! step
				|| step === currentStep
			) {
				return;
			}

			/*
			 * Moving forward through a navigation tab should respect validation
			 * on the current step. Moving backward is always allowed.
			 */
			const currentIndex = steps.indexOf(
				currentStep
			);

			const requestedIndex = steps.indexOf(
				step
			);

			if (
				requestedIndex > currentIndex
				&& ! validateStep( currentStep )
			) {
				return;
			}

			activateStep( step );
		} );
	} );

	/*
	 * Connect the persistent Back and Next controls.
	 */
	if ( backButton ) {

		backButton.addEventListener(
			'click',
			goBack
		);
	}

	if ( nextButton ) {

		nextButton.addEventListener(
			'click',
			goNext
		);
	}

	/*
     * Toggle Campaign Builder fullscreen mode.
     *
     * Fullscreen hides WordPress and Ray's Lead Capture admin chrome and uses
     * the browser Fullscreen API when supported.
     */
    if ( fullscreenToggle ) {
    
    	fullscreenToggle.addEventListener( 'click', async () => {
    
    		await setFullscreen(
    			! isFullscreen()
    		);
    	} );
    }
	
	/*
     * Open the full-size campaign preview.
     */
    if ( previewOpenButton ) {
    
    	previewOpenButton.addEventListener(
    		'click',
    		openPreviewModal
    	);
    }
    
    /*
     * Allow Escape to close the full-size preview.
     */
    document.addEventListener( 'keydown', ( event ) => {
    
    	if (
    		'Escape' !== event.key
    		|| ! isPreviewModalOpen()
    	) {
    		return;
    	}
    
    	event.preventDefault();
    
    	closePreviewModal();
    } );
    
    /*
     * Prevent campaign forms and submit controls inside the preview lightbox
     * from submitting while the user is testing the campaign.
     *
     * The preview remains visually interactive without creating campaign
     * submissions or accidentally submitting the Campaign Editor itself.
     */
    if ( previewModal ) {
    
    	previewModal.addEventListener(
    		'submit',
    		( event ) => {
    
    			event.preventDefault();
    			event.stopPropagation();
    
    		},
    		true
    	);
    
    	previewModal.addEventListener(
    		'click',
    		( event ) => {
    
    			const submitControl = event.target.closest(
    				'button[type="submit"], input[type="submit"]'
    			);
    
    			if ( ! submitControl ) {
    				return;
    			}
    
    			event.preventDefault();
    			event.stopPropagation();
    
    		},
    		true
    	);
    }
    
    /*
     * Close the preview using its dedicated close control.
     */
    if ( previewModalClose ) {
    
    	previewModalClose.addEventListener(
    		'click',
    		closePreviewModal
    	);
    }
    
    /*
     * Mirror "Allow visitors to close the popup by clicking outside."
     *
     * The full-preview content layer spans most of the lightbox. A click that
     * visually appears to be on the backdrop may therefore land on that
     * content layer instead of the backdrop node itself. Listen on the modal
     * and close only when the click is outside the actual campaign.
     */
    if ( previewModal ) {

    	previewModal.addEventListener(
    		'click',
    		( event ) => {

    			if (
    				! shouldClosePreviewOnOverlay()
    				|| ! isPreviewModalOpen()
    			) {
    				return;
    			}

    			if (
    				previewStage
    				&& previewStage.contains(
    					event.target
    				)
    			) {
    				return;
    			}

    			if (
    				previewModalClose
    				&& previewModalClose.contains(
    					event.target
    				)
    			) {
    				return;
    			}

    			closePreviewModal();
    		}
    	);
    }

    /*
     * Direct backdrop handling remains as a defensive fallback.
     */
    if ( previewModalBackdrop ) {

    	previewModalBackdrop.addEventListener(
    		'click',
    		( event ) => {

    			if ( ! shouldClosePreviewOnOverlay() ) {
    				return;
    			}

    			event.stopPropagation();
    			closePreviewModal();
    		}
    	);
    }


	/*
	 * Add keyboard navigation to the workflow tabs.
	 *
	 * Left/Right arrows move between step navigation buttons without
	 * requiring the mouse.
	 */
	stepButtons.forEach( ( button, index ) => {

		button.addEventListener( 'keydown', ( event ) => {

			let targetIndex = null;

			switch ( event.key ) {

				case 'ArrowLeft':
					targetIndex = Math.max(
						0,
						index - 1
					);
					break;

				case 'ArrowRight':
					targetIndex = Math.min(
						stepButtons.length - 1,
						index + 1
					);
					break;

				case 'Home':
					targetIndex = 0;
					break;

				case 'End':
					targetIndex = stepButtons.length - 1;
					break;

				default:
					return;
			}

			event.preventDefault();

			const targetButton = stepButtons[ targetIndex ];

			if ( targetButton ) {
				targetButton.focus();
			}
		} );
	} );

	/*
	 * Keep browser Back/Forward navigation synchronized with builder steps.
	 */
	window.addEventListener( 'popstate', () => {

		const requestedStep = window.location.hash
			.replace( '#', '' )
			.trim()
			.toLowerCase();

		if ( ! isValidStep( requestedStep ) ) {
			return;
		}

		activateStep(
			requestedStep,
			{
				updateHistory: false,
			}
		);
	} );

	/*
	 * Handle direct hash changes as a fallback for browsers or external links
	 * that update location.hash without using history.pushState().
	 */
	window.addEventListener( 'hashchange', () => {

		const requestedStep = window.location.hash
			.replace( '#', '' )
			.trim()
			.toLowerCase();

		if (
			! isValidStep( requestedStep )
			|| requestedStep === currentStep
		) {
			return;
		}

		activateStep(
			requestedStep,
			{
				updateHistory: false,
			}
		);
	} );

	/*
	 * Track changes inside the campaign form.
	 */
	if ( form ) {

		const markDirty = () => {
			isDirty = true;
		};

		form.addEventListener(
			'input',
			markDirty
		);

		form.addEventListener(
			'change',
			markDirty
		);

		/*
		 * A deliberate form submission should not trigger the unsaved changes
		 * warning while WordPress processes the campaign save request.
		 */
		form.addEventListener( 'submit', () => {
			isDirty = false;
		} );
	}

	/*
	 * Warn users before unintentionally leaving with unsaved customizations.
	 *
	 * Modern browsers display their own standard warning message rather than
	 * custom text.
	 */
	window.addEventListener( 'beforeunload', ( event ) => {

		if ( ! isDirty ) {
			return;
		}

		event.preventDefault();
		event.returnValue = '';
	} );

	/*
	 * Configure Desktop, Tablet, and Mobile preview selection.
	 */
	deviceButtons.forEach( ( button ) => {

		button.addEventListener( 'click', () => {

			const device = button.dataset.raysleadPreviewDevice;

			if ( ! device ) {
				return;
			}

			activatePreviewDevice(
				device
			);
		} );
	} );

	/*
	 * Initialize the preview device state.
	 */
	activatePreviewDevice(
		'desktop'
	);

	/*
     * Initialize fullscreen mode.
     *
     * Browser fullscreen requires a direct user gesture and therefore cannot
     * be restored automatically after a page load. Always begin in normal
     * admin mode and let the user explicitly enter fullscreen.
     */
    document.body.classList.remove(
    	'rayslead-campaign-builder-fullscreen'
    );
    
    document.documentElement.classList.remove(
    	'rayslead-campaign-builder-fullscreen'
    );
    
    updateFullscreenToggle();

	updateBuilderViewportHeight();

	/*
	 * Initialize the builder from the URL hash when possible.
	 *
	 * Replace the current history entry so loading the editor does not create
	 * an unnecessary browser-history item.
	 */
	activateStep(
		getInitialStep(),
		{
			updateHistory: true,
			replaceHistory: true,
		}
	);

} );