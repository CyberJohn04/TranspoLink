<style>
/* Hide the old text footer only while this footer is present. */
body.tl-custom-footer main > footer {
    display: none !important;
}

#tl-site-footer {
    --footer-width: 100%;
    position: relative;
    display: block;
    width: var(--footer-width);
    max-width: none;
    margin-left: calc((100% - var(--footer-width)) / 2);
    overflow: hidden;
    background: #fff;
    color: #1d3079;
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
    text-align: left;
    color-scheme: light;
}

#tl-site-footer,
#tl-site-footer *,
#tl-site-footer *::before,
#tl-site-footer *::after {
    box-sizing: border-box;
}

#tl-site-footer .sf-inner {
    display: grid;
    grid-template-columns: minmax(230px, 300px) minmax(0, 1fr);
    align-items: start;
    gap: clamp(30px, 4vw, 65px);
    width: min(1260px, calc(100% - 64px));
    margin: 0 auto;
    padding: 48px 0 24px;
}

#tl-site-footer :is(.sf-brand, .sf-right, .sf-column) {
    min-width: 0;
}

/* Existing SMTC wordmark */
#tl-site-footer .footer-logo-wrap {
    position: relative;
    display: inline-block;
    max-width: 100%;
    padding-bottom: 18px;
}

#tl-site-footer .footer-logo {
    display: block;
    margin: 0;
    color: #1d3079;
    font-family: Arial, Helvetica, sans-serif;
    font-size: clamp(78px, 7.5vw, 105px);
    font-style: italic;
    font-weight: 900;
    line-height: .85;
    letter-spacing: -.105em;
    transform: skewX(-5deg);
    transform-origin: left bottom;
}

#tl-site-footer .footer-logo-swoosh {
    position: absolute;
    right: -4px;
    bottom: 10px;
    left: 24%;
    height: 6px;
    border-radius: 90% 20% 80% 20%;
    background: linear-gradient(
        90deg,
        #fa7419 0 55%,
        #ffc928 55% 100%
    );
    transform: rotate(-5deg);
}

#tl-site-footer .footer-logo-swoosh::after {
    position: absolute;
    right: 9px;
    bottom: -6px;
    left: 40px;
    height: 2px;
    border-radius: 50%;
    background: #fa7419;
    content: '';
}

#tl-site-footer .sf-brand-name {
    margin: 0;
    color: #1d3079;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.5;
}

#tl-site-footer .sf-contact {
    display: grid;
    gap: 17px;
    margin-top: 28px;
    font-style: normal;
    font-size: 14px;
    line-height: 1.65;
}

#tl-site-footer .sf-contact strong {
    display: block;
    color: #1d3079;
    font-size: 14px;
}

#tl-site-footer .sf-contact a {
    display: inline-block;
    max-width: 100%;
    color: #1d3079;
    text-decoration: none;
    overflow-wrap: anywhere;
}

#tl-site-footer .sf-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 18px;
}

#tl-site-footer .sf-slogan {
    flex: 1 1 300px;
    margin: 0;
    color: #1d3079;
    font-size: clamp(21px, 2vw, 29px);
    font-weight: 800;
    font-style: italic;
    line-height: 1.4;
    letter-spacing: -.025em;
}

#tl-site-footer .sf-slogan em {
    color: #fa7419;
    font-style: inherit;
}

#tl-site-footer .sf-feedback {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    gap: 14px;
    min-height: 44px;
    padding: 11px 18px;
    border: 0;
    border-radius: 7px;
    background: #fa7419;
    color: #fff;
    font: inherit;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

#tl-site-footer .sf-feedback:hover {
    background: #df600e;
}

#tl-site-footer .sf-rule {
    height: 2px;
    margin: 23px 0 28px;
    background: linear-gradient(
        90deg,
        #fa7419 0 30%,
        #ffca28 30% 100%
    );
}

#tl-site-footer .sf-columns {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

#tl-site-footer .sf-column h3 {
    margin: 0 0 15px;
    color: #1d3079;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.45;
}

#tl-site-footer .sf-link {
    display: block;
    width: fit-content;
    max-width: 100%;
    margin: 0;
    padding: 9px 0;
    border: 0;
    background: transparent;
    color: #1d3079;
    font: inherit;
    font-size: 14px;
    line-height: 1.5;
    text-align: left;
    text-decoration: none;
    cursor: pointer;
    overflow-wrap: anywhere;
}

