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
	ScrollTrigger.refresh();
	Splitting();
	$('#fv').addClass("is-show");
	setTimeout(function() {
		$('#fv').addClass("is-end");
		$('#intro').addClass("is-show");
	}, 1000);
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















gsap.fromTo("#career",
	{clipPath: "inset(50% 50% 50% 50%)"},
	{clipPath: "inset(0% 0% 0% 0%)", ease: "power1.out",
		scrollTrigger: {
			trigger: "#career",
			start: "top bottom",
			end: "top center-=40%",
			scrub: 1.0,
			// markers: true,
		}
	}
);

const tl = gsap.timeline({
    scrollTrigger: {
        trigger: "#career",
        start: "top top",
        end: "bottom bottom",
        scrub: 1,
        // markers: true,
    }
});

// scene1 がめくれて scene2 が見える
tl.to("#career .scene1", {
    clipPath: "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)",
    top: "-3vh",
    scale: 1,
    ease: "none",
});

// scene2 がめくれて scene3 が見える
tl.to("#career .scene2", {
    clipPath: "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)",
    top: "-3vh",
    scale: 1,
    ease: "none",
});

// scene3 がめくれて scene4 が見える
tl.to("#career .scene3", {
    clipPath: "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)",
    top: "-3vh",
    scale: 1,
    ease: "none",
});





