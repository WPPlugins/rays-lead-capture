document.addEventListener('DOMContentLoaded', function () {

	const carousel = document.getElementById('rayscontactThemeCarousel');
	if (!carousel) return;

	const track = carousel.querySelector('.rayscontact-carousel-track');
	const slides = carousel.querySelectorAll('.rayscontact-carousel-slide');

	let index = 0;

	setInterval(function () {
		index = (index + 1) % slides.length;
		track.style.transform = 'translateX(-' + (index * 100) + '%)';
	}, 4000);

});