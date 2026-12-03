{{-- resources/views/partials/landing-hero.blade.php --}}

@if($page === 'overview' && $role === 'guest')

<style>
/* HERO FOUNDATION */
#tl-hero {
    --tl-edge: clamp(24px, 4.4vw, 76px);
    --tl-orange: #ff9a32;
    --tl-ease: cubic-bezier(.22, 1, .36, 1);

    position: relative;
    isolation: isolate;
    width: var(--tl-screen-width, 100%);
    max-width: none;
    min-height: 720px;
    height: 100svh;
    max-height: 1100px;
    margin: 0 0 26px;
    margin-left: calc((100% - var(--tl-screen-width, 100%)) / 2);
    padding: 0;
    overflow: hidden;
    border: 0;
    border-radius: 0;
    background: #101b28;
    color: #fff;
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
    font-size: 14px;
    line-height: 1.5;
    text-align: left;
    color-scheme: dark;
}

#tl-hero,
#tl-hero *,
#tl-hero *::before,
#tl-hero *::after,
#tl-guest-header,
#tl-guest-header *,
#tl-guest-header *::before,
#tl-guest-header *::after {
    box-sizing: border-box;
}

#tl-hero a,
#tl-guest-header a {
    text-decoration: none;
}

#tl-hero button,
#tl-hero input,
#tl-hero select,
#tl-guest-header button {
    font: inherit;
}

#tl-hero :is(a, button, input, select):focus-visible,
#tl-guest-header :is(a, button, summary):focus-visible {
    outline: 3px solid #ffb35c;
    outline-offset: 4px;
}

/* VIDEO BACKGROUND */
#tl-hero .tl-scene {
    position: absolute;
    inset: 0;
    z-index: -3;
    pointer-events: none;
    background: #101b28 url('/assets/poster.jpg') center / cover no-repeat;
}

#tl-hero .tl-video {
    position: absolute;
    inset: 0;
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    pointer-events: none;
}

#tl-hero .tl-overlay {
    position: absolute;
    inset: 0;
    z-index: -2;
    pointer-events: none;
    background:
        linear-gradient(
            180deg,
            rgba(5, 15, 29, .42),
            rgba(5, 15, 29, .12) 35%,
            rgba(4, 13, 22, .28) 72%,
            rgba(4, 13, 22, .86)
        ),
        linear-gradient(
            90deg,
            rgba(5, 15, 25, .62),
            rgba(5, 15, 25, .22) 48%,
            rgba(5, 15, 25, .12)
        );
}

/* BLACK-FADE HEADER */
#tl-guest-header {
    position: fixed;
    z-index: 1100;
    top: 0;
    right: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    width: 100%;
    min-height: 124px;
    margin: 0;
    padding: 26px clamp(24px, 4.4vw, 76px) 38px;
    border: 0;
    border-radius: 0;
    background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, .96) 0%,
        rgba(0, 0, 0, .78) 42%,
        rgba(0, 0, 0, .30) 76%,
        transparent 100%
    );
    color: #fff;
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
    line-height: 1.5;
    color-scheme: dark;
    box-shadow: none;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
    opacity: 1 !important;
    filter: none !important;
    clip-path: none !important;
    translate: none !important;
    scale: 1 !important;
    animation: none !important;
    transform: translateY(0) !important;
    transition: transform 320ms cubic-bezier(.22, 1, .36, 1) !important;
}

#tl-guest-header.tl-header-hidden {
    transform: translateY(-110%) !important;
    pointer-events: none;
}

#tl-guest-header:has(:focus-visible) {
    transform: translateY(0) !important;
    pointer-events: auto;
}

#tl-guest-header a {
    color: #fff;
}

#tl-guest-header .tl-brand {
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
    min-height: 60px;
    color: #fff;
    font-size: 42px;
    font-weight: 900;
    line-height: .95;
    letter-spacing: -.045em;
}

#tl-guest-header .tl-brand small {
    display: block;
    margin-top: 9px;
    color: #fff;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.4;
    letter-spacing: 0;
    white-space: nowrap;
}

#tl-guest-header .tl-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    margin-left: auto;
    padding: 0;
    border: 0;
    background: transparent;
}

#tl-guest-header .tl-nav a {
    display: block;
    padding: 11px 12px;
    color: #fff;
    font-size: 13px;
    font-weight: 650;
    white-space: nowrap;
}

#tl-guest-header .tl-nav a[aria-current="page"] {
    color: #ff9a32;
    box-shadow: inset 0 -2px 0 #ff9a32;
}

#tl-guest-header .tl-nav a:hover {
    color: #ffc06b;
}

#tl-guest-header .tl-auth {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 10px;
}

#tl-guest-header .tl-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 11px 21px;
    border: 1px solid transparent;
    border-radius: 12px;
    background: linear-gradient(115deg, #ffad39, #ff831c);
    color: #102031;
    font-size: 13px;
    font-weight: 750;
    white-space: nowrap;
}

#tl-guest-header .tl-button-ghost {
    border-color: rgba(255, 255, 255, .65);
    background: transparent;
    color: #fff;
}

/* MOBILE MENU */
#tl-guest-header .tl-mobile {
    position: relative;
    display: none;
}

#tl-guest-header .tl-menu-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    padding: 10px;
    border: 1px solid rgba(255, 255, 255, .35);
    border-radius: 12px;
    background: rgba(15, 25, 40, .7);
    color: #fff;
    list-style: none;
    cursor: pointer;
}

#tl-guest-header .tl-menu-toggle::-webkit-details-marker {
    display: none;
}

#tl-guest-header .tl-menu-icon {
    display: block;
    width: 24px;
    height: 24px;
}

#tl-guest-header .tl-mobile-panel {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: min(320px, calc(100vw - 40px));
    max-height: 65vh;
    overflow-y: auto;
    padding: 12px;
    border: 1px solid rgba(255, 255, 255, .2);
    border-radius: 16px;
    background: #102034;
    box-shadow: 0 18px 45px rgba(0, 0, 0, .3);
}

