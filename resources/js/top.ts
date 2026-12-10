import $ from "jquery";

import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { ScrollToPlugin } from "gsap/ScrollToPlugin";
gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

import "lazysizes";
import "splitting/dist/splitting.css";
import "splitting/dist/splitting-cells.css";
import Splitting from "splitting";

const resizeObserver = new ResizeObserver(() => {
	ScrollTrigger.refresh();
	console.log("refresh");
});
resizeObserver.observe(document.body);

$(window).on('load', function() {
	$('#loader-bg').addClass("is-show");
	setTimeout(function() {
		$('#loader-bg').addClass("is-animating");
	}, 1700);
	setTimeout(function() {
		$('#loader-bg').fadeOut(500);
		ScrollTrigger.refresh();
		Splitting();

	    const scrollTop = $(window).scrollTop() ?? 0;
	    const windowHeight = $(window).height() ?? 0;
	    if (scrollTop <= windowHeight * 0.5) {
	        $('.header-box').addClass('on-green');
	    }
	}, 4500);
});













$('a[href^="#"]').click(function(e) {
	e.preventDefault();
	var speed = 1000;
	var href= $(this).attr("href");
	var target = $(href && href !== "#" ? href : "html");
	var windowWidth = $(window).width() ?? 0;
	if (location.pathname.includes('service')) {
		if (windowWidth >= 700) {
			var headerHeight = 0;
		} else {
			var headerHeight = 0;
		}
	} else {
		if (windowWidth >= 700) {
			var headerHeight = 0;
		} else {
			var headerHeight = 0;
		}
	}
	var position = (target.offset()?.top ?? 0) - headerHeight;
	$('body,html').animate({scrollTop:position}, speed, 'swing');
	if (href) {
		location.hash = href;
	}
	return false;
});

















