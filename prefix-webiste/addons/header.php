<?php $ppPage = basename($_SERVER['PHP_SELF'] ?? 'index.php'); ?>
<!-- Critical First-Paint CSS: locks mobile viewport width & centers preloader on byte 1 (prevents 1369px FOUC shift) -->
<style>
    html, body { margin: 0; padding: 0; width: 100%; max-width: 100%; overflow-x: clip; }
    img, canvas, svg, video { max-width: 100%; }
    img:not([class]), canvas { height: auto; }
    .pp-loader {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        width: 100%; height: 100vh; height: 100dvh; z-index: 9999;
        display: flex; align-items: center; justify-content: center;
        background: #ffffff; margin: 0; padding: 0; overflow: hidden;
    }
    .pp-loader-ring {
        position: relative; width: 180px; height: 180px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto; flex-shrink: 0;
    }
    .pp-loader-ring svg { position: absolute; inset: 0; width: 100%; height: 100%; }
    .pp-loader-stroke {
        fill: none; stroke: #B21818; stroke-width: 4; stroke-linecap: round;
        stroke-dasharray: 515.22; stroke-dashoffset: 515.22;
        transform: rotate(-90deg); transform-origin: 90px 90px;
        animation: ppCircleFill 1.25s cubic-bezier(0.45, 0, 0.25, 1) forwards;
    }
    .pp-loader-logo { width: 118px; height: auto; display: block; margin: 0; position: relative; z-index: 1; }
    .brand-logo { height: 36px; width: auto; }
    @media (min-width: 992px) { .brand-logo { height: 42px; } }
    @media (max-width: 991.98px) {
        html, body { overflow-x: hidden !important; }
        [data-aos="fade-left"], [data-aos="fade-right"] { transform: translate3d(0, 24px, 0) !important; }
    }
    @keyframes ppCircleFill { from { stroke-dashoffset: 515.22; } to { stroke-dashoffset: 0; } }
</style>
<!-- Page Preloader (empty circle fills clockwise around logo) -->
<div id="ppLoader" class="pp-loader" aria-label="Loading Prefix Power">
    <div class="pp-loader-ring">
        <svg viewBox="0 0 180 180" aria-hidden="true">
            <circle class="pp-loader-stroke" cx="90" cy="90" r="82"></circle>
        </svg>
        <img class="pp-loader-logo" src="resources/images/prefix-power-logo.png" alt="Prefix Power" width="480" height="138" decoding="async">
    </div>
</div>

<!-- Hidden Google Translate Widget (instant EN / AR switching like original site) -->
<div id="google_translate_element" class="d-none"></div>

<!-- Compact Sticky Header (morphs into floating bubble pill on scroll) -->
<header id="siteHeader" class="pp-sticky-header sticky-top">
    <div class="pp-header-shell pp-navy border-bottom border-2 pp-border-red">
        <!-- Prominent Top Utility Strip (fades away neatly when floating) -->
        <div class="pp-navy-deep pp-topbar">
            <div class="container-fluid px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between justify-content-lg-end gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a class="pp-link pp-topbar-link fw-bold text-nowrap d-inline-flex align-items-center gap-2" href="tel:+201033144116">
                        <span class="pp-topbar-icon" aria-hidden="true">☎</span> +20 1033144116
                    </a>
                    <span class="pp-topbar-sep d-none d-lg-inline">|</span>
                    <a class="pp-link pp-topbar-link fw-bold d-none d-lg-inline-flex align-items-center gap-2 text-nowrap" href="mailto:prefixpowerllc@gmail.com">
                        <span class="pp-topbar-icon" aria-hidden="true">✉</span> prefixpowerllc@gmail.com
                    </a>
                </div>
                <div class="d-flex align-items-center gap-1" role="group" aria-label="Language switcher">
                    <button type="button" class="pp-lang-btn active" data-lang="en" onclick="ppChangeLang('en')">EN</button>
                    <span class="pp-topbar-sep">/</span>
                    <button type="button" class="pp-lang-btn" data-lang="ar" onclick="ppChangeLang('ar')">AR</button>
                </div>
            </div>
        </div>

        <!-- Compact Main Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark p-0 pp-main-nav" aria-label="Main navigation">
            <div class="d-flex align-items-stretch justify-content-between flex-wrap flex-lg-nowrap w-100">

                <a class="chamfer-left bg-white d-inline-flex align-items-center py-2 px-3 pe-lg-4 flex-shrink-0" href="index.php">
                    <img class="brand-logo" src="resources/images/prefix-power-logo.png" alt="Prefix Power — Ultimate Safety!" width="480" height="138" decoding="async">
                </a>

                <button class="navbar-toggler me-3 my-auto pp-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-navigation" aria-controls="site-navigation" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse pp-collapse" id="site-navigation">
                    <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-3 px-3 px-lg-0 py-3 py-lg-0">
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'index.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'about.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'product.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="product.php">Product</a></li>
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'quality.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="quality.php">Quality</a></li>
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'manufacturing.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="manufacturing.php">Manufacturing</a></li>
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'brochure.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="brochure.php">Brochure</a></li>
                        <li class="nav-item"><a class="nav-link pp-link<?= $ppPage === 'contact.php' ? ' active text-white' : '' ?> text-uppercase fw-bold text-nowrap" href="contact.php">Contact Us</a></li>
                    </ul>

                    <div class="d-lg-none px-3 pb-3 pt-3 border-top border-light border-opacity-10">
                        <a class="pp-link pp-topbar-link fw-semibold" href="mailto:prefixpowerllc@gmail.com">prefixpowerllc@gmail.com</a>
                    </div>

                    <div class="px-3 pb-3 p-lg-0 d-lg-flex">
                        <a class="pp-btn-red pp-quote-btn chamfer-right btn rounded-0 w-100 d-flex align-items-center justify-content-center gap-2 text-uppercase fw-bold px-4 ps-lg-4 text-nowrap" href="contact.php">
                            <span>Get a Quote</span>
                            <span class="cta-arrow" aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    </div>
</header>