#tl-guest-header .tl-mobile-panel a {
    display: block;
    padding: 12px 14px;
    border-radius: 8px;
    color: #fff;
    font-size: 14px;
}

#tl-guest-header .tl-mobile-panel a:hover {
    background: rgba(255, 255, 255, .08);
    color: #ffae48;
}

/* LEFT HERO COPY */
#tl-hero .tl-hero-layout {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(320px, 390px);
    align-items: center;
    gap: clamp(35px, 6vw, 100px);
    width: 100%;
    height: 100%;
    min-height: inherit;
    padding: 165px var(--tl-edge) 110px;
}

#tl-hero .tl-copy {
    position: relative;
    min-width: 0;
    width: 100%;
    max-width: 760px;
    margin: 0;
    padding: 0;
    text-align: left;
}

#tl-hero .tl-label {
    display: block;
    margin-bottom: 20px;
    color: #ffae48;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.5;
    letter-spacing: .13em;
}

#tl-hero .tl-title {
    min-height: 2.12em;
    margin: 0;
    color: #fff;
    font-size: clamp(44px, 5vw, 82px);
    font-weight: 900;
    line-height: 1.04;
    letter-spacing: -.045em;
}

#tl-hero .tl-title > span {
    display: block;
}

#tl-hero .tl-headline-rule {
    width: 64px;
    height: 5px;
    margin-top: 23px;
    border-radius: 8px;
    background: #ff9a32;
}

#tl-hero .tl-hero-tagline {
    margin: 18px 0 0;
    color: #fff;
    font-size: clamp(19px, 2vw, 29px);
    font-weight: 700;
    line-height: 1.4;
    letter-spacing: -.025em;
}

#tl-hero .tl-hero-tagline small {
    display: block;
    margin-top: 8px;
    color: #d3dce7;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 0;
}

#tl-hero .tl-headline-toggle {
    display: block;
    width: fit-content;
    margin: 13px 0 0;
    padding: 4px 0;
    border: 0;
    background: transparent;
    color: #d3dce7;
    font-size: 11px;
    text-decoration: underline;
    text-underline-offset: 3px;
    cursor: pointer;
}

#tl-hero .tl-headline-toggle[hidden] {
    display: none;
}

#tl-hero .tl-tracking {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 48px;
    margin-top: 20px;
    padding: 10px 18px;
    border: 1px solid rgba(255, 190, 112, .6);
    border-radius: 14px;
    background: linear-gradient(115deg, #ffad39, #ff831c);
    color: #102031;
    font-size: 14px;
    font-weight: 750;
    transition: transform 220ms ease;
}

#tl-hero .tl-tracking-image {
    display: block;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    margin: 0;
    object-fit: contain;
    background: transparent;
    border: 0;
}

/* RIGHT BOOKING PANEL */
#tl-hero .tl-search {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-items: stretch;
    gap: 23px;
    width: 100%;
    min-width: 0;
    margin: 0;
    padding: 28px;
    border: 1px solid rgba(177, 217, 255, .55);
    border-radius: 22px;
    background:
        linear-gradient(
            145deg,
            rgba(92, 151, 211, .18),
            transparent 50%
        ),
        rgba(8, 23, 43, .86);
    box-shadow:
        0 22px 65px rgba(0, 0, 0, .28),
        inset 0 1px 0 rgba(255, 255, 255, .16);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
}

#tl-hero .tl-booking-heading h2 {
    margin: 0;
    color: #fff;
    font-size: clamp(23px, 2vw, 30px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -.035em;
}

#tl-hero .tl-booking-heading p {
    margin: 8px 0 0;
    color: #c5d4e7;
    font-size: 13px;
    line-height: 1.55;
}

#tl-hero .tl-field {
    display: grid;
    min-width: 0;
    gap: 8px;
    margin: 0;
    color: #f0f5ff;
    font-size: 13px;
}

#tl-hero .tl-control {
    display: block;
    width: 100%;
    min-width: 0;
    height: 53px;
    min-height: 53px;
    margin: 0;
    padding: 0 12px;
    border: 1px solid rgba(214, 229, 248, .48);
    border-radius: 10px;
    background: rgba(6, 17, 32, .64);
    color: #fff;
    font-size: 14px;
    color-scheme: dark;
}

#tl-hero .tl-control option {
    background: #12243b;
    color: #fff;
}

#tl-hero .tl-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    width: 100%;
    min-width: 0;
    height: 53px;
    min-height: 53px;
    margin: 0;
    padding: 12px 18px;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(115deg, #ffad39, #ff831c);
    color: #102031;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    transition: transform 220ms ease;
}

#tl-hero .tl-submit span {
    font-size: 24px;
    line-height: 1;
}

@media (hover: hover) {
    #tl-hero .tl-tracking:hover,
    #tl-hero .tl-submit:hover {
        transform: translateY(-2px);
    }
}

#tl-hero .tl-submit:active,
#tl-hero .tl-tracking:active {
    transform: scale(.98);
}

/* SCROLL CONTROL */
#tl-hero .tl-scroll {
    position: absolute;
    z-index: 2;
    right: 0;
    bottom: 17px;
    left: 0;
    display: grid;
    justify-items: center;
    gap: 2px;
    width: 85px;
    margin: 0 auto;
    padding: 7px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #fff;
    font-size: 11px;
    cursor: pointer;
}

#tl-hero .tl-scroll > span {
    font-size: 30px;
    line-height: 1.1;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    #tl-guest-header .tl-nav {
        display: none;
    }

    #tl-guest-header .tl-auth {
        margin-left: auto;
    }

    #tl-guest-header .tl-mobile {
        display: block;
    }

    #tl-hero .tl-hero-layout {
        grid-template-columns: minmax(0, 1fr) minmax(300px, 350px);
        gap: 30px;
    }

    #tl-hero .tl-title {
        font-size: clamp(39px, 5vw, 58px);
    }

    #tl-hero .tl-search {
        padding: 24px;
    }
}