#tl-site-footer :is(.sf-link, .sf-contact a):hover {
    color: #d85b08;
    text-decoration: underline;
}

#tl-site-footer :is(a, button, summary):focus-visible {
    outline: 2px solid #ed7415;
    outline-offset: 4px;
}

/* Existing scenery and moving buses */
#tl-site-footer .footer-scenery-wrap {
    position: relative;
    width: 100%;
    height: clamp(100px, 15vw, 250px);
    margin: 0;
    overflow: hidden;
    pointer-events: none;
}

#tl-site-footer .footer-scenery {
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    display: block;
    width: 100%;
    height: auto;
    max-width: none;
}

#tl-site-footer .footer-bus-lane {
    --bus-travel: 100vw;
    position: absolute;
    z-index: 2;
    right: 0;
    bottom: 1px;
    left: 0;
    height: clamp(38px, 4.8vw, 68px);
    overflow: hidden;
}

#tl-site-footer .footer-bus {
    position: absolute;
    bottom: 0;
    left: 0;
    width: clamp(90px, 9vw, 140px);
    aspect-ratio: 2032 / 774;
    animation: tl-footer-bus-drive 28s linear infinite;
    will-change: transform;
}

#tl-site-footer .footer-bus-two {
    animation-delay: -14s;
}

#tl-site-footer .footer-bus img {
    position: relative;
    z-index: 2;
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
}

#tl-site-footer .footer-wheel {
    position: absolute;
    z-index: 1;
    bottom: 1%;
    width: 12%;
    aspect-ratio: 1;
    border: 3px solid #171b22;
    border-radius: 50%;
    background:
        radial-gradient(
            circle,
            #c8cdd3 0 18%,
            #333a43 19% 26%,
            transparent 27%
        ),
        repeating-conic-gradient(
            #bfc5cc 0deg 25deg,
            #3b434d 25deg 45deg
        );
    box-shadow: inset 0 0 0 3px #59616b;
    animation: tl-footer-wheel-spin .8s linear infinite;
}

#tl-site-footer .footer-wheel-rear {
    left: 20.5%;
}

#tl-site-footer .footer-wheel-front {
    left: 73.5%;
}

@keyframes tl-footer-bus-drive {
    from {
        transform: translateX(-100%);
    }
    to {
        transform: translateX(calc(var(--bus-travel) + 100%));
    }
}

@keyframes tl-footer-wheel-spin {
    to {
        transform: rotate(360deg);
    }
}

#tl-site-footer .sf-bottom {
    position: relative;
    padding: 15px 20px;
    border-top: 1px solid #e3e7ef;
    background: #fff;
    color: #1d3079;
    text-align: center;
    font-size: 12px;
    line-height: 1.6;
}

/* Information dialogs */
#tl-site-footer .sf-dialog {
    width: min(560px, calc(100% - 32px));
    max-width: none;
    max-height: calc(100dvh - 40px);
    margin: auto;
    overflow-y: auto;
    padding: 26px;
    border: 1px solid #dfe5ee;
    border-radius: 14px;
    background: #fff;
    color: #1d3079;
    font: inherit;
    box-shadow: 0 20px 70px #0a193c40;
}

#tl-site-footer .sf-dialog::backdrop {
    background: #0a142d99;
}

#tl-site-footer .sf-dialog h3 {
    margin: 0 0 15px;
    color: #1d3079;
    font-size: 23px;
    line-height: 1.3;
}

#tl-site-footer .sf-dialog p {
    margin: 0 0 15px;
    color: #43516a;
    font-size: 14px;
    line-height: 1.7;
}

#tl-site-footer .sf-dialog a {
    color: #1d3079;
    overflow-wrap: anywhere;
}

#tl-site-footer .sf-dialog details {
    padding: 14px 0;
    border-bottom: 1px solid #e3e7ef;
}

#tl-site-footer .sf-dialog summary {
    color: #1d3079;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

#tl-site-footer .sf-dialog details p {
    margin: 12px 0 0;
}

#tl-site-footer .sf-dialog-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

