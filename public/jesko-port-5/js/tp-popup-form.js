/**
 * /home-compact-test-5: moves the single transfer form into the Jesko "cta"
 * pop-up while it is open and back afterwards. Open/close animation stays in Slater.
 */
(function () {
    "use strict";

    function init() {
        var popup = document.querySelector('[pop-up="cta"]');
        var slot = document.querySelector("[data-tp-popup-slot]");
        var form = document.querySelector("#request .transfer-search");
        var inPage = document.querySelector(".tp-jet-form");

        if (!popup || !slot || !form || !inPage) {
            return;
        }

        var home = form.parentNode;
        var placeholder = null;

        function moveIn() {
            if (form.parentNode === slot) {
                return;
            }
            placeholder = document.createElement("div");
            placeholder.className = "tp-form-placeholder";
            placeholder.style.height = form.offsetHeight + "px";
            home.insertBefore(placeholder, form);
            slot.appendChild(form);
            slot.parentNode.scrollTop = 0;
            document.body.classList.add("tp-popup-open");
        }

        function moveOut() {
            if (form.parentNode !== slot) {
                return;
            }
            if (placeholder && placeholder.parentNode) {
                placeholder.parentNode.replaceChild(form, placeholder);
            } else {
                home.appendChild(form);
            }
            placeholder = null;
            document.body.classList.remove("tp-popup-open");
        }

        // Capture phase: the form must be in the panel before Slater measures it.
        document.addEventListener("click", function (event) {
            if (event.target.closest('[pop-up-open="cta"]')) {
                moveIn();
            }
        }, true);

        // Slater sets display:none on the pop-up when its close animation ends.
        new MutationObserver(function () {
            if (popup.style.display === "none") {
                moveOut();
            }
        }).observe(popup, { attributes: true, attributeFilter: ["style"] });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && document.body.classList.contains("tp-popup-open")) {
                var overlay = popup.querySelector('[pop-up-over="cta"]');
                if (overlay) {
                    overlay.click();
                }
            }
        });

        if ("IntersectionObserver" in window) {
            new IntersectionObserver(function (entries) {
                document.body.classList.toggle("tp-form-inview", entries[0].isIntersecting);
            }, { threshold: 0.05 }).observe(inPage);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