@media (max-width: 760px) {
    #tl-hero {
        --tl-edge: 20px;
        min-height: 100svh;
        height: auto;
        max-height: none;
    }

    #tl-guest-header {
        min-height: 110px;
        padding: 22px 20px 30px;
        gap: 12px;
    }

    #tl-guest-header .tl-brand {
        min-height: 48px;
        font-size: 34px;
    }

    #tl-guest-header .tl-brand small {
        margin-top: 7px;
        font-size: 10px;
    }

    #tl-guest-header .tl-auth {
        display: none;
    }

    #tl-guest-header .tl-mobile {
        margin-left: auto;
    }

    #tl-hero .tl-hero-layout {
        grid-template-columns: minmax(0, 1fr);
        gap: 30px;
        min-height: 100svh;
        padding: 145px 20px 100px;
    }

    #tl-hero .tl-copy {
        max-width: 520px;
        margin: 0 auto;
    }

    #tl-hero .tl-label {
        margin-bottom: 15px;
        font-size: 10px;
    }

    #tl-hero .tl-title {
        font-size: clamp(36px, 9.2vw, 64px);
        line-height: 1.06;
    }

    #tl-hero .tl-hero-tagline {
        font-size: 21px;
    }

    #tl-hero .tl-hero-tagline small {
        font-size: 12px;
    }

    #tl-hero .tl-search {
        max-width: 520px;
        margin: 0 auto;
        padding: 23px;
        gap: 20px;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    #tl-hero .tl-booking-heading h2 {
        font-size: 26px;
    }

    #tl-hero .tl-control {
        font-size: 16px;
    }
}

@media (max-width: 350px) {
    #tl-guest-header .tl-brand {
        font-size: 29px;
    }

    #tl-guest-header .tl-brand small {
        font-size: 9px;
    }

    #tl-hero .tl-title {
        font-size: 32px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #tl-guest-header,
    #tl-hero *,
    #tl-hero *::before,
    #tl-hero *::after {
        animation: none !important;
        transition: none !important;
    }
}
                                /* Background video and playback feedback */
#tl-hero .tl-scene {
    z-index: 0;
    overflow: hidden;
}

#tl-hero .tl-video {
    position: absolute;
    inset: 0;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    width: 100%;
    height: 100%;
    max-width: none;
    object-fit: cover;
    object-position: center;
    clip-path: none !important;
}

#tl-hero .tl-overlay {
    z-index: 0;
}

#tl-hero .tl-hero-layout {
    z-index: 1;
}

#tl-hero .tl-video-feedback {
    position: absolute;
    z-index: 3;
    right: 20px;
    bottom: 20px;
    display: grid;
    gap: 8px;
    max-width: min(320px, calc(100% - 40px));
    padding: 12px 15px;
    border: 1px solid rgba(255, 255, 255, .3);
    border-radius: 12px;
    background: rgba(8, 23, 43, .94);
    color: #fff;
    font-size: 12px;
    line-height: 1.5;
}

#tl-hero .tl-video-feedback[hidden],
#tl-hero .tl-video-play[hidden] {
    display: none !important;
}

#tl-hero .tl-video-play {
    padding: 9px 13px;
    border: 1px solid rgba(255, 255, 255, .5);
    border-radius: 8px;
    background: #ff9a32;
    color: #102031;
    font: inherit;
    font-weight: 750;
    cursor: pointer;
}

