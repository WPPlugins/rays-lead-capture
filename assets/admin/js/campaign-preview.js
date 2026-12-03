/**

 * Campaign Builder live preview.

 *

 * Keeps the rendered campaign preview synchronized with Campaign Editor

 * content, media, design, and theme fields without requiring the campaign

 * to be saved.

 *

 * @package RaysLead

 */



document.addEventListener( 'DOMContentLoaded', () => {



	/*

	 * Locate the Campaign Builder and rendered preview.

	 *

	 * Exit immediately when either is unavailable.

	 */

	const builder = document.querySelector(

		'[data-rayslead-campaign-builder]'

	);



	if ( ! builder ) {

		return;

	}



	const preview = builder.querySelector(

		'[data-rayslead-campaign-preview]'

	);



	if ( ! preview ) {

		return;

	}



	/**
	 * Keep embedded forms visual-only inside the Campaign Builder preview.
	 *
	 * The server renders the selected form so its real markup and campaign
	 * theme styling can be inspected. Prevent submission here to avoid test
	 * leads, redirects, or other frontend side effects while editing.
	 */
	preview.addEventListener( 'submit', ( event ) => {
		if ( event.target instanceof HTMLFormElement ) {
			event.preventDefault();
		}
	} );

	/*

	 * Map Campaign Editor content keys to their stable preview component

	 * hooks.

	 *

	 * ComponentRenderer always outputs these hooks, including when the

	 * current component value is empty.

	 */

	const contentSelectors = {

		eyebrow: '[data-rayslead-component="eyebrow"]',

		headline: '[data-rayslead-component="headline"]',
		headline_1: '[data-rayslead-component="headline_1"]',
		headline_2: '[data-rayslead-component="headline_2"]',
		headline_3: '[data-rayslead-component="headline_3"]',

		body: '[data-rayslead-component="body"]',

		offer_label: '[data-rayslead-component="offer_label"]',
		offer_value: '[data-rayslead-component="offer_value"]',

		coupon_label: '[data-rayslead-component="coupon_label"]',
		coupon_code: '[data-rayslead-component="coupon_code"]',

		primary_cta: '[data-rayslead-component="primary_cta"]',
		secondary_cta: '[data-rayslead-component="secondary_cta"]',

		fine_print: '[data-rayslead-component="fine_print"]',

		feature_1: '[data-rayslead-component="feature_1"]',
		feature_2: '[data-rayslead-component="feature_2"]',
		feature_3: '[data-rayslead-component="feature_3"]',
		feature_4: '[data-rayslead-component="feature_4"]',

	};



	/**

	 * Safely determine whether an element should be visually hidden.

	 *

	 * @param {HTMLElement|null} element Target element.

	 * @param {string} value Current field value.

	 * @return {void}

	 */

	const updateFontSize = ( key ) => {
		const field = builder.querySelector( '[data-rayslead-font-size="' + key + '"]' );
		const component = preview.querySelector( '[data-rayslead-component="' + key + '"]' );
		if ( ! field || ! component ) {
			return;
		}
		// Offer Value is rendered inside a dedicated span whose theme font
		// size overrides the outer wrapper's inherited font size.
		const target = 'offer_value' === key
			? ( component.querySelector( '.rayslead-campaign__offer-value, .rayslead-template__offer-value' ) || component )
			: component;
		const text = field.value.trim();
		const value = Number( text );
		const valid = text && Number.isInteger( value ) && value >= 10 && value <= 96;
		const bodyParagraphs = 'body' === key ? target.querySelectorAll( 'p' ) : [];
		if ( valid ) {
			target.style.setProperty( 'font-size', value + 'px', 'important' );
			target.style.setProperty( 'min-height', '0' );
			target.style.setProperty( 'overflow-wrap', 'anywhere' );
		} else {
			target.style.removeProperty( 'font-size' );
			target.style.removeProperty( 'min-height' );
			target.style.removeProperty( 'overflow-wrap' );
		}
		// A theme may set the font size on Body Copy paragraphs directly.
		bodyParagraphs.forEach( ( paragraph ) => {
			if ( valid ) {
				paragraph.style.setProperty( 'font-size', value + 'px', 'important' );
			} else {
				paragraph.style.removeProperty( 'font-size' );
			}
		} );
	};

	/**
	 * Synchronize the slider with its saved font-size field.
	 * A blank saved field means "theme default" even if the slider
	 * shows a useful starting position.
	 *
	 * @param {HTMLElement} control Typography control element.
	 * @return {void}
	 */
	const updateTypographyDisplay = ( control ) => {
		const field = control.querySelector( '[data-rayslead-font-size]' );
		const output = control.querySelector( '[data-rayslead-type-value]' );
		if ( ! field || ! output ) {
			return;
		}
		output.textContent = '' === field.value
			? 'Theme default'
			: field.value + ' px';
	};

	builder.addEventListener( 'input', ( event ) => {
		if ( ! event.target.matches( '[data-rayslead-type-slider]' ) ) {
			return;
		}

		const control = event.target.closest( '[data-rayslead-type-control]' );
		if ( ! control ) {
			return;
		}

		const field = control.querySelector( '[data-rayslead-font-size]' );
		if ( ! field ) {
			return;
		}

		field.value = event.target.value;
		updateTypographyDisplay( control );
		field.dispatchEvent( new Event( 'input', { bubbles: true } ) );
	} );

	const synchronizeFontSizes = () => {
		builder.querySelectorAll( '[data-rayslead-font-size]' ).forEach( ( field ) => {
			updateFontSize( field.dataset.raysleadFontSize );
		} );
	};

	builder.addEventListener( 'input', ( event ) => {
		if ( event.target.matches( '[data-rayslead-font-size]' ) ) {
			updateFontSize( event.target.dataset.raysleadFontSize );
			const control = event.target.closest( '[data-rayslead-type-control]' );
			if ( control ) {
				updateTypographyDisplay( control );
			}
		}
	} );

	builder.addEventListener( 'click', ( event ) => {
		const reset = event.target.closest( '[data-rayslead-type-reset]' );
		if ( ! reset ) {
			return;
		}
		const field = builder.querySelector( '[data-rayslead-font-size="' + reset.dataset.raysleadTypeReset + '"]' );
		if ( field ) {
			field.value = '';
			field.dispatchEvent( new Event( 'input', { bubbles: true } ) );
		}
	} );

	synchronizeFontSizes();
	builder.addEventListener( 'rayslead:preview-style-loaded', synchronizeFontSizes );

	const updateVisibility = ( element, value ) => {



		if ( ! element ) {

			return;

		}



		element.hidden = '' === value.trim();

	};



	/**

	 * Update a text-based preview component.

	 *

	 * Components such as offer value and coupon code contain an internal

	 * span, while simpler components store text directly on their component

	 * element.

	 *

	 * @param {string} key Content key.

	 * @param {string} value Submitted editor value.

	 * @return {void}

	 */

	const updateTextComponent = ( key, value ) => {



		const selector = contentSelectors[ key ];



		if ( ! selector ) {

			return;

		}



		const component = preview.querySelector(

			selector

		);



		if ( ! component ) {

			return;

		}



		/*

		 * Preserve structural wrapper markup for components that contain

		 * their visible text inside a dedicated child element.

		 */

		let textTarget = component;



		if ( 'offer_value' === key ) {

			textTarget = component.querySelector(

				'.rayslead-template__offer-value, .rayslead-campaign__offer-value'

			) || component;

		}



		if ( 'coupon_code' === key ) {

			textTarget = component.querySelector(

				'.rayslead-template__coupon-code, .rayslead-campaign__coupon-code'

			) || component;

		}



		if ( 'coupon_label' === key ) {

			textTarget = component.querySelector(

				'.rayslead-template__coupon-label'

			) || component;

		}



		if ( ! textTarget ) {

			return;

		}



		if (
			'headline' === key &&
			'last-two' === component.dataset.raysleadHeadlineSplit
		) {

			const words = value.trim().split( /\s+/ ).filter( Boolean );
			const accentWords = words.length >= 4 ? words.splice( -2 ) : [];
			const primary = component.querySelector(
				'.rayslead-campaign__headline-primary'
			);
			let accent = component.querySelector(
				'.rayslead-campaign__headline-accent'
			);

			if ( primary ) {

				primary.textContent = accentWords.length
					? words.join( ' ' )
					: value;

			}

			if ( accentWords.length ) {

				if ( ! accent ) {

					accent = document.createElement( 'span' );
					accent.className = 'rayslead-campaign__headline-accent';
					component.appendChild( accent );

				}

				accent.textContent = accentWords.join( ' ' );
				accent.hidden = false;

			} else if ( accent ) {

				accent.textContent = '';
				accent.hidden = true;

			}

		} else {

			textTarget.textContent = value;

		}



		/*

		 * Hide the complete component wrapper when empty so it cannot leave

		 * unwanted spacing behind in the template layout.

		 */

		component.hidden = '' === value.trim();

		if ( key.startsWith( 'feature_' ) ) {

			const features = component.closest(
				'[data-rayslead-component="features"]'
			);

			if ( features ) {

				const featureItems = features.querySelectorAll(
					'[data-rayslead-component^="feature_"]'
				);

				features.hidden = ! Array.from( featureItems ).some(
					( item ) => '' !== item.textContent.trim()
				);

			}

		}



		if (
			'headline_1' === key ||
			'headline_2' === key ||
			'headline_3' === key
		) {

			const headline = component.closest(
				'[data-rayslead-component="headline"]'
			);

			if ( headline ) {

				const parts = headline.querySelectorAll(
					'[data-rayslead-component^="headline_"]'
				);

				headline.hidden = ! Array.from( parts ).some(
					( part ) => '' !== part.textContent.trim()
				);

			}

		}

	};



	/**

	 * Update body copy in the preview.

	 *

	 * The frontend renderer uses wpautop(), so this lightweight client-side

	 * conversion preserves basic paragraph breaks while the user is typing.

	 * Final saved rendering still goes through the PHP TemplateRenderer.

	 *

	 * @param {string} value Body content.

	 * @return {void}

	 */

	const updateBodyComponent = ( value ) => {



		const element = preview.querySelector(

			'[data-rayslead-component="body"]'

		);



		if ( ! element ) {

			return;

		}



		const normalized = value

			.trim()

			.replace( /\r\n/g, '\n' );



		if ( '' === normalized ) {

			element.replaceChildren();

			element.hidden = true;



			return;

		}



		/*
		 * Graphics-based templates may intentionally use a paragraph element
		 * for body copy. Preserve that supplied structure instead of inserting
		 * nested paragraph elements.
		 */
		if ( 'P' === element.tagName ) {

			element.textContent = normalized.replace(
				/\n+/g,
				' '
			);

			element.hidden = false;

			return;
		}



		/*

		 * Convert blank-line-separated blocks into paragraph elements.

		 *

		 * Text nodes are created through textContent to avoid injecting HTML

		 * from editor input into wp-admin.

		 */

		element.replaceChildren();



		const blocks = normalized

			.split( /\n{2,}/ )

			.map( ( block ) => block.trim() )

			.filter( Boolean );



		blocks.forEach( ( block ) => {



			const paragraph = document.createElement( 'p' );



			paragraph.textContent = block.replace(

				/\n/g,

				' '

			);



			element.appendChild(

				paragraph

			);

		} );



		element.hidden = false;

	};



	/**

	 * Update fine-print content.

	 *

	 * Fine print is treated as plain text in live preview for safety.

	 * Saved output continues to use the PHP renderer.

	 *

	 * @param {string} value Fine-print content.

	 * @return {void}

	 */

	const updateFinePrintComponent = ( value ) => {



		const element = preview.querySelector(

			'[data-rayslead-component="fine_print"]'

		);



		if ( ! element ) {

			return;

		}



		element.textContent = value;



		updateVisibility(

			element,

			value

		);

	};



	/**

	 * Update a template content field in the preview.

	 *

	 * @param {HTMLInputElement|HTMLTextAreaElement} field Editor field.

	 * @return {void}

	 */

	const updateContentField = ( field ) => {



		const match = field.name.match(

			/^template\[content\]\[([a-z0-9_-]+)\]$/

		);



		if ( ! match ) {

			return;

		}



		const key = match[ 1 ];

		const value = field.value || '';



		if ( 'body' === key ) {

			updateBodyComponent(

				value

			);

			// Reapply the override after body paragraphs are rebuilt.
			updateFontSize( 'body' );

			return;

		}



		if ( 'fine_print' === key ) {

			updateFinePrintComponent(

				value

			);



			return;

		}



		updateTextComponent(

			key,

			value

		);

	};



	/**

	 * Update the preview image alternative text.

	 *

	 * @return {void}

	 */

	const updateImageAlt = () => {



		const altField = builder.querySelector(

			'[data-rayslead-media-alt]'

		);



		const image = preview.querySelector(

			'.rayslead-campaign__image'

		);



		if (

			! altField

			|| ! image

		) {

			return;

		}



		image.alt = altField.value || '';

	};



	/**

	 * Update the preview image after Media Library selection.

	 *

	 * The existing media integration updates the editor-side preview image.

	 * This function mirrors that image into the actual campaign preview while

	 * preserving the stable media wrapper generated by ComponentRenderer.

	 *

	 * @return {void}

	 */

	const updatePreviewImage = () => {



		const mediaField = builder.querySelector(

			'[data-rayslead-media-field]'

		);



		if ( ! mediaField ) {

			return;

		}



		/*

		 * Resolve the editor-side image preview and attachment ID.

		 */

		const editorImage = mediaField.querySelector(

			'[data-rayslead-media-image]'

		);



		const imageIdField = mediaField.querySelector(

			'[data-rayslead-media-id]'

		);



		if ( ! imageIdField ) {

			return;

		}



		const imageId = Number.parseInt(

			imageIdField.value || '0',

			10

		);



		/*

		 * ComponentRenderer always provides this media wrapper, including

		 * when the template currently has no selected image.

		 */

		const mediaWrapper = preview.querySelector(

			'[data-rayslead-component="image"]'

		);



		if ( ! mediaWrapper ) {

			return;

		}



		/*

		 * When the campaign image has been removed, keep the stable wrapper

		 * in place but clear and hide it.

		 *

		 * Keeping the wrapper allows another image to be selected later

		 * without requiring JavaScript to reconstruct template layout markup.

		 */

		if (

			! imageId

			|| ! editorImage

			|| ! editorImage.src

		) {

			mediaWrapper.replaceChildren();

			mediaWrapper.hidden = true;



			return;

		}



		/*

		 * Reuse the existing campaign image when possible.

		 */

		let previewImage = mediaWrapper.querySelector(

			'.rayslead-campaign__image'

		);



		/*

		 * If the campaign was initially rendered without an image, create

		 * only the image element. The PHP renderer already owns the media

		 * wrapper and its position within the template layout.

		 */

		if ( ! previewImage ) {

			previewImage = document.createElement( 'img' );

			previewImage.className = 'rayslead-campaign__image';



			mediaWrapper.appendChild(

				previewImage

			);

		}



		/*

		 * Mirror the selected Media Library image into the campaign preview.

		 */

		previewImage.src = editorImage.src;



		/*

		 * Ensure the component becomes visible after an image is selected.

		 */

		mediaWrapper.hidden = false;



		/*

		 * Synchronize accessibility text after the image element exists.

		 */

		updateImageAlt();

	};



	/**

	 * Update the theme identifier stored on the preview wrapper.

	 *

	 * The campaign-style-loader.js module listens for the dispatched event

	 * and swaps the active built-in theme stylesheet.

	 *

	 * @return {void}

	 */

	/**
	 * Initialize the categorized theme browser.
	 *
	 * The theme browser writes the selected style ID to a canonical hidden input.
	 * The accordion is generated directly from the registered styles, so there
	 * is no duplicate select/option theme list to maintain.
	 *
	 * @return {void}
	 */
	const initializeThemeBrowser = () => {

		const browser = builder.querySelector(
			'[data-rayslead-theme-browser]'
		);

		const styleField = builder.querySelector(
			'#rayslead-template-style'
		);

		if ( ! browser || ! styleField ) {
			return;
		}

		const searchField = browser.querySelector(
			'[data-rayslead-theme-search]'
		);

		const currentName = browser.querySelector(
			'[data-rayslead-theme-current]'
		);

		const emptyState = browser.querySelector(
			'[data-rayslead-theme-empty]'
		);

		const groups = Array.from(
			browser.querySelectorAll(
				'[data-rayslead-theme-group]'
			)
		);

		const options = Array.from(
			browser.querySelectorAll(
				'[data-rayslead-theme-option]'
			)
		);

		const summary = builder.querySelector(
			'[data-rayslead-selected-style-summary]'
		);

		const summaryName = builder.querySelector(
			'[data-rayslead-selected-style-name]'
		);

		const summaryMeta = builder.querySelector(
			'[data-rayslead-selected-style-meta]'
		);

		const summaryDescription = builder.querySelector(
			'[data-rayslead-selected-style-description]'
		);

		const setGroupOpen = ( group, open ) => {

			const toggle = group.querySelector(
				'[data-rayslead-theme-group-toggle]'
			);

			const panel = group.querySelector(
				'[data-rayslead-theme-group-panel]'
			);

			group.classList.toggle( 'is-open', open );

			if ( toggle ) {
				toggle.setAttribute(
					'aria-expanded',
					open ? 'true' : 'false'
				);
			}

			if ( panel ) {
				panel.hidden = ! open;
			}
		};

		const closeOtherGroups = ( exceptGroup = null ) => {

			groups.forEach( ( group ) => {

				if ( group !== exceptGroup ) {
					setGroupOpen( group, false );
				}
			} );
		};

		const updateThemeSummary = ( option ) => {

			const styleName = option.dataset.styleName || '';
			const category = option.dataset.styleCategory || '';
			const badge = option.dataset.styleBadge || '';
			const description = option.dataset.styleDescription || '';

			if ( currentName ) {
				currentName.textContent = styleName;
			}

			if ( ! summary ) {
				return;
			}

			const hasSummary = Boolean(
				category
				|| badge
				|| description
			);

			summary.hidden = ! hasSummary;

			if ( summaryName ) {
				summaryName.textContent = styleName;
				summaryName.hidden = ! styleName;
			}

			if ( summaryMeta ) {

				const meta = [];

				if ( category ) {
					meta.push( category );
				}

				if ( badge ) {
					meta.push(
						badge.charAt( 0 ).toUpperCase()
							+ badge.slice( 1 )
					);
				}

				summaryMeta.textContent = meta.join( ' • ' );
				summaryMeta.hidden = 0 === meta.length;
			}

			if ( summaryDescription ) {
				summaryDescription.textContent = description;
				summaryDescription.hidden = ! description;
			}
		};

		/**
		 * Scroll the active theme into view inside the theme browser.
		 *
		 * The selected category is opened before measuring the option so the
		 * browser can center the actual active theme rather than only its group.
		 * An active search is left untouched because scrolling to a hidden
		 * selection would conflict with the user's current filter.
		 *
		 * @param {ScrollBehavior} behavior Scroll behavior.
		 * @return {void}
		 */
		const scrollSelectedThemeIntoView = ( behavior = 'smooth' ) => {

			if (
				searchField
				&& searchField.value.trim()
			) {
				return;
			}

			const selectedValue = styleField.value || '';

			if ( ! selectedValue ) {
				return;
			}

			const selectedOption = options.find(
				( option ) => (
					( option.dataset.styleId || '' )
					=== selectedValue
				)
			);

			if ( ! selectedOption ) {
				return;
			}

			const selectedGroup = selectedOption.closest(
				'[data-rayslead-theme-group]'
			);

			if ( selectedGroup ) {
				closeOtherGroups( selectedGroup );
				setGroupOpen( selectedGroup, true );
			}

			const groupsContainer = browser.querySelector(
				'.rayslead-theme-browser__groups'
			);

			if ( ! groupsContainer ) {
				return;
			}

			/*
			 * Wait until the accordion panel has been painted before measuring.
			 * This keeps the scroll target accurate when the active category was
			 * previously collapsed.
			 */
			window.requestAnimationFrame( () => {

				window.requestAnimationFrame( () => {

					const containerRect = groupsContainer.getBoundingClientRect();
					const optionRect = selectedOption.getBoundingClientRect();

					const targetTop = groupsContainer.scrollTop
						+ ( optionRect.top - containerRect.top )
						- (
							groupsContainer.clientHeight
							- optionRect.height
						) / 2;

					groupsContainer.scrollTo( {
						top: Math.max( 0, targetTop ),
						behavior,
					} );
				} );
			} );
		};

		const synchronizeThemeSelection = () => {

			const selectedValue = styleField.value || '';

			const selectedOption = options.find(
				( option ) => (
					( option.dataset.styleId || '' )
					=== selectedValue
				)
			);

			options.forEach( ( option ) => {

				const isSelected = option === selectedOption;

				option.classList.toggle(
					'is-selected',
					isSelected
				);

				option.setAttribute(
					'aria-pressed',
					isSelected ? 'true' : 'false'
				);
			} );

			if ( selectedOption ) {

				updateThemeSummary( selectedOption );

				const selectedGroup = selectedOption.closest(
					'[data-rayslead-theme-group]'
				);

				if (
					selectedGroup
					&& ! (
						searchField
						&& searchField.value.trim()
					)
				) {
					closeOtherGroups( selectedGroup );
					setGroupOpen( selectedGroup, true );
				}
			}
		};

		groups.forEach( ( group ) => {

			const toggle = group.querySelector(
				'[data-rayslead-theme-group-toggle]'
			);

			if ( ! toggle ) {
				return;
			}

			toggle.addEventListener(
				'click',
				() => {

					const isOpen = 'true' === toggle.getAttribute(
						'aria-expanded'
					);

					closeOtherGroups( group );
					setGroupOpen( group, ! isOpen );
				}
			);
		} );

		options.forEach( ( option ) => {

			option.addEventListener(
				'click',
				() => {

					styleField.value = option.dataset.styleId || '';

					styleField.dispatchEvent(
						new Event(
							'change',
							{
								bubbles: true,
							}
						)
					);

					synchronizeThemeSelection();
				}
			);
		} );

		if ( searchField ) {

			searchField.addEventListener(
				'input',
				() => {

					const query = searchField.value
						.trim()
						.toLocaleLowerCase();

					let visibleOptions = 0;

					options.forEach( ( option ) => {

						const isDefault = option.classList.contains(
							'rayslead-theme-option--default'
						);

						if ( isDefault ) {
							option.hidden = Boolean( query );
							return;
						}

						const searchableText = [
							option.dataset.styleName || '',
							option.dataset.styleCategory || '',
							option.dataset.styleDescription || '',
						]
							.join( ' ' )
							.toLocaleLowerCase();

						const isMatch = ! query
							|| searchableText.includes( query );

						option.hidden = ! isMatch;

						if ( isMatch ) {
							visibleOptions++;
						}
					} );

					groups.forEach( ( group ) => {

						const matchingOptions = Array.from(
							group.querySelectorAll(
								'[data-rayslead-theme-option]'
							)
						).filter(
							( option ) => ! option.hidden
						);

						group.hidden = 0 === matchingOptions.length;

						if ( query && matchingOptions.length ) {
							setGroupOpen( group, true );
						} else if ( query ) {
							setGroupOpen( group, false );
						}
					} );

					if ( emptyState ) {
						emptyState.hidden = 0 !== visibleOptions;
					}

					if ( ! query ) {

						groups.forEach( ( group ) => {
							group.hidden = false;
						} );

						if ( emptyState ) {
							emptyState.hidden = true;
						}

						synchronizeThemeSelection();
					}
				}
			);
		}

		styleField.addEventListener(
			'change',
			synchronizeThemeSelection
		);

		/*
		 * When the user enters Select Theme, take them directly to the active
		 * theme instead of leaving the long theme list at its previous position.
		 */
		builder.addEventListener(
			'rayslead:builder-step-changed',
			( event ) => {

				if (
					! event.detail
					|| 'colors' !== event.detail.step
				) {
					return;
				}

				synchronizeThemeSelection();
				scrollSelectedThemeIntoView();
			}
		);

		synchronizeThemeSelection();

		/*
		 * Also handle direct page loads such as URLs ending in #colors.
		 */
		const colorsPanel = builder.querySelector(
			'[data-rayslead-builder-panel="colors"]'
		);

		if (
			colorsPanel
			&& ! colorsPanel.hidden
		) {
			scrollSelectedThemeIntoView( 'auto' );
		}
	};


	const updateStyleIdentifier = () => {



		const styleField = builder.querySelector(

			'#rayslead-template-style'

		);



		if ( ! styleField ) {

			return;

		}



		const style = styleField.value || '';



		preview.dataset.raysleadStyle = style;



		const campaign = preview.querySelector(
			'.rayslead-campaign'
		);



		if ( campaign ) {

			if ( style ) {
				campaign.dataset.raysleadStyle = style;
			} else {
				delete campaign.dataset.raysleadStyle;
			}
		}



		builder.dispatchEvent(

			new CustomEvent( 'rayslead:preview-style-changed', {

				detail: {

					style,

				},

			} )

		);

	};




	/**
	 * Synchronize supported image-position options for the selected layout.
	 *
	 * @return {void}
	 */
	const synchronizeMediaPositionOptions = () => {

		const layoutField = builder.querySelector(
			'#rayslead-template-layout'
		);

		const mediaPositionField = builder.querySelector(
			'#rayslead-template-media-position'
		);

		if (
			! layoutField
			|| ! mediaPositionField
		) {
			return;
		}

		const selectedOption = layoutField.options[
			layoutField.selectedIndex
		];

		if ( ! selectedOption ) {
			return;
		}

		const supported = (
			selectedOption.dataset.mediaPositions || ''
		)
			.split( ',' )
			.filter( Boolean );

		const defaultPosition = supported.includes( 'none' )
			? 'none'
			: (
				selectedOption.dataset.defaultMediaPosition
				|| supported[ 0 ]
				|| 'none'
			);

		let currentSupported = false;

		Array.from( mediaPositionField.options ).forEach(
			( option ) => {

				const isSupported = supported.includes(
					option.value
				);

				option.hidden = ! isSupported;
				option.disabled = ! isSupported;

				if (
					isSupported
					&& option.value === mediaPositionField.value
				) {
					currentSupported = true;
				}
			}
		);

		if ( ! currentSupported ) {
			mediaPositionField.value = defaultPosition;
		}
	};

	/**
	 * Create a layout wrapper element.
	 *
	 * @param {string} className CSS class name.
	 * @return {HTMLDivElement} Wrapper element.
	 */
	const createLayoutElement = ( className ) => {

		const element = document.createElement( 'div' );

		element.className = className;

		return element;
	};

	/**
	 * Append existing nodes to a wrapper when they are available.
	 *
	 * Moving the stable component nodes preserves live-preview content,
	 * Media Library integration, form markup, and component data hooks.
	 *
	 * @param {HTMLElement} parent Parent wrapper.
	 * @param {...HTMLElement|null} children Child nodes.
	 * @return {void}
	 */
	const appendLayoutNodes = ( parent, ...children ) => {

		children.forEach( ( child ) => {

			if ( child ) {
				parent.appendChild( child );
			}
		} );
	};

	/**
	 * Rebuild the live-preview DOM hierarchy for a selected layout.
	 *
	 * PHP owns the saved/frontend markup. This browser-side mirror moves the
	 * same stable component nodes into the equivalent structure so layout
	 * switching is immediately representative without an Ajax request.
	 *
	 * @param {string} layout Selected layout ID.
	 * @return {void}
	 */
	const rebuildLayoutStructure = ( layout ) => {

		const campaign = preview.querySelector(
			'.rayslead-campaign'
		);

		if ( ! campaign ) {
			return;
		}

		const inner = campaign.querySelector(
			'.rayslead-campaign__inner'
		);

		if ( ! inner ) {
			return;
		}

		const graphics = inner.querySelector(
			'.rayslead-campaign__graphics'
		);

		const closeButton = inner.querySelector(
			'.rayslead-campaign__close'
		);

		const media = campaign.querySelector(
			'[data-rayslead-component="image"]'
		);

		const eyebrow = campaign.querySelector(
			'[data-rayslead-component="eyebrow"]'
		);

		const headline = campaign.querySelector(
			'[data-rayslead-component="headline"]'
		);

		const body = campaign.querySelector(
			'[data-rayslead-component="body"]'
		);

		const features = campaign.querySelector(
			'[data-rayslead-component="features"]'
		);

		const offer = campaign.querySelector(
			'[data-rayslead-component="offer_value"]'
		);

		const coupon = campaign.querySelector(
			'[data-rayslead-component="coupon_code"]'
		);

		const finePrint = campaign.querySelector(
			'[data-rayslead-component="fine_print"]'
		);

		let formArea = campaign.querySelector(
			'.rayslead-campaign__form-area'
		);

		if ( ! formArea ) {
			formArea = createLayoutElement(
				'rayslead-campaign__form-area'
			);
		}

		formArea.className = 'rayslead-campaign__form-area';

		const createOfferBlock = ( extraClass = '' ) => {

			const className = [
				'rayslead-campaign__offer-block',
				extraClass,
			]
				.filter( Boolean )
				.join( ' ' );

			const offerBlock = createLayoutElement(
				className
			);

			appendLayoutNodes(
				offerBlock,
				offer,
				coupon
			);

			return offerBlock;
		};

		const createIntro = ( className ) => {

			const intro = createLayoutElement(
				className
			);

			appendLayoutNodes(
				intro,
				eyebrow,
				headline,
				body,
				features
			);

			return intro;
		};

		const createMessage = ( className = 'rayslead-composition__message' ) => {

			const message = createLayoutElement(
				className
			);

			appendLayoutNodes(
				message,
				eyebrow,
				headline,
				body
			);

			return message;
		};

		const createCompositionMedia = () => {

			const mediaRegion = createLayoutElement(
				'rayslead-composition__media'
			);

			appendLayoutNodes(
				mediaRegion,
				media
			);

			return mediaRegion;
		};

		const createConversion = () => {

			const conversion = createLayoutElement(
				'rayslead-composition__conversion'
			);

			appendLayoutNodes(
				conversion,
				createOfferBlock(),
				formArea
			);

			return conversion;
		};

		const createComposition = (
			layoutId,
			contentChildren
		) => {

			const composition = createLayoutElement(
				`rayslead-composition rayslead-composition--${ layoutId }`
			);

			const content = createLayoutElement(
				'rayslead-campaign__content rayslead-composition__content'
			);

			appendLayoutNodes(
				content,
				...contentChildren,
				finePrint
			);

			appendLayoutNodes(
				composition,
				createCompositionMedia(),
				content
			);

			return composition;
		};

		let structure;

		switch ( layout ) {

			case 'classic-stack': {

				const featureRegion = createLayoutElement(
					'rayslead-composition__features'
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				structure = createComposition(
					layout,
					[
						createMessage(),
						featureRegion,
						createConversion(),
					]
				);

				break;
			}

			case 'centered-stack': {

				const main = createLayoutElement(
					'rayslead-composition__main'
				);

				const featureRegion = createLayoutElement(
					'rayslead-composition__features'
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				appendLayoutNodes(
					main,
					createMessage(),
					featureRegion,
					createConversion()
				);

				structure = createComposition(
					layout,
					[ main ]
				);

				break;
			}

			case 'split-left':
			case 'split-right': {

				const split = createLayoutElement(
					'rayslead-composition__split'
				);

				const primary = createLayoutElement(
					'rayslead-composition__primary'
				);

				const secondary = createLayoutElement(
					'rayslead-composition__secondary'
				);

				const featureRegion = createLayoutElement(
					'rayslead-composition__features'
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				appendLayoutNodes(
					primary,
					createMessage(),
					featureRegion
				);

				appendLayoutNodes(
					secondary,
					createConversion()
				);

				if ( 'split-right' === layout ) {
					appendLayoutNodes(
						split,
						secondary,
						primary
					);
				} else {
					appendLayoutNodes(
						split,
						primary,
						secondary
					);
				}

				structure = createComposition(
					layout,
					[ split ]
				);

				break;
			}

			case 'features-left':
			case 'features-right': {

				const split = createLayoutElement(
					'rayslead-composition__split rayslead-composition__split--feature-rail'
				);

				const primary = createLayoutElement(
					'rayslead-composition__primary'
				);

				const featureRail = createLayoutElement(
					'rayslead-composition__feature-rail'
				);

				appendLayoutNodes(
					featureRail,
					features
				);

				appendLayoutNodes(
					primary,
					createMessage(),
					createConversion()
				);

				if ( 'features-right' === layout ) {
					appendLayoutNodes(
						split,
						primary,
						featureRail
					);
				} else {
					appendLayoutNodes(
						split,
						featureRail,
						primary
					);
				}

				structure = createComposition(
					layout,
					[ split ]
				);

				break;
			}

			case 'feature-showcase': {

				const showcase = createLayoutElement(
					'rayslead-composition__showcase'
				);

				const featureRegion = createLayoutElement(
					'rayslead-composition__features rayslead-composition__features--showcase'
				);

				const conversionRegion = createLayoutElement(
					'rayslead-composition__showcase-conversion'
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				appendLayoutNodes(
					conversionRegion,
					createConversion()
				);

				appendLayoutNodes(
					showcase,
					featureRegion,
					conversionRegion
				);

				structure = createComposition(
					layout,
					[
						createMessage(),
						showcase,
					]
				);

				break;
			}

			case 'offer-hero': {

				const offerHero = createLayoutElement(
					'rayslead-composition__offer-hero'
				);

				const featureRegion = createLayoutElement(
					'rayslead-composition__features'
				);

				appendLayoutNodes(
					offerHero,
					createConversion()
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				structure = createComposition(
					layout,
					[
						createMessage(),
						offerHero,
						featureRegion,
					]
				);

				break;
			}

			case 'header-lower-split': {

				const lower = createLayoutElement(
					'rayslead-composition__lower-split'
				);

				const featureRegion = createLayoutElement(
					'rayslead-composition__features'
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				appendLayoutNodes(
					lower,
					featureRegion,
					createConversion()
				);

				structure = createComposition(
					layout,
					[
						createMessage(),
						lower,
					]
				);

				break;
			}

			case 'form-split': {

				const split = createLayoutElement(
					'rayslead-composition__split rayslead-composition__split--form'
				);

				const primary = createLayoutElement(
					'rayslead-composition__primary'
				);

				const featureRegion = createLayoutElement(
					'rayslead-composition__features'
				);

				const formPanel = createLayoutElement(
					'rayslead-composition__form-panel'
				);

				appendLayoutNodes(
					featureRegion,
					features
				);

				appendLayoutNodes(
					primary,
					createMessage(),
					featureRegion,
					createOfferBlock()
				);

				appendLayoutNodes(
					formPanel,
					formArea
				);

				appendLayoutNodes(
					split,
					primary,
					formPanel
				);

				structure = createComposition(
					layout,
					[ split ]
				);

				break;
			}

			case 'poster-hero': {

				structure = createLayoutElement(
					'rayslead-layout-hero'
				);

				const mediaRegion = createLayoutElement(
					'rayslead-layout-hero__media'
				);

				appendLayoutNodes(
					mediaRegion,
					media
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-hero__content'
				);

				const message = createIntro(
					'rayslead-layout-hero__message'
				);

				const conversion = createLayoutElement(
					'rayslead-layout-hero__conversion'
				);

				appendLayoutNodes(
					conversion,
					createOfferBlock(),
					formArea,
					finePrint
				);

				appendLayoutNodes(
					content,
					message,
					conversion
				);

				appendLayoutNodes(
					structure,
					mediaRegion,
					content
				);

				break;
			}

			case 'split-media-content': {

				structure = createLayoutElement(
					'rayslead-layout-split'
				);

				const mediaRegion = createLayoutElement(
					'rayslead-layout-split__media'
				);

				appendLayoutNodes(
					mediaRegion,
					media
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-split__content'
				);

				appendLayoutNodes(
					content,
					eyebrow,
					headline,
					body,
					createOfferBlock(),
					formArea,
					finePrint
				);

				appendLayoutNodes(
					structure,
					mediaRegion,
					content
				);

				break;
			}

			case 'form-lead-capture': {

				structure = createLayoutElement(
					'rayslead-layout-form'
				);

				const mediaRegion = createLayoutElement(
					'rayslead-layout-form__media'
				);

				appendLayoutNodes(
					mediaRegion,
					media
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-form__content'
				);

				const message = createIntro(
					'rayslead-layout-form__message'
				);

				message.appendChild(
					createOfferBlock()
				);

				const conversion = createLayoutElement(
					'rayslead-layout-form__conversion'
				);

				appendLayoutNodes(
					conversion,
					formArea,
					finePrint
				);

				appendLayoutNodes(
					content,
					message,
					conversion
				);

				appendLayoutNodes(
					structure,
					mediaRegion,
					content
				);

				break;
			}

			case 'coupon-offer': {

				structure = createLayoutElement(
					'rayslead-layout-offer'
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-offer__content'
				);

				const message = createIntro(
					'rayslead-layout-offer__message'
				);

				const deal = createLayoutElement(
					'rayslead-layout-offer__deal'
				);

				appendLayoutNodes(
					deal,
					createOfferBlock(
						'rayslead-layout-offer__offer-block'
					),
					formArea
				);

				appendLayoutNodes(
					content,
					message,
					deal,
					finePrint
				);

				appendLayoutNodes(
					structure,
					media,
					content
				);

				break;
			}

			case 'checklist-list': {

				structure = createLayoutElement(
					'rayslead-layout-checklist'
				);

				const mediaRegion = createLayoutElement(
					'rayslead-layout-checklist__media'
				);

				appendLayoutNodes(
					mediaRegion,
					media
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-checklist__content'
				);

				const heading = createLayoutElement(
					'rayslead-layout-checklist__heading'
				);

				appendLayoutNodes(
					heading,
					eyebrow,
					headline
				);

				const list = createLayoutElement(
					'rayslead-layout-checklist__list'
				);

				appendLayoutNodes(
					list,
					body,
					features
				);

				const footer = createLayoutElement(
					'rayslead-layout-checklist__footer'
				);

				appendLayoutNodes(
					footer,
					createOfferBlock(),
					formArea,
					finePrint
				);

				appendLayoutNodes(
					content,
					heading,
					list,
					footer
				);

				appendLayoutNodes(
					structure,
					mediaRegion,
					content
				);

				break;
			}

			case 'product-listing': {

				structure = createLayoutElement(
					'rayslead-layout-product'
				);

				const showcase = createLayoutElement(
					'rayslead-layout-product__showcase'
				);

				const deal = createLayoutElement(
					'rayslead-layout-product__deal'
				);

				deal.appendChild(
					createOfferBlock()
				);

				appendLayoutNodes(
					showcase,
					media,
					deal
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-product__content'
				);

				const details = createIntro(
					'rayslead-layout-product__details'
				);

				appendLayoutNodes(
					content,
					details,
					formArea,
					finePrint
				);

				appendLayoutNodes(
					structure,
					showcase,
					content
				);

				break;
			}

			case 'card-panel':
			default: {

				structure = createLayoutElement(
					'rayslead-layout-card'
				);

				const content = createLayoutElement(
					'rayslead-campaign__content rayslead-layout-card__content'
				);

				const intro = createIntro(
					'rayslead-layout-card__intro'
				);

				appendLayoutNodes(
					content,
					intro,
					createOfferBlock(),
					formArea,
					finePrint
				);

				appendLayoutNodes(
					structure,
					media,
					content
				);

				break;
			}
		}

		const children = [];

		/*
		 * Preserve decorative template graphics when the Campaign Builder
		 * reconstructs the live-preview layout.
		 */
		if ( graphics ) {
			children.push( graphics );
		}

		if ( closeButton ) {
			children.push( closeButton );
		}

		children.push( structure );

		inner.replaceChildren(
			...children
		);
	};


	/**
	 * Move the stable media region into the semantic position selected for the
	 * active composition layout.
	 *
	 * @param {string} position Selected image position.
	 * @return {void}
	 */
	const positionCompositionMedia = ( position ) => {

		const composition = preview.querySelector(
			'.rayslead-composition'
		);

		if ( ! composition ) {
			return;
		}

		const mediaRegion = composition.querySelector(
			'.rayslead-composition__media'
		);

		const content = composition.querySelector(
			'.rayslead-composition__content'
		);

		if ( ! mediaRegion || ! content ) {
			return;
		}

		const prependTo = ( selector ) => {
			const target = composition.querySelector( selector );

			if ( target ) {
				target.prepend( mediaRegion );
			}
		};

		const appendTo = ( selector ) => {
			const target = composition.querySelector( selector );

			if ( target ) {
				target.append( mediaRegion );
			}
		};

		switch ( position ) {
			case 'between-content-offer': {
				const main = composition.querySelector(
					'.rayslead-composition__main'
				);
				const conversion = main
					? main.querySelector( '.rayslead-composition__conversion' )
					: null;

				if ( main && conversion ) {
					main.insertBefore( mediaRegion, conversion );
				}
				break;
			}

			case 'left-column':
			case 'right-column': {
				const split = composition.querySelector(
					'.rayslead-composition__split'
				);
				const primary = split
					? split.querySelector( '.rayslead-composition__primary' )
					: null;
				const secondary = split
					? split.querySelector( '.rayslead-composition__secondary' )
					: null;
				const conversion = secondary
					? secondary.querySelector( '.rayslead-composition__conversion' )
					: null;

				if ( split && primary && secondary ) {
					const mediaColumn = createLayoutElement(
						'rayslead-composition__media-column'
					);
					const contentColumn = createLayoutElement(
						'rayslead-composition__content-column'
					);

					while ( primary.firstChild ) {
						contentColumn.append( primary.firstChild );
					}

					if ( conversion ) {
						contentColumn.append( conversion );
					}

					mediaColumn.append( mediaRegion );
					split.replaceChildren();

					if ( 'left-column' === position ) {
						appendLayoutNodes(
							split,
							mediaColumn,
							contentColumn
						);
					} else {
						appendLayoutNodes(
							split,
							contentColumn,
							mediaColumn
						);
					}

					split.classList.add(
						'rayslead-composition__split--media-column'
					);
				}
				break;
			}

			case 'right-content':
			case 'left-content':
			case 'content-side':
				prependTo( '.rayslead-composition__primary' );
				break;

			case 'above-content':
				content.prepend( mediaRegion );
				break;

			case 'above-features': {
				const showcase = composition.querySelector(
					'.rayslead-composition__showcase'
				);

				if ( showcase ) {
					content.insertBefore( mediaRegion, showcase );
				}
				break;
			}

			case 'below-features':
				content.append( mediaRegion );
				break;

			case 'above-offer':
				prependTo( '.rayslead-composition__offer-hero' );
				break;

			case 'below-offer':
				appendTo( '.rayslead-composition__offer-hero' );
				break;

			case 'lower-left':
				prependTo(
					'.rayslead-composition__lower-split .rayslead-composition__features'
				);
				break;

			case 'lower-right':
				prependTo(
					'.rayslead-composition__lower-split .rayslead-composition__conversion'
				);
				break;

			default:
				composition.prepend( mediaRegion );
				break;
		}
	};


	/**
	 * Update layout, structure and image-position classes in the live preview.
	 *
	 * @return {void}
	 */
	const updateLayoutDesign = () => {

		const layoutField = builder.querySelector(
			'#rayslead-template-layout'
		);

		const mediaPositionField = builder.querySelector(
			'#rayslead-template-media-position'
		);

		const campaign = preview.querySelector(
			'.rayslead-campaign'
		);

		if (
			! layoutField
			|| ! mediaPositionField
			|| ! campaign
		) {
			return;
		}

		synchronizeMediaPositionOptions();

		const layout = layoutField.value || 'coupon-offer';
		const selectedMediaPosition = mediaPositionField.value || 'top';

		/*
		 * Match the PHP renderer: when no image is selected, do not reserve
		 * structural space for a media slot. Keep the user's selected media
		 * position in the form so it becomes active automatically if an image
		 * is added later.
		 */
		const imageIdField = builder.querySelector(
			'[data-rayslead-media-id]'
		);

		const imageId = imageIdField
			? Number.parseInt( imageIdField.value || '0', 10 )
			: 0;

		const mediaPosition = imageId > 0
			? selectedMediaPosition
			: 'none';

		rebuildLayoutStructure(
			layout
		);

		positionCompositionMedia(
			mediaPosition
		);

		Array.from( campaign.classList ).forEach(
			( className ) => {

				if (
					className.startsWith( 'rayslead-layout--' )
					|| className.startsWith(
						'rayslead-media-position--'
					)
				) {
					campaign.classList.remove(
						className
					);
				}
			}
		);

		campaign.classList.add(
			`rayslead-layout--${ layout }`,
			`rayslead-media-position--${ mediaPosition }`
		);

		campaign.dataset.raysleadLayout = layout;
		campaign.dataset.raysleadMediaPosition = mediaPosition;

		builder.dispatchEvent(
			new CustomEvent( 'rayslead:preview-layout-changed', {
				detail: {
					layout,
					mediaPosition,
				},
			} )
		);
	};


	/**

	 * Resolve the current Template Width field value.

	 *

	 * The minimum and maximum values are read from the HTML field so the

	 * browser-side preview remains aligned with the PHP editor control.

	 *

	 * @return {number|null} Sanitized template width or null.

	 */

	const getTemplateWidth = () => {



		const widthField = builder.querySelector(

			'#rayslead-template-width'

		);



		if ( ! widthField ) {

			return null;

		}



		const minimum = Number.parseInt(

			widthField.min || '320',

			10

		);



		const maximum = Number.parseInt(

			widthField.max || '1200',

			10

		);



		let width = Number.parseInt(

			widthField.value || '680',

			10

		);



		if ( Number.isNaN( width ) ) {

			width = 680;

		}



		return Math.max(

			minimum,

			Math.min(

				maximum,

				width

			)

		);

	};



	/**

	 * Update the rendered campaign template width.

	 *

	 * The width is applied to the actual campaign inner container rather

	 * than the Campaign Builder preview stage. This means Desktop, Tablet,

	 * and Mobile preview controls continue to represent the available

	 * viewport while Template Width represents the campaign itself.

	 *

	 * width:min(100%, Xpx) keeps the campaign responsive whenever the

	 * available preview or frontend viewport is narrower than its configured

	 * campaign width.

	 *

	 * @return {void}

	 */

	const updateTemplateWidth = () => {



		const width = getTemplateWidth();



		if ( null === width ) {

			return;

		}



		const campaign = preview.querySelector(

			'.rayslead-campaign'

		);



		const campaignInner = preview.querySelector(

			'.rayslead-campaign__inner'

		);



		if ( campaign ) {

			campaign.style.setProperty(

				'--rayslead-campaign-width',

				`${ width }px`

			);

		}



		if ( campaignInner ) {



			/*

			 * Inline width intentionally takes precedence over the individual

			 * theme stylesheet's historical popup width declaration.

			 */

			campaignInner.style.width = 'min(100%, var(--rayslead-campaign-width))';

			campaignInner.style.maxWidth = 'var(--rayslead-campaign-width)';

		}



		/*

		 * Notify other builder modules that campaign geometry changed.

		 */

		builder.dispatchEvent(

			new CustomEvent( 'rayslead:preview-width-changed', {

				detail: {

					width,

				},

			} )

		);

	};



	/**

	 * Synchronize all currently rendered content fields.

	 *

	 * @return {void}

	 */

	const synchronizeContent = () => {



		const fields = builder.querySelectorAll(

			'[name^="template[content]"]'

		);



		fields.forEach( ( field ) => {

			updateContentField(

				field

			);

		} );

	};



	/*

	 * Listen for live content and design changes.

	 */

	/*
	 * Visual Layout Style cards mirror the hidden layout select.
	 *
	 * The select remains the canonical form field used for saving and
	 * validation. Clicking a card simply updates that field and dispatches
	 * the normal change event so the existing preview pipeline runs.
	 */
	builder.addEventListener( 'click', ( event ) => {

		const layoutCard = event.target.closest(
			'[data-rayslead-layout-option]'
		);

		if (
			! layoutCard
			|| ! builder.contains( layoutCard )
		) {
			return;
		}

		event.preventDefault();

		const layoutField = builder.querySelector(
			'#rayslead-template-layout'
		);

		if ( ! layoutField ) {
			return;
		}

		const layoutId =
			layoutCard.dataset.raysleadLayoutOption || '';

		if (
			! layoutId
			|| ! Array.from( layoutField.options ).some(
				( option ) => option.value === layoutId
			)
		) {
			return;
		}

		layoutField.value = layoutId;

		builder.querySelectorAll(
			'[data-rayslead-layout-option]'
		).forEach( ( optionCard ) => {

			const selected =
				optionCard.dataset.raysleadLayoutOption === layoutId;

			optionCard.classList.toggle(
				'is-selected',
				selected
			);

			optionCard.setAttribute(
				'aria-checked',
				selected ? 'true' : 'false'
			);

			optionCard.setAttribute(
				'aria-pressed',
				selected ? 'true' : 'false'
			);
		} );

		layoutField.dispatchEvent(
			new Event(
				'change',
				{
					bubbles: true,
				}
			)
		);
	} );

	builder.addEventListener( 'input', ( event ) => {



		const target = event.target;



		if (

			! target

			|| ! target.name

		) {

			return;

		}



		if ( target.name.startsWith( 'template[content][' ) ) {

			updateContentField(

				target

			);



			return;

		}



		if ( 'template[media][image_alt]' === target.name ) {

			updateImageAlt();



			return;

		}



		if ( 'template[design][width]' === target.name ) {

			updateTemplateWidth();

		}

	} );



	/*

	 * Listen for settings that are better represented by change events.

	 */

	builder.addEventListener( 'change', ( event ) => {



		const target = event.target;



		if (

			! target

			|| ! target.name

		) {

			return;

		}



		if ( 'template[design][layout]' === target.name ) {

			synchronizeMediaPositionOptions();
			updateLayoutDesign();

			return;
		}

		if ( 'template[design][media_position]' === target.name ) {

			updateLayoutDesign();

			return;
		}

		if ( 'template[design][style]' === target.name ) {

			updateStyleIdentifier();



			return;

		}



		if ( 'template[design][width]' === target.name ) {

			updateTemplateWidth();



			return;

		}



		if (

			'template[media][image_id]' === target.name

			|| 'template[media][image_alt]' === target.name

		) {

			updatePreviewImage();
			updateLayoutDesign();

		}

	} );



	/*

	 * Watch the Media step for changes performed by the existing

	 * campaign-editor-media.js integration.

	 *

	 * Media Library selection updates DOM properties programmatically and

	 * therefore may not emit native input/change events consistently.

	 */

	const mediaField = builder.querySelector(

		'[data-rayslead-media-field]'

	);



	if ( mediaField ) {



		const mediaObserver = new MutationObserver( () => {

			updatePreviewImage();
			updateLayoutDesign();

		} );



		mediaObserver.observe(

			mediaField,

			{

				attributes: true,

				childList: true,

				subtree: true,

				attributeFilter: [

					'src',

					'hidden',

					'value',

				],

			}

		);

	}



	/*

	 * Re-synchronize the preview when the user enters a builder step.

	 *

	 * This keeps the preview reliable even when another module modifies an

	 * editor field programmatically.

	 */

	builder.addEventListener(

		'rayslead:builder-step-changed',

		() => {

			synchronizeContent();

			updatePreviewImage();

			updateStyleIdentifier();

			updateLayoutDesign();

			updateTemplateWidth();

		}

	);



	/*

	 * Reapply campaign geometry after a theme stylesheet changes.

	 *

	 * A newly loaded theme may contain its own historical popup-width rule.

	 * Reapplying the campaign-level width ensures the campaign setting

	 * remains authoritative.

	 */

	builder.addEventListener(

		'rayslead:preview-style-changed',

		() => {

			window.requestAnimationFrame(

				updateTemplateWidth

			);

		}

	);



	/*

	 * Perform the initial live-preview synchronization.

	 *

	 * The server-rendered preview should already match saved state, but this

	 * establishes a single consistent client-side state after page load.

	 */

	initializeThemeBrowser();

	synchronizeContent();

	updatePreviewImage();

	updateStyleIdentifier();

	synchronizeMediaPositionOptions();
	updateLayoutDesign();

	updateTemplateWidth();

} );