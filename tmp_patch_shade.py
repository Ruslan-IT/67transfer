from pathlib import Path

js = Path(r"d:\OSPanel\home\67transfer.local\main\public\jesko-port-5\js\slater-45776.js")
html = Path(r"d:\OSPanel\home\67transfer.local\main\public\jesko-port-5\index.html")
s = js.read_text(encoding="utf-8")

# 1) Replace initPreloaderWindow with closed-set + open helpers.
old_window = (
    "function initPreloaderWindow(e){const t=document.querySelector(\"[preloader-window-c]\");"
    "t&&gsap.fromTo(t,{yPercent:0,scaleY:1},{yPercent:-92,scaleY:.5,duration:1.2,delay:e,ease:\"InOut\"});"
    "const o=document.querySelector(\"[preloader-knob-c]\");o&&gsap.fromTo(o,{yPercent:0},{yPercent:-92,duration:1.2,delay:e,ease:\"InOut\"});"
    "const r=document.querySelector(\"[preloader-knob-2]\");r&&gsap.fromTo(r,{opacity:0},{opacity:1,duration:1.2,delay:e,ease:\"InOut\"});"
    "const n=document.querySelector(\"[preloader-front-over]\");n&&gsap.fromTo(n,{opacity:1},{opacity:0,duration:1.2,delay:e+.4,ease:\"InOut\"})}"
)

new_window = (
    # Force closed shade before the hero is revealed (no baked open transforms).
    "function setPreloaderWindowClosed(){"
    "const e=document.querySelector(\"[preloader-window-c]\"),"
    "t=document.querySelector(\"[preloader-knob-c]\"),"
    "o=document.querySelector(\"[preloader-knob-2]\"),"
    "r=document.querySelector(\"[preloader-front-over]\");"
    "e&&(gsap.killTweensOf(e),gsap.set(e,{yPercent:0,scaleY:1}));"
    "t&&(gsap.killTweensOf(t),gsap.set(t,{yPercent:0}));"
    "o&&(gsap.killTweensOf(o),gsap.set(o,{opacity:0}));"
    "r&&(gsap.killTweensOf(r),gsap.set(r,{opacity:1}))}"
    # Open only after the porthole is already visible (post-preloader).
    "function openPreloaderWindow(e=1.35){"
    "const t=document.querySelector(\"[preloader-window-c]\"),"
    "o=document.querySelector(\"[preloader-knob-c]\"),"
    "r=document.querySelector(\"[preloader-knob-2]\"),"
    "n=document.querySelector(\"[preloader-front-over]\");"
    "setPreloaderWindowClosed();"
    "t&&gsap.to(t,{yPercent:-92,scaleY:.5,duration:e,ease:\"InOut\"});"
    "o&&gsap.to(o,{yPercent:-92,duration:e,ease:\"InOut\"});"
    "r&&gsap.to(r,{opacity:1,duration:e,ease:\"InOut\"});"
    "n&&gsap.to(n,{opacity:0,duration:Math.max(.6,e-.35),delay:.25,ease:\"InOut\"})}"
    # Keep the name for existing call sites: only lock closed during preloader.
    "function initPreloaderWindow(e){setPreloaderWindowClosed()}"
)

if old_window not in s:
    raise SystemExit("initPreloaderWindow anchor missing")
s = s.replace(old_window, new_window, 1)

# 2) After preloader fade completes, open the shade, then run page scripts.
old_complete = (
    "onComplete:()=>{e.style.display=\"none\";document.body.style.overflow=\"\";"
    "document.body.removeAttribute(\"data-lenis-prevent\");window.__tpPreloaderActive=false;"
    "window.__tpInitialScriptsDone||(window.__tpInitialScriptsDone=true,initScripts(),ScrollTrigger.refresh());}"
)
new_complete = (
    "onComplete:()=>{e.style.display=\"none\";document.body.style.overflow=\"\";"
    "document.body.removeAttribute(\"data-lenis-prevent\");window.__tpPreloaderActive=false;"
    "openPreloaderWindow(1.35);"
    "window.__tpInitialScriptsDone||(window.__tpInitialScriptsDone=true,initScripts(),ScrollTrigger.refresh());}"
)
if old_complete not in s:
    raise SystemExit("preloader onComplete anchor missing")
s = s.replace(old_complete, new_complete, 1)

# 3) Barba/preloader-hide path: open after hide instead of re-running delayed fromTo.
old_hide = (
    "function initPreloaderHide(){const e=document.querySelector(\"[preloader]\");"
    "e&&(e.style.display=\"none\",e.style.opacity=\"0\",document.body.style.overflow=\"\","
    "document.body.removeAttribute(\"data-lenis-prevent\")),initPreloaderWindow()}"
)
new_hide = (
    "function initPreloaderHide(){const e=document.querySelector(\"[preloader]\");"
    "e&&(e.style.display=\"none\",e.style.opacity=\"0\",document.body.style.overflow=\"\","
    "document.body.removeAttribute(\"data-lenis-prevent\")),openPreloaderWindow(1.35)}"
)
if old_hide not in s:
    raise SystemExit("initPreloaderHide anchor missing")
s = s.replace(old_hide, new_hide, 1)

js.write_text(s, encoding="utf-8")
out = js.read_text(encoding="utf-8")
assert "function setPreloaderWindowClosed()" in out
assert "function openPreloaderWindow(" in out
assert "openPreloaderWindow(1.35)" in out
print("js patched")

# 4) Fix baked Webflow export: open transforms -> closed defaults.
h = html.read_text(encoding="utf-8")
replacements = [
    (
        'preloader-knob-c="" class="hero-w_bg_window_knob_"\n'
        '                                                 style="translate: none; rotate: none; scale: none; transform: translate(0%, -92%);">',
        'preloader-knob-c="" class="hero-w_bg_window_knob_"\n'
        '                                                 style="translate: none; rotate: none; scale: none; transform: translate(0%, 0%);">',
    ),
    (
        'preloader-knob-2="" class="hero-w_bg_window_knob-2"\n'
        '                                                     style="opacity: 1;">',
        'preloader-knob-2="" class="hero-w_bg_window_knob-2"\n'
        '                                                     style="opacity: 0;">',
    ),
    (
        'preloader-window-c="" class="hero-w_bg_window_bg_"\n'
        '                                                 style="translate: none; rotate: none; scale: none; transform: translate(0%, -92%) scale(1, 0.5);">',
        'preloader-window-c="" class="hero-w_bg_window_bg_"\n'
        '                                                 style="translate: none; rotate: none; scale: none; transform: translate(0%, 0%) scale(1, 1);">',
    ),
    (
        'preloader-front-over="" class="hero-w_bg_front-over" style="opacity: 0;">',
        'preloader-front-over="" class="hero-w_bg_front-over" style="opacity: 1;">',
    ),
]
for old, new in replacements:
    if old not in h:
        raise SystemExit(f"HTML anchor missing:\n{old[:120]}")
    h = h.replace(old, new, 1)

html.write_text(h, encoding="utf-8")
print("html patched")