#tl-site-footer .sf-close {
    min-height: 42px;
    padding: 10px 18px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    background: #f1f4f8;
    color: #1d3079;
    font: inherit;
    cursor: pointer;
}

@media (max-width: 900px) {
    #tl-site-footer .sf-inner {
        grid-template-columns: 230px minmax(0, 1fr);
        width: calc(100% - 40px);
        gap: 28px;
    }

    #tl-site-footer .sf-columns {
        gap: 16px;
    }

    #tl-site-footer .sf-column h3 {
        font-size: 14px;
    }

    #tl-site-footer .sf-link {
        font-size: 13px;
    }

    #tl-site-footer .footer-logo {
        font-size: 82px;
    }
}

@media (max-width: 650px) {
    #tl-site-footer .sf-inner {
        grid-template-columns: minmax(0, 1fr);
        width: calc(100% - 36px);
        gap: 30px;
        padding-top: 32px;
    }

    #tl-site-footer .footer-logo {
        font-size: 88px;
    }

    #tl-site-footer .sf-contact {
        gap: 14px;
        margin-top: 23px;
        font-size: 14px;
    }

    #tl-site-footer .sf-top {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    #tl-site-footer .sf-slogan {
        flex: none;
        font-size: 24px;
    }

    #tl-site-footer .sf-feedback {
        width: 100%;
    }

    #tl-site-footer .sf-columns {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px 18px;
    }

    #tl-site-footer .sf-column:last-child {
        grid-column: 1 / -1;
        padding-top: 18px;
        border-top: 1px solid #e3e7ef;
    }

    #tl-site-footer .sf-column h3 {
        font-size: 15px;
        margin-bottom: 8px;
    }

    #tl-site-footer .sf-link {
        min-height: 44px;
        font-size: 14px;
    }

    #tl-site-footer .footer-scenery-wrap {
        height: 100px;
    }

    #tl-site-footer .footer-bus-lane {
        height: 35px;
        bottom: 0;
    }

    #tl-site-footer .footer-bus {
        width: 85px;
    }

    #tl-site-footer .sf-bottom {
        font-size: 11px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #tl-site-footer .footer-bus,
    #tl-site-footer .footer-wheel {
        animation: none;
    }

    #tl-site-footer .footer-bus-one {
        left: 12%;
        transform: none;
    }

    #tl-site-footer .footer-bus-two {
        display: none;
    }
}
#tl-site-footer .sf-logo-link {
    display: block;
    width: 100%;
    max-width: 300px;
    text-decoration: none;
}

#tl-site-footer .sf-logo-image {
    display: block;
    width: 100%;
    height: auto;
    max-width: 100%;
    margin: 0;
    padding: 0;
    border: 0;
    transform: none;
    filter: none;
}

@media (max-width: 650px) {
    #tl-site-footer .sf-logo-link {
        max-width: 280px;
    }
}
/* Remove extra space below the custom footer. */
html:root body.tl-custom-footer {
    padding-bottom: 0 !important;
}

html:root body.tl-custom-footer #tl-site-footer {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
    min-height: 0 !important;
}

/* Compact copyright strip on desktop and mobile. */
html:root body #tl-site-footer .sf-bottom {
    display: block !important;
    height: auto !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 9px 16px !important;
    box-sizing: border-box;
    font-size: 12px;
    line-height: 1.5 !important;
}

html:root body #tl-site-footer .sf-bottom > * {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

@media (max-width: 650px) {
    html:root body #tl-site-footer .sf-bottom {
        padding: 8px 12px !important;
        font-size: 11px;
        line-height: 1.5 !important;
    }
}
/* Remove trailing space from containers around the guest footer. */
html:root body.guest-ui.tl-custom-footer,
html:root body.guest-ui.tl-custom-footer .shell,
html:root body.guest-ui.tl-custom-footer .shell > main {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
    row-gap: 0 !important;
}

/* Hide the original footer so it cannot reserve extra space. */
html:root body.guest-ui.tl-custom-footer .shell > main > footer {
    display: none !important;
}

/* End the custom footer immediately after the copyright. */
html:root body.guest-ui #tl-site-footer {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

