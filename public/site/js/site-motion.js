/*
 * Small progressive enhancements for the public site: reveal on scroll,
 * counters and a light parallax on the hero. No dependencies.
 */
(function () {
    "use strict";

    var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var supportsIO = "IntersectionObserver" in window;

    /* ---------- reveal on scroll ---------- */
    var revealSelectors = [
        ".featured .post",
        "main .card",
        ".categories ul .btn_2",
        ".landing-stats li",
        ".title_featured",
        ".title2"
    ];

    if (!reduceMotion && supportsIO) {
        var targets = document.querySelectorAll(revealSelectors.join(","));

        if (targets.length) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    entry.target.classList.add("revealed");
                    observer.unobserve(entry.target);
                });
            }, { rootMargin: "0px 0px -8% 0px", threshold: 0.05 });

            Array.prototype.forEach.call(targets, function (el, index) {
                el.style.transitionDelay = (index % 4) * 70 + "ms";
                el.classList.add("will-reveal");
                observer.observe(el);
            });
        }
    }

    /* ---------- counters ---------- */
    function animateCount(el) {
        var target = parseInt(el.getAttribute("data-count"), 10) || 0;

        if (reduceMotion) {
            el.textContent = target;
            return;
        }

        var duration = 900;
        var start = null;

        function step(timestamp) {
            if (start === null) {
                start = timestamp;
            }
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

    var counters = document.querySelectorAll("[data-count]");

    if (counters.length) {
        if (!reduceMotion && supportsIO) {
            var counterObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    animateCount(entry.target);
                    counterObserver.unobserve(entry.target);
                });
            }, { threshold: 0.4 });

            Array.prototype.forEach.call(counters, function (el) {
                counterObserver.observe(el);
            });
        } else {
            Array.prototype.forEach.call(counters, animateCount);
        }
    }

    /* ---------- hero parallax ---------- */
    var hero = document.querySelector(".landing");

    if (hero && !reduceMotion) {
        var ticking = false;

        window.addEventListener("scroll", function () {
            if (ticking) {
                return;
            }
            ticking = true;
            window.requestAnimationFrame(function () {
                var offset = Math.min(window.pageYOffset || 0, 400);
                hero.style.backgroundPositionY = offset * 0.18 + "px";
                ticking = false;
            });
        }, { passive: true });
    }
})();
