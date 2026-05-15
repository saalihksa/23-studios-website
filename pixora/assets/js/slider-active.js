(function ($) {
	"use strict";

	////hero-slider
	// Gerçek slide sayısını Swiper init edilmeden önce say
	const heroSliderWrapper = document.querySelector('.px-hero-slider-active .swiper-wrapper');
	const realSlideCount = heroSliderWrapper ? heroSliderWrapper.querySelectorAll('.swiper-slide').length : 3;

	// Side panel data — prev/next slide backgrounds
	const heroPanelImages = [
		'assets/img/hero/hero-bg.png',
		'assets/img/slider-material/786-s.t.a.l.k.e.r.-2-heart-of-chornobyl.jpg',
		'assets/img/slider-material/59100-Prince%20of%20Persia_%20The%20Lost%20Crown.png'
	];
	const heroPanelLabels = ['ENDLESS™ LEGEND 2', 'S.T.A.L.K.E.R. 2', 'PRINCE OF PERSIA'];

	function updateHeroPanels(realIndex) {
		const total = heroPanelImages.length;
		const prevIdx = (realIndex - 1 + total) % total;
		const nextIdx = (realIndex + 1) % total;
		const prevBg    = document.getElementById('heroPrevBg');
		const nextBg    = document.getElementById('heroNextBg');
		const prevLabel = document.getElementById('heroPrevLabel');
		const nextLabel = document.getElementById('heroNextLabel');
		if (prevBg)    prevBg.style.backgroundImage = `url('${heroPanelImages[prevIdx]}')`;
		if (nextBg)    nextBg.style.backgroundImage = `url('${heroPanelImages[nextIdx]}')`;
		if (prevLabel) prevLabel.textContent = heroPanelLabels[prevIdx];
		if (nextLabel) nextLabel.textContent = heroPanelLabels[nextIdx];
	}
	// Tek sayfa: yan panellere tıklama ile slide değişmiyor
	var _prevEl = document.getElementById('heroPrevPanel');
	var _nextEl = document.getElementById('heroNextPanel');
	if (_prevEl) _prevEl.style.cursor = 'default';
	if (_nextEl) _nextEl.style.cursor = 'default';

	let px_hero_slider = new Swiper(".px-hero-slider-active", {
		loop: false,
		slidesPerView: 1,
		spaceBetween: 0,
		effect: 'fade',
		fadeEffect: { crossFade: true },
		speed: 0,
		allowTouchMove: false,
		autoplay: false,
		navigation: {
			nextEl: '.px-hero-slider-active .swiper-button-next',
			prevEl: '.px-hero-slider-active .swiper-button-prev',
		},
		pagination: {
			el: '.px-hero-slider-active .swiper-pagination',
			clickable: false,
			type: 'fraction',
		},
		on: {
			init: function() {
				updateSliderCounter(this, realSlideCount);
				updateHeroPanels(this.realIndex);
			}
		}
	});
	window.px_hero_slider = px_hero_slider;

	function updateSliderCounter(swiper, totalSlides) {
		const current = swiper.realIndex + 1;
		const total = totalSlides || 3; // Varsayılan olarak 3
		const counter = document.querySelector('.px-hero-slider-counter');
		if (counter) {
			counter.textContent = String(current).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
		}
	}

	////brand-slider
	let tp_brand_slide = new Swiper(".px-about-brand-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 30,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 2000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});

	////brand-slider
	let tp_text_slide = new Swiper(".px-text-slider-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 40,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 3000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});
	
	////brand-slider
	let tp_brand_3_slide = new Swiper(".px-brand-3-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 10,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 3000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});

	////brand-slider
	let tp_text_6_slide = new Swiper(".px-text-6-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 0,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 10000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});

	////brand-slider
	let tp_text_7_slide = new Swiper(".px-text-7-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 0,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 20000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});

	////brand-slider
	let tp_text_slide_2 = new Swiper(".px-text-slider-active-2", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 40,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 8000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});

	////brand-slider
	let tp_gallery_active = new Swiper(".px-gallery-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 20,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 8000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});

	////brand-slider
	let tp_footer_3_active = new Swiper(".px-footer-3-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		spaceBetween: 20,
		centeredSlides: true,
		allowTouchMove: false,
		speed: 10000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});


	//// Brand slider
	let tp_testimonial_slide = new Swiper(".px-testimonial-active", {
		loop: true,
		slidesPerView: 1,
		spaceBetween: 30,
		speed: 200,
		autoplay: true,
		pagination: {
			el: ".px-testimonial-dot",
			clickable: true,
		}
	});

	// Blog section slider (index) — 3'lü yatay kayar yapı
	var blogSliderEl = document.querySelector(".px-blog-slider");
	if (blogSliderEl) {
		var blogSlideCount = blogSliderEl.querySelectorAll(".swiper-slide").length;
		var blogFew = blogSlideCount < 3; // az kart varsa ortalanmış görünüm
		new Swiper(".px-blog-slider", {
			direction: "horizontal",
			slidesPerView: 1,
			slidesPerGroup: 1,
			spaceBetween: 20,
			speed: 500,
			loop: blogSlideCount > 3,
			watchOverflow: true,
			observer: true,
			observeParents: true,
			grabCursor: true,
			centeredSlides: blogFew,
			breakpoints: {
				576: { slidesPerView: Math.min(2, blogSlideCount), slidesPerGroup: 1, spaceBetween: 24, centeredSlides: blogFew },
				992: { slidesPerView: Math.min(3, blogSlideCount), slidesPerGroup: 1, spaceBetween: 30, centeredSlides: blogFew },
			},
			navigation: {
				prevEl: ".px-blog-slider-wrap .px-blog-prev",
				nextEl: ".px-blog-slider-wrap .px-blog-next",
			},
			pagination: {
				el: ".px-blog-slider .px-blog-pagination",
				clickable: true,
			},
		});
	}

	// Testimonials section slider (index)
	if (document.querySelector(".px-testi-slider")) {
		new Swiper(".px-testi-slider", {
			loop: true,
			slidesPerView: 1,
			spaceBetween: 0,
			autoHeight: true,
			speed: 500,
			autoplay: { delay: 6000, disableOnInteraction: false },
			observer: true,
			observeParents: true,
			navigation: {
				prevEl: ".px-testi-slider-wrap .px-testi-prev",
				nextEl: ".px-testi-slider-wrap .px-testi-next",
			},
			pagination: {
				el: ".px-testi-slider .px-testi-pagination",
				clickable: true,
			},
		});
	}

	let testimonial_active = new Swiper('.ar-testimonial-active', {
		slidesPerView: 1,
		loop: true,
		autoplay: true,
		spaceBetween: 0,
		speed: 1000,
		navigation: {
			prevEl: '.ar-testimonial-prev',
			nextEl: '.ar-testimonial-next',
		},
		pagination: {
			el: '.swiper-pagination-progress',
			type: 'progressbar',
		},
		on: {
			init: function () {
				let swiper = this;
				let fraction = document.querySelector('.swiper-pagination-fraction');
				if (fraction) {
					let totalSlides = swiper.slides.length - swiper.loopedSlides * 2; 
					fraction.innerHTML = `<span class="current">${swiper.realIndex + 1}</span><span class="total">${totalSlides}</span>`;
				}
			},
			slideChange: function () {
				let swiper = this;
				let fraction = document.querySelector('.swiper-pagination-fraction');
				if (fraction) {
					let current = fraction.querySelector('.current');
					if (current) {
						current.textContent = swiper.realIndex + 1;
					}
				}
			}
		}
	});

	//portfolio-slider
	var showcase = new Swiper('.px-pd-2-active', {
		slidesPerView: 3,
		loop: true,
		autoplay: false,
		arrow: false,
		spaceBetween: 20,
		speed: 1000,
		pagination: {
			el: ".px-pd-2-dot",
			clickable: true,
		},
		breakpoints: {
			'1600': {
				slidesPerView: 3,
			},
			'1400': {
				slidesPerView: 3,
			},
			'1200': {
				slidesPerView: 3,
			},
			'992': {
				slidesPerView: 2,
			},
			'768': {
				slidesPerView: 2,
			},
			'576': {
				slidesPerView: 1,
			},
			'0': {
				slidesPerView: 1,
			},
		},
	});

	//service-slider-active
	let tp_service_6 = new Swiper ('.px-service-6-active', {
		direction: 'vertical',
		effect: 'slide',
		slidesPerView: 3,
		loop: true,
		autoplay: {
			delay: 1000,
			reverseDirection: false,
			disableOnInteraction: false,
		},
	})

	//hero-slider-active
	var slider = new Swiper ('.px-hero-2-top-active', {
		slidesPerView: 1,
		centeredSlides: true,
		loop: true,
		loopedSlides: 3,
		navigation: {
			nextEl: '.swiper-button-next',
			prevEl: '.swiper-button-prev',
		},
	});
	var thumbs = new Swiper ('.gallery-thumbs', {
		slidesPerView: 3,
		spaceBetween: 10,
		centeredSlides: true,
		loop: true,
		slideToClickedSlide: true,
	});
	slider.controller.control = thumbs;
	thumbs.controller.control = slider;


	//portfolio-slider
	var showcase = new Swiper('.px-pd-4-slider-active', {
		slidesPerView: 3,
		loop: true,
		autoplay: false,
		arrow: false,
		spaceBetween: 30,
		speed: 1000,
		breakpoints: {
			'1600': {
				slidesPerView: 3,
			},
			'1400': {
				slidesPerView: 3,
			},
			'1200': {
				slidesPerView: 3,
			},
			'992': {
				slidesPerView: 2,
			},
			'768': {
				slidesPerView: 2,
			},
			'576': {
				slidesPerView: 1,
			},
			'0': {
				slidesPerView: 1,
			},
		},
	});


	//------postbox-slider-----//
	var postbox_active = new Swiper('.postbox-slider-active', {
		slidesPerView: 1,
		loop: true,
		autoplay: false,
		arrow: false,
		spaceBetween: 20,
		speed: 1000,
		breakpoints: {
			'1400': {
				slidesPerView: 1,
			}
		},
		a11y: false,

		// Navigation arrows
		navigation: {
			prevEl: '.postbox-arrow-prev',
			nextEl: '.postbox-arrow-next',
		},

	});

	if ($("#in-blog-list-search").length > 0) {
	window.addEventListener('click', function (e) {
		if (document.getElementById('in-blog-list-search').contains(e.target)) {
			$(".in-blog-list-search-input").toggleClass("active");
		}
		else {
			$(".in-blog-list-search-input").removeClass("active");
		}
	});
}


	// update-js-here


	// 02. tp-brand-slide-active
	var tp_brand_slider= new Swiper(".tp-text-slide-active", {
		loop: true,
		freemode: true,
		slidesPerView: 'auto',
		centeredSlides: true,
		allowTouchMove: false,
		spaceBetween: 80,
		speed: 8000,
		autoplay: {
		  delay: 1,
		  disableOnInteraction: true,
		},
	});


	// tp-portfolio-mix-slider
	if (document.querySelector('.tp-portfolio-mix-slider')) {
		var tp_portfolio_mix_slider = new Swiper('.tp-portfolio-mix-slider', {
			loop: false,
			modules: [SwiperGL],
			speed: 1200,
			effect: "gl",
			mousewheel: true,
			navigation: {
				nextEl: '.tp-portfolio-mix-button-next',
				prevEl: '.tp-portfolio-mix-button-prev',
			},
			pagination: {
				el: '.tp-portfolio-mix-pagination',
				clickable: true,
			},
		});
	}

	// Partner logoları slider - Publisher & studio partners
	// Artık CSS animation kullanılıyor, Swiper gerekmiyor

})(jQuery);