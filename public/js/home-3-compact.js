(function () {
    const root = document.querySelector("[data-h3-flight]");

    if (!root) {
        return;
    }

    const pick = (selector) => root.querySelector(selector);
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    const header = document.querySelector(".header");
    const cabinBox = pick("[data-h3-cabin]");
    let fit = 1;

    // The frame image is drawn in a 2:1 cover box; the window box is 18.96% of its width
    // with a 1:1.38 aspect, and the bevelled frame around it adds ~38% width and ~30% height.
    // On landscape keep --h3-fit at 1 so the cabin wall covers the viewport like home-2.
    // Portrait may still shrink the cabin so the porthole clears the fixed header.
    const fitPorthole = () => {
        const headerHeight = header ? header.offsetHeight : 0;
        const stageHeight = cabinBox.offsetHeight;
        const layerScale = parseFloat(getComputedStyle(root).getPropertyValue("--h3-layer-scale")) || 1;
        const coverWidth = Math.max(cabinBox.offsetWidth, stageHeight * 2);
        const boxWidth = coverWidth * 0.1896 * layerScale;
        const frameWidth = boxWidth * 1.38;
        const frameHeight = boxWidth * 1.38 * 1.3;
        const gapTop = Math.min(64, Math.max(20, window.innerHeight * 0.06));
        const gapBottom = gapTop + Math.min(72, Math.max(40, window.innerHeight * 0.07));
        const roomHeight = window.innerHeight - headerHeight - gapTop - gapBottom;
        const roomWidth = window.innerWidth - 32;
        const roomCenter = headerHeight + gapTop + roomHeight / 2;
        const portrait = window.innerHeight > window.innerWidth;
        // Minimum fit that still keeps the scaled cabin wall covering the stage width.
        const coverFit = cabinBox.offsetWidth > 0
            ? root.clientWidth / (cabinBox.offsetWidth * layerScale)
            : 1;

        if (portrait) {
            fit = Math.min(1, roomHeight / frameHeight, roomWidth / frameWidth);
            if (Number.isFinite(coverFit) && coverFit > 0) {
                fit = Math.max(fit, Math.min(1, coverFit));
            }
        } else {
            fit = 1;
        }

        root.style.setProperty("--h3-fit", fit.toFixed(4));
        root.style.setProperty("--h3-porthole-shift", Math.round(roomCenter - stageHeight / 2) + "px");
        document.documentElement.style.setProperty("--h3-header-h", headerHeight + "px");
    };

    const orderSection = pick("[data-h3-order]");
    const stage = pick("[data-h3-stage]");

    // Фон хедера только по позиции scrollY: прозрачный у самого верха,
    // solid после ухода с начальной области hero. Без привязки к #request
    // и без зависимости от направления прокрутки.
    const syncHeaderSolid = () => {
        if (!header) {
            return;
        }

        const stageHeight = stage?.offsetHeight || window.innerHeight;
        const threshold = Math.max(32, Math.round(stageHeight * 0.1));
        header.classList.toggle("is-solid", window.scrollY > threshold);
    };

    fitPorthole();
    syncHeaderSolid();
    window.addEventListener("scroll", syncHeaderSolid, { passive: true });
    window.addEventListener("resize", () => {
        fitPorthole();
        syncHeaderSolid();
    });

    const sectionsMenu = document.querySelector("[data-h3-nav-mobile]");

    if (sectionsMenu) {
        sectionsMenu.addEventListener("click", (event) => {
            if (event.target.closest("a")) {
                sectionsMenu.open = false;
            }
        });
        document.addEventListener("click", (event) => {
            if (sectionsMenu.open && !sectionsMenu.contains(event.target)) {
                sectionsMenu.open = false;
            }
        });
    }

    // CTA вынесена из .h3-flight (fixed к окну) — ищем в document, не только в root.
    const ctaLayer = document.querySelector("[data-h3-cta-layer]");
    const ctaRoot = document.querySelector("[data-h3-cta]");
    const ctaLink = document.querySelector("[data-h3-cta-link]");
    const ctaMagnet = document.querySelector("[data-h3-cta-magnet]");
    const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)");
    const magneticOk = window.matchMedia("(min-width: 992px)");

    const requestModal = document.querySelector("[data-h3-request-modal]");
    const requestDialog = document.querySelector("[data-h3-request-dialog]");
    const requestMount = document.querySelector("[data-h3-request-mount]");
    const requestHome = document.querySelector("[data-h3-form-home]");
    const requestBackdrop = requestModal?.querySelector(".h3-request-modal__backdrop");
    let requestFormNode = requestHome?.querySelector("[data-transfer-form]")?.closest(".transfer-search")
        || requestHome?.querySelector(".transfer-search");
    let requestOpen = false;
    let requestBusy = false;

    const placeRequestForm = (target) => {
        if (!requestFormNode || !target || requestFormNode.parentElement === target) {
            return;
        }

        target.appendChild(requestFormNode);
    };

    const closeRequestModal = () => {
        if (!requestModal || !requestDialog || !requestOpen || requestBusy) {
            return;
        }

        requestBusy = true;

        const finish = () => {
            placeRequestForm(requestHome);
            requestModal.hidden = true;
            requestModal.classList.remove("is-open");
            document.body.classList.remove("h3-request-open");
            requestOpen = false;
            requestBusy = false;

            if (ctaLink) {
                ctaLink.setAttribute("aria-expanded", "false");
            }
        };

        if (!window.gsap || reduceMotion.matches) {
            if (requestBackdrop) {
                requestBackdrop.style.opacity = "0";
            }

            requestDialog.style.opacity = "0";
            finish();
            return;
        }

        const tl = gsap.timeline({
            defaults: { ease: "power2.in" },
            onComplete: finish,
        });

        tl.to(requestDialog, { y: 24, opacity: 0, scale: 0.985, duration: 0.28 }, 0);

        if (requestBackdrop) {
            tl.to(requestBackdrop, { opacity: 0, duration: 0.28 }, 0);
        }
    };

    const openRequestModal = (event) => {
        if (event) {
            event.preventDefault();
        }

        if (!requestModal || !requestDialog || !requestMount || requestOpen || requestBusy) {
            return;
        }

        requestBusy = true;
        placeRequestForm(requestMount);
        requestModal.hidden = false;
        requestModal.classList.add("is-open");
        document.body.classList.add("h3-request-open");
        requestOpen = true;

        if (ctaLink) {
            ctaLink.setAttribute("aria-expanded", "true");
        }

        const focusClose = requestModal.querySelector("[data-h3-request-close]");

        if (!window.gsap || reduceMotion.matches) {
            if (requestBackdrop) {
                requestBackdrop.style.opacity = "1";
            }

            requestDialog.style.opacity = "1";
            requestDialog.style.transform = "none";
            requestBusy = false;
            focusClose?.focus();
            return;
        }

        gsap.set(requestDialog, { y: 36, opacity: 0, scale: 0.98 });

        if (requestBackdrop) {
            gsap.set(requestBackdrop, { opacity: 0 });
        }

        const tl = gsap.timeline({
            defaults: { ease: "power3.out" },
            onComplete: () => {
                requestBusy = false;
                focusClose?.focus();
            },
        });

        if (requestBackdrop) {
            tl.to(requestBackdrop, { opacity: 1, duration: 0.38 }, 0);
        }

        tl.to(requestDialog, { y: 0, opacity: 1, scale: 1, duration: 0.48 }, 0.04);
    };

    document.querySelectorAll("[data-h3-request-open]").forEach((node) => {
        node.addEventListener("click", openRequestModal);
    });

    requestModal?.querySelectorAll("[data-h3-request-close]").forEach((node) => {
        node.addEventListener("click", closeRequestModal);
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && requestOpen) {
            closeRequestModal();
        }
    });

    const splitCtaChars = (node) => {
        const raw = node.textContent || "";
        node.textContent = "";

        [...raw].forEach((char) => {
            const span = document.createElement("span");
            span.className = "h3-cta__char";
            span.textContent = char === " " ? "\u00A0" : char;
            node.appendChild(span);
        });

        return [...node.children];
    };

    const initCtaHover = () => {
        if (!window.gsap || !ctaLink || reduceMotion.matches || !finePointer.matches) {
            return;
        }

        const texts = ctaLink.querySelectorAll("[data-h3-cta-text]");
        const icons = ctaLink.querySelectorAll("[data-h3-cta-icon]");

        if (texts.length < 2 || icons.length < 2) {
            return;
        }

        const [textA, textB] = texts;
        const [iconA, iconB] = icons;
        const charsA = splitCtaChars(textA);
        const charsB = splitCtaChars(textB);

        gsap.set(charsA, { yPercent: 0, opacity: 1 });
        gsap.set(charsB, { yPercent: 100, opacity: 0 });
        gsap.set(iconA, { xPercent: 0, yPercent: 0 });
        gsap.set(iconB, { xPercent: -150, yPercent: 75 });

        const hover = gsap.timeline({ paused: true });

        hover
            .to(charsA, {
                yPercent: -100,
                opacity: 0,
                duration: 0.55,
                ease: "power2.out",
                stagger: 0.012,
            }, 0)
            .to(charsB, {
                yPercent: 0,
                opacity: 1,
                duration: 0.55,
                ease: "power2.out",
                stagger: 0.012,
            }, 0)
            .to(iconA, {
                xPercent: 150,
                yPercent: -75,
                duration: 0.7,
                ease: "power2.inOut",
            }, 0)
            .to(iconB, {
                xPercent: 0,
                yPercent: 0,
                duration: 0.7,
                ease: "power2.inOut",
            }, 0);

        ctaLink.addEventListener("mouseenter", () => hover.play());
        ctaLink.addEventListener("mouseleave", () => hover.reverse());
        ctaLink.addEventListener("focusin", () => hover.play());
        ctaLink.addEventListener("focusout", () => hover.reverse());
    };

    const initCtaMagnetic = () => {
        if (!window.gsap || !ctaMagnet || reduceMotion.matches || !finePointer.matches) {
            return;
        }

        const strength = parseFloat(ctaMagnet.getAttribute("data-magnetic-strength") || "18");
        let active = false;

        const reset = (immediate) => {
            gsap.killTweensOf(ctaMagnet);

            if (immediate) {
                gsap.set(ctaMagnet, { x: 0, y: 0, rotate: 0 });
                return;
            }

            gsap.to(ctaMagnet, {
                x: 0,
                y: 0,
                rotate: 0,
                duration: 1.4,
                ease: "elastic.out(1, 0.35)",
            });
        };

        const onMove = (event) => {
            if (!magneticOk.matches || !active) {
                return;
            }

            const box = ctaMagnet.getBoundingClientRect();
            const x = ((event.clientX - box.left) / box.width - 0.5) * (strength / 16);
            const y = ((event.clientY - box.top) / box.height - 0.5) * (strength / 16);

            gsap.to(ctaMagnet, {
                x: `${x}em`,
                y: `${y}em`,
                rotate: 0.001,
                duration: 1.2,
                ease: "power4.out",
                overwrite: true,
            });
        };

        ctaMagnet.addEventListener("pointerenter", () => {
            if (!magneticOk.matches) {
                return;
            }

            active = true;
        });
        ctaMagnet.addEventListener("pointerleave", () => {
            active = false;
            reset(false);
        });
        ctaMagnet.addEventListener("pointermove", onMove);

        magneticOk.addEventListener("change", () => {
            active = false;
            reset(true);
        });
    };

    initCtaHover();
    initCtaMagnetic();

    if (!window.gsap || !window.ScrollTrigger || reduceMotion.matches) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    const lite = Boolean(navigator.connection?.saveData)
        || ((navigator.hardwareConcurrency || 8) <= 4 && (navigator.deviceMemory || 8) <= 4);

    root.classList.add("is-animated", "is-at-start");
    root.classList.toggle("is-lite", lite);
    syncHeaderSolid();

    const runway = pick("[data-h3-runway]");
    const order = orderSection;
    const cabin = cabinBox;
    const sky = pick("[data-h3-sky]");
    const bandNear = pick("[data-h3-band-near]");
    const bandFar = pick("[data-h3-band-far]");
    const wisps = pick("[data-h3-wisps]");
    const land = pick("[data-h3-land]");
    const deck = pick("[data-h3-deck]");
    const fog = pick("[data-h3-fog]");
    const shade = pick("[data-h3-shade]");
    const shadeSheet = shade.querySelector(".h3-cabin__shade-sheet");
    const shadeLit = pick("[data-h3-shade-lit]");
    const leftCopy = pick("[data-h3-left]");
    const rightCopy = pick("[data-h3-right]");
    const hint = pick("[data-h3-hint]");
    const glow = pick("[data-h3-glow]");
    const vignette = pick("[data-h3-vignette]");
    const haze = pick("[data-h3-haze]");
    const cloudwall = pick("[data-h3-cloudwall]");
    const scrub = true;
    const halfWidth = () => window.innerWidth * 0.5;

    // Compact runway (~160vh vs 360vh): give the porthole a larger share of the
    // shorter scrub so the zoom stays smooth instead of feeling snapped.
    const porthole = 0.64;
    const at = (position) => position * porthole;

    // Where each cloud mass drifts while the camera sinks below the deck.
    const masses = [
        { x: -58, y: -72, scale: 1.5, fade: 0.69 },
        { x: 56, y: -74, scale: 1.5, fade: 0.71 },
        { x: -78, y: -36, scale: 1.65, fade: 0.65 },
        { x: 78, y: -34, scale: 1.65, fade: 0.67 },
        { x: 26, y: -48, scale: 2.2, fade: 0.62 },
        { x: -4, y: -88, scale: 2.4, fade: 0.64 },
        { x: -12, y: -64, scale: 1.9, fade: 0.72 },
    ];

    // Closed shade — same as CSS first paint, so JS start does not flash a different state.
    gsap.set(shade, { y: 0, yPercent: 0 });
    gsap.set(shadeSheet, { scaleY: 1 });
    gsap.set(shadeLit, { opacity: 0 });

    // First-frame values only. Mid-timeline fromTo must NOT immediateRender these, or the
    // first reverse through the near-start zone re-applies stale "from" matrices and flickers.
    gsap.set(sky, { yPercent: 0, scale: 1.04 });
    gsap.set(bandNear, { yPercent: 0, scale: 1, opacity: 1 });
    gsap.set(bandFar, { yPercent: 0, scale: 1 });
    gsap.set([wisps, fog, deck, land, cloudwall].filter(Boolean), {
        opacity: 0,
        scale: 1,
        xPercent: 0,
        yPercent: 0,
    });

    const wall = pick(".h3-cabin__wall img");
    const wallReady = wall.complete ? Promise.resolve() : wall.decode().catch(() => {});

    Promise.race([wallReady, new Promise((resolve) => setTimeout(resolve, 1800))]).then(() => {
        gsap.timeline({ delay: 0.35, defaults: { duration: 1.7, ease: "power3.inOut" } })
            .to(shade, { yPercent: -92 }, 0)
            .to(shadeSheet, { scaleY: 0.5 }, 0)
            .to(shadeLit, { opacity: 1, duration: 0.9, ease: "power1.out" }, 0.8);
    });

    const scene = gsap.timeline({
        // immediateRender:false is required for scrubbed fromTo — otherwise "from" values of
        // later tweens are painted at load and glitch on the first reverse near progress 0.
        defaults: { ease: "none", force3D: false, immediateRender: false },
        scrollTrigger: {
            trigger: root,
            start: "top top",
            end: () => "+=" + runway.offsetHeight,
            scrub,
            invalidateOnRefresh: true,
            onUpdate: (self) => {
                root.classList.toggle("is-at-start", self.progress === 0);

                if (self.progress > 0) {
                    return;
                }

                // Drop identity matrices GSAP may leave on the cabin after reverse.
                if (cabin.style.transform) {
                    gsap.set([cabin, glow].filter(Boolean), {
                        clearProps: "transform,translate,rotate,scale",
                    });
                }
            },
        },
    });

    scene
        .to(cabin, { scale: () => 6.5 / fit, xPercent: -2, duration: at(0.72) }, 0)
        .to(leftCopy, { x: () => -halfWidth(), scale: 1.6, autoAlpha: 0, duration: at(0.34) }, 0)
        .to(rightCopy, { x: () => halfWidth(), scale: 1.6, autoAlpha: 0, duration: at(0.34) }, 0)
        .to(hint, { autoAlpha: 0, duration: at(0.1) }, 0)
        .to(vignette, { opacity: 0, duration: at(0.42) }, 0)
        .to(glow, { opacity: 0, duration: at(0.28) }, 0)
        .to(haze, { opacity: 0.6, duration: at(0.14), ease: "sine.in" }, at(0.3))
        .to(haze, { opacity: 0, duration: at(0.2), ease: "sine.out" }, at(0.44))
        .fromTo(sky, { yPercent: 0, scale: 1.04 }, { yPercent: -50, scale: 1.22, duration: at(1) }, 0)
        .fromTo(bandNear, { yPercent: 0, scale: 1 }, { yPercent: 38, scale: 2.4, opacity: 0.25, duration: at(1) }, 0)
        .fromTo(bandFar, { scale: 1, yPercent: 0 }, { yPercent: 18, scale: 1.5, duration: at(1) }, 0)
        .fromTo(wisps, { opacity: 0, scale: 0.55, yPercent: 6 }, { opacity: 0.92, scale: 2.5, yPercent: -4, duration: at(0.58), ease: "power1.in" }, at(0.42))
        .to(wisps, { opacity: 0, duration: 0.05 }, 0.62)
        .fromTo(cloudwall, { opacity: 0 }, { opacity: 1, duration: at(0.24), ease: "sine.in" }, at(0.58))
        .to(cloudwall, { opacity: 0, duration: 0.1 }, 0.64)
        .fromTo("[data-h3-puff-a]", { xPercent: -48, scale: 0.9 }, { xPercent: -72, scale: 2.1, duration: at(0.48) }, at(0.54))
        .fromTo("[data-h3-puff-b]", { xPercent: -52, scaleX: -0.9, scaleY: 0.9 }, { xPercent: -24, scaleX: -2.4, scaleY: 2.4, duration: at(0.48) }, at(0.54))
        .fromTo("[data-h3-puff-c]", { xPercent: -50, scale: 1, yPercent: 0 }, { xPercent: -46, scale: 2.8, yPercent: 30, duration: at(0.48) }, at(0.54));

    // Inside the cloud: slightly longer white-out so the sky→land cut stays hidden
    // when scrubbing over the shorter runway.
    scene
        .fromTo(fog, { opacity: 0 }, { opacity: 1, duration: 0.12, ease: "sine.inOut" }, 0.5)
        .fromTo(deck, { opacity: 0 }, { opacity: 1, duration: 0.03 }, 0.58)
        .fromTo(land, { opacity: 0 }, { opacity: 1, duration: 0.03 }, 0.59)
        .to(fog, { opacity: 0, duration: 0.14, ease: "sine.inOut" }, 0.64);

    // Below the deck: cloud masses part up and to the sides, land opens through the gaps.
    masses.forEach((mass, index) => {
        scene
            .fromTo(`[data-h3-mass="${index + 1}"]`,
                { xPercent: 0, yPercent: 0, scale: 1, opacity: 1 },
                { xPercent: mass.x, yPercent: mass.y, scale: mass.scale, duration: 0.28, ease: "power1.in" },
                0.65)
            .to(`[data-h3-mass="${index + 1}"]`, {
                opacity: 0,
                duration: 0.12,
                ease: "sine.in",
            }, Math.min(0.92, mass.fade * 0.92 + 0.08));
    });

    scene
        .fromTo("[data-h3-texture-a]", { xPercent: -50, yPercent: 0, scale: 1.4, opacity: 1 }, { xPercent: -78, yPercent: -90, scale: 3, opacity: 0, duration: 0.26 }, 0.65)
        .fromTo("[data-h3-texture-b]", { xPercent: -44, yPercent: 0, scaleX: -1.5, scaleY: 1.5, opacity: 1 }, { xPercent: -20, yPercent: -110, scaleX: -3.4, scaleY: 3.4, opacity: 0, duration: 0.26 }, 0.67)
        .fromTo("[data-h3-deck-veils]", { xPercent: -50, yPercent: 0, scale: 1, opacity: 0.7 }, { xPercent: -50, yPercent: -40, scale: 2.2, opacity: 0, duration: 0.26 }, 0.65)
        .to(deck, { opacity: 0, duration: 0.06 }, 0.88)
        .fromTo("[data-h3-land-camera]", { scale: 1.14, yPercent: -3 }, { scale: 1, yPercent: 0, duration: 0.28, ease: "power2.out" }, 0.6)
        .to("[data-h3-land-camera]", { scale: 1.08, duration: 0.14, ease: "sine.out" }, 0.89)
        .fromTo("[data-h3-land-haze]", { opacity: 1, yPercent: 0 }, { opacity: 0.45, yPercent: -6, duration: 0.3 }, 0.6);

    const orderBackdrop = pick("[data-h3-order-backdrop]");
    const orderScene = gsap.timeline({
        defaults: { ease: "none", force3D: false, immediateRender: false },
        scrollTrigger: {
            trigger: order,
            start: "top bottom",
            end: "top 18%",
            scrub,
            invalidateOnRefresh: true,
        },
    })
        .fromTo("[data-h3-land-drift]", { scale: 1, yPercent: 0 }, { scale: 1.05, yPercent: -1.5, duration: 1 }, 0)
        .fromTo("[data-h3-tint]", { opacity: 0 }, { opacity: 1, duration: 1 }, 0)
        .fromTo("[data-h3-head]", { autoAlpha: 0, y: 48 }, { autoAlpha: 1, y: 0, duration: 0.5, ease: "power2.out" }, 0.1)
        .fromTo("[data-h3-form-home] .transfer-search, [data-h3-form] .transfer-search", { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.4 }, 0.16)
        .fromTo("[data-h3-veil]", { opacity: 1, scale: 0.92 }, { opacity: 0, scale: 1.35, duration: 0.6, ease: "power1.in" }, 0.18);

    if (orderBackdrop) {
        orderScene.fromTo(orderBackdrop, { opacity: 0 }, { opacity: 1, duration: 0.85 }, 0.08);
    }

    let refreshTimer = 0;
    let lastHeight = order.offsetHeight;

    new ResizeObserver(() => {
        if (order.offsetHeight === lastHeight) {
            return;
        }

        lastHeight = order.offsetHeight;
        clearTimeout(refreshTimer);
        refreshTimer = setTimeout(() => ScrollTrigger.refresh(), 200);
    }).observe(order);

    reduceMotion.addEventListener("change", () => window.location.reload());
}());