/* SMTC booking card inspired by the approved preview. */
@media (min-width: 761px) {
    #tl-hero { min-height: 720px; }
    #tl-hero .tl-hero-layout { padding-top: 155px; padding-right: clamp(65px, 8vw, 120px); padding-bottom: 72px; }
}
#tl-hero .tl-hero-layout { grid-template-columns: minmax(0, 1fr) minmax(320px, 370px); gap: clamp(24px, 4vw, 72px); }
#tl-hero .tl-search {
    display: block; overflow: hidden; padding: 20px;
    border: 1px solid rgba(103, 132, 229, .58); border-radius: 15px;
    background: #172a77; box-shadow: 0 23px 54px rgba(0,0,0,.35);
    backdrop-filter: none; -webkit-backdrop-filter: none;
}
#tl-hero .tl-booking-heading { margin: 0 0 14px; padding: 0 0 12px; border-bottom: 1px solid rgba(225,235,249,.2); }
#tl-hero .tl-booking-heading h2 { margin: 0; color: #fff; font-size: 22px; font-weight: 850; line-height: 1.2; }
#tl-hero .tl-booking-heading p { margin: 4px 0 0; color: #b9c9dd; font-size: 12px; }
#tl-hero .tl-search-fields { display: grid; gap: 12px; }
#tl-hero .tl-field {
    display: flex; align-items: center; gap: 10px; min-height: 53px;
    padding: 6px 11px; border: 1px solid #e2e7ef; border-radius: 6px;
    background: #fff; color: #142444;
}
#tl-hero .tl-field-body { display: block; flex: 1; min-width: 0; }
#tl-hero .tl-field-icon { display: grid; place-items: center; flex: 0 0 24px; color: #152b4c; }
#tl-hero .tl-field-icon svg { display: block; width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
#tl-hero .tl-field-label { display: block; color: #6b7b94; font-size: 10px; line-height: 1.25; }
#tl-hero .tl-control {
    display: block; width: 100%; height: 25px; min-height: 25px; margin: 0; padding: 0 2px;
    border: 0; border-radius: 0; outline: 0; background: #fff; color: #12233f;
    box-shadow: none; font-size: 13px; font-weight: 700; color-scheme: light;
}
#tl-hero #tl-route[hidden] { display: none !important; }
#tl-hero .tl-control option { background: #fff; color: #12233f; }
#tl-hero .tl-field:focus-within { outline: 2px solid #ff982d; outline-offset: 2px; }
#tl-hero .tl-stops-hint { margin: -6px 1px -2px; color: #c6d7f1; font-size: 10px; line-height: 1.4; }
#tl-hero .tl-return-field[hidden], #tl-hero .tl-search-message[hidden] { display: none; }
#tl-hero .tl-pax-field .tl-control { max-width: 65px; appearance: textfield; }
#tl-hero .tl-pax-field .tl-control::-webkit-inner-spin-button,
#tl-hero .tl-pax-field .tl-control::-webkit-outer-spin-button { appearance: none; margin: 0; }
#tl-hero .tl-pax-actions { display: flex; gap: 5px; }
#tl-hero .tl-pax-actions button {
    display: grid; place-items: center; width: 26px; height: 27px; padding: 0;
    border: 1px solid #dce3ed; border-radius: 7px; background: #f2f5f9;
    color: #12233f; font-size: 17px; font-weight: 800; cursor: pointer;
}
#tl-hero .tl-pax-actions button:hover { background: #e3ebf6; }
#tl-hero .tl-search-message { margin: 12px 2px 0; color: #ffe0b9; font-size: 12px; line-height: 1.5; }
#tl-hero .tl-submit {
    min-height: 51px; height: 51px; margin-top: 14px; background: linear-gradient(110deg, #f57a16, #ed6812);
    color: #fff; font-weight: 800; box-shadow: 0 8px 18px rgba(4,17,43,.2);
}
#tl-hero .tl-fare-preview { margin: 10px 0 0; color: #c4d2e5; font-size: 10px; line-height: 1.5; text-align: center; }
#tl-hero .tl-fare-preview strong { color: #fff; font-weight: 750; }
#tl-hero .tl-tracking {
    min-height: 64px; gap: 14px; padding: 12px 28px; border: 0; border-radius: 12px;
    background: linear-gradient(110deg, #ff8421, #f2670e); color: #fff;
    font-size: 18px; font-weight: 800; box-shadow: 0 12px 26px rgba(0,0,0,.19);
}
#tl-hero .tl-tracking-icon { display: block; width: 23px; height: 23px; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
@media (max-width: 1100px) {
    #tl-hero .tl-hero-layout { grid-template-columns: minmax(0, 1fr) minmax(310px, 350px); }
}
@media (max-width: 760px) {
    #tl-hero .tl-hero-layout { grid-template-columns: 1fr; gap: 30px; }
    #tl-hero .tl-copy { text-align: center; }
    #tl-hero .tl-label,
    #tl-hero .tl-title { text-align: center; }
    #tl-hero .tl-headline-rule { margin-right: auto; margin-left: auto; }
    #tl-hero .tl-search { max-width: 420px; padding: 20px; }
    #tl-hero .tl-hero-tagline { text-align: center; }
    #tl-hero .tl-hero-tagline small { text-align: center; }
    #tl-hero .tl-tracking {
        display: flex;
        width: fit-content;
        min-height: 52px;
        margin-right: auto;
        margin-left: auto;
        font-size: 14px;
    }
}

/* Shared footer logo in the guest landing navigation. */
#tl-guest-header .tl-brand {
    display: inline-flex;
    align-items: center;
    flex: 0 0 auto;
    width: 220px;
    max-width: calc(100% - 64px);
    min-height: 0;
    padding: 0;
    margin: 0;
    background: transparent;
    line-height: 1;
}
#tl-guest-header .tl-brand > img.tl-brand-logo {
    display: block !important;
    position: static !important;
    width: 100% !important;
    height: auto !important;
    max-width: 100% !important;
    max-height: none !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    object-fit: contain;
    opacity: 1 !important;
    transform: none !important;
    /* Preserve navy/orange/yellow; a fine edge aids contrast on video. */
    filter: drop-shadow(0 0 1px rgba(255,255,255,.9)) !important;
}
@media (max-width: 760px) {
    #tl-guest-header .tl-brand { width: 180px; }
}
@media (max-width: 350px) {
    #tl-guest-header .tl-brand { width: 155px; }
}
/* Highlight the original logo against the black header. */
#tl-guest-header .tl-brand > img.tl-brand-logo {
    filter:
        drop-shadow(0 0 2px rgba(255, 255, 255, .95))
        drop-shadow(0 0 7px rgba(220, 237, 255, .65))
        !important;
}
</style>

<section id="tl-hero" aria-labelledby="tl-heading">
    <div class="tl-scene" aria-hidden="true">
    <video
        id="tl-hero-background-video"
        class="tl-video"
        src="/assets/bus-hero.mp4"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
        poster="/assets/poster.jpg"
        tabindex="-1"
        disablepictureinpicture
    ></video>
</div>

<div class="tl-video-feedback" hidden>
    <span class="tl-video-message" role="status"></span>

    <button class="tl-video-play" type="button" hidden>
        Play background video
    </button>