html:root body.guest-ui #tl-site-footer .sf-bottom {
    height: auto !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 6px 12px !important;
    font-size: 12px !important;
    line-height: 1.5 !important;
}

html:root body.guest-ui #tl-site-footer .sf-bottom > * {
    margin: 0 !important;
}
/* Terms modal: readable and scrollable on smaller screens. */
#tl-site-footer #tl-footer-terms {
    width: min(680px, calc(100% - 32px));
    max-width: calc(100% - 32px);
    max-height: 85vh;
    max-height: 85dvh;
    padding: 28px;
    box-sizing: border-box;
    overflow-y: auto;
    overscroll-behavior: contain;
    background: #fff;
    color: #142544;
}

#tl-site-footer #sf-terms-title {
    margin: 0 0 18px;
    font-size: 25px;
    line-height: 1.3;
}

#tl-site-footer .sf-terms-content {
    font-size: 14px;
    line-height: 1.75;
}

#tl-site-footer .sf-terms-content h3 {
    margin: 22px 0 6px;
    color: #142544;
    font-size: 16px;
    line-height: 1.5;
}

#tl-site-footer .sf-terms-content p {
    margin: 0 0 12px;
    color: #52627a;
}

#tl-site-footer .sf-terms-content a {
    color: #174a94;
    text-decoration: underline;
    text-underline-offset: 3px;
    overflow-wrap: anywhere;
}

#tl-site-footer .sf-terms-contact {
    display: grid;
    gap: 10px;
    margin-top: 12px;
    font-style: normal;
    color: #52627a;
    overflow-wrap: anywhere;
}

#tl-site-footer .sf-terms-actions {
    display: flex;
    justify-content: flex-end;
    margin: 24px 0 0;
}

#tl-site-footer .sf-terms-actions button {
    min-height: 44px;
    padding: 10px 22px;
    border: 1px solid #d6deea;
    border-radius: 8px;
    background: #f1f5f9;
    color: #142544;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
}

#tl-site-footer .sf-terms-actions button:hover {
    background: #e5ebf3;
}

@media (max-width: 650px) {
    #tl-site-footer #tl-footer-terms {
        padding: 20px;
    }

    #tl-site-footer #sf-terms-title {
        font-size: 22px;
    }
}
/* Discount Guidelines modal. */
#tl-site-footer #tl-footer-discounts {
    width: min(680px, calc(100% - 32px));
    max-width: calc(100% - 32px);
    max-height: 85vh;
    max-height: 85dvh;
    padding: 28px;
    overflow-y: auto;
    overscroll-behavior: contain;
}

#tl-site-footer #sf-discounts-title {
    margin: 0 0 18px;
    color: #142544;
    font-size: 25px;
    line-height: 1.3;
}

#tl-site-footer .sf-discount-fares {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin: 14px 0;
}

#tl-site-footer .sf-discount-fares > div {
    padding: 16px;
    border: 1px solid #dfe5ee;
    border-radius: 10px;
    background: #f5f7fb;
}

#tl-site-footer .sf-discount-fares dt {
    color: #52627a;
    font-size: 13px;
}

#tl-site-footer .sf-discount-fares dd {
    margin: 6px 0 0;
    color: #142544;
    font-size: 28px;
    font-weight: 800;
    line-height: 1.2;
}

@media (max-width: 650px) {
    #tl-site-footer #tl-footer-discounts {
        padding: 20px;
    }

    #tl-site-footer #sf-discounts-title {
        font-size: 22px;
    }
}
/* Privacy Policy modal. */
#tl-site-footer #tl-footer-privacy {
    width: min(680px, calc(100% - 32px));
    max-width: calc(100% - 32px);
    max-height: 85vh;
    max-height: 85dvh;
    padding: 28px;
    overflow-y: auto;
    overscroll-behavior: contain;
}

#tl-site-footer #sf-privacy-title {
    margin: 0 0 18px;
    color: #142544;
    font-size: 25px;
    line-height: 1.3;
}

