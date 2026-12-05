/**
 * Transfer Point header behaviour for /home-compact-test-3.
 * Isolated from Jesko Slater / Lenis — no GSAP, no ScrollTrigger hooks.
 */
(function () {
    "use strict";

    var root = document.documentElement;
    var storageKey = "transfer-theme";

    function currentTheme() {
        return root.getAttribute("data-theme") === "dark" ? "dark" : "light";
    }

    var themeAnimTimer = null;

    function syncLogo(theme) {
        document.querySelectorAll("header.tp-header .logo-img").forEach(function (img) {
            var lightSrc = img.getAttribute("data-logo-light") || "/logo.png";
            var darkSrc = img.getAttribute("data-logo-dark") || "/logo-white.png";
            var next = theme === "dark" ? darkSrc : lightSrc;
            if (img.getAttribute("src") !== next) {
                img.setAttribute("src", next);
            }
        });
    }

    function paintTheme(theme) {
        root.classList.add("theme-animating");
        if (themeAnimTimer) {
            clearTimeout(themeAnimTimer);
        }
        themeAnimTimer = setTimeout(function () {
            root.classList.remove("theme-animating");
            themeAnimTimer = null;
        }, 280);

        root.setAttribute("data-theme", theme);
        syncLogo(theme);
        document.querySelectorAll("[data-theme-choice]").forEach(function (button) {
            var selected = button.getAttribute("data-theme-choice") === theme;
            button.setAttribute("aria-pressed", selected ? "true" : "false");
        });
    }

    document.querySelectorAll("[data-theme-choice]").forEach(function (button) {
        button.addEventListener("click", function () {
            var theme = button.getAttribute("data-theme-choice") === "dark" ? "dark" : "light";
            paintTheme(theme);
            try {
                localStorage.setItem(storageKey, theme);
            } catch (e) {}
        });
    });

    try {
        var saved = localStorage.getItem(storageKey);
        if (saved === "dark" || saved === "light") {
            paintTheme(saved);
        } else {
            paintTheme(currentTheme());
        }
    } catch (e) {
        paintTheme(currentTheme());
    }
    root.classList.add("theme-ready");

    document.addEventListener("DOMContentLoaded", function () {
        var header = document.querySelector("header.tp-header");
        var menuButton = document.querySelector("header.tp-header .menu-button");
        var menuClose = document.querySelector(".tp-menu-overlay .menu-close");
        var menuOverlay = document.querySelector(".tp-menu-overlay");
        var menuLinks = document.querySelectorAll(".tp-menu-overlay .menu__item");
        var sectionsMenu = document.querySelector("[data-h3-nav-mobile]");

        function getScrollY() {
            if (window.lenis && typeof window.lenis.scroll === "number") {
                return window.lenis.scroll;
            }
            return window.scrollY || window.pageYOffset || 0;
        }

        function syncHeaderSolid() {
            if (!header) {
                return;
            }
            var threshold = Math.max(32, Math.round(window.innerHeight * 0.1));
            header.classList.toggle("is-solid", getScrollY() > threshold);
        }

        syncHeaderSolid();
        window.addEventListener("scroll", syncHeaderSolid, { passive: true });
        window.addEventListener("resize", syncHeaderSolid);

        // Lenis may expose itself later via Slater; poll briefly then attach if found.
        var lenisTries = 0;
        var lenisTimer = setInterval(function () {
            lenisTries += 1;
            if (window.lenis && typeof window.lenis.on === "function") {
                window.lenis.on("scroll", syncHeaderSolid);
                clearInterval(lenisTimer);
            } else if (lenisTries > 40) {
                clearInterval(lenisTimer);
            }
        }, 250);

        if (sectionsMenu) {
            sectionsMenu.addEventListener("click", function (event) {
                if (event.target.closest("a")) {
                    sectionsMenu.open = false;
                }
            });
            document.addEventListener("click", function (event) {
                if (sectionsMenu.open && !sectionsMenu.contains(event.target)) {
                    sectionsMenu.open = false;
                }
            });
        }

        if (!menuButton || !menuClose || !menuOverlay) {
            return;
        }

        function stopLenis() {
            if (window.lenis && typeof window.lenis.stop === "function") {
                window.lenis.stop();
            }
        }

        function startLenis() {
            if (window.lenis && typeof window.lenis.start === "function") {
                window.lenis.start();
            }
        }

        function openMenu() {
            menuOverlay.classList.add("active");
            document.body.classList.add("tp-menu-open");
            menuButton.setAttribute("aria-expanded", "true");
            stopLenis();
        }

        function closeMenu() {
            menuOverlay.classList.remove("active");
            document.body.classList.remove("tp-menu-open");
            menuButton.setAttribute("aria-expanded", "false");
            startLenis();
        }

        menuButton.addEventListener("click", openMenu);
        menuClose.addEventListener("click", closeMenu);
        menuLinks.forEach(function (link) {
            link.addEventListener("click", closeMenu);
        });
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeMenu();
            }
        });
    });
})();
