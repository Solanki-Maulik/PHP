<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0f1c">
    <title>Quality &amp; Inspection Lab | Prefix Power</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/quality.css?v=<?= @filemtime(__DIR__ . '/resources/css/quality.css') ?: 1 ?>">
</head>
<body id="top" class="page-quality">
<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- Hero -->
    <section class="pp-page-hero text-white py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="pp-eyebrow pp-text-red mb-3">Quality Control</span>
                    <h1 class="pp-page-title fw-bold mb-3">Every Rotor Checked Before It Leaves Alexandria.</h1>
                    <p class="pp-page-sub mb-4">
                        Strict inspection at every production stage — from raw cast-iron selection and thermal
                        simulation to double-disc grinding, dynamic balancing, axial runout (&le; 0.01 mm), and laser marking.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#quality-gates" class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">View 5 Stages</a>
                        <a href="contact.php" class="btn btn-outline-light rounded-0 text-uppercase fw-bold px-4 py-3">Request QC Report ↗</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="pp-img-shine overflow-hidden rounded-2 shadow-lg">
                        <img src="resources/images/live/DSC06149.webp" alt="Prefix Power dynamic balancing station" class="w-100 d-block" width="800" height="1200" decoding="async" style="height: 330px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5-Stage Inspection Process (Clean Photo + Checklist, No Fake Meters) -->
    <section id="quality-gates" class="page-section bg-white">
        <div class="container py-lg-3">
            <div class="row align-items-end g-3 mb-5">
                <div class="col-lg-7">
                    <span class="pp-eyebrow mb-2">5-Stage Process</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-0">How Every Brake Disc Is Inspected</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="text-secondary mb-0">Click any stage to see what we verify on the shop floor.</p>
                </div>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Left 5 Stage Buttons -->
                <div class="col-lg-5 d-grid gap-3">
                    <button type="button" class="q-stage-btn active" data-qgate="0">
                        <div class="q-stage-num">Stage 1 · Simulation</div>
                        <div class="fw-bold pp-text-navy mt-1">Pre-Production Thermal &amp; Casting Simulation</div>
                    </button>
                    <button type="button" class="q-stage-btn" data-qgate="1">
                        <div class="q-stage-num">Stage 2 · Metallurgy</div>
                        <div class="fw-bold pp-text-navy mt-1">Raw Material Selection &amp; Chemistry Check</div>
                    </button>
                    <button type="button" class="q-stage-btn" data-qgate="2">
                        <div class="q-stage-num">Stage 3 · Finishing</div>
                        <div class="fw-bold pp-text-navy mt-1">Double-Disc Grinding &amp; Non-Directional Finish</div>
                    </button>
                    <button type="button" class="q-stage-btn" data-qgate="3">
                        <div class="q-stage-num">Stage 4 · Balance &amp; Runout</div>
                        <div class="fw-bold pp-text-navy mt-1">100% Dynamic Balancing &amp; Axial Runout (&le; 0.01 mm)</div>
                    </button>
                    <button type="button" class="q-stage-btn" data-qgate="4">
                        <div class="q-stage-num">Stage 5 · Traceability</div>
                        <div class="fw-bold pp-text-navy mt-1">Laser Batch Marking (400×160 mm) &amp; Coating Ready</div>
                    </button>
                </div>

                <!-- Right Real Photo + Checklist Panel -->
                <div class="col-lg-7">
                    <div class="q-detail-card p-4 p-lg-5 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <span class="pp-label-pill pp-label-pill-dark" id="qGateCode">Stage 1 · Simulation</span>
                            <span class="small text-white-50 fw-semibold" id="qGateMetric">Before Production</span>
                        </div>
                        <h3 class="h3 fw-bold text-white mb-2" id="qGateTitle">Pre-Production Thermal &amp; Casting Simulation</h3>
                        <p class="text-white-50 mb-4" id="qGateDesc">
                            Before pouring a production mold, our engineering team simulates molten cast-iron flow,
                            cooling rates, and thermal expansion to prevent shrinkage defects and hotspots.
                        </p>

                        <div class="pp-img-shine rounded-2 overflow-hidden mb-4">
                            <img id="qGateImg" class="q-stage-photo" src="resources/images/live/DSC06136.webp" alt="Prefix Power inspection stage" width="1200" height="800" loading="lazy" decoding="async">
                        </div>

                        <div class="row g-2 mt-auto" id="qGateChecks">
                            <div class="col-sm-6"><div class="q-check-item">✓ Molten iron flow analysis</div></div>
                            <div class="col-sm-6"><div class="q-check-item">✓ Thermal hotspot check</div></div>
                            <div class="col-sm-6"><div class="q-check-item">✓ Zero shrinkage target</div></div>
                            <div class="col-sm-6"><div class="q-check-item">✓ Tooling approved before cast</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Simple, Real Comparison Table (Replaces Animated SVG Meters) -->
    <section class="page-section">
        <div class="container py-lg-2">
            <div class="row align-items-end g-3 mb-4" data-aos="fade-up">
                <div class="col-lg-8">
                    <span class="pp-eyebrow mb-2">Standard Comparison</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-0">Prefix Power vs. Standard Aftermarket</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <p class="small text-secondary mb-0">Clear, measurable specs that protect your brand and reduce returns.</p>
                </div>
            </div>

            <div class="card border shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 q-compare-table">
                        <thead>
                            <tr>
                                <th>Specification</th>
                                <th class="q-col-prefix">Prefix Power Standard</th>
                                <th class="text-secondary">Low-Grade Aftermarket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold pp-text-navy">Max Axial Runout</td>
                                <td class="q-col-prefix fw-bold text-success">&le; 0.01 mm (100% checked)</td>
                                <td class="text-secondary">0.06 – 0.09 mm (sample only)</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold pp-text-navy">Dynamic Balancing</td>
                                <td class="q-col-prefix fw-bold">100% milligram-balanced</td>
                                <td class="text-secondary">Often unbalanced</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold pp-text-navy">Raw Material Grade</td>
                                <td class="q-col-prefix fw-bold">Controlled GG25 / G3000</td>
                                <td class="text-secondary">Mixed / unverified casting</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold pp-text-navy">Surface Finish</td>
                                <td class="q-col-prefix fw-bold">Double-disc ground, non-directional</td>
                                <td class="text-secondary">Rough turned finish</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold pp-text-navy">Batch Traceability</td>
                                <td class="q-col-prefix fw-bold">400×160 mm laser etched</td>
                                <td class="text-secondary">No batch tracking</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold pp-text-navy">Vibration &amp; Return Risk</td>
                                <td class="q-col-prefix fw-bold text-success">Low (smooth pad bedding)</td>
                                <td class="text-danger fw-semibold">High (judder &amp; uneven wear)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Real Shop-Floor Proof Strip -->
    <section class="page-section bg-white">
        <div class="container py-lg-3">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-8">
                    <span class="pp-eyebrow mb-2">Alexandria Facility Proof</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-0">Real Shop-Floor Inspection &amp; Machining</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="manufacturing.php#gallery" class="small fw-bold text-uppercase pp-text-navy">View Full Gallery ↗</a>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4" data-aos="fade-up">
                    <figure class="q-proof-card shadow-sm mb-0">
                        <div class="pp-img-shine">
                            <img class="q-proof-img" src="resources/images/live/DSC06149.webp" alt="Prefix Power automated balancing station" width="800" height="1200" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="small fw-semibold pp-text-navy p-3">100% Automated Dynamic Balancing Station</figcaption>
                    </figure>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <figure class="q-proof-card shadow-sm mb-0">
                        <div class="pp-img-shine">
                            <img class="q-proof-img" src="resources/images/live/DSC06147.webp" alt="Multi-probe rotor gauging sensors T01 to T08" width="800" height="1200" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="small fw-semibold pp-text-navy p-3">Multi-Probe Dimensional &amp; Runout Sensors</figcaption>
                    </figure>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <figure class="q-proof-card shadow-sm mb-0">
                        <div class="pp-img-shine">
                            <img class="q-proof-img" src="resources/images/live/DSC06142.webp" alt="Laser marking station 400x160mm" width="800" height="1200" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="small fw-semibold pp-text-navy p-3">400×160 mm Laser Batch Traceability</figcaption>
                    </figure>
                </div>
            </div>

            <div class="br-cta-dark p-4 p-lg-5 text-white">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <h3 class="h4 fw-bold mb-2">Need Sample Inspection Sheets or Supplier Documentation?</h3>
                        <p class="text-white-50 mb-0">Our Alexandria quality team provides dimensional inspection reports with export shipments.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="contact.php" class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">Contact Quality Desk ↗</a>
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
// Simple 5-stage switcher (photo + text + 4 check points)
document.addEventListener('DOMContentLoaded', function () {
    var stages = [
        {
            code: 'Stage 1 · Simulation',
            metric: 'Before Production',
            title: 'Pre-Production Thermal & Casting Simulation',
            desc: 'Before pouring a production mold, our engineering team simulates molten cast-iron flow, cooling rates, and thermal expansion to prevent shrinkage defects and hotspots.',
            img: 'resources/images/live/DSC06136.webp',
            checks: ['Molten iron flow analysis', 'Thermal hotspot check', 'Zero shrinkage target', 'Tooling approved before cast']
        },
        {
            code: 'Stage 2 · Metallurgy',
            metric: 'GG25 / G3000 Iron',
            title: 'Raw Material Selection & Chemistry Check',
            desc: 'Controlled cast-iron grades undergo hardness, tensile stability, and composition checks before entering our CNC machining lines.',
            img: 'resources/images/live/DSC06243.webp',
            checks: ['GG25 / G3000 alloy control', 'Hardness & strength check', 'Helwan foundry supply', 'Heat-lot documentation']
        },
        {
            code: 'Stage 3 · Finishing',
            metric: 'Low Noise & NVH',
            title: 'Double-Disc Grinding & Non-Directional Finish',
            desc: 'In-house double-disc grinding and non-directional cross-hatch finishing help brake pads bed in faster and reduce braking noise and vibration.',
            img: 'resources/images/live/DSC06240.webp',
            checks: ['Double-disc parallelism', 'Cross-hatch rotor face', 'Faster pad bedding-in', 'Reduced brake squeal']
        },
        {
            code: 'Stage 4 · Balance & Runout',
            metric: '≤ 0.01 mm Runout',
            title: '100% Dynamic Balancing & Axial Runout',
            desc: 'Every rotor passes automated weight-balance milling and multi-probe runout gauging so steering-wheel vibration stays out of the market.',
            img: 'resources/images/live/DSC06149.webp',
            checks: ['100% balance station check', 'Milligram weight milling', 'Multi-probe T01–T08 sensors', '≤ 0.01 mm runout limit']
        },
        {
            code: 'Stage 5 · Traceability',
            metric: '400×160 mm Laser',
            title: 'Laser Batch Marking & Coating Ready',
            desc: 'Permanent laser etching on the rotor hat records part number and batch info, keeping every unit traceable and ready for anti-corrosion coating.',
            img: 'resources/images/live/DSC06142.webp',
            checks: ['400×160 mm laser station', 'Permanent batch coding', 'Geomet coating ready', 'Private-label marking']
        }
    ];

    var buttons = document.querySelectorAll('.q-stage-btn[data-qgate]');
    var checksBox = document.getElementById('qGateChecks');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var s = stages[Number(btn.getAttribute('data-qgate'))];
            if (!s) return;

            buttons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            document.getElementById('qGateCode').textContent = s.code;
            document.getElementById('qGateMetric').textContent = s.metric;
            document.getElementById('qGateTitle').textContent = s.title;
            document.getElementById('qGateDesc').textContent = s.desc;
            document.getElementById('qGateImg').src = s.img;

            checksBox.innerHTML = s.checks.map(function (text) {
                return '<div class="col-sm-6"><div class="q-check-item">✓ ' + text + '</div></div>';
            }).join('');
        });
    });
});
</script>
</body>
</html>
