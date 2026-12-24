<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0f1c">
    <title>Products &amp; Applications | Prefix Power</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/product.css?v=<?= @filemtime(__DIR__ . '/resources/css/product.css') ?: 1 ?>">
</head>
<body id="top" class="page-products">
<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- Hero -->
    <section class="pp-page-hero text-white py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="pp-eyebrow pp-text-red mb-3">Product Catalogue · Automotive Aftermarket</span>
                    <h1 class="pp-page-title fw-bold mb-3">Brake Discs, Drums &amp; Hubs Built to Last.</h1>
                    <p class="pp-page-sub mb-4">
                        Precision-machined braking components developed for Mercedes-Benz, BMW, Toyota,
                        Toyota Hiace, passenger cars, three-wheelers, and heavy commercial fleets.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3" href="contact.php">Ask About Fitment ↗</a>
                        <a class="btn btn-outline-light rounded-0 text-uppercase fw-bold px-4 py-3" href="brochure.php">Digital Brochure</a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="pp-img-shine overflow-hidden rounded-2 shadow-lg">
                        <img src="resources/images/live/DSC06243.webp" alt="Prefix Power ventilated brake disc close-up" class="w-100 d-block" width="1200" height="800" decoding="async" style="height: 360px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Main Product Categories -->
    <section class="page-section bg-white">
        <div class="container py-lg-3">
            <div class="row align-items-end g-3 mb-5" data-aos="fade-up">
                <div class="col-lg-7">
                    <span class="pp-eyebrow mb-2">Product Categories</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-0">Complete Braking Portfolio</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="text-secondary mb-0">Click any category on our brochure or inquire with your OEM part number.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-lg-3" data-aos="fade-up">
                    <div class="ct-card overflow-hidden h-100 d-flex flex-column">
                        <div class="pp-img-shine">
                            <img src="resources/images/live/DSC06240.webp" alt="Brake Disc" class="w-100 d-block" width="1200" height="800" loading="lazy" decoding="async" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="pp-label-pill align-self-start mb-2">Rotors</span>
                            <h3 class="h5 fw-bold pp-text-navy">Brake Disc</h3>
                            <p class="small text-secondary mb-3">High-grade cast iron solid &amp; ventilated rotors with non-directional surface finish.</p>
                            <a href="contact.php" class="small fw-bold text-uppercase pp-text-navy mt-auto">Request Specs ↗</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="80">
                    <div class="ct-card overflow-hidden h-100 d-flex flex-column">
                        <div class="pp-img-shine">
                            <img src="resources/images/live/DSC06131.webp" alt="Brake Drum" class="w-100 d-block" width="1200" height="800" loading="lazy" decoding="async" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="pp-label-pill align-self-start mb-2">Drums</span>
                            <h3 class="h5 fw-bold pp-text-navy">Brake Drum</h3>
                            <p class="small text-secondary mb-3">Includes R.E Light, Medium &amp; Heavy brake drums engineered for thermal stability.</p>
                            <a href="contact.php" class="small fw-bold text-uppercase pp-text-navy mt-auto">Request Specs ↗</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="160">
                    <div class="ct-card overflow-hidden h-100 d-flex flex-column">
                        <div class="pp-img-shine">
                            <img src="resources/images/live/DSC06124.webp" alt="Wheel Hub" class="w-100 d-block" width="800" height="1200" loading="lazy" decoding="async" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="pp-label-pill align-self-start mb-2">Hubs</span>
                            <h3 class="h5 fw-bold pp-text-navy">Wheel Hub</h3>
                            <p class="small text-secondary mb-3">Precision-machined hubs for three &amp; four wheelers with tight bore accuracy.</p>
                            <a href="contact.php" class="small fw-bold text-uppercase pp-text-navy mt-auto">Request Specs ↗</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="240">
                    <div class="ct-card overflow-hidden h-100 d-flex flex-column">
                        <div class="pp-img-shine">
                            <img src="resources/images/live/DSC06241.webp" alt="Heavy Commercial Brake Disc" class="w-100 d-block" width="1200" height="800" loading="lazy" decoding="async" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="pp-label-pill align-self-start mb-2">Heavy Duty</span>
                            <h3 class="h5 fw-bold pp-text-navy">Heavy Commercial Disc</h3>
                            <p class="small text-secondary mb-3">OE-grade ventilated rotors built for heavy trucks, vans, and commercial fleets.</p>
                            <a href="contact.php" class="small fw-bold text-uppercase pp-text-navy mt-auto">Request Specs ↗</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brake Drum Range Highlights (from live site) -->
    <section class="page-section">
        <div class="container py-lg-3">
            <div class="row align-items-end g-3 mb-4" data-aos="fade-up">
                <div class="col-lg-7">
                    <span class="pp-eyebrow mb-2">Range Highlights</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-0">R.E Brake Drum Series &amp; Vehicle Applications</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="brochure.php#catalog-gate" class="small fw-bold text-uppercase pp-text-navy">Request Full Excel List ↗</a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="br-card p-4 h-100">
                        <span class="pp-label-pill">Drum Series 01</span>
                        <h3 class="h5 fw-bold pp-text-navy mt-2 mb-2">R.E Light Brake Drum</h3>
                        <p class="small text-secondary mb-0">Balanced cast-iron drum engineered for smooth, reliable light-duty braking.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="br-card p-4 h-100">
                        <span class="pp-label-pill">Drum Series 02</span>
                        <h3 class="h5 fw-bold pp-text-navy mt-2 mb-2">R.E Medium Brake Drum</h3>
                        <p class="small text-secondary mb-0">Reinforced drum profile built to resist heat distortion during stop-and-go duty.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="br-card p-4 h-100">
                        <span class="pp-label-pill">Drum Series 03</span>
                        <h3 class="h5 fw-bold pp-text-navy mt-2 mb-2">R.E Heavy Brake Drum</h3>
                        <p class="small text-secondary mb-0">Heavy-duty wall thickness machined for maximum durability and lining life.</p>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2" data-aos="fade-up">
                <span class="badge rounded-0 bg-white border text-dark fw-semibold px-3 py-2">Mercedes-Benz</span>
                <span class="badge rounded-0 bg-white border text-dark fw-semibold px-3 py-2">BMW</span>
                <span class="badge rounded-0 bg-white border text-dark fw-semibold px-3 py-2">Toyota</span>
                <span class="badge rounded-0 bg-white border text-dark fw-semibold px-3 py-2">Toyota Hiace</span>
                <span class="badge rounded-0 bg-white border text-dark fw-semibold px-3 py-2">Passenger Cars</span>
                <span class="badge rounded-0 bg-white border text-dark fw-semibold px-3 py-2">Commercial Vehicles</span>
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
