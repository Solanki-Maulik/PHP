<?php
$brochurePdfPath = __DIR__ . '/assets/brochure/prefix-power-brochure.pdf';
$hasStaticPdf = file_exists($brochurePdfPath);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0f1c">
    <title>Company Brochure | Prefix Power</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/brochure.css?v=<?= @filemtime(__DIR__ . '/resources/css/brochure.css') ?: 1 ?>">
</head>
<body id="top" class="page-brochure">
<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- Print-Only Corporate Header -->
    <div class="br-print-header d-none">
        <div>
            <img src="resources/images/prefix-power-logo.png" alt="Prefix Power" width="480" height="138" loading="lazy" decoding="async" style="height: 44px; width: auto;">
        </div>
        <div class="text-end small">
            <strong>PREFIX POWER — Company Overview &amp; Specifications</strong><br>
            Industrial Zone 2, Borg El Arab, Alexandria, Egypt · +20 1033144116
        </div>
    </div>

    <!-- Clean Hero (Real Facility Photo — No AI Box) -->
    <section class="pp-page-hero text-white py-5 no-print">
        <div class="container py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <span class="pp-eyebrow pp-text-red mb-3">Company Brochure</span>
                    <h1 class="pp-page-title fw-bold mb-3">Prefix Power Overview &amp; Specifications</h1>
                    <p class="pp-page-sub mb-4">
                        Slide through our company profile, braking product range, CNC/VMC machine capacities,
                        and export packaging details — or download a PDF copy.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <?php if ($hasStaticPdf): ?>
                            <a href="assets/brochure/prefix-power-brochure.pdf" download class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">
                                Download Brochure (PDF) ↓
                            </a>
                        <?php else: ?>
                            <button type="button" onclick="window.print()" class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">
                                Save Brochure as PDF ↓
                            </button>
                        <?php endif; ?>
                        <a href="contact.php" class="btn btn-outline-light rounded-0 text-uppercase fw-bold px-4 py-3">Contact Sales ↗</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="pp-img-shine overflow-hidden rounded-2 shadow-lg">
                        <img src="resources/images/live/DSC06262.webp" alt="Prefix Power Borg El Arab factory floor" class="w-100 d-block" width="1200" height="800" decoding="async" style="height: 340px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Simple 4-Sheet Slider (ONLY Left & Right Middle Arrows!) -->
    <section class="page-section bg-white">
        <div class="container py-lg-2">

            <div class="br-slider-wrap position-relative" id="brSliderWrap">

                <!-- Left Arrow -->
                <button type="button" class="br-arrow-btn br-arrow-prev no-print" id="brPrevBtn" aria-label="Previous slide">&#8249;</button>

                <!-- Slide 1: Company Overview -->
                <div class="br-pane is-active">
                    <div class="br-a4-sheet br-a4-dark p-4 p-lg-5">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-7">
                                <span class="pp-eyebrow pp-text-red mb-2">1 of 4 · Company Profile</span>
                                <h2 class="h3 fw-bold text-white mb-3">Built in Alexandria, Egypt for Global Braking Markets</h2>
                                <p class="text-white-50">
                                    <strong class="text-white">PREFIX POWER</strong> specializes in manufacturing and supplying precision automotive
                                    Brake Discs, Brake Drums, Wheel Hubs, and Heavy Commercial Discs from our dedicated facility
                                    in Borg El Arab Industrial Zone 2, Alexandria, Egypt.
                                </p>
                                <div class="row g-3 mt-2">
                                    <div class="col-4">
                                        <div class="p-3 border border-light border-opacity-15" style="background: rgba(255,255,255,0.05);">
                                            <div class="h4 fw-bold text-white mb-0">15+ Yrs</div>
                                            <div class="small text-white-50">Expertise</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-3 border border-light border-opacity-15" style="background: rgba(255,255,255,0.05);">
                                            <div class="h4 fw-bold text-white mb-0">180,000</div>
                                            <div class="small text-white-50">Discs / Year</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-3 border border-light border-opacity-15" style="background: rgba(255,255,255,0.05);">
                                            <div class="h4 fw-bold text-white mb-0">100%</div>
                                            <div class="small text-white-50">Inspected</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="pp-img-shine rounded-2 overflow-hidden shadow">
                                    <img src="resources/images/live/DSC06136.webp" alt="Prefix Power Alexandria facility" class="w-100 d-block" width="1200" height="800" loading="lazy" decoding="async" style="height: 260px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Product Portfolio -->
                <div class="br-pane">
                    <div class="br-card p-4 p-lg-5">
                        <span class="pp-eyebrow mb-2">2 of 4 · Product Portfolio</span>
                        <h2 class="h3 fw-bold pp-text-navy mb-4">Passenger, European, Asian &amp; Commercial Braking Range</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy mb-1">01 · Brake Disc (Solid &amp; Ventilated)</h3>
                                    <p class="small text-secondary mb-0">GG25 / High-Carbon rotors with non-directional finish &amp; double-disc ground parallelism for Mercedes-Benz, BMW, Toyota &amp; passenger cars.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy mb-1">02 · Brake Drum</h3>
                                    <p class="small text-secondary mb-0">High-strength cast-iron brake drums machined for thermal stability, concentric bore accuracy, and quiet braking.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy mb-1">03 · Wheel Hub (3W &amp; 4W)</h3>
                                    <p class="small text-secondary mb-0">Precision CNC-turned hubs with tight bearing-seat tolerances and batch laser marking for 3 &amp; 4 wheelers.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy mb-1">04 · Heavy Commercial Brake Disc</h3>
                                    <p class="small text-secondary mb-0">OE-grade ventilated rotors built for trucks, trailers, Toyota Hiace vans, and demanding fleet routes.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: CNC & VMC Machining Matrix -->
                <div class="br-pane br-print-break">
                    <div class="br-card p-4 p-lg-5">
                        <span class="pp-eyebrow mb-2">3 of 4 · Machining Matrix</span>
                        <h2 class="h3 fw-bold pp-text-navy mb-4">In-House CNC, VTL, VMC &amp; Finishing Equipment</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Machine / Process</th>
                                        <th>Working Envelope / Spec</th>
                                        <th>Primary Purpose</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    <tr><td class="fw-semibold">CNC Turning Lines</td><td class="pp-mono">350×250 to 430×500 mm</td><td>Rotor face &amp; bore precision turning</td></tr>
                                    <tr><td class="fw-semibold">VTL Vertical Lathe</td><td class="pp-mono">500×500 mm</td><td>Heavy commercial disc &amp; drum machining</td></tr>
                                    <tr><td class="fw-semibold">VMC Center (Large)</td><td class="pp-mono">710×510×510 mm</td><td>Bolt patterns, slots &amp; hub drilling</td></tr>
                                    <tr><td class="fw-semibold">VMC Center (Medium)</td><td class="pp-mono">510×510×510 mm</td><td>Secondary drilling &amp; chamfer operations</td></tr>
                                    <tr><td class="fw-semibold">VMC Center (Compact)</td><td class="pp-mono">400×500×500 mm</td><td>High-speed hub &amp; flange runs</td></tr>
                                    <tr><td class="fw-semibold">Laser Marking Station</td><td class="pp-mono">400×160 mm</td><td>Permanent part &amp; private-label traceability</td></tr>
                                    <tr><td class="fw-semibold">Balancing &amp; Grinding</td><td class="pp-mono">100% Inspection</td><td>Dynamic balance &amp; non-directional finish</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Slide 4: Export Packaging -->
                <div class="br-pane">
                    <div class="br-card p-4 p-lg-5">
                        <span class="pp-eyebrow mb-2">4 of 4 · Export Packaging</span>
                        <h2 class="h3 fw-bold pp-text-navy mb-4">Container-Ready Anti-Corrosion Protection</h2>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="p-3 bg-light border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy">VCI Anti-Rust Barrier</h3>
                                    <p class="small text-secondary mb-0">Individual oil-free VCI protective bags keep machined surfaces spotless during humid sea transit.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy">Fumigated Euro Pallets</h3>
                                    <p class="small text-secondary mb-0">ISPM-15 compliant wooden pallets, corner guards, and heavy shrink-wrap for 20ft &amp; 40ft containers.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light border h-100">
                                    <h3 class="h6 fw-bold pp-text-navy">Private-Label Branding</h3>
                                    <p class="small text-secondary mb-0">Custom carton artwork, barcode labels, and laser-etched part numbers for distributor brands.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Arrow -->
                <button type="button" class="br-arrow-btn br-arrow-next no-print" id="brNextBtn" aria-label="Next slide">&#8250;</button>
            </div>

            <!-- Real Company Contact Section (from Original Prefix Power Site) -->
            <div class="br-cta-dark p-4 p-lg-5 mt-5 text-white no-print" data-aos="fade-up">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="pp-eyebrow pp-text-red mb-2">Borg El Arab · Alexandria, Egypt</span>
                        <h3 class="h3 fw-bold mb-2">Drive With Confidence. Stop With Safety.</h3>
                        <p class="text-white-50 mb-3">
                            Reach our plant team directly for product catalogs, vehicle applications, or distributor partnerships.
                        </p>
                        <div class="d-flex flex-wrap gap-4 small">
                            <a href="tel:+201033144116" class="text-white fw-semibold">+20 1033144116</a>
                            <a href="tel:+201227725897" class="text-white fw-semibold">+20 1227725897</a>
                            <a href="mailto:prefixpowerllc@gmail.com" class="text-white fw-semibold">prefixpowerllc@gmail.com</a>
                        </div>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a href="contact.php" class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">Contact Us ↗</a>
                        <a href="product.php" class="btn btn-outline-light rounded-0 text-uppercase fw-bold px-4 py-3">View Products</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php include "addons/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="resources/js/main.js?v=<?= @filemtime(__DIR__ . '/resources/js/main.js') ?: 1 ?>"></script>
<script>
// Simple left / right arrow slider + click left 50% (Prev) / right 50% (Next)
var brWrap = document.getElementById('brSliderWrap');
var brPanes = document.querySelectorAll('.br-pane');
var brIndex = 0;

function showBrSlide(next) {
    brIndex = (next + brPanes.length) % brPanes.length;
    brPanes.forEach(function (pane, i) {
        pane.classList.toggle('is-active', i === brIndex);
    });
}

document.getElementById('brPrevBtn').addEventListener('click', function (e) {
    e.stopPropagation();
    showBrSlide(brIndex - 1);
});
document.getElementById('brNextBtn').addEventListener('click', function (e) {
    e.stopPropagation();
    showBrSlide(brIndex + 1);
});

brWrap.addEventListener('click', function (e) {
    if (e.target.closest('a, button, table')) return;
    var rect = brWrap.getBoundingClientRect();
    var clickX = e.clientX - rect.left;
    if (clickX < rect.width / 2) {
        showBrSlide(brIndex - 1);
    } else {
        showBrSlide(brIndex + 1);
    }
});
</script>
</body>
</html>
