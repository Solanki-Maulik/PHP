<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0f1c">
    <title>Manufacturing &amp; Gallery | Prefix Power</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/manufacturing.css?v=<?= @filemtime(__DIR__ . '/resources/css/manufacturing.css') ?: 1 ?>">
</head>
<body id="top" class="page-manufacturing">
<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- Hero -->
    <section class="pp-page-hero text-white py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="pp-eyebrow pp-text-red mb-3">Manufacturing · Borg El Arab, Egypt</span>
                    <h1 class="pp-page-title fw-bold mb-3">Careful Process.<br><span class="pp-text-red">Consistent Product.</span></h1>
                    <p class="pp-page-sub mb-4">
                        Our Alexandria plant integrates CNC turning, VTL vertical lathes, 3-axis VMC machining centers,
                        dynamic balancing, non-directional grinding, and laser batch marking.
                    </p>
                    <a class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3" href="contact.php">Discuss Supply ↗</a>
                </div>
                <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="pp-img-shine overflow-hidden rounded-2 shadow-lg">
                        <img src="resources/images/live/DSC06177.webp" alt="Prefix Power Z-MaT F650 CNC machining center" class="w-100 d-block" width="800" height="1200" decoding="async" style="height: 360px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Casting & Raw Materials -->
    <section class="page-section bg-white">
        <div class="container py-lg-3">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5" data-aos="fade-up">
                    <span class="pp-eyebrow mb-2">Selected Raw Materials</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-3">Quality Begins With the Casting.</h2>
                    <p class="text-secondary mb-3">Production utilizes controlled <strong>GG25</strong> and <strong>G3000</strong> cast-iron grades engineered for thermal stability and wear life.</p>
                    <div class="d-flex gap-2">
                        <span class="badge rounded-0 bg-dark px-3 py-2 pp-mono">GG25</span>
                        <span class="badge rounded-0 bg-dark px-3 py-2 pp-mono">G3000</span>
                        <span class="badge rounded-0 bg-danger px-3 py-2 pp-mono">HIGH-CARBON</span>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                    <div class="br-cta-dark p-4 p-lg-5 text-white">
                        <div class="pp-mono small pp-text-red mb-2">CASTING SUPPLIER</div>
                        <h3 class="h4 fw-bold mb-2">Helwan for Castings</h3>
                        <p class="text-white-50 mb-0">
                            Affiliated with the Ninth Military Factory — supplying consistent foundry castings backed by
                            documentation available upon request.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7-Step Brake Disc Process (from live site) -->
    <section class="page-section">
        <div class="container py-lg-3">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="pp-eyebrow mb-2">Manufacturing Technology</span>
                <h2 class="display-6 fw-bold pp-text-navy mb-0">7-Step Process For Brake Discs</h2>
            </div>

            <div class="row g-3">
                <div class="col-sm-6 col-lg-3" data-aos="fade-up"><div class="ct-card p-4 h-100"><span class="pp-label-pill">Step 01</span><h3 class="h6 fw-bold pp-text-navy mt-2">Engineering &amp; CAD Prototyping</h3><p class="small text-secondary mb-0">Thermal modeling and CAD validation before production tooling.</p></div></div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="60"><div class="ct-card p-4 h-100"><span class="pp-label-pill">Step 02</span><h3 class="h6 fw-bold pp-text-navy mt-2">High-Carbon Melt &amp; Sand Casting</h3><p class="small text-secondary mb-0">Controlled GG25/G3000 chemistry for consistent rotor cores.</p></div></div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="120"><div class="ct-card p-4 h-100"><span class="pp-label-pill">Step 03</span><h3 class="h6 fw-bold pp-text-navy mt-2">CNC Turning, Boring &amp; Drilling</h3><p class="small text-secondary mb-0">High-accuracy CNC, VTL, and VMC lines for tight tolerances.</p></div></div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="180"><div class="ct-card p-4 h-100"><span class="pp-label-pill">Step 04</span><h3 class="h6 fw-bold pp-text-navy mt-2">Anti-Corrosion Geomet Coating</h3><p class="small text-secondary mb-0">Non-directional grinding ready for protective coating.</p></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up"><div class="ct-card p-4 h-100"><span class="pp-label-pill">Step 05</span><h3 class="h6 fw-bold pp-text-navy mt-2">100% CMM &amp; Run-Out Testing</h3><p class="small text-secondary mb-0">Dynamic balancing and axial runout verification (&le; 0.01 mm).</p></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="80"><div class="ct-card p-4 h-100"><span class="pp-label-pill">Step 06</span><h3 class="h6 fw-bold pp-text-navy mt-2">VCI Anti-Rust Wrapping &amp; Boxing</h3><p class="small text-secondary mb-0">Protective sea-freight packaging and private-label laser etching.</p></div></div>
                <div class="col-sm-12 col-lg-4" data-aos="fade-up" data-aos-delay="160"><div class="ct-card-accent p-4 h-100"><span class="pp-label-pill pp-label-pill-dark">Step 07</span><h3 class="h6 fw-bold text-white mt-2">Global Distribution &amp; OEM Delivery</h3><p class="small text-white-50 mb-0">Containerized export dispatch via Alexandria Port worldwide.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Real Shop-Floor Photo Gallery (#gallery — video removed!) -->
    <section id="gallery" class="page-section bg-white">
        <div class="container py-lg-3">
            <div class="row align-items-end g-3 mb-4" data-aos="fade-up">
                <div class="col-lg-8">
                    <span class="pp-eyebrow mb-2">Image Gallery</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-0">Inside Our Alexandria Facility</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <p class="small text-secondary mb-0">Authentic photography from Borg El Arab Industrial Zone 2.</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-sm-6 col-lg-4" data-aos="fade-up"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06262.webp" alt="Prefix Power wide factory view" width="1200" height="800" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="60"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06177.webp" alt="Z-MaT F650 Smart CNC center" width="800" height="1200" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="120"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06149.webp" alt="Dynamic balancing inspection station" width="800" height="1200" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06147.webp" alt="Multi-probe rotor gauging sensors" width="800" height="1200" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="60"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06142.webp" alt="Laser marking station 400x160mm" width="800" height="1200" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="120"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06243.webp" alt="Ventilated rotor cooling vanes and milled balance pocket" width="1200" height="800" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06181.webp" alt="VMC spindle drilling brake rotor" width="800" height="1200" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="60"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06240.webp" alt="Non-directional machined brake disc" width="1200" height="800" loading="lazy" decoding="async"></div></div>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="120"><div class="mfg-gallery-card pp-img-shine overflow-hidden shadow-sm"><img class="mfg-gallery-img" src="resources/images/live/DSC06263.webp" alt="Automated CNC and inspection hall" width="1200" height="800" loading="lazy" decoding="async"></div></div>
            </div>
        </div>
    </section>

    <!-- Capacity CTA -->
    <section class="page-section">
        <div class="container">
            <div class="br-cta-dark p-4 p-lg-5 text-white" data-aos="fade-up">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <div class="pp-mono small pp-text-red mb-1">PRODUCTION CAPACITY</div>
                        <h2 class="h3 fw-bold mb-1">Up to 180,000 Brake Discs Per Year</h2>
                        <p class="text-white-50 mb-0">Built for consistent container supply across global aftermarket distributors.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3" href="contact.php">Talk to Our Team ↗</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include "addons/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="resources/js/main.js"></script>
</body>
</html>
