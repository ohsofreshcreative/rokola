/**
 * Lunch — na mobile karty dni są przewijanym sliderem (scroll-snap) ze strzałkami.
 * Po załadowaniu przewijamy tak, by karta dzisiejszego dnia (.is-today) była na środku.
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const initLunch = () => {
	document.querySelectorAll('.b-lunch .__slider').forEach((slider) => {
		const track = slider.querySelector('.__cards');
		const prev = slider.querySelector('.__prev');
		const next = slider.querySelector('.__next');

		if (!track) {
			return;
		}

		// Nieaktywna strzałka na początku / końcu listy
		const updateArrows = () => {
			const max = track.scrollWidth - track.clientWidth;

			if (prev) prev.disabled = track.scrollLeft <= 1;
			if (next) next.disabled = track.scrollLeft >= max - 1;
		};

		// Przesunięcie o jedną kartę (szerokość karty + odstęp)
		const step = (direction) => {
			const card = track.querySelector('.__card');
			const gap = parseFloat(getComputedStyle(track).columnGap) || 0;

			if (!card) {
				return;
			}

			track.scrollBy({
				left: direction * (card.offsetWidth + gap),
				behavior: reducedMotion.matches ? 'auto' : 'smooth',
			});
		};

		prev?.addEventListener('click', () => step(-1));
		next?.addEventListener('click', () => step(1));
		track.addEventListener('scroll', updateArrows, { passive: true });
		window.addEventListener('resize', updateArrows);

		// Dzisiejsza karta na środku — tylko gdy pasek faktycznie się przewija (mobile); w weekend brak .is-today
		const today = track.querySelector('.is-today');

		if (today && track.scrollWidth > track.clientWidth) {
			track.scrollLeft = today.offsetLeft - (track.clientWidth - today.offsetWidth) / 2;
		}

		updateArrows();
	});
};

initLunch();
