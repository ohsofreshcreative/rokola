import Swiper from 'swiper';
import { Navigation } from 'swiper/modules';

import 'swiper/css';

const initevents = () => {
	const eventss = document.querySelectorAll('.events-swiper');
	if (!eventss.length) {
		return;
	}

	eventss.forEach((events) => {
		new Swiper(events, {
			modules: [Navigation],
			grabCursor: true,
			slidesPerView: 'auto',
			spaceBetween: 32,
			navigation: {
				prevEl: events.closest('section').querySelector('.__prev'),
				nextEl: events.closest('section').querySelector('.__next'),
			},
		});
	});
};

initevents();