</div>

    <div class="tl-overlay" aria-hidden="true"></div>

    <header class="tl-header" id="tl-guest-header">
        <a
            class="tl-brand"
            href="/"
            aria-label="SMTC — San Miguel Transport Cooperative home"
        >
            <img
                class="tl-brand-logo"
                src="/assets/smtc-footer-logo.png?v=1"
                alt="SMTC — San Miguel Transport Cooperative"
                decoding="async"
            >
        </a>

        <nav class="tl-nav" aria-label="Main navigation">
            <a href="/" aria-current="page">Overview</a>
            <a href="/schedules">Find Trips</a>
            <a href="/portal/bookings">My Bookings</a>
            <a href="/tracking">Live Tracking</a>
            <a href="/advisories">Advisories</a>
        </nav>

        <div class="tl-auth">
            <a class="tl-button tl-button-ghost" href="/login">
                Sign in
            </a>
            <a class="tl-button" href="/register">
                Register
            </a>
        </div>

        <details class="tl-mobile">
            <summary
                class="tl-menu-toggle"
                aria-label="Navigation menu"
            >
                <svg
                    class="tl-menu-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        d="M4 7h16M4 12h16M4 17h16"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                    />
                </svg>
            </summary>

            <nav
                class="tl-mobile-panel"
                aria-label="Mobile navigation"
            >
                <a href="/" aria-current="page">Overview</a>
                <a href="/schedules">Find Trips</a>
                <a href="/portal/bookings">My Bookings</a>
                <a href="/tracking">Live Tracking</a>
                <a href="/advisories">Advisories</a>
                <a href="/login">Sign in</a>
                <a href="/register">Register</a>
            </nav>
        </details>
    </header>

    <div class="tl-hero-layout">
        <div class="tl-copy">
            <span class="tl-label">
                [ San Miguel Transport Cooperative ]
            </span>

            <h1 class="tl-title" id="tl-heading">
                <span>COME BOOK</span>
                <span>WITH US.</span>
            </h1>

            <div class="tl-headline-rule" aria-hidden="true"></div>

            <p class="tl-hero-tagline">
                Know where we are, wherever you are.
                <small>San Miguel ↔ Tacloban via Alang-alang, Sta. Fe and Palo.</small>
            </p>

            

            <a
                class="tl-tracking tl-tracking-with-icon"
                href="/tracking"
            >
                <svg class="tl-tracking-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 11 18-8-8 18-2.5-7.5L3 11Z"/><path d="m10.5 13.5 4-4"/></svg>
                Live Tracking
            </a>
        </div>

        <form
            class="tl-search tl-glass"
            action="/schedules"
            method="get"
            aria-label="Find available trips"
        >
            <div class="tl-booking-heading">
                <h2>Book your next trip</h2>
                <p>Choose your stops and departure.</p>
            </div>
            <div class="tl-search-fields">
                <label class="tl-field tl-stop-field" for="tl-origin">
                    <span class="tl-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s-7-6.4-7-13a7 7 0 0 1 14 0c0 6.6-7 13-7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg></span>
                    <span class="tl-field-body"><span class="tl-field-label">Origin</span>
                    <select class="tl-control" id="tl-origin" name="origin" required>
                        <option value="san-miguel">San Miguel</option>
                        <option value="tacloban">Tacloban (Robinsons Marasbaras)</option>
                    </select></span>
                </label>
                <label class="tl-field tl-stop-field" for="tl-destination">
                    <span class="tl-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s-7-6.4-7-13a7 7 0 0 1 14 0c0 6.6-7 13-7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg></span>
                    <span class="tl-field-body"><span class="tl-field-label">Destination</span>
                    <select class="tl-control" id="tl-destination" name="destination" required>
                        <option value="">Select destination</option>
                        <option value="san-miguel">San Miguel</option>
                        <option value="tacloban" selected>Tacloban (Robinsons Marasbaras)</option>
                    </select></span>
                </label>
                <p class="tl-stops-hint">Stops: San Miguel · Alang-alang · Sta. Fe · Palo · Tacloban</p>
                <label class="tl-field tl-date-field" for="tl-date">
                    <span class="tl-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6M17 2v6M3 10h18M7 14h3M14 14h3"/></svg></span>
                    <span class="tl-field-body"><span class="tl-field-label">Departure</span>
                    <input class="tl-control" id="tl-date" type="date" name="date"
                        value="{{ request('date', now()->toDateString()) }}"
                        min="{{ now()->toDateString() }}" required></span>
                </label>
                <div class="tl-field tl-pax-field">
                    <span class="tl-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M17 5a3 3 0 0 1 0 6m2 3a6 6 0 0 1 3 5v2"/></svg></span>
                    <label class="tl-field-body" for="tl-pax"><span class="tl-field-label">Passengers</span>
                        <input class="tl-control" id="tl-pax" type="number" name="pax" value="1" min="1" max="25" required inputmode="numeric"></label>
                    <div class="tl-pax-actions"><button type="button" data-step="-1" aria-label="Remove passenger">−</button><button type="button" data-step="1" aria-label="Add passenger">+</button></div>
                </div>
            </div>
            <select id="tl-route" name="route" hidden required aria-label="Available route">
                @foreach($routes as $r)
                    <option value="{{ $r->id }}" data-origin="{{ $r->origin }}" data-destination="{{ $r->destination }}">{{ $r->name }}</option>
                @endforeach
            </select>
            <p class="tl-search-message" role="status" hidden></p>
            <button class="tl-button tl-submit" type="submit">
                Find Trips
                <span aria-hidden="true">→</span>
            </button>
            <p class="tl-fare-preview" aria-live="polite">
                San Miguel → Tacloban · Regular <strong>₱84</strong> · Discounted <strong>₱67</strong>
            </p>
        </form>
    </div>

    <button
        class="tl-scroll"
        type="button"
        aria-label="Scroll to the next section"
    >
        <span aria-hidden="true">↓</span>
        Scroll
    </button>
</section>