@media (max-width: 650px) {
    #tl-site-footer #tl-footer-privacy {
        padding: 20px;
    }

    #tl-site-footer #sf-privacy-title {
        font-size: 22px;
    }
}
@media (max-width: 650px) {
    #tl-site-footer .sf-top {
        align-items: center !important;
    }

    #tl-site-footer h2.sf-slogan {
        display: block !important;
        width: 100% !important;
        flex: none !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: center !important;
        font-size: clamp(22px, 6vw, 26px);
        line-height: 1.4;
    }

    #tl-site-footer h2.sf-slogan > em {
        display: block !important;
        width: 100% !important;
        margin: 0 !important;
        text-align: center !important;
    }
}
@media (max-width: 650px) {
    #tl-site-footer .sf-logo-link {
        display: block !important;
        width: min(280px, 100%) !important;
        margin: 0 auto !important;
    }

    #tl-site-footer .sf-logo-image {
        display: block !important;
        width: 100% !important;
        height: auto !important;
        margin: 0 auto !important;
    }
}
</style>

<section id="tl-site-footer" aria-label="SMTC footer">
    <div class="sf-inner">
        <div class="sf-brand">
           <a class="sf-logo-link" href="/" aria-label="SMTC home">
    <img
        class="sf-logo-image"
        src="/assets/smtc-footer-logo.png?v=1"
        alt="SMTC — San Miguel Transport Cooperative"
        decoding="async"
    >
</a>

            <address class="sf-contact">
                <div>
                    <strong>Office address</strong>
                    Brgy. Libtong, Sitio Manggahan<br>
                    San Miguel, Leyte
                </div>

                <div>
                    <strong>Telephone</strong>
                    <a href="tel:+639756764341">
                        09756764341
                    </a>
                </div>

                <div>
                    <strong>Email</strong>

                    <a href="mailto:sanmigueltransportcooperative@gmail.com">
                        sanmigueltransportcooperative@gmail.com
                    </a>
                </div>
            </address>
        </div>

        <div class="sf-right">
            <div class="sf-top">
                <h2 class="sf-slogan">
                    Biyaheng Masaya,
                    <em>sakay na sa SMTC.</em>
                </h2>

                <a
                    class="sf-feedback"
                    href="mailto:sanmigueltransportcooperative@gmail.com?subject=SMTC%20Website%20Feedback"
                >
                    Give us feedback
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="sf-rule" aria-hidden="true"></div>

            <nav class="sf-columns" aria-label="Footer navigation">
                <div class="sf-column">
                    <h3>About SMTC</h3>

                    <a class="sf-link" href="/#tl-about">
                        Our story
                    </a>

                    <button
                        class="sf-link"
                        type="button"
                        data-sf-open="tl-footer-route"
                    >
                        Route map
                    </button>
                </div>

                <div class="sf-column">
                    <h3>Help &amp; Support</h3>

                    <button
                        class="sf-link"
                        type="button"
                        data-sf-open="tl-footer-contact"
                    >
                        Contact us
                    </button>

                    <button
                        class="sf-link"
                        type="button"
                        data-sf-open="tl-footer-faq"
                    >
                        FAQs
                    </button>
                </div>

                <div class="sf-column">
                    <h3>Legal &amp; Privacy</h3>

                   <button
    class="sf-link"
    type="button"
    data-sf-open="tl-footer-terms"
>
    Terms &amp; conditions
</button>

                    <button
    class="sf-link"
    type="button"
    data-sf-open="tl-footer-privacy"
>
    Privacy policy
</button>

                    <button
    class="sf-link"
    type="button"
    data-sf-open="tl-footer-discounts"
>
    Discount guidelines
