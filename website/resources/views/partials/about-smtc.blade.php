<style>
#tl-about {
    --about-width: 100%;
    position: relative;
    isolation: isolate;
    width: var(--about-width);
    max-width: none;
    margin-left: calc((100% - var(--about-width)) / 2);
    overflow: hidden;
    background: #fff;
    color: #101318;
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
}

#tl-about,
#tl-about *,
#tl-about *::before,
#tl-about *::after {
    box-sizing: border-box;
}

#tl-about .about-banner {
    position: relative;
    height: 300px;
    background: #1d3079;
}

#tl-about .about-ticker-window {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 225px;
    overflow: hidden;
}

#tl-about .about-ticker-track {
    display: flex;
    width: max-content;
    height: 100%;
    align-items: center;
    animation: tl-about-move 36s linear infinite;
    will-change: transform;
}

#tl-about .about-ticker-cycle {
    display: flex;
    flex: none;
    align-items: center;
    gap: clamp(32px, 4.2vw, 72px);
    padding-right: clamp(32px, 4.2vw, 72px);
    white-space: nowrap;
}

#tl-about .about-ticker-cycle span {
    color: #fff;
    font-size: clamp(42px, 4.4vw, 70px);
    line-height: 1;
    font-weight: 850;
    letter-spacing: -.035em;
}

#tl-about .about-ticker-cycle b {
    color: #ffae26;
    font-size: 27px;
    line-height: 1;
}

@keyframes tl-about-move {
    to { transform: translateX(-50%); }
}

#tl-about .about-stripes {
    position: absolute;
    top: 225px;
    right: 0;
    left: 0;
    height: 75px;
    background: linear-gradient(
        to bottom,
        #da3020 0 29%,
        #fb741b 29% 62%,
        #ffc928 62% 100%
    );
}

#tl-about .about-bus {
    position: absolute;
    z-index: 2;
    top: 2px;
    left: clamp(6px, 2.8vw, 46px);
    display: block;
    width: min(38vw, 580px);
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 18px 12px rgba(20, 22, 32, .2));
    pointer-events: none;
}

#tl-about .about-content {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    align-items: start;
    gap: clamp(36px, 6vw, 100px);
    width: min(1180px, calc(100% - 90px));
    min-height: 425px;
    margin: 0 auto;
    padding: 130px 0 92px;
}

/* Headline: tatlong hiwalay at nakasentrong linya */
#tl-about .about-headline {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    min-width: 0;
    margin: 0;
    color: #101318;
    text-align: center;
    font-size: clamp(34px, 3.6vw, 58px);
    font-weight: 850;
    line-height: 1.12;
    letter-spacing: -.052em;
}

#tl-about .about-headline > .line {
    display: block;
    flex: none;
    width: auto;
    max-width: 100%;
    white-space: nowrap;
}

#tl-about .about-headline .journey {
    position: relative;
    display: inline-block;
    color: #b71b20;
}

#tl-about .about-headline .journey::after {
    position: absolute;
    right: 0;
    bottom: -7px;
    left: 2px;
    height: 7px;
    border-radius: 60% 35% 55% 45%;
    background: #f5c300;
    transform: rotate(-2deg);
    content: '';
}

#tl-about .about-headline .orange {
    color: #fa7419;
}

#tl-about .about-copy {
    min-width: 0;
    padding-top: 7px;
}

#tl-about .about-eyebrow {
    display: flex;
    align-items: center;
    gap: 20px;
    margin: 0 0 27px;
    color: #303d4a;
    font-size: 13px;
    font-weight: 750;
    letter-spacing: .22em;
}

#tl-about .about-eyebrow::after {
    width: 70px;
    height: 2px;
    background: #f78223;
    content: '';
}

#tl-about .about-copy p:last-child {
    margin: 0;
    color: #20252e;
    font-size: clamp(17px, 1.48vw, 22px);
    line-height: 1.65;
}

#tl-about .about-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
}

@media (max-width: 900px) {
    #tl-about .about-banner {
        height: 250px;
    }

    #tl-about .about-ticker-window {
        height: 190px;
    }

    #tl-about .about-stripes {
        top: 190px;
        height: 60px;
    }

    #tl-about .about-bus {
        width: min(58vw, 470px);
        top: 35px;
    }

    #tl-about .about-content {
        width: calc(100% - 48px);
        padding-top: 115px;
        gap: 36px;
    }

    #tl-about .about-headline {
        font-size: clamp(30px, 4vw, 42px);
    }
}

@media (max-width: 700px) {
    #tl-about .about-banner {
        height: 220px;
    }

    #tl-about .about-ticker-window {
        height: 168px;
    }

    #tl-about .about-ticker-cycle span {
        font-size: 37px;
    }

    #tl-about .about-stripes {
        top: 168px;
        height: 52px;
    }

    #tl-about .about-bus {
        width: min(80vw, 370px);
        top: 55px;
        left: 8px;
    }

    #tl-about .about-content {
        grid-template-columns: 1fr;
        min-height: 0;
        width: calc(100% - 40px);
        gap: 34px;
        padding: 120px 0 55px;
    }

    #tl-about .about-headline {
        font-size: clamp(27px, 7vw, 40px);
    }

    #tl-about .about-copy {
        padding-top: 0;
    }

    #tl-about .about-copy p:last-child {
        font-size: 17px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #tl-about .about-ticker-track {
        animation: none;
    }
}
</style>

<section id="tl-about" aria-labelledby="tl-about-heading">
    <div class="about-banner">
        <p class="about-sr-only">
            Route: San Miguel, Alang-alang, Sta. Fe, Palo, Tacloban, then back to San Miguel.
        </p>

        <div class="about-ticker-window" aria-hidden="true">
            <div class="about-ticker-track">
                <div class="about-ticker-cycle">
                    <span>SAN MIGUEL</span><b>•</b>
                    <span>ALANG-ALANG</span><b>•</b>
                    <span>STA. FE</span><b>•</b>
                    <span>PALO</span><b>•</b>
                    <span>TACLOBAN</span><b>•</b>
                </div>

                <div class="about-ticker-cycle">
                    <span>SAN MIGUEL</span><b>•</b>
                    <span>ALANG-ALANG</span><b>•</b>
                    <span>STA. FE</span><b>•</b>
                    <span>PALO</span><b>•</b>
                    <span>TACLOBAN</span><b>•</b>
                </div>
            </div>
        </div>

        <div class="about-stripes" aria-hidden="true"></div>

        <img
            class="about-bus"
            src="/assets/smtc-about-bus.png"
            alt="Actual SMTC bus"
            width="1536"
            height="1024"
            loading="lazy"
            decoding="async"
        >
    </div>

    <div class="about-content">
        <h2 class="about-headline" id="tl-about-heading">
            <span class="line">Your <span class="journey">JOURNEY,</span></span>
            <span class="line">made better</span>
            <span class="line orange">with SMTC</span>
        </h2>

        <div class="about-copy">
            <p class="about-eyebrow">ABOUT TRANSPOLINK</p>
            <p>
                TranspoLink by San Miguel Transport Cooperative helps passengers
                find available trips, manage bookings, and check reported bus
                locations. Plan your journey between San Miguel and Robinsons
                Marasbaras with the trip information you need in one place.
            </p>
        </div>
    </div>
</section>

<script>
(function () {
    const section = document.getElementById('tl-about');
    if (!section) return;

    function fitWidth() {
        section.style.setProperty(
            '--about-width',
            document.documentElement.clientWidth + 'px'
        );
    }

    fitWidth();
    window.addEventListener('resize', fitWidth, { passive: true });
})();
</script>