<script>
(function () {
    'use strict';
    const form = document.querySelector('#tl-hero .tl-search');
    if (!form) return;
    const origin = form.querySelector('#tl-origin');
    const destination = form.querySelector('#tl-destination');
    const route = form.querySelector('#tl-route');
    const pax = form.querySelector('#tl-pax');
    const message = form.querySelector('.tl-search-message');
    const preview = form.querySelector('.tl-fare-preview');
    const stopsHint = form.querySelector('.tl-stops-hint');
    const stops = ['san-miguel', 'alang-alang', 'sta-fe', 'palo', 'tacloban'];
    const fares = [0, 25, 49, 69, 84];
    const stopNames = ['San Miguel', 'Alang-alang', 'Sta. Fe', 'Palo', 'Tacloban'];

    function notice(value) {
        message.textContent = value;
        message.hidden = !value;
    }

    function updateFare() {
        const from = stops.indexOf(origin.value);
        const to = stops.indexOf(destination.value);
        if (from < 0 || to < 0 || from === to) {
            preview.textContent = 'Choose two different stops to see the fare.';
            stopsHint.textContent = 'Stops: San Miguel · Alang-alang · Sta. Fe · Palo · Tacloban';
            return;
        }
        const regular = Math.abs(fares[to] - fares[from]);
        const discounted = Math.round(regular * .8);
        const passingStops = from < to
            ? stopNames.slice(from + 1, to + 1)
            : stopNames.slice(to, from).reverse();
        stopsHint.textContent = `Via ${passingStops.join(' · ')}`;
        preview.replaceChildren(
            document.createTextNode(`${stopNames[from]} → ${stopNames[to]} · Regular `),
            Object.assign(document.createElement('strong'), { textContent: `₱${regular}` }),
            document.createTextNode(' · Discounted '),
            Object.assign(document.createElement('strong'), { textContent: `₱${discounted}` })
        );
    }

    function syncStops() {
        const originIndex = stops.indexOf(origin.value);
        Array.from(destination.options).forEach(option => {
            if (!option.value) return;
            const index = stops.indexOf(option.value);
            option.disabled = index === originIndex;
        });
        if (destination.value === origin.value) destination.value = '';
        notice('');
        updateFare();
    }

    origin.addEventListener('change', syncStops);
    destination.addEventListener('change', () => { notice(''); updateFare(); });
    form.querySelectorAll('[data-step]').forEach(button => {
        button.addEventListener('click', () => {
            pax.value = String(Math.min(25, Math.max(1,
                (parseInt(pax.value, 10) || 1) + Number(button.dataset.step)
            )));
        });
    });

    form.addEventListener('submit', event => {
        notice('');
        const from = stops.indexOf(origin.value);
        const to = stops.indexOf(destination.value);
        if (from === -1 || to === -1 || from === to) {
            event.preventDefault();
            notice('Choose two different stops.');
            return;
        }
        const forward = from < to;
        const option = Array.from(route.options).find(item =>
            forward === /san miguel/i.test(item.dataset.origin || '')
        );
        if (!option) {
            event.preventDefault();
            notice('No active route is configured in this direction.');
            return;
        }
        route.value = option.value;
    });
    syncStops();
})();
</script>

<script>
(function () {
    'use strict';

    const hero = document.getElementById('tl-hero');

    if (!hero || hero.dataset.tlReady === 'true') return;
    hero.dataset.tlReady = 'true';

    const reduced = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    /* FULL-WIDTH HERO */
    function updateWidth() {
        hero.style.setProperty(
            '--tl-screen-width',
            document.documentElement.clientWidth + 'px'
        );
    }

    updateWidth();

    let widthFrame = 0;

    window.addEventListener('resize', function () {
        if (widthFrame) return;

        widthFrame = requestAnimationFrame(function () {
            widthFrame = 0;
            updateWidth();
        });
    }, { passive: true });

    window.addEventListener('load', updateWidth, { once: true });

    /* HEADER AND MOBILE MENU */
    const header = document.getElementById('tl-guest-header');
    const menu = header ? header.querySelector('.tl-mobile') : null;
    const menuToggle = menu ? menu.querySelector('summary') : null;

    if (header) {
        document.body.appendChild(header);

        const TOP_ZONE = 80;
        const SHOW_DISTANCE = 12;
        const HIDE_DISTANCE = 28;

        let lastY = scrollPosition();
        let direction = 0;
        let distance = 0;
        let scrollFrame = 0;

        function scrollPosition() {
            const maximum = Math.max(
                0,
                document.documentElement.scrollHeight -
                    window.innerHeight
            );

            return Math.min(maximum, Math.max(0, window.scrollY));
        }

        function showHeader() {
            header.classList.remove('tl-header-hidden');
        }

        function updateHeader() {
            scrollFrame = 0;

            const y = scrollPosition();
            const delta = y - lastY;
            lastY = y;

            const interacting =
                Boolean(menu && menu.open) ||
                Boolean(header.querySelector(':focus-visible'));

            if (y <= TOP_ZONE || interacting) {
                showHeader();
                direction = 0;
                distance = 0;
                return;
            }

            if (Math.abs(delta) < .5) return;

            const nextDirection = delta > 0 ? 1 : -1;

            if (nextDirection !== direction) {
                direction = nextDirection;
                distance = 0;
            }

            distance += Math.abs(delta);

            if (direction < 0 && distance >= SHOW_DISTANCE) {
                showHeader();
                distance = 0;
            } else if (
                direction > 0 &&
                distance >= HIDE_DISTANCE
            ) {
                header.classList.add('tl-header-hidden');
                distance = 0;
            }
        }

        function resetHeader() {
            lastY = scrollPosition();
            direction = 0;
            distance = 0;
            showHeader();
        }

        window.addEventListener('scroll', function () {
            if (!scrollFrame) {
                scrollFrame = requestAnimationFrame(updateHeader);
            }
        }, { passive: true });

        window.addEventListener('resize', resetHeader, {
            passive: true
        });

        window.addEventListener('pageshow', resetHeader);
        header.addEventListener('focusin', showHeader);

        if (menu) {
            menu.addEventListener('toggle', resetHeader);

            menu.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && menu.open) {
                    menu.open = false;
                    if (menuToggle) menuToggle.focus();
                }
            });

            document.addEventListener('click', function (event) {
                if (menu.open && !menu.contains(event.target)) {
                    menu.open = false;
                }
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.open = false;
                });
            });
        }

        resetHeader();
    }

  /* ======================================
   VIDEO: AUTOPLAY, LOOP AND DIAGNOSTICS
   ====================================== */