</button>
                </div>
            </nav>
        </div>
    </div>

    <div class="footer-scenery-wrap" aria-hidden="true">
        <img
            class="footer-scenery"
            src="/assets/smtc-footer-distant-v2.png?v=1"
            alt=""
            width="2048"
            height="683"
            loading="lazy"
            decoding="async"
        >

        <div class="footer-bus-lane">
            <div class="footer-bus footer-bus-one">
                <span class="footer-wheel footer-wheel-rear"></span>
                <span class="footer-wheel footer-wheel-front"></span>

                <img
                    src="/assets/smtc-bus-side-body.png"
                    alt=""
                    width="2032"
                    height="774"
                    decoding="async"
                >
            </div>

            <div class="footer-bus footer-bus-two">
                <span class="footer-wheel footer-wheel-rear"></span>
                <span class="footer-wheel footer-wheel-front"></span>

                <img
                    src="/assets/smtc-bus-side-body.png"
                    alt=""
                    width="2032"
                    height="774"
                    decoding="async"
                >
            </div>
        </div>
    </div>

    <div class="sf-bottom">
        &copy; {{ date('Y') }}
        San Miguel Transport Cooperative
        &middot; TranspoLink
    </div>

    <dialog
        class="sf-dialog"
        id="tl-footer-contact"
        aria-labelledby="tl-footer-contact-title"
    >
        <h3 id="tl-footer-contact-title">Contact SMTC</h3>

        <p>
            <strong>Office address</strong><br>
            Brgy. Libtong, Sitio Manggahan<br>
            San Miguel, Leyte
        </p>

        <p>
            <strong>Telephone</strong><br>
            <a href="tel:+639756764341">09756764341</a>
        </p>

        <p>
            <strong>Email</strong><br>

            <a href="mailto:sanmigueltransportcooperative@gmail.com">
                sanmigueltransportcooperative@gmail.com
            </a>
        </p>

        <form method="dialog" class="sf-dialog-actions">
            <button class="sf-close" type="submit">Close</button>
        </form>
    </dialog>

    <dialog
        class="sf-dialog"
        id="tl-footer-route"
        aria-labelledby="tl-footer-route-title"
    >
        <h3 id="tl-footer-route-title">Our route</h3>

        <p>
            San Miguel Terminal &harr; Robinsons Marasbaras
        </p>

        <p>
            View available departures to plan your journey,
            or open Live Tracking to see reported active bus locations.
        </p>

        <p>
            <a href="/schedules">Find trips &rarr;</a>
        </p>

        <p>
            <a href="/tracking">Open live bus map &rarr;</a>
        </p>

        <form method="dialog" class="sf-dialog-actions">
            <button class="sf-close" type="submit">Close</button>
        </form>
    </dialog>

    <dialog
        class="sf-dialog"
        id="tl-footer-faq"
        aria-labelledby="tl-footer-faq-title"
    >
        <h3 id="tl-footer-faq-title">Frequently asked questions</h3>

        <details>
            <summary>How do I find available trips?</summary>

            <p>
                Open <a href="/schedules">Find Trips</a>,
                choose your route and departure date,
                then search for available departures.
            </p>
        </details>

        <details>
            <summary>Where can I check my bookings?</summary>

            <p>
                Sign in to your passenger account and open
                <a href="/portal/bookings">My Bookings</a>
                to view your booking details and status.
            </p>
        </details>

        <details>
            <summary>Why is a bus location unavailable?</summary>

            <p>
                Tracking depends on an active trip and location updates
                from the driver. Updates may be delayed when the driver
                loses connection.
            </p>
        </details>

        <details>
            <summary>Where can I check service updates?</summary>

            <p>
                Visit <a href="/advisories">Service Advisories</a>
                before travelling.
            </p>
        </details>

        <details>
            <summary>Who can assist me with a booking concern?</summary>

            <p>
                Call <a href="tel:+639756764341">09756764341</a>
                or email
                <a href="mailto:sanmigueltransportcooperative@gmail.com">
                    sanmigueltransportcooperative@gmail.com
                </a>.
                Include your booking reference when applicable.
            </p>
        </details>

               <form method="dialog" class="sf-dialog-actions">
            <button class="sf-close" type="submit">Close</button>
        </form>
    </dialog>

    <dialog
        id="tl-footer-terms"
    class="sf-dialog"
    aria-labelledby="sf-terms-title"
