/**
 * RAYSLEAD Campaign Editor Media
 *
 * Handles image selection, replacement, removal, preview updates,
 * and alternative text within the campaign editor.
 *
 * Uses the native WordPress Media Library through wp.media.
 */
document.addEventListener( 'DOMContentLoaded', () => {

	/*
	 * Locate all template media controls on the current editor page.
	 *
	 * The implementation supports multiple media fields in the future,
	 * even though templates currently use a single primary image.
	 */
	const mediaFields = document.querySelectorAll(
		'[data-rayslead-media-field]'
	);

	/*
	 * Stop when there are no media fields or when the WordPress Media
	 * Library API is unavailable.
	 */
	if (
		! mediaFields.length
		|| typeof wp === 'undefined'
		|| ! wp.media
	) {
		return;
	}

	mediaFields.forEach( ( mediaField ) => {

		/*
		 * Resolve the individual controls belonging to this media field.
		 */
		const imageId = mediaField.querySelector(
			'[data-rayslead-media-id]'
		);

		const preview = mediaField.querySelector(
			'[data-rayslead-media-preview]'
		);

		const previewImage = mediaField.querySelector(
			'[data-rayslead-media-image]'
		);

		const altText = mediaField.querySelector(
			'[data-rayslead-media-alt]'
		);

		const selectButton = mediaField.querySelector(
			'[data-rayslead-select-image]'
		);

		const removeButton = mediaField.querySelector(
			'[data-rayslead-remove-image]'
		);

		/*
		 * Do not initialize a partially rendered media control.
		 */
		if (
			! imageId
			|| ! preview
			|| ! previewImage
			|| ! altText
			|| ! selectButton
			|| ! removeButton
		) {
			return;
		}

		/**
		 * Update the editor controls to reflect whether an image
		 * is currently selected.
		 *
		 * @return {void}
		 */
		const updateControls = () => {
			const hasImage = parseInt(
				imageId.value,
				10
			) > 0;

			/*
			 * The preview and Remove Image button are only useful
			 * when the campaign currently has an image.
			 */
			preview.hidden = ! hasImage;
			removeButton.hidden = ! hasImage;

			/*
			 * Reuse the same selection button for both initial
			 * selection and subsequent image replacement.
			 */
			selectButton.textContent = hasImage
				? 'Replace Image'
				: 'Select Image';
		};

		/**
		 * Notify the Campaign Builder that the media selection changed.
		 *
		 * Programmatic updates to hidden input values do not emit native
		 * change events automatically, so dispatch one explicitly.
		 *
		 * @return {void}
		 */
		const notifyMediaChanged = () => {
			imageId.dispatchEvent(
				new Event(
					'change',
					{ bubbles: true }
				)
			);
		};

		/*
		 * Synchronize the controls with the state rendered by PHP.
		 */
		updateControls();

		/*
		 * Open the native WordPress Media Library when the user
		 * selects or replaces the campaign image.
		 */
		selectButton.addEventListener( 'click', ( event ) => {
			event.preventDefault();

			const mediaFrame = wp.media( {
				title: 'Select Campaign Image',
				button: {
					text: 'Use This Image',
				},
				library: {
					type: 'image',
				},
				multiple: false,
			} );

			/*
			 * Process the attachment selected in the Media Library.
			 */
			mediaFrame.on( 'select', () => {
				const selection = mediaFrame
					.state()
					.get( 'selection' )
					.first();

				if ( ! selection ) {
					return;
				}

				const attachment = selection.toJSON();

				/*
				 * A usable WordPress image attachment must provide
				 * both an attachment ID and an image URL.
				 */
				if (
					! attachment.id
					|| ! attachment.url
				) {
					return;
				}

				let previewUrl = attachment.url;

				/*
				 * Prefer WordPress's medium image size for the admin
				 * preview instead of unnecessarily loading the
				 * full-size attachment.
				 */
				if (
					attachment.sizes
					&& attachment.sizes.medium
					&& attachment.sizes.medium.url
				) {
					previewUrl = attachment.sizes.medium.url;
				}

				/*
				 * Store the attachment ID for submission and update
				 * the editor preview immediately.
				 */
				imageId.value = attachment.id;
				previewImage.src = previewUrl;

				/*
				 * Import the Media Library alt text when the campaign
				 * does not already have custom alternative text.
				 */
				if (
					attachment.alt
					&& '' === altText.value.trim()
				) {
					altText.value = attachment.alt;
				}

				previewImage.alt = altText.value;

				/*
				 * Switch the controls into their selected-image state and
				 * immediately synchronize the actual campaign preview.
				 */
				updateControls();
				notifyMediaChanged();

				if ( attachment.alt && '' !== altText.value.trim() ) {
					altText.dispatchEvent(
						new Event(
							'input',
							{ bubbles: true }
						)
					);
				}
			} );

			mediaFrame.open();
		} );

		/*
		 * Remove the campaign-level image selection.
		 *
		 * Clearing the hidden attachment ID ensures that the removal
		 * is persisted when the campaign is saved.
		 */
		removeButton.addEventListener( 'click', ( event ) => {
			event.preventDefault();

			imageId.value = '';
			previewImage.src = '';
			previewImage.alt = '';

			updateControls();
			notifyMediaChanged();
		} );

		/*
		 * Keep the preview image's alt attribute synchronized with
		 * the editable alternative-text field.
		 */
		altText.addEventListener( 'input', () => {
			previewImage.alt = altText.value;
		} );
	} );
} );