const video = hero.querySelector('#tl-hero-background-video');
const videoFeedback = hero.querySelector('.tl-video-feedback');
const videoMessage = hero.querySelector('.tl-video-message');
const videoPlayButton = hero.querySelector('.tl-video-play');

let videoPlayPending = false;
let videoStarted = false;
let videoWatchdog = null;

function showVideoMessage(message, allowPlay) {
    if (videoMessage) {
        videoMessage.textContent = message;
    }

    if (videoPlayButton) {
        videoPlayButton.hidden = !allowPlay;
    }

    if (videoFeedback) {
        videoFeedback.hidden = false;
    }
}

function hideVideoMessage() {
    if (videoFeedback) {
        videoFeedback.hidden = true;
    }
}

function clearVideoWatchdog() {
    if (videoWatchdog !== null) {
        window.clearTimeout(videoWatchdog);
        videoWatchdog = null;
    }
}

function reportVideoError() {
    if (!video) return;

    clearVideoWatchdog();

    const code = video.error ? video.error.code : 0;

    const messages = {
        1: 'Na-interrupt ang pag-load ng background video.',
        2: 'Hindi ma-download ang video. Tingnan ang internet connection o video URL.',
        3: 'Hindi ma-decode ang video. Maaaring sira o hindi supported ang uploaded MP4.',
        4: 'Hindi ma-load ang video source. Tingnan kung tama ang file path at valid MP4 ang response.'
    };

    showVideoMessage(
        messages[code] || 'Hindi ma-load ang background video.',
        false
    );

    console.error('[TranspoLink hero video]', {
        errorCode: code,
        errorMessage: video.error ? video.error.message : '',
        source: video.currentSrc || video.src,
        readyState: video.readyState,
        networkState: video.networkState
    });
}

function attemptPlayback() {
    if (!video || document.hidden || video.error) return;
    if (videoPlayPending) return;

    /* Required before calling play(), particularly on mobile. */
    video.defaultMuted = true;
    video.muted = true;
    video.autoplay = true;
    video.loop = true;
    video.playsInline = true;

    video.setAttribute('muted', '');
    video.setAttribute('autoplay', '');
    video.setAttribute('loop', '');
    video.setAttribute('playsinline', '');

    if (!video.paused && !video.ended) return;

    videoPlayPending = true;

    try {
        const playback = video.play();

        if (playback && typeof playback.then === 'function') {
            playback.then(function () {
                videoPlayPending = false;
                hideVideoMessage();
            }).catch(function (error) {
                videoPlayPending = false;

                if (document.hidden) return;

                if (error.name === 'NotAllowedError') {
                    clearVideoWatchdog();

                    showVideoMessage(
                        'Na-block ng browser ang autoplay. Pindutin ang button para i-play.',
                        true
                    );
                } else if (error.name === 'NotSupportedError') {
                    reportVideoError();
                } else if (error.name !== 'AbortError') {
                    showVideoMessage(
                        'Hindi nagsimula ang video. Pindutin para subukang i-play.',
                        true
                    );
                }

                console.warn(
                    '[TranspoLink playback]',
                    error.name,
                    error.message
                );
            });
        } else {
            videoPlayPending = false;
        }
    } catch (error) {
        videoPlayPending = false;

        showVideoMessage(
            'Hindi nagsimula ang video. Pindutin para subukang i-play.',
            true
        );

        console.warn('[TranspoLink playback]', error);
    }
}

/* Retain this function name: the existing script also calls it. */
function updateVideoPlayback() {
    if (!video) return;

    if (document.hidden) {
        video.pause();
        clearVideoWatchdog();
        return;
    }

    if (video.error) {
        reportVideoError();
        return;
    }

    attemptPlayback();
    startVideoWatchdog();
}

function startVideoWatchdog() {
    clearVideoWatchdog();

    if (!video || videoStarted || document.hidden || video.error) {
        return;
    }

    videoWatchdog = window.setTimeout(function () {
        videoWatchdog = null;

        if (document.hidden || videoStarted) return;

        if (video.error) {
            reportVideoError();
            return;
        }

        if (video.readyState < 2) {
            showVideoMessage(
                'Hindi pa natatanggap ang video frames. Buksan ang /assets/bus-hero.mp4 para ma-check ang uploaded file.',
                false
            );
        } else if (video.paused) {
            showVideoMessage(
                'Handa na ang video. Pindutin para i-play.',
                true
            );
        }
    }, 15000);
}