>
    <h2 id="sf-terms-title">Terms &amp; Conditions</h2>

    <div class="sf-terms-content">
        <p>
            Welcome to <strong>TranspoLink by San Miguel Transport
            Cooperative (SMTC)</strong>. By using this website,
            you agree to the following:
        </p>

        <h3>1. Account and Booking Information</h3>
        <p>
            Provide accurate passenger and contact details.
            Keep your login credentials secure and review your
            booking information before submitting.
        </p>

        <h3>2. Bookings and Payments</h3>
        <p>
            Submitting a booking or payment receipt does not
            automatically mean it is confirmed. Check the status
            shown in <a href="/portal/bookings">My Bookings</a>
            and contact SMTC if you need assistance.
        </p>

        <h3>3. Schedules and Service Changes</h3>
        <p>
            Departure schedules may change due to traffic,
            weather, vehicle availability, or operational needs.
            Check <a href="/advisories">Service Advisories</a>
            for updates.
        </p>

        <h3>4. Live Bus Tracking</h3>
        <p>
            Bus locations depend on GPS and network availability.
            Updates may be delayed or temporarily unavailable.
            Map locations do not guarantee an exact arrival time.
        </p>

        <h3>5. Changes, Cancellations, and Refunds</h3>
        <p>
            Contact SMTC for booking changes, cancellations,
            or refund requests. Applicable conditions will be
            explained by authorized staff.
        </p>

        <h3>6. Responsible Use</h3>
        <p>
            Do not submit false bookings, misuse another person's
            account, or attempt to disrupt the website.
        </p>

        <h3>7. Contact Us</h3>
        <p>
            For questions about your booking or these terms:
        </p>

        <address class="sf-terms-contact">
            <div>
                <strong>Telephone:</strong>
                <a href="tel:+639756764341">09756764341</a>
            </div>

            <div>
                <strong>Email:</strong>
                <a href="mailto:sanmigueltransportcooperative@gmail.com">
                    sanmigueltransportcooperative@gmail.com
                </a>
            </div>

            <div>
                <strong>Office:</strong>
                Brgy. Libtong, Sitio Manggahan,
                San Miguel, Leyte
            </div>
        </address>
    </div>

        <form method="dialog" class="sf-terms-actions">
        <button type="submit" autofocus>Close</button>
    </form>
</dialog>

    <dialog
        class="sf-dialog"
        id="tl-footer-policy"
        aria-labelledby="tl-footer-policy-title"
    >
        <h3 id="tl-footer-policy-title">Policy information</h3>

        <p>
            The official document is not published on this website yet.
            Please contact SMTC for the current information.
        </p>

        <p>
            <a
                id="tl-footer-policy-email"
                href="mailto:sanmigueltransportcooperative@gmail.com"
            >
                Request information by email &rarr;
            </a>
        </p>

        <p>
            Telephone:
            <a href="tel:+639756764341">09756764341</a>
        </p>

        <form method="dialog" class="sf-dialog-actions">
            <button class="sf-close" type="submit">Close</button>
        </form>
    </dialog>
    <dialog
    id="tl-footer-discounts"
    class="sf-dialog"
    aria-labelledby="sf-discounts-title"
>
    <h2 id="sf-discounts-title">Discount Guidelines</h2>

    <div class="sf-terms-content">
        <h3>1. Eligible Passengers</h3>
        <p>
            Discounted fares are available to eligible students,
            senior citizens, and persons with disabilities (PWDs).
        </p>

        <h3>2. Fare Information</h3>
        <p>
            For the San Miguel Terminal &harr;
            Robinsons Marasbaras route:
        </p>

        <dl class="sf-discount-fares">
            <div>
                <dt>Regular fare</dt>
                <dd>&#8369;84</dd>
            </div>

            <div>
                <dt>Discounted fare</dt>
                <dd>&#8369;67</dd>
            </div>
        </dl>

        <p>Fares are per passenger, one way.</p>

        <h3>3. Proof of Eligibility</h3>
        <p>
            Prepare a valid document showing your eligibility,
            such as a school ID or enrollment document,
            Senior Citizen ID, or PWD ID.
            Present it when requested for verification.
        </p>

        <h3>4. Booking a Discounted Fare</h3>
        <p>
            Select the correct passenger category when booking.
            Each passenger claiming a discount must qualify
            individually. Contact SMTC if you selected the
            wrong category.
        </p>

        <h3>5. Assistance</h3>
        <p>
            For questions about accepted documents or
            discounted bookings, contact SMTC:
        </p>

        <address class="sf-terms-contact">
            <div>
                <strong>Telephone:</strong>
                <a href="tel:+639756764341">09756764341</a>
            </div>

            <div>
                <strong>Email:</strong>
                <a href="mailto:sanmigueltransportcooperative@gmail.com">
                    sanmigueltransportcooperative@gmail.com
                </a>
            </div>
        </address>
    </div>

    <form method="dialog" class="sf-terms-actions">
        <button type="submit" autofocus>Close</button>
    </form>
