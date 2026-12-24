<?php
// Auto-detect all brake disc frames in assets/frames/
$frameFiles = glob(__DIR__ . '/assets/frames/frame_*.webp') ?: [];
natsort($frameFiles);
$frameFiles = array_values($frameFiles);

$frameUrls = [];
foreach ($frameFiles as $path) {
    $frameUrls[] = 'assets/frames/' . basename($path);
}
$totalFrames = count($frameUrls);

// Read first frame size so canvas never stretches
$canvasWidth = 1080;
$canvasHeight = 608;
if ($totalFrames > 0) {
    $size = @getimagesize($frameFiles[0]);
    if ($size) {
        $canvasWidth = (int) $size[0];
        $canvasHeight = (int) $size[1];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000000">
    <title>Prefix Power | Ultimate Safety</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <?php if ($totalFrames > 0): ?>
    <link rel="preload" as="image" href="<?= htmlspecialchars($frameUrls[0], ENT_QUOTES, 'UTF-8') ?>" fetchpriority="high">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/home.css?v=<?= @filemtime(__DIR__ . '/resources/css/home.css') ?: 1 ?>">
</head>
<body class="page-home" id="top">

<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- 1. APPLE-STYLE EXPLODED-VIEW BRAKE DISC HERO (PURE BLACK + GSAP) -->
    <section id="home-hero" class="disc-hero d-flex align-items-center">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">

                <!-- Left Copy & Controls -->
                <div class="col-lg-5">
                    <div class="disc-eyebrow d-inline-flex align-items-center gap-2 mb-3">
                        <span class="disc-eyebrow-line" aria-hidden="true"></span>
                        <span>Prefix Power · Ventilated Rotor</span>
                    </div>

                    <h1 class="disc-hero-title text-white fw-bold mb-3">
                        Engineered to Stop.<br>
                        <span class="disc-title-muted">Built to Endure.</span>
                    </h1>

                    <p class="disc-hero-subtext mb-4">
                        High-carbon ventilated brake discs precision-machined for passenger
                        cars and heavy commercial fleets. Scroll or hover the rotor to see inside.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4 mb-lg-5">
                        <button type="button" id="explodeBtn" class="btn disc-btn-primary rounded-pill fw-semibold px-4 py-2">
                            Inspect Inside
                        </button>
                        <a href="#home-infrastructure" class="btn disc-btn-outline rounded-pill fw-semibold px-4 py-2">
                            Specifications →
                        </a>
                    </div>

                    <div class="disc-stats d-flex flex-wrap gap-4 gap-sm-5 pt-4">
                        <div>
                            <div class="disc-meta-val text-white fw-bold">180K+</div>
                            <div class="disc-meta-lbl">Discs / Year</div>
                        </div>
                        <div>
                            <div class="disc-meta-val text-white fw-bold">100%</div>
                            <div class="disc-meta-lbl">Balanced</div>
                        </div>
                        <div>
                            <div class="disc-meta-val text-white fw-bold">GG25</div>
                            <div class="disc-meta-lbl">High Carbon</div>
                        </div>
                    </div>
                </div>

                <!-- Right Interactive GSAP Canvas Stage -->
                <div class="col-lg-7">
                    <div class="canvas-stage position-relative mx-auto" id="canvasStage">

                        <?php if ($totalFrames > 0): ?>
                            <div class="disc-load-bar" id="discLoadBar" aria-hidden="true">
                                <div class="disc-load-fill" id="discLoadFill"></div>
                            </div>

                            <canvas id="discCanvas" class="disc-canvas w-100 d-block" width="<?= $canvasWidth ?>" height="<?= $canvasHeight ?>" aria-label="Interactive exploded ventilated brake disc"></canvas>
                        <?php else: ?>
                            <div class="disc-fallback-card">
                                <div class="fw-bold text-white mb-1">Ventilated Brake Disc Preview</div>
                                <div class="small text-secondary">No extracted frames found in <code>assets/frames/</code>.</div>
                            </div>
                        <?php endif; ?>

                        <!-- Sleek HUD Callout Chips (positioned clear of the disc art) -->
                        <div class="disc-hud-chip chip-hat" data-callout>
                            <span class="hud-dot" aria-hidden="true"></span>
                            <div>
                                <div class="hud-title">Mounting Hat</div>
                                <div class="hud-sub">CNC Bolt Flange</div>
                            </div>
                        </div>

                        <div class="disc-hud-chip chip-core" data-callout>
                            <span class="hud-dot" aria-hidden="true"></span>
                            <div>
                                <div class="hud-title">Cooling Vane Core</div>
                                <div class="hud-sub">Radial Heat Dissipation</div>
                            </div>
                        </div>

                        <div class="disc-hud-chip chip-ring" data-callout>
                            <span class="hud-dot" aria-hidden="true"></span>
                            <div>
                                <div class="hud-title">Friction Rings</div>
                                <div class="hud-sub">GG25 Ground Parallel</div>
                            </div>
                        </div>
                    </div>

                    <!-- Minimal Hairline Progress Indicator -->
                    <div class="disc-progress-track" aria-hidden="true">
                        <div class="disc-progress-fill" id="discProgressFill"></div>
                    </div>
                    <div class="disc-gesture-hint text-center mt-2">
                        <span class="d-none d-lg-inline">Click or drag the rotor horizontally to inspect inside</span>
                        <span class="d-lg-none">Scroll down or tap the button to inspect inside</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    
    <!-- 2. ABOUT US (FLOATING 15+ BADGE + DUAL SHINE PHOTOS) -->
    <section id="home-about" class="page-section bg-white">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="about-media">
                        <div class="about-frame-accent" aria-hidden="true"></div>
                        <div class="pp-img-shine shadow">
                            <img class="about-img-main" src="resources/images/live/DSC06167.webp" alt="Prefix Power brake disc clamped inside CNC fixture" width="1200" height="800" loading="lazy" decoding="async">
                        </div>
                        <div class="about-inset-wrap pp-img-shine shadow">
                            <img src="resources/images/live/DSC06131.webp" alt="Precision machined rotor chuck" width="1200" height="800" loading="lazy" decoding="async">
                        </div>
                        <div class="about-exp-card pp-float p-3 p-sm-4">
                            <div class="display-5 fw-bold lh-1">15+</div>
                            <div class="pp-mono small text-uppercase mt-1">Years Experience</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <span class="pp-eyebrow mb-3">About Us</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-3">Leading Manufacturer of Brake Discs &amp; Drums</h2>
                    <p class="text-secondary mb-3">
                        <strong>PREFIX POWER</strong> is an Egyptian brand specializing in the manufacturing and supply of
                        premium-quality automotive brake discs. Operating from our facility in <strong>Borg El Arab Industrial Zone, Alexandria, Egypt</strong>,
                        we deliver braking components that meet the evolving needs of the automotive aftermarket.
                    </p>
                    <p class="text-secondary mb-4">
                        Our focus is built on precision engineering, carefully selected raw materials, advanced manufacturing processes,
                        and strict quality control at every stage. Braking performance is about safety, reliability, and confidence on every journey.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <div class="about-pillar">
                                <div class="fw-bold pp-text-navy">Selected Castings</div>
                                <div class="small text-muted">High-grade materials</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="about-pillar">
                                <div class="fw-bold pp-text-navy">CNC Precision</div>
                                <div class="small text-muted">Repeatable accuracy</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="about-pillar">
                                <div class="fw-bold pp-text-navy">Strict QC</div>
                                <div class="small text-muted">Every stage checked</div>
                            </div>
                        </div>
                    </div>

                    <a class="pp-btn-red btn rounded-0 text-uppercase fw-bold px-4 py-3" href="about.php">Learn More ↗</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. PRODUCT CATEGORIES — CONTINUOUS GRABBABLE MARQUEE SLIDER -->
    <section id="home-products" class="p-0">
        <div class="prod-banner py-5 text-white" style="background-image: url('resources/images/live/slide.webp');">
            <div class="container py-3">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7" data-aos="fade-up">
                        <span class="pp-eyebrow pp-text-red mb-2">Product Categories</span>
                        <h2 class="display-6 fw-bold mb-3">PREFIX POWER specializes in automotive brake discs</h2>
                        <p class="text-white-50 mb-0">
                            Our products are developed to meet different vehicle requirements, with a focus on dimensional accuracy,
                            durability, and reliable braking performance.
                        </p>
                    </div>
                    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                        <div class="small text-uppercase text-white-50 fw-semibold mb-2">Applications Include:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="app-pill-dark">Mercedes-Benz</span>
                            <span class="app-pill-dark">BMW</span>
                            <span class="app-pill-dark">Toyota</span>
                            <span class="app-pill-dark">Toyota Hiace</span>
                            <span class="app-pill-dark">Passenger Cars</span>
                            <span class="app-pill-dark">Commercial Vehicles</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-section overflow-hidden">
            <div class="container mb-4">
                <div class="d-flex align-items-end justify-content-between flex-wrap gap-2">
                    <div>
                        <span class="pp-eyebrow mb-1">Automotive Braking Range</span>
                        <h3 class="h4 fw-bold pp-text-navy mb-0">Continuous Showcase</h3>
                    </div>
                    <span class="small text-muted">Grab and drag to explore · Click any card for specs</span>
                </div>
            </div>

            <!-- Seamless Infinite Horizontal Marquee (JS clones cards for zero-jump loop + hand grab) -->
            <div class="marquee-slider-viewport mb-5" id="prodMarqueeViewport">
                <div class="marquee-slider-track" id="prodMarqueeTrack">

                    <div class="marquee-card-item">
                        <button type="button" class="product-card w-100 p-0 d-flex flex-column" data-product-index="0">
                            <div class="product-card-img-wrap pp-img-shine">
                                <img class="product-card-img" src="resources/images/live/DSC06206.webp" alt="Brake Disc" draggable="false" width="1200" height="800" loading="lazy" decoding="async">
                                <span class="product-card-num">01</span>
                            </div>
                            <div class="p-3 text-white flex-grow-1 d-flex flex-column">
                                <h4 class="h5 fw-bold mb-1">Brake Disc</h4>
                                <p class="small text-white-50 mb-0">High-grade cast iron rotors for lasting safety.</p>
                            </div>
                        </button>
                    </div>

                    <div class="marquee-card-item">
                        <button type="button" class="product-card w-100 p-0 d-flex flex-column" data-product-index="1">
                            <div class="product-card-img-wrap pp-img-shine">
                                <img class="product-card-img" src="resources/images/live/DSC06131.webp" alt="Brake Drum" draggable="false" width="1200" height="800" loading="lazy" decoding="async">
                                <span class="product-card-num">02</span>
                            </div>
                            <div class="p-3 text-white flex-grow-1 d-flex flex-column">
                                <h4 class="h5 fw-bold mb-1">Brake Drum</h4>
                                <p class="small text-white-50 mb-0">Superior quality drums built for reliable braking.</p>
                            </div>
                        </button>
                    </div>

                    <div class="marquee-card-item">
                        <button type="button" class="product-card w-100 p-0 d-flex flex-column" data-product-index="2">
                            <div class="product-card-img-wrap pp-img-shine">
                                <img class="product-card-img" src="resources/images/live/DSC06124.webp" alt="Wheel Hub" draggable="false" width="800" height="1200" loading="lazy" decoding="async">
                                <span class="product-card-num">03</span>
                            </div>
                            <div class="p-3 text-white flex-grow-1 d-flex flex-column">
                                <h4 class="h5 fw-bold mb-1">Wheel Hub</h4>
                                <p class="small text-white-50 mb-0">Precision-machined hubs for three &amp; four wheelers.</p>
                            </div>
                        </button>
                    </div>

                    <div class="marquee-card-item">
                        <button type="button" class="product-card w-100 p-0 d-flex flex-column" data-product-index="3">
                            <div class="product-card-img-wrap pp-img-shine">
                                <img class="product-card-img" src="resources/images/live/slide4.webp" alt="Heavy Commercial Brake Disc" draggable="false" width="1344" height="756" loading="lazy" decoding="async">
                                <span class="product-card-num">04</span>
                            </div>
                            <div class="p-3 text-white flex-grow-1 d-flex flex-column">
                                <h4 class="h5 fw-bold mb-1">Heavy Commercial Brake Disc</h4>
                                <p class="small text-white-50 mb-0">OE-grade discs engineered for heavy trucks.</p>
                            </div>
                        </button>
                    </div>

                </div>
            </div>

            <div class="container">
                <div class="product-spec-bar p-4 shadow-sm">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-4">
                            <div class="spec-cell-label mb-1" id="specCode">Series 01</div>
                            <h4 class="h5 fw-bold pp-text-navy mb-1" id="specTitle">Brake Disc</h4>
                            <p class="small text-secondary mb-0" id="specDesc">High-grade cast iron rotors with double-disc ground parallelism and non-directional finish.</p>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="spec-cell-label mb-1">Surface Finish</div>
                            <div class="fw-bold pp-text-navy small" id="specFinish">Non-Directional</div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="spec-cell-label mb-1">Quality Check</div>
                            <div class="fw-bold pp-text-navy small" id="specQc">100% Runout &amp; Balanced</div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="spec-cell-label mb-1">Applications</div>
                            <div class="fw-bold pp-text-navy small" id="specApp">EU · JP · Passenger</div>
                        </div>
                        <div class="col-6 col-lg-2 text-lg-end">
                            <a class="pp-btn-red btn rounded-0 text-uppercase fw-bold w-100" href="product.php">Specs ↗</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. MACHINING FACILITIES & SYSTEMS — CLEAN WHITE READABLE LAYOUT -->
    <section id="home-infrastructure" class="page-section bg-white">
        <div class="container">
            <div class="row align-items-end g-3 mb-5">
                <div class="col-lg-7">
                    <span class="pp-eyebrow mb-2">Our Infrastructure</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-2">Machining Facilities &amp; Systems</h2>
                    <p class="text-secondary mb-0">Clear, verified in-house production envelopes built for repeatable braking accuracy.</p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a class="pp-btn-red pp-quote-btn btn rounded-0 text-uppercase fw-bold px-4 py-3" href="manufacturing.php">
                        <span>Explore Manufacturing</span>
                        <span class="cta-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Left Clean White Specs -->
                <div class="col-lg-6 d-flex flex-column gap-4" data-aos="fade-up">
                    <div class="infra-light-card p-4">
                        <h3 class="h5 fw-bold pp-text-navy mb-3 pb-2 border-bottom">Machine Capacities</h3>
                        <div class="machine-light-grid">
                            <div class="machine-light-row">
                                <span class="machine-light-name">CNC Turning</span>
                                <span class="machine-light-val">350×250 – 430×500 mm</span>
                            </div>
                            <div class="machine-light-row">
                                <span class="machine-light-name">VTL Vertical Lathe</span>
                                <span class="machine-light-val">500×500 mm</span>
                            </div>
                            <div class="machine-light-row">
                                <span class="machine-light-name">VMC Large</span>
                                <span class="machine-light-val">710×510×510 mm</span>
                            </div>
                            <div class="machine-light-row">
                                <span class="machine-light-name">VMC Medium</span>
                                <span class="machine-light-val">510×510×510 mm</span>
                            </div>
                            <div class="machine-light-row">
                                <span class="machine-light-name">VMC Compact</span>
                                <span class="machine-light-val">400×500×500 mm</span>
                            </div>
                            <div class="machine-light-row">
                                <span class="machine-light-name">Laser Marking</span>
                                <span class="machine-light-val">400×160 mm</span>
                            </div>
                        </div>
                    </div>

                    <div class="infra-highlight-card p-4 flex-grow-1">
                        <h3 class="h5 fw-bold pp-text-navy mb-3">In-House Non-Directional Surface Finish</h3>
                        <div class="row g-2 small text-secondary fw-medium">
                            <div class="col-sm-6"><span class="infra-check">✓</span> Double-Disc Ground Parallelism</div>
                            <div class="col-sm-6"><span class="infra-check">✓</span> Faster Brake Pad Bedding-In</div>
                            <div class="col-sm-6"><span class="infra-check">✓</span> Reduced Noise &amp; Vibration (NVH)</div>
                            <div class="col-sm-6"><span class="infra-check">✓</span> Geomet Coating Ready</div>
                            <div class="col-sm-6"><span class="infra-check">✓</span> Balancing &amp; Grinding Line</div>
                            <div class="col-sm-6"><span class="infra-check">✓</span> 100% Runout Inspection</div>
                        </div>
                    </div>
                </div>

                <!-- Right Real Factory Photo Mosaic -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="row g-3 h-100">
                        <div class="col-12">
                            <div class="infra-mosaic-card lead pp-img-shine shadow-sm">
                                <img src="resources/images/live/DSC06136.webp" alt="Prefix Power VMC machining floor" width="1200" height="800" loading="lazy" decoding="async">
                                <div class="infra-caption">VMC &amp; Automated Machining Floor — Alexandria</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="infra-mosaic-card pp-img-shine shadow-sm">
                                <img src="resources/images/live/DSC06206.webp" alt="CNC turning ventilated rotor" width="1200" height="800" loading="lazy" decoding="async">
                                <div class="infra-caption">Ventilated Rotor Turning</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="infra-mosaic-card pp-img-shine shadow-sm">
                                <img src="resources/images/live/DSC06138.webp" alt="Laser marking and balancing" width="1200" height="800" loading="lazy" decoding="async">
                                <div class="infra-caption">Balancing &amp; Laser Traceability</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. EIGHT STANDARDS BEHIND EVERY ROTOR — HOVER-EXPAND SIDE-DETAIL ROWS -->
    <section id="home-why" class="page-section">
        <div class="container">
            <div class="row align-items-center g-4 mb-5">
                <div class="col-lg-8">
                    <span class="pp-eyebrow mb-2">Why Choose Prefix Power</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-2">Eight Standards Behind Every Rotor</h2>
                    <p class="text-secondary mb-0">Hover any card to slide open full details from the right side.</p>
                </div>
                <div class="col-lg-4 d-flex justify-content-center justify-content-lg-end">
                    <a class="contact-circle-btn text-uppercase fw-bold small" href="contact.php">
                        <span>Contact<br>Now <span class="circle-arrow" aria-hidden="true">↗</span></span>
                    </a>
                </div>
            </div>

            <!-- Row 1: Standards 01–04 -->
            <div class="std-flex-row mb-3">
                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5L18.5 21 12 16.8 5.5 21l2-7.5L2 9h7z"/></svg></div>
                        <span class="std-num">01</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Premium Positioning</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Export-grade braking components engineered to satisfy European, MENA, and global aftermarket expectations.</p>
                        <span class="std-badge">Global OEM Grade</span>
                    </div>
                </article>

                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
                        <span class="std-num">02</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Selected Raw Materials</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Controlled GG25 &amp; G3000 cast-iron chemistry sourced from vetted suppliers for superior heat resistance and wear life.</p>
                        <span class="std-badge">GG25 / G3000</span>
                    </div>
                </article>

                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></div>
                        <span class="std-num">03</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Modern Equipment</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Dedicated CNC turning, VTL vertical lathes, and 3-axis VMC lines calibrated for repeatable rotor geometry.</p>
                        <span class="std-badge">CNC · VTL · VMC</span>
                    </div>
                </article>

                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg></div>
                        <span class="std-num">04</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Precision Finishing</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">In-house non-directional surface finish delivering faster brake pad bedding-in and reduced noise and vibration.</p>
                        <span class="std-badge">Low NVH Finish</span>
                    </div>
                </article>
            </div>

            <!-- Row 2: Standards 05–08 -->
            <div class="std-flex-row">
                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg></div>
                        <span class="std-num">05</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">In-Process Inspection</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Every production lot passes raw material, dimensional runout, thickness variation, and dynamic balance checks.</p>
                        <span class="std-badge">100% Verified</span>
                    </div>
                </article>

                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg></div>
                        <span class="std-num">06</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Wide Applications</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Coverage spanning Mercedes-Benz, BMW, Toyota, Hiace, passenger cars, and heavy commercial trucks.</p>
                        <span class="std-badge">Multi-Segment</span>
                    </div>
                </article>

                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                        <span class="std-num">07</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Customer Satisfaction</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Fast engineering response, bilingual EN/AR support, and transparent export packaging and paperwork.</p>
                        <span class="std-badge">EN / AR Support</span>
                    </div>
                </article>

                <article class="std-exp-card" tabindex="0">
                    <div class="std-main">
                        <div class="std-icon mb-3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                        <span class="std-num">08</span>
                        <h3 class="h6 fw-bold pp-text-navy mb-0">Trusted Partnerships</h3>
                    </div>
                    <div class="std-side-detail">
                        <p class="small text-secondary mb-2">Built for long-term distributor relationships with scalable 180,000+ rotor annual capacity in Alexandria.</p>
                        <span class="std-badge">Long-Term Supply</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 6. ADVANCED TECHNICAL R&D — INTERACTIVE EXPAND-ON-HOVER ACCORDION -->
    <section id="home-rd" class="page-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="pp-eyebrow mb-2">Our Capabilities</span>
                <h2 class="display-6 fw-bold pp-text-navy mb-2">Advanced Technical R&amp;D</h2>
                <p class="text-secondary mx-auto mb-0" style="max-width: 640px;">
                    Hover or tap any engineering stage to open the full technical capability breakdown.
                </p>
            </div>

            <div class="rd-accordion" id="rdAccordion">
                <div class="rd-panel is-open" style="background-image: url('resources/images/live/slide.webp');">
                    <div class="rd-panel-inner">
                        <span class="rd-panel-num">01</span>
                    </div>
                    <div class="rd-panel-inner">
                        <h3 class="h4 fw-bold mb-0">Pre-Production Simulation</h3>
                        <div class="rd-panel-body">
                            <p class="small text-white-50 mb-3">
                                We leverage advanced simulation software to test casting flow and thermal performance before moving
                                to active production — preventing defects and ensuring unmatched rotor integrity.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="rd-tag">Thermal Modeling</span>
                                <span class="rd-tag">Zero-Defect Flow</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rd-panel" style="background-image: url('resources/images/live/DSC06206.webp');">
                    <div class="rd-panel-inner">
                        <span class="rd-panel-num">02</span>
                    </div>
                    <div class="rd-panel-inner">
                        <h3 class="h4 fw-bold mb-0">In-House Development</h3>
                        <div class="rd-panel-body">
                            <p class="small text-white-50 mb-3">
                                Our casting experts and production engineers collaborate from metallurgy to final CNC machining
                                for complete control over tooling, precision, and innovation.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="rd-tag">Metallurgy Control</span>
                                <span class="rd-tag">Custom Tooling</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rd-panel" style="background-image: url('resources/images/live/DSC06138.webp');">
                    <div class="rd-panel-inner">
                        <span class="rd-panel-num">03</span>
                    </div>
                    <div class="rd-panel-inner">
                        <h3 class="h4 fw-bold mb-0">Precision Quality Testing</h3>
                        <div class="rd-panel-body">
                            <p class="small text-white-50 mb-3">
                                Every Brake Disc &amp; Brake Drum undergoes strict dimensional, metallurgical, and dynamic balancing
                                checks to meet global OEM and aftermarket safety standards.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="rd-tag">Dynamic Balancing</span>
                                <span class="rd-tag">100% Runout Check</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. PRODUCTION CAPACITY BANNER -->
    <section id="home-capacity" class="capacity-banner py-5 text-white" style="background-image: url('resources/images/live/slide2.webp');">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center g-4 text-center text-lg-start">
                <div class="col-lg-5" data-aos="zoom-in">
                    <div class="small text-uppercase fw-bold pp-text-red mb-2">Production Capacity</div>
                    <div class="capacity-num" data-count-target="180000">180,000</div>
                    <div class="small text-uppercase text-white-50 mt-2">Brake Discs Per Year</div>
                </div>
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="pp-eyebrow pp-text-red mb-2">Annual Manufacturing Output</span>
                    <h2 class="display-6 fw-bold mb-3">Scalable Supply For Global Distributors</h2>
                    <p class="text-white-50 mb-0">
                        Our manufacturing facility has an annual production capacity of up to <strong class="text-white">180,000 BRAKE DISCS PER YEAR</strong>,
                        designed to support growing market demand and establish reliable supply partnerships with distributors and automotive spare parts businesses.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. OUR COMMITMENT SECTION — ARCHITECTURAL SPLIT CARD -->
    <section id="home-commitment" class="page-section">
        <div class="container">
            <div class="commit-shell overflow-hidden shadow-lg" data-aos="fade-up">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-5 commit-left-panel p-4 p-lg-5 text-white d-flex flex-column justify-content-between">
                        <div>
                            <span class="pp-eyebrow pp-text-red mb-2">Prefix Power</span>
                            <h2 class="display-6 fw-bold mb-3">Our Commitment</h2>
                            <div class="commit-rule mb-4"></div>
                        </div>
                        <div class="d-grid gap-2">
                            <div class="commit-pillar-dark"><span>01</span> Continuous Improvement</div>
                            <div class="commit-pillar-dark"><span>02</span> Manufacturing Excellence</div>
                            <div class="commit-pillar-dark"><span>03</span> Trusted Brand Partnerships</div>
                        </div>
                    </div>

                    <div class="col-lg-7 bg-white p-4 p-lg-5 d-flex flex-column justify-content-center">
                        <p class="fs-5 fw-semibold pp-text-navy mb-3">
                            Committed to repeatable safety, modern technology, and dependable supply partners worldwide.
                        </p>
                        <p class="text-secondary mb-4">
                            At <strong>PREFIX POWER</strong>, we combine industrial expertise, selected raw materials,
                            and strict in-process inspection to deliver automotive braking solutions built for today's global market.
                        </p>

                        <div class="row g-3 mb-4 pb-4 border-bottom">
                            <div class="col-6 col-sm-4">
                                <div class="h4 fw-bold pp-text-navy mb-0">180K+</div>
                                <div class="small text-muted">Discs / Year</div>
                            </div>
                            <div class="col-6 col-sm-4">
                                <div class="h4 fw-bold pp-text-navy mb-0">15+ Yrs</div>
                                <div class="small text-muted">Expertise</div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="h4 fw-bold pp-text-navy mb-0">EN / AR</div>
                                <div class="small text-muted">Global Support</div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <a class="pp-btn-red pp-quote-btn btn rounded-0 text-uppercase fw-bold px-4 py-3" href="contact.php">
                                <span>Contact Us</span>
                                <span class="cta-arrow" aria-hidden="true">↗</span>
                            </a>
                            <a class="btn btn-outline-dark rounded-0 text-uppercase fw-bold px-4 py-3" href="about.php">Learn About Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. KINETIC SAFETY RIBBON -->
    <div class="pp-marquee py-2 fw-bold text-uppercase small" aria-hidden="true">
        <div class="pp-marquee-track">
            <span class="px-4">Drive With Confidence. Stop With Safety &nbsp;•&nbsp; 180,000+ Brake Discs / Year &nbsp;•&nbsp; Borg El Arab Industrial Zone, Alexandria, Egypt &nbsp;•&nbsp;</span>
            <span class="px-4">Drive With Confidence. Stop With Safety &nbsp;•&nbsp; 180,000+ Brake Discs / Year &nbsp;•&nbsp; Borg El Arab Industrial Zone, Alexandria, Egypt &nbsp;•&nbsp;</span>
        </div>
    </div>

</main>

<?php include "addons/footer.php"; ?>

<script>
    window.DISC_FRAMES = <?= json_encode($frameUrls, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
    window.DISC_TOTAL_FRAMES = <?= (int) $totalFrames ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="resources/js/main.js?v=<?= @filemtime(__DIR__ . '/resources/js/main.js') ?: 1 ?>"></script>
</body>
</html>
