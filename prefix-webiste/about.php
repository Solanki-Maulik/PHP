<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0f1c">
    <title>About Us | Prefix Power</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/about.css?v=<?= @filemtime(__DIR__ . '/resources/css/about.css') ?: 1 ?>">
</head>
<body id="top" class="page-about">
<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- Hero -->
    <section class="pp-page-hero text-white py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="pp-eyebrow pp-text-red mb-3">An Egyptian Automotive Brand</span>
                    <h1 class="pp-page-title fw-bold mb-3">Precision.<br><span class="pp-text-red">Performance.</span><br>Ultimate Safety.</h1>
                    <p class="pp-page-sub mb-4">
                        PREFIX POWER manufactures and supplies premium automotive brake discs, drums, and wheel hubs
                        from Borg El Arab Industrial Zone 2, Alexandria, Egypt.
                    </p>
                    <a class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3" href="product.php">Explore Product Range ↗</a>
                </div>
                <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="pp-img-shine position-relative overflow-hidden rounded-2 shadow-lg">
                        <img src="resources/images/live/DSC06262.webp" alt="Prefix Power Borg El Arab factory floor" class="w-100 d-block" width="1200" height="800" decoding="async" style="height: 360px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Our Manufacturing -->
    <section class="page-section bg-white">
        <div class="container py-lg-3">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="pp-img-shine rounded-2 shadow-sm">
                                <img src="resources/images/live/DSC06243.webp" alt="Milled balance pocket and ventilated brake rotor" class="w-100 d-block" width="1200" height="800" loading="lazy" decoding="async" style="height: 260px; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="pp-img-shine rounded-2 shadow-sm">
                                <img src="resources/images/live/DSC06142.webp" alt="Prefix Power laser marking station" class="w-100 d-block" width="800" height="1200" loading="lazy" decoding="async" style="height: 170px; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="pp-img-shine rounded-2 shadow-sm">
                                <img src="resources/images/live/DSC06181.webp" alt="VMC spindle machining brake disc" class="w-100 d-block" width="800" height="1200" loading="lazy" decoding="async" style="height: 170px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <span class="pp-eyebrow mb-2">About Our Manufacturing</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-3">Leading Manufacturer of Brake Discs &amp; Drums</h2>
                    <p class="text-secondary mb-3">
                        Operating from our modern facility in <strong>Borg El Arab Industrial Zone, Alexandria, Egypt</strong>,
                        PREFIX POWER brings together selected raw materials, CNC/VTL/VMC machining, and strict inspection
                        throughout every stage of production.
                    </p>
                    <p class="text-secondary mb-4">
                        We build lasting relationships with global distributors, wholesalers, and spare-parts importers who demand
                        repeatable safety, dimensional consistency, and dependable supply.
                    </p>
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="br-card p-3 text-center">
                                <div class="h4 fw-bold pp-text-navy mb-0">15+</div>
                                <div class="small text-muted">Years Exp.</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="br-card p-3 text-center">
                                <div class="h4 fw-bold pp-text-navy mb-0">180K+</div>
                                <div class="small text-muted">Discs / Yr</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="br-card p-3 text-center">
                                <div class="h4 fw-bold pp-text-navy mb-0">100%</div>
                                <div class="small text-muted">Checked</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision / Mission / Commitment -->
    <section class="page-section">
        <div class="container py-lg-3">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="pp-eyebrow mb-2">Our Approach</span>
                <h2 class="display-6 fw-bold pp-text-navy mb-0">Committed to Safety, Quality &amp; Precision</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="ct-card p-4 h-100">
                        <span class="pp-label-pill mb-2">Vision</span>
                        <h3 class="h5 fw-bold pp-text-navy mb-2">Earn Lasting Trust</h3>
                        <p class="small text-secondary mb-0">To become a trusted manufacturer in Egypt and international markets through product quality and customer satisfaction.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="ct-card p-4 h-100">
                        <span class="pp-label-pill mb-2">Mission</span>
                        <h3 class="h5 fw-bold pp-text-navy mb-2">Make Quality Repeatable</h3>
                        <p class="small text-secondary mb-0">To produce brake discs using selected GG25 / high-carbon materials, modern technology, and careful inspection.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="ct-card p-4 h-100">
                        <span class="pp-label-pill mb-2">Commitment</span>
                        <h3 class="h5 fw-bold pp-text-navy mb-2">Keep Improving</h3>
                        <p class="small text-secondary mb-0">To strengthen our service, manufacturing standards, and long-term partnerships with global buyers.</p>
                    </div>
                </div>
            </div>

            <div class="br-cta-dark p-4 p-lg-5 mt-5 text-white" data-aos="fade-up">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <div class="pp-mono small text-uppercase pp-text-red mb-1">Drive With Confidence. Stop With Safety.</div>
                        <h3 class="h4 fw-bold mb-0">Ready to Build a Dependable Supply Partnership?</h3>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3" href="contact.php">Contact Prefix Power ↗</a>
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
