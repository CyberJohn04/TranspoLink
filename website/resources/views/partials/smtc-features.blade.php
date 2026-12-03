<style>
#tl-features {
    --feature-width: 100%;
    position: relative;
    isolation: isolate;
    width: var(--feature-width);
    max-width: none;
    margin-left: calc((100% - var(--feature-width)) / 2);
    padding: 65px 32px 100px;
    overflow: hidden;
    background: #fff;
    color: #111;
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
}

#tl-features,
#tl-features *,
#tl-features *::before,
#tl-features *::after {
    box-sizing: border-box;
}

#tl-features .features-inner {
    display: block;
    width: min(1320px, 100%);
    margin: 0 auto;
}

/* Isang headline na may dalawang centered na linya */
#tl-features .features-title {
    display: flex !important;
    width: 100%;
    flex-direction: column;
    align-items: center;
    gap: 0;
    margin: 0 auto;
    padding: 0;
    color: #050505;
    text-align: center;
    font-size: clamp(36px, 5.2vw, 76px);
    font-style: italic;
    font-weight: 900;
    line-height: 1.14;
    letter-spacing: -.055em;
}

#tl-features .features-title .title-line {
    display: block !important;
    width: max-content;
    max-width: 100%;
    margin: 0 auto;
    white-space: nowrap;
    text-align: center;
}

#tl-features .features-title .accent {
    position: relative;
    display: inline-block;
    color: #fa7419;
    white-space: nowrap;
}

#tl-features .features-title .accent::after {
    position: absolute;
    right: 1%;
    bottom: -.08em;
    left: 2%;
    height: .075em;
    border-radius: 50%;
    background: #fa7419;
    transform: rotate(-2deg);
    content: '';
}

#tl-features .features-bus-wrap {
    position: relative;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    height: clamp(330px, 44vw, 590px);
    margin: 5px auto 10px;
}

#tl-features .features-bus-wrap::after {
    position: absolute;
    z-index: -1;
    bottom: 18px;
    width: min(750px, 76%);
    height: 35px;
    border-radius: 50%;
    background: rgba(16, 25, 40, .14);
    filter: blur(19px);
    content: '';
}

#tl-features .features-bus {
    display: block;
    width: min(900px, 88%);
    max-height: 100%;
    object-fit: contain;
    object-position: center bottom;
}

#tl-features .features-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    max-width: 1180px;
    margin: 0 auto;
}

#tl-features .feature-card {
    display: flex;
    min-height: 170px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 22px 14px;
    border: 2px solid #fa7419;
    border-radius: 16px;
    background: #fff;
    color: #1d3079;
    text-align: center;
    text-decoration: none;
    transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
}

#tl-features .feature-card:hover,
#tl-features .feature-card:focus-visible {
    transform: translateY(-6px);
    background: #fffaf6;
    box-shadow: 0 15px 30px rgba(29, 48, 121, .12);
}

#tl-features .feature-card svg {
    display: block;
    width: 58px;
    height: 58px;
    fill: none;
    stroke: #fa7419;
    stroke-width: 2.2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

#tl-features .feature-card span {
    font-size: clamp(15px, 1.35vw, 19px);
    font-weight: 850;
    line-height: 1.2;
}

@media (max-width: 900px) {
    #tl-features {
        padding: 65px 24px 85px;
    }

    #tl-features .features-title {
        font-size: clamp(29px, 5.1vw, 54px);
    }

    #tl-features .features-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    #tl-features {
        padding: 55px 18px 75px;
    }

    #tl-features .features-title {
        font-size: clamp(20px, 5.2vw, 31px);
        line-height: 1.2;
        letter-spacing: -.055em;
    }

    #tl-features .features-title .title-line {
        white-space: nowrap;
    }

    #tl-features .features-bus-wrap {
        height: 300px;
        margin: 18px auto 22px;
    }

    #tl-features .features-bus {
        width: 100%;
    }

    #tl-features .features-grid {
        gap: 12px;
    }

    #tl-features .feature-card {
        min-height: 145px;
        gap: 10px;
        padding: 16px 8px;
        border-radius: 13px;
    }

    #tl-features .feature-card svg {
        width: 43px;
        height: 43px;
    }

    #tl-features .feature-card span {
        font-size: 13px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #tl-features .feature-card {
        transition: none;
    }
}
</style>

<section id="tl-features" aria-labelledby="tl-features-heading">
    <div class="features-inner">
        <h2 class="features-title" id="tl-features-heading">
            <span class="title-line">Travel with <span class="accent">confidence,</span></span>
            <span class="title-line">every journey with <span class="accent">SMTC.</span></span>
        </h2>

        <div class="features-bus-wrap">
            <img
                class="features-bus"
                src="/assets/smtc-about-bus.png"
                alt="San Miguel Transport Cooperative bus"
                width="1536"
                height="1024"
                loading="lazy"
                decoding="async"
            >
        </div>

        <div class="features-grid">
            <a class="feature-card" href="/schedules">
                <svg viewBox="0 0 64 64" aria-hidden="true">
                    <rect x="9" y="14" width="46" height="42" rx="5"></rect>
                    <path d="M9 27h46M21 9v11M43 9v11"></path>
                    <path d="M20 37h6M33 37h6M20 46h6M33 46h6"></path>
                </svg>
                <span>FIND TRIPS</span>
            </a>

            <a class="feature-card" href="/schedules">
                <svg viewBox="0 0 64 64" aria-hidden="true">
                    <path d="M9 22h46v9a7 7 0 0 0 0 14v9H9v-9a7 7 0 0 0 0-14v-9Z"></path>
                    <path d="M35 22v7M35 35v6M35 47v7"></path>
                </svg>
                <span>EASY BOOKING</span>
            </a>

            <a class="feature-card" href="/tracking">
                <svg viewBox="0 0 64 64" aria-hidden="true">
                    <path d="M32 57S13 39 13 26a19 19 0 1 1 38 0c0 13-19 31-19 31Z"></path>
                    <circle cx="32" cy="26" r="7"></circle>
                </svg>
                <span>LIVE TRACKING</span>
            </a>

            <a class="feature-card" href="/advisories">
                <svg viewBox="0 0 64 64" aria-hidden="true">
                    <path d="M10 28h11l25-12v32L21 36H10V28Z"></path>
                    <path d="m20 36 5 15h9l-5-11M52 25l5-4M53 34h6M52 43l5 4"></path>
                </svg>
                <span>SERVICE ADVISORIES</span>
            </a>
        </div>
    </div>
</section>

<script>
(function () {
    const section = document.getElementById('tl-features');
    if (!section) return;

    function fitWidth() {
        section.style.setProperty(
            '--feature-width',
            document.documentElement.clientWidth + 'px'
        );
    }

    fitWidth();
    window.addEventListener('resize', fitWidth, { passive: true });
})();
</script>