</dialog>
<dialog
    id="tl-footer-privacy"
    class="sf-dialog"
    aria-labelledby="sf-privacy-title"
>
    <h2 id="sf-privacy-title">Privacy Policy</h2>

    <div class="sf-terms-content">
        <p>
            <strong>TranspoLink by San Miguel Transport
            Cooperative (SMTC)</strong> processes personal
            information to support passenger bookings,
            account management, and transport operations.
        </p>

        <h3>1. Information We Collect</h3>
        <p>
            Depending on the features you use, we collect
            account and contact details, passenger and booking
            information, and payment references or receipts
            you submit.
        </p>
        <p>
            For drivers, location information is collected
            through the location-sharing feature to support
            live bus tracking.
        </p>

        <h3>2. How We Use Information</h3>
        <p>
            We use information to manage accounts, process
            bookings, verify submitted payments, assist
            passengers, and coordinate trips. Driver location
            updates help passengers view reported bus positions.
        </p>

        <h3>3. Access and Service Providers</h3>
        <p>
            Information is accessed by authorized personnel
            according to their responsibilities. Hosting,
            map, and payment services may also process
            information needed to provide their services.
        </p>
        <p>
            Live Tracking displays bus locations. Avoid
            including personal or sensitive information
            in public advisories or feedback.
        </p>

        <h3>4. Cookies and Local Storage</h3>
        <p>
            The website uses cookies or browser storage
            for functions such as keeping you signed in
            and remembering your display preferences.
        </p>

        <h3>5. Information Security and Retention</h3>
        <p>
            We use safeguards to help protect personal
            information. No online service can guarantee
            complete security.
        </p>
        <p>
            Information should be retained only for necessary
            operational purposes and applicable requirements.
            Contact SMTC for details about record retention.
        </p>

        <h3>6. Your Privacy Requests</h3>
        <p>
            You may contact SMTC to request access to or
            correction of your information, or to ask about
            deletion. Requests may require identity verification
            and are subject to applicable requirements.
        </p>

        <h3>7. Contact Us</h3>
        <p>For privacy questions or requests:</p>

        <address class="sf-terms-contact">
            <div>
                <strong>Telephone:</strong>
                <a href="tel:+639756764341">09756764341</a>
            </div>

            <div>
                <strong>Email:</strong>
                <a href="mailto:sanmigueltransportcooperative@gmail.com">
                    sanmigueltransportcooperative@gmail.com
                </a>
            </div>

            <div>
                <strong>Office:</strong>
                Brgy. Libtong, Sitio Manggahan,
                San Miguel, Leyte
            </div>
        </address>
    </div>

    <form method="dialog" class="sf-terms-actions">
        <button type="submit" autofocus>Close</button>
    </form>
</dialog>
</section>

<script>
(function () {
    'use strict';

    const footer = document.getElementById('tl-site-footer');

    if (!footer || footer.dataset.ready === 'true') return;

    footer.dataset.ready = 'true';
    document.body.classList.add('tl-custom-footer');

    function fitWidth() {
        footer.style.setProperty(
            '--footer-width',
            document.documentElement.clientWidth + 'px'
        );
    }

    fitWidth();

    window.addEventListener('resize', fitWidth, { passive: true });

    footer.querySelectorAll('[data-sf-open]').forEach(button => {
        button.addEventListener('click', function () {
            const dialog = document.getElementById(
                button.dataset.sfOpen
            );

            if (dialog && !dialog.open) {
                dialog.showModal();
            }
        });
    });

    const policyDialog = document.getElementById('tl-footer-policy');
    const policyTitle = document.getElementById('tl-footer-policy-title');
    const policyEmail = document.getElementById('tl-footer-policy-email');

    footer.querySelectorAll('[data-sf-policy]').forEach(button => {
        button.addEventListener('click', function () {
            const label = button.dataset.sfPolicy;

            policyTitle.textContent = label;

            policyEmail.href =
                'mailto:sanmigueltransportcooperative@gmail.com?subject='
                + encodeURIComponent('SMTC enquiry: ' + label);

            if (!policyDialog.open) {
                policyDialog.showModal();
            }
        });
    });
})();
</script>