/**
 * Scale the isolated Template Library preview without embedded scripts.
 */
(() => {
	'use strict';

	const viewport = document.querySelector('.rayslead-template-preview-viewport');
	const stage = document.querySelector('.rayslead-template-preview-stage');

	if (!viewport || !stage) {
		return;
	}

	const lightbox = document.body.dataset.raysleadPreviewMode === 'lightbox';

	const applyScale = () => {
		stage.style.transform = 'translate(-50%, -50%) scale(1)';

		window.requestAnimationFrame(() => {
			const viewportWidth = Math.max(viewport.clientWidth, 1);
			const viewportHeight = Math.max(viewport.clientHeight, 1);
			const stageWidth = Math.max(stage.offsetWidth, 1);
			const stageHeight = Math.max(stage.offsetHeight, 1);

			const scaleX = viewportWidth / stageWidth;
			const scaleY = viewportHeight / stageHeight;
			const fitScale = Math.min(scaleX, scaleY) * 0.985;

			/*
			 * Lightbox mode fits the whole campaign.
			 * Thumbnail mode fills the width and crops tall campaigns.
			 */
			const scale = lightbox ? Math.min(1, fitScale) : scaleX * 0.985;

			if (lightbox) {
				stage.style.top = '50%';
				stage.style.transformOrigin = 'center center';
				stage.style.transform = 'translate(-50%, -50%) scale(' + scale + ')';
			} else {
				stage.style.top = '4px';
				stage.style.transformOrigin = 'top center';
				stage.style.transform = 'translateX(-50%) scale(' + scale + ')';
			}
		});
	};

	window.addEventListener('load', applyScale);
	window.addEventListener('resize', applyScale);
	window.setTimeout(applyScale, 0);
	window.setTimeout(applyScale, 60);
	window.setTimeout(applyScale, 180);
})();