gsap.fromTo("#mv .content-box",
	{translateZ: 0},
	{translateZ: 800, ease: "none",
		scrollTrigger: {
			trigger: "#mv",
			start: "top top-=30%",
			end: "bottom top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#mv",
	{clipPath: "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"},
	{clipPath: "polygon(50% 0%, 50% 0%, 50% 100%, 50% 100%)", ease: "none",
		scrollTrigger: {
			trigger: "#mv",
			start: "top top-=80%",
			end: "bottom top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
ScrollTrigger.create({
	trigger: "#mv",
	start: "top top-=50%",
	// markers: true,
	onEnter: () => {
		$(".header-box").removeClass("on-green");
	},
	onLeaveBack: () => {
		$(".header-box").addClass("on-green");
	},
});
























gsap.fromTo("#belief .progress",
	{height: "0%"},
	{height: "100%", ease: "none",
		scrollTrigger: {
			trigger: "#belief-scroll-space",
			start: "top top",
			end: "bottom top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#belief",
	{y: "0"},
	{y: "-100vh", ease: "none",
		scrollTrigger: {
			trigger: "#belief-scroll-space",
			start: "bottom top",
			end: "bottom top-=100%",
			scrub: 1.0,
			// markers: true,
		}
	}
);
ScrollTrigger.create({
	trigger: "#mv",
	start: "bottom top",
	// markers: true,
	onEnter: () => {
		$("#belief").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#belief").removeClass("is-show");
	},
});


















ScrollTrigger.create({
	trigger: "#service .en",
	start: "top bottom",
	// markers: true,
	onEnter: () => {
		$("#service .tit-box").addClass("is-on");
	},
	onLeaveBack: () => {
		$("#service .tit-box").removeClass("is-on");
	},
});

ScrollTrigger.create({
	trigger: "#service .left-box .step-ele:nth-of-type(1) .img-box",
	start: "bottom bottom",
	// markers: true,
	onEnter: () => {
		$("#service .left-box .step-ele:nth-of-type(1)").addClass("is-glitch");
	},
	onLeaveBack: () => {
		$("#service .left-box .step-ele:nth-of-type(1)").removeClass("is-glitch");
	},
});
ScrollTrigger.create({
	trigger: "#service .left-box .step-ele:nth-of-type(2) .img-box",
	start: "bottom bottom",
	// markers: true,
	onEnter: () => {
		$("#service .left-box .step-ele:nth-of-type(2)").addClass("is-glitch");
	},
	onLeaveBack: () => {
		$("#service .left-box .step-ele:nth-of-type(2)").removeClass("is-glitch");
	},
});
ScrollTrigger.create({
	trigger: "#service .right-box .step-ele:nth-of-type(1) .img-box",
	start: "bottom bottom",
	// markers: true,
	onEnter: () => {
		$("#service .right-box .step-ele:nth-of-type(1)").addClass("is-glitch");
	},
	onLeaveBack: () => {
		$("#service .right-box .step-ele:nth-of-type(1)").removeClass("is-glitch");
	},
});
ScrollTrigger.create({
	trigger: "#service .right-box .step-ele:nth-of-type(2) .img-box",
	start: "bottom bottom",
	// markers: true,
	onEnter: () => {
		$("#service .right-box .step-ele:nth-of-type(2)").addClass("is-glitch");
	},
	onLeaveBack: () => {
		$("#service .right-box .step-ele:nth-of-type(2)").removeClass("is-glitch");
	},
});

ScrollTrigger.create({
	trigger: "#service .en",
	start: "top 30%",
	// markers: true,
	onEnter: () => {
		$("#service").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#service").removeClass("is-show");
	},
});
ScrollTrigger.create({
	trigger: "#service .en + .desc-box",
	start: "bottom -10%",
	onEnter: () => {
		$("#service").addClass("is-show2");
	},
	onLeaveBack: () => {
		$("#service").removeClass("is-show2");
	},
});
ScrollTrigger.create({
	trigger: "#service .top-diagonal-box",
	start: "bottom 0%",
	onEnter: () => {
		$("#service").addClass("is-show3");
	},
	onLeaveBack: () => {
		$("#service").removeClass("is-show3");
	},
});
function serviceCalc() {
	const windowWidth = $(window).width() ?? 0;
	if (windowWidth <= 700) {
		const step3Height = $('#service .step3').outerHeight() || 0;
		const step4Height = $('#service .step4').outerHeight() || 0;
		const roadHeight = (step3Height + step4Height) * 1.0;
		$('#service .road-box').css('height', roadHeight + 'px');

		const bottomHeight = $('#service .bottom-diagonal-box').outerHeight() || 0;
		const bottomMargin = parseFloat($('#service .bottom-diagonal-box').css('margin-top')) || 0;
		$('#service .road-box').css('bottom', (bottomHeight + bottomMargin) + 'px');

		const topHeight = $('#service .top-diagonal-box').outerHeight() || 0;
		const topMargin = parseFloat($('#service .top-diagonal-box').css('margin-bottom')) || 0;
		const step1Height = $('#service .step1').outerHeight() || 0;
		$('#service .circle-trace-box').css('top', (topHeight + topMargin + step1Height * 0.5) + 'px');
	} else {
		const descBoxHeight = $('#service .right-box .step-ele:nth-of-type(2) .desc-box').outerHeight() || 0;
		$('#service .road-box').css({
			height: '',
			bottom: descBoxHeight + 'px'
		});
		$('#service .circle-trace-box').css('top', '');
	}
}
$(window).on('load resize', function() {
	serviceCalc();
});

gsap.fromTo("#service .link-box",
	{background: "#00a000", scaleX: 3.0, scaleY: 0.0, opacity: 0.0},
	{background: "#fff", scaleX: 1.0, scaleY: 1.0, opacity: 1.0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#service .link-box p",
			start: "top bottom-=5%",
			end: "top bottom-=15%",
			scrub: 1.0,
			// markers: true,
		}
	}
);






















gsap.fromTo("#landscape",
	{rotateX: 180, rotateY: 90, opacity: 0.0},
	{rotateX: 0, rotateY: 0, opacity: 1.0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#landscape",
			start: "center bottom-=5%",
			end: "center bottom-=30%",
			scrub: 1.0,
			// markers: true,
		}
	}
);



















ScrollTrigger.create({
	trigger: "#expert .center",
	start: "top center",
	onEnter: () => {
		$("#expert").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#expert").removeClass("is-show");
	},
});




















ScrollTrigger.create({
	trigger: "#category .container",
	start: "top top-=3%",
	// markers: true,
	onEnter: () => {
		$(".header-box").addClass("on-green2");
	},
	onLeaveBack: () => {
		$(".header-box").removeClass("on-green2");
	},
});
ScrollTrigger.create({
	trigger: "#category .container",
	start: "bottom top-=3%",
	// markers: true,
	onEnter: () => {
		$(".header-box").removeClass("on-green2");
	},
	onLeaveBack: () => {
		$(".header-box").addClass("on-green2");
	},
});
$(function () {
    const $video = $('#category .video-ele:nth-of-type(5) .video');
    const isMobile = window.matchMedia('(max-width: 600px)').matches;
    const src = isMobile ? $video.data('sp-src') : $video.data('pc-src');
    $video.attr('src', src);
    ($video[0] as HTMLVideoElement).load();
});





















$(function () {
	const $modal = $('.category-modal');
	const $modalBody = $modal.find('.category-modal__body');

	$('.video-ele').on('click', function () {
		if (window.innerWidth > 450) return;
		const $descBox = $(this).find('.desc-box');
		if (!$descBox.length) return;
		$modalBody.html($descBox.html() || '');
		$modal.addClass('is-active');
		$('body').css('overflow', 'hidden');
	});

	function closeModal(): void {
		$modal.removeClass('is-active');
		$('body').css('overflow', '');
	}

	$modal.find('.category-modal__close, .category-modal__overlay').on('click', function () {
		closeModal();
	});
});

$(function () {
	const $modal = $('.project-modal');
	const $modalBody = $modal.find('.project-modal__body');

	$('.project-ele .circle-text').on('click', function () {
		if (window.innerWidth > 450) return;
		const $descBox = $(this).siblings('.desc-box');
		if (!$descBox.length) return;
		$modalBody.html($descBox.html() || '');
		$modal.addClass('is-active');
		$('body').css('overflow', 'hidden');
	});

	function closeModal(): void {
		$modal.removeClass('is-active');
		$('body').css('overflow', '');
	}

	$modal.find('.project-modal__close, .project-modal__overlay').on('click', function () {
		closeModal();
	});
});





















ScrollTrigger.create({
	trigger: "#marugoto .head-box",
	start: "top bottom",
	// markers: true,
	onEnter: () => {
		$("#marugoto .head-box").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#marugoto .head-box").removeClass("is-show");
	},
});
ScrollTrigger.create({
	trigger: "#marugoto .tit-box .desc-box",
	start: "top bottom",
	// markers: true,
	onEnter: () => {
		$("#marugoto .tit-box .desc-box").addClass("is-show");
		$("#marugoto .right-box").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#marugoto .tit-box .desc-box").removeClass("is-show");
		$("#marugoto .right-box").removeClass("is-show");
	},
});
ScrollTrigger.create({
	trigger: "#marugoto .project-ele:nth-of-type(1) .cat-tit-box",
	start: "top bottom",
	// markers: true,
	onEnter: () => {
		$("#marugoto .project-ele:nth-of-type(1) .cat-tit-box").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#marugoto .project-ele:nth-of-type(1) .cat-tit-box").removeClass("is-show");
	},
});
ScrollTrigger.create({
	trigger: "#marugoto .project-ele:nth-of-type(2) .cat-tit-box",
	start: "top bottom",
	// markers: true,
	onEnter: () => {
		$("#marugoto .project-ele:nth-of-type(2) .cat-tit-box").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#marugoto .project-ele:nth-of-type(2) .cat-tit-box").removeClass("is-show");
	},
});


















$('video[data-src]').each(function () {
	const video = this as HTMLVideoElement;
	const observer = new IntersectionObserver((entries, observer) => {
	entries.forEach(entry => {
		if (entry.isIntersecting) {
			video.src = $(video).data('src');
			video.load();
			video.play().catch(error => {
				console.warn('動画の読み込み失敗', error);
			});
			observer.unobserve(video);
		}
	});
	}, {rootMargin: '200px'});
	observer.observe(video);
});

















$('.hover-slider-container').on('mousemove', function(e) {
	var $container = $(this);
	var containerLeft = $container.offset()?.left ?? 0;
	var containerWidth = $container.width() ?? 0;

	var mouseX = e.pageX - containerLeft;
	var percentage = (mouseX / containerWidth) * 100;

	if (percentage < 0) percentage = 0;
	if (percentage > 100) percentage = 100;
	$container.find('.image-before').css('width', percentage + '%');
	$container.find('.slider-line-box').css('left', percentage + '%');
});
if (window.matchMedia('(max-width: 450px)').matches) {
	$('.hover-slider-container').on('touchstart touchmove', function(e) {
		var $container = $(this);
		var originalEvent = e.originalEvent as TouchEvent | undefined;
		if (!originalEvent || !originalEvent.touches.length) return;

		var touch = originalEvent.touches[0];
		var containerLeft = $container.offset()?.left ?? 0;
		var containerWidth = $container.width() ?? 0;
		if (containerWidth === 0) return;

		var touchX = touch.pageX - containerLeft;
		var percentage = (touchX / containerWidth) * 100;
		percentage = Math.max(0, Math.min(100, percentage));

		$container.find('.image-before').css('width', percentage + '%');
		$container.find('.slider-line-box').css('left', percentage + '%');
	});

}

























gsap.fromTo("#result",
	{opacity: 0, scale: 0},
	{opacity: 1, scale: 1, ease: "power1.out",
		scrollTrigger: {
			trigger: "#marugoto .project-box",
			start: "bottom bottom-=20%",
			end: "bottom top+=20%",
			scrub: 1.0,
			// markers: true,
			onLeave: () => {
				$("#result").addClass("is-start");
			},
			onEnterBack: () => {
				$("#result").removeClass("is-start");
			}
		}
	}
);
ScrollTrigger.create({
	trigger: "#marugoto",
	start: "bottom top",
	// markers: true,
	onEnter: () => {
		$("#result").addClass("is-unlock");
		$("#result-scroll-space").addClass("is-unlock");
	},
	onLeaveBack: () => {
		$("#result").removeClass("is-unlock");
		$("#result-scroll-space").removeClass("is-unlock");
	},
});
ScrollTrigger.create({
	trigger: "#result-scroll-space",
	start: "bottom center-=10%",
	// markers: true,
	onEnter: () => {
		$("#result").addClass("is-end");
	},
	onLeaveBack: () => {
		$("#result").removeClass("is-end");
	},
});

function resultCalc() {
	const windowWidth = $(window).width() ?? 0;
	const windowHeight = $(window).height() ?? 0;
	if (windowWidth <= 450) {
		const left3Height = $('#result .left-box').outerHeight() || 0;
		$('#result .fig-box').css('top', (windowHeight * 0.17 + left3Height) + 'px');
	} else {
		const descBoxHeight = $('#service .right-box .step-ele:nth-of-type(2) .desc-box').outerHeight() || 0;
		$('#result .fig-box').css({
			top: '',
		});
	}
}
$(window).on('load resize', function() {
	resultCalc();
});

















ScrollTrigger.create({
	trigger: "#info .tit-box",
	start: "top center",
	// markers: true,
	onEnter: () => {
		$("#info .tit-box").addClass("is-show");
	},
	onLeaveBack: () => {
		$("#info .tit-box").removeClass("is-show");
	},
});


















gsap.fromTo("#promise .fig1-box .img",
	{opacity: 0.1, rotateX: 0, rotateY: -1, translateZ: -50},
	{opacity: 1.0, rotateX: 0, rotateY: -1, translateZ: -25, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top center",
			end: "top top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#promise .fig1-box .img",
	{opacity: 1.0, rotateX: 0, rotateY: -1, translateZ: -25},
	{opacity: 0.3, rotateX: 0, rotateY: -1, translateZ: 0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top",
			end: "bottom bottom",
			scrub: 1.0,
			// markers: true,
		}
	}
);


gsap.fromTo("#promise .fig2-box .img",
	{opacity: 0.3, rotateX: -1, rotateY: 0, translateZ: -100},
	{opacity: 1.0, rotateX: -1, rotateY: 0, translateZ: -50, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top bottom",
			end: "top top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#promise .fig2-box .img",
	{opacity: 1.0, rotateX: -1, rotateY: 0, translateZ: -50},
	{opacity: 0.5, rotateX: -1, rotateY: 0, translateZ: 0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top",
			end: "bottom bottom",
			scrub: 1.0,
			// markers: true,
		}
	}
);


gsap.fromTo("#promise .fig3-box .img",
	{opacity: 0.0, rotateX: 0, rotateY: 1, translateZ: -40},
	{opacity: 1.0, rotateX: 0, rotateY: 1, translateZ: -20, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top center",
			end: "top top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#promise .fig3-box .img",
	{opacity: 1.0, rotateX: 0, rotateY: 1, translateZ: -20},
	{opacity: 0.2, rotateX: 0, rotateY: 1, translateZ: 0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top",
			end: "bottom bottom",
			scrub: 1.0,
			// markers: true,
		}
	}
);


gsap.fromTo("#promise .fig4-box .img",
	{opacity: 0.0, rotateX: 0, rotateY: 1, translateZ: -30},
	{opacity: 1.0, rotateX: 0, rotateY: 1, translateZ: -15, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "center-=20% bottom",
			end: "top top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#promise .fig4-box .img",
	{opacity: 1.0, rotateX: 0, rotateY: 1, translateZ: -15},
	{opacity: 0.5, rotateX: 0, rotateY: 1, translateZ: 0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top",
			end: "bottom bottom",
			scrub: 1.0,
			// markers: true,
		}
	}
);


gsap.fromTo("#promise .fig5-box .img",
	{opacity: 0.0, rotateX: 1, rotateY: 0, translateZ: -40},
	{opacity: 1.0, rotateX: 1, rotateY: 0, translateZ: -10, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "center-=30% bottom",
			end: "top top",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#promise .fig5-box .img",
	{opacity: 1.0, rotateX: 1, rotateY: 0, translateZ: -10},
	{opacity: 0.7, rotateX: 1, rotateY: 0, translateZ: 20, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top",
			end: "bottom bottom",
			scrub: 1.0,
			// markers: true,
		}
	}
);


gsap.fromTo("#promise .fig6-box .img",
	{opacity: 0.0, rotateX: 0, rotateY: 1, translateZ: -40},
	{opacity: 1.0, rotateX: 0, rotateY: 1, translateZ: -20, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top+=40%",
			end: "top top-=40%",
			scrub: 1.0,
			// markers: true,
		}
	}
);
gsap.fromTo("#promise .fig6-box .img",
	{opacity: 1.0, rotateX: 0, rotateY: 1, translateZ: -20},
	{opacity: 0.6, rotateX: 0, rotateY: 1, translateZ: 0, ease: "power1.out",
		scrollTrigger: {
			trigger: "#promise",
			start: "top top-=40%",
			end: "bottom bottom",
			scrub: 1.0,
			// markers: true,
		}
	}
);