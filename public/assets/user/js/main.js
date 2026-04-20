(function ($) {
	"use strict";

	var $window = $(window);

	/* Multi Select */
	$('select').amsifySelect({
		classes: {
			clear: 'btn btn-danger',
			close: 'btn btn-primary'
		}
	});

	/* Preloader Effect */
	$window.on('load', function () {
		$(".preloader").fadeOut(600);
	});

	/* Back to top */
	if ($("#back_to_top").length) {
		const scrollTrigger = 100;
		const back_to_top = function () {
			const scrollTop = $(window).scrollTop();
			if (scrollTop > scrollTrigger) {
				$("#back_to_top").addClass("show");
			} else {
				$("#back_to_top").removeClass("show");
			}
		};

		back_to_top();
		$(window).on("scroll", back_to_top);

		$("#back_to_top").on("click", function (e) {
			e.preventDefault();
			$("html, body").animate({ scrollTop: 0 }, 1000);
		});
	}

	/* Menu Toggle */
	$(document).ready(function () {
		// Menu toggle click handler
		$('.menu_toggle_sec').on('click', function () {
			$('body').toggleClass('menu_active');
			$(this).toggleClass('open');
		});
	});

	// Close menu when user returns to page (back button)
	$(window).on("pageshow", function () {
		$('body').removeClass('menu_active');
		$('.menu_toggle_sec').removeClass('open');
	});

	/* Sticky Header */
	if ($('.main_header').length) {
		$window.on('resize', function () {
			setHeaderHeight();
		});

		function setHeaderHeight() {
			$(".main_header").css("height", $('.main_header').outerHeight());
		}

		$window.on("scroll", function () {
			var fromTop = $(window).scrollTop();
			setHeaderHeight();
			var headerHeight = $('.main_header').outerHeight()
			$(".main_header").toggleClass("active", (fromTop > 100));
		});
	}

	/* Press Release */
	if ($('.press_slider').length) {
		const marquee_swiper = new Swiper('.press_slider', {
			slidesPerView: "auto",
			spaceBetween: 0,
			loop: true,
			speed: 6000,
			allowTouchMove: false,
			autoplay: {
				delay: 0,
				disableOnInteraction: false,
			},
		});
	}

	/* Clients */
	if ($('.client_slider').length) {
		const marquee_swiper = new Swiper('.client_slider', {
			slidesPerView: "auto",
			spaceBetween: 0,
			loop: true,
			speed: 6000,
			allowTouchMove: false,
			autoplay: {
				delay: 0,
				disableOnInteraction: false,
			},
		});
	}

})(jQuery);