if (video) {
    video.defaultMuted = true;
    video.muted = true;
    video.autoplay = true;
    video.loop = true;
    video.playsInline = true;

    video.addEventListener('playing', function () {
        videoStarted = true;
        clearVideoWatchdog();
        hideVideoMessage();
    });

    video.addEventListener('canplay', attemptPlayback);

    video.addEventListener('error', reportVideoError);

    /*
     * Native loop normally handles this.
     * This is a fallback if playback reaches an ended state.
     */
    video.addEventListener('ended', function () {
        if (document.hidden || video.error) return;

        video.currentTime = 0;
        attemptPlayback();
    });

    document.addEventListener(
        'visibilitychange',
        updateVideoPlayback
    );

    window.addEventListener(
        'pageshow',
        updateVideoPlayback
    );

    /*
     * A real user interaction can unlock autoplay.
     * These handlers do not block links, buttons or forms.
     */
    document.addEventListener(
        'pointerdown',
        attemptPlayback,
        { passive: true }
    );

    document.addEventListener(
        'keydown',
        attemptPlayback
    );

    if (videoPlayButton) {
        videoPlayButton.addEventListener(
            'click',
            attemptPlayback
        );
    }

    updateVideoPlayback();
}
    /* ROTATING HEADLINE */
    const heading = hero.querySelector('#tl-heading');
    const lines = heading ? Array.from(heading.children) : [];
    const headlineToggle = hero.querySelector('.tl-headline-toggle');

    const slides = [
        ['COME BOOK', 'WITH US.'],
        ['TRAVEL WITH', 'CONFIDENCE.'],
        ['REAL-TIME', 'TRACKING.']
    ];

    let slideIndex = 0;
    let paused = false;
    let inView = true;
    let timer = null;
    let animations = [];
    let generation = 0;

    function clearTimer() {
        if (timer !== null) {
            clearTimeout(timer);
            timer = null;
        }
    }

    function canRotate() {
        return Boolean(
            heading &&
            lines.length === 2 &&
            !paused &&
            !reduced.matches &&
            !document.hidden &&
            inView
        );
    }

    function scheduleHeadline() {
        clearTimer();

        if (canRotate()) {
            timer = setTimeout(changeHeadline, 4500);
        }
    }

    function cancelHeadlineAnimation() {
        generation += 1;
        animations.forEach(animation => animation.cancel());
        animations = [];
        lines.forEach(line => { line.style.willChange = ''; });
    }

    async function animateHeadlineLines(entering) {
        if (typeof heading.animate !== 'function') return;

        const frames = entering
            ? [
                { opacity: 0, filter: 'blur(9px)', transform: 'translateY(28px) scale(.97)', offset: 0 },
                { opacity: 1, filter: 'blur(0)', transform: 'translateY(-7px) scale(1.015)', offset: .68 },
                { opacity: 1, filter: 'blur(0)', transform: 'translateY(2px) scale(.997)', offset: .86 },
                { opacity: 1, filter: 'blur(0)', transform: 'translateY(0) scale(1)', offset: 1 }
            ]
            : [
                { opacity: 1, filter: 'blur(0)', transform: 'translateY(0) scale(1)' },
                { opacity: 0, filter: 'blur(7px)', transform: 'translateY(-12px) scale(.99)' }
            ];

        animations = lines.map((line, index) => {
            line.style.willChange = 'transform, opacity, filter';
            return line.animate(frames, {
                duration: entering ? 700 : 220,
                delay: entering ? index * 105 : (lines.length - index - 1) * 45,
                easing: entering
                    ? 'cubic-bezier(.22,1,.36,1)'
                    : 'ease-in',
                fill: 'forwards'
            });
        });

        await Promise.all(animations.map(animation => animation.finished));
    }

    async function changeHeadline() {
        timer = null;
        if (!canRotate()) return;

        const token = ++generation;
        try {
            await animateHeadlineLines(false);

            if (token !== generation || !canRotate()) return;

            animations.forEach(animation => animation.cancel());
            animations = [];

            slideIndex = (slideIndex + 1) % slides.length;

            lines.forEach(function (line, index) {
                line.textContent = slides[slideIndex][index];
            });

            await animateHeadlineLines(true);
        } catch (_) {
            // Cancellation restores the normal visible heading.
        } finally {
            if (token === generation) {
                animations.forEach(animation => animation.cancel());
                animations = [];
                lines.forEach(line => { line.style.willChange = ''; });
                scheduleHeadline();
            }
        }
    }

    function syncHeadline() {
        clearTimer();

        if (!canRotate()) {
            cancelHeadlineAnimation();
        } else {
            scheduleHeadline();
        }

        if (headlineToggle) {
            headlineToggle.hidden = reduced.matches;
        }
    }

    if (headlineToggle) {
        headlineToggle.addEventListener('click', function () {
            paused = !paused;

            headlineToggle.setAttribute(
                'aria-pressed',
                String(paused)
            );

            headlineToggle.textContent = paused
                ? 'Play headline'
                : 'Pause headline';

            syncHeadline();
        });
    }

    document.addEventListener('visibilitychange', syncHeadline);
    window.addEventListener('pageshow', syncHeadline);

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            function (entries) {
                inView = entries[0].isIntersecting;
                syncHeadline();
            },
            { threshold: 0 }
        );

        observer.observe(hero);
    }

    function handleMotionChange() {
        updateVideoPlayback();
        syncHeadline();
    }

    if (typeof reduced.addEventListener === 'function') {
        reduced.addEventListener('change', handleMotionChange);
    } else {
        reduced.addListener(handleMotionChange);
    }

    syncHeadline();

    /* SCROLL TO NEXT EXISTING SECTION */
    const scrollButton = hero.querySelector('.tl-scroll');

    if (scrollButton) {
        scrollButton.addEventListener('click', function () {
            let next = hero.nextElementSibling;

            while (
                next &&
                (
                    /^(SCRIPT|STYLE|TEMPLATE)$/.test(next.tagName) ||
                    !next.getClientRects().length
                )
            ) {
                next = next.nextElementSibling;
            }

            if (!next) return;

            const target = next.matches('section')
                ? next
                : (next.querySelector('section') || next);

            if (!target.hasAttribute('tabindex')) {
                target.setAttribute('tabindex', '-1');

                target.addEventListener('blur', function () {
                    target.removeAttribute('tabindex');
                }, { once: true });
            }

            target.focus({ preventScroll: true });

            target.scrollIntoView({
                behavior: reduced.matches ? 'auto' : 'smooth',
                block: 'start'
            });
        });
    }
})();
</script>

@else

{{-- Existing hero for other pages and roles. --}}
<section class="hero">
    <div>
        <span class="eyebrow">TRANSPOLINK BY SMTC</span>

        <h1>
            {{ $role === 'guest' && $page === 'overview'
                ? 'Plan your next trip with confidence.'
                : $title }}
        </h1>

        <p>
            {{ match($role) {
                'admin' => 'Manage trips, fleet, bookings and keep San Miguel moving.',
                'driver' => 'Drive safely. Keep our community moving.',
                default => 'Plan your next trip with confidence.'
            } }}
        </p>

        <small>{{ now()->format('D, M j, Y') }}</small>
    </div>

    <div class="hero-art" aria-hidden="true">
        <div class="hero-bus"></div>
        <span>Know where we are<br>wherever you are.</span>
    </div>
</section>

@endif
