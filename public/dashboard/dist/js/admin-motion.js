/*
 * Count up the dashboard numbers once the page is ready. Nothing else, so it
 * stays out of the way of AdminLTE's own widgets.
 */
(function () {
    "use strict";

    var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function animate(el) {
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

    function start() {
        var nodes = document.querySelectorAll("[data-count]");
        Array.prototype.forEach.call(nodes, animate);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", start);
    } else {
        start();
    }
})();
