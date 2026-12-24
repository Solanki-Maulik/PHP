<?php
// Simple PHP form handling (data saved in PHP variables)
$name = '';
$company = '';
$email = '';
$country = '';
$message = '';
$formSuccess = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'] ?? '';
    $company = $_POST['company'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $message = trim($_POST['part_notes'] ?? '');

    // Validate required fields, no leading space, and valid email
    if ($name === '' || preg_match('/^\s/', $name)) {
        $formError = 'Please enter your full name without a starting space.';
    } elseif ($company === '' || preg_match('/^\s/', $company)) {
        $formError = 'Please enter your company name without a starting space.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid business email address.';
    } else {
        // Save inquiry cleanly in PHP variables (ready for email/database later)
        $cleanName = htmlspecialchars(trim($name), ENT_QUOTES, 'UTF-8');
        $cleanCompany = htmlspecialchars(trim($company), ENT_QUOTES, 'UTF-8');
        $cleanEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

        $formSuccess = "Thank you, {$cleanName} ({$cleanCompany}). Your inquiry has been received. We will contact you at {$cleanEmail}.";

        // Clear fields after successful submit
        $name = '';
        $company = '';
        $email = '';
        $country = '';
        $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#252B5F">
    <title>Contact Us | Prefix Power</title>
    <link rel="icon" type="image/png" sizes="32x32" href="resources/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="resources/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="resources/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/site.css?v=<?= @filemtime(__DIR__ . '/resources/css/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="resources/css/contact.css?v=<?= @filemtime(__DIR__ . '/resources/css/contact.css') ?: 1 ?>">
</head>
<body id="top" class="page-contact">
<?php include "addons/header.php"; ?>

<main id="main-content">

    <!-- Clean Executive Contact Hero -->
    <section class="pp-page-hero text-white py-5">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="pp-eyebrow pp-text-red mb-3">Contact Prefix Power</span>
                    <h1 class="pp-page-title fw-bold mb-3">Let’s Discuss Your Supply &amp; Engineering Needs.</h1>
                    <p class="pp-page-sub mb-0">
                        Direct factory communication from Borg El Arab Industrial Zone 2, Alexandria, Egypt —
                        English &amp; Arabic support for distributors, wholesalers, and OEM partners.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="https://wa.me/201033144116?text=Hello%20Prefix%20Power%2C%20I%20would%20like%20to%20discuss%20a%20business%20inquiry." target="_blank" rel="noopener noreferrer" class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">
                        Chat on WhatsApp ↗
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Cards + Clean Light Inquiry Form (Navy + Red + White) -->
    <section class="page-section">
        <div class="container py-lg-2">

            <!-- 4 Clean Contact Channel Cards -->
            <div class="row g-3 mb-5" data-aos="fade-up">
                <div class="col-sm-6 col-lg-3">
                    <div class="ct-card p-4 h-100">
                        <span class="pp-label-pill mb-2">Primary &amp; WhatsApp</span>
                        <h2 class="h6 fw-bold pp-text-navy mb-2">Export Sales</h2>
                        <a class="d-block fw-semibold pp-text-navy mb-1" href="tel:+201033144116">+20 1033144116</a>
                        <a class="small text-muted" href="https://wa.me/201033144116" target="_blank" rel="noopener noreferrer">Open WhatsApp ↗</a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="ct-card p-4 h-100">
                        <span class="pp-label-pill mb-2">Secondary Line</span>
                        <h2 class="h6 fw-bold pp-text-navy mb-2">Engineering Desk</h2>
                        <a class="d-block fw-semibold pp-text-navy mb-1" href="tel:+201227725897">+20 1227725897</a>
                        <span class="small text-muted">Sat–Thu · 08:00–17:00 EET</span>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="ct-card p-4 h-100">
                        <span class="pp-label-pill mb-2">Direct Email</span>
                        <h2 class="h6 fw-bold pp-text-navy mb-2">Business Inbox</h2>
                        <a class="d-block fw-semibold pp-text-navy text-break mb-1" href="mailto:prefixpowerllc@gmail.com">prefixpowerllc@gmail.com</a>
                        <span class="small text-muted">EN &amp; AR inquiries welcome</span>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="ct-card-accent p-4 h-100">
                        <span class="pp-label-pill pp-label-pill-dark mb-2">Plant Location</span>
                        <h2 class="h6 fw-bold text-white mb-2">Alexandria Plant</h2>
                        <p class="small text-white-50 mb-2">Industrial Zone 2, Borg El Arab,<br>Alexandria, Egypt</p>
                        <a class="small text-white text-decoration-underline" href="#factory-map">View Live Map ↓</a>
                    </div>
                </div>
            </div>

            <!-- 2-Column Clean White Form + Facility Photo -->
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <div class="ct-form-shell p-4 p-lg-5 h-100">
                        <span class="pp-eyebrow mb-2">Send An Inquiry</span>
                        <h2 class="h3 fw-bold pp-text-navy mb-4">Request Quotation or Technical Details</h2>

                        <?php if ($formSuccess !== ''): ?>
                            <div class="alert alert-success rounded-1 mb-4" role="alert">
                                <?= $formSuccess ?>
                            </div>
                        <?php elseif ($formError !== ''): ?>
                            <div class="alert alert-danger rounded-1 mb-4" role="alert">
                                <?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <!-- Bootstrap 5 validation + pattern="^\S.*$" blocks space as first letter -->
                        <form id="contactPageForm" class="needs-validation" action="contact.php" method="POST" novalidate>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="ct-label" for="ctName">Full Name *</label>
                                    <input type="text" class="form-control ct-input no-start-space" id="ctName" name="full_name"
                                           value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                                           placeholder="Your full name" pattern="^\S.*$" required>
                                    <div class="invalid-feedback">Please enter your name (no starting space).</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="ct-label" for="ctCompany">Company Name *</label>
                                    <input type="text" class="form-control ct-input no-start-space" id="ctCompany" name="company"
                                           value="<?= htmlspecialchars($company, ENT_QUOTES, 'UTF-8') ?>"
                                           placeholder="Company / distributor" pattern="^\S.*$" required>
                                    <div class="invalid-feedback">Please enter your company name (no starting space).</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="ct-label" for="ctEmail">Business Email *</label>
                                    <input type="email" class="form-control ct-input no-start-space" id="ctEmail" name="email"
                                           value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                           placeholder="name@company.com" pattern="^\S+@\S+\.\S+$" required>
                                    <div class="invalid-feedback">Please enter a valid business email address.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="ct-label" for="ctCountry">Country / Port</label>
                                    <input type="text" class="form-control ct-input no-start-space" id="ctCountry" name="country"
                                           value="<?= htmlspecialchars($country, ENT_QUOTES, 'UTF-8') ?>"
                                           placeholder="e.g. Egypt, UAE, Germany" pattern="^(\S.*)?$">
                                    <div class="invalid-feedback">Country cannot start with a space.</div>
                                </div>
                                <div class="col-12">
                                    <label class="ct-label" for="ctNotes">Message / Part Numbers</label>
                                    <textarea class="form-control ct-input no-start-space" id="ctNotes" name="part_notes" rows="4"
                                              placeholder="Tell us vehicle models, quantities, OEM references, or questions..."><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn pp-btn-red rounded-0 text-uppercase fw-bold px-4 py-3">
                                Submit Inquiry ↗
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5 d-flex flex-column gap-4">
                    <div class="pp-img-shine overflow-hidden rounded-2 shadow-sm flex-grow-1">
                        <img src="resources/images/live/DSC06136.webp" alt="Prefix Power Alexandria factory floor" class="w-100 h-100 d-block" width="1200" height="800" loading="lazy" decoding="async" style="min-height: 280px; object-fit: cover;">
                    </div>
                    <div class="ct-card p-4">
                        <h3 class="h6 fw-bold pp-text-navy mb-2">Fast Response Promise</h3>
                        <p class="small text-secondary mb-0">
                            Include vehicle make, model, OEM part number, or target order volume so our engineers can prepare
                            an accurate technical response and pricing quickly.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Live Google Map Embed (Exact coordinates from Prefix Power site) -->
    <section id="factory-map" class="page-section bg-white">
        <div class="container py-lg-2">
            <div class="row align-items-end g-3 mb-4" data-aos="fade-up">
                <div class="col-lg-7">
                    <span class="pp-eyebrow mb-2">Find Our Plant</span>
                    <h2 class="display-6 fw-bold pp-text-navy mb-1">Borg El Arab Industrial Zone, Alexandria</h2>
                    <p class="text-secondary mb-0">Interactive map showing our manufacturing location and industrial zone access.</p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" class="ct-map-tab active" data-map-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3417.0689586567078!2d29.83180557440427!3d31.080008768768515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f5ebb855555555%3A0x8d983c3c4927d3f6!2z2KfZhNis2YbYr9mJINmE2YTYtdmG2KfYudin2Kog2KfZhNmH2YbYr9iz2YrYqQ!5e0!3m2!1sen!2sin!4v1797748254357!5m2!1sen!2sin" data-map-link="https://maps.google.com/?q=31.080008768768515,29.83180557440427">Factory Location Pin</button>
                    <button type="button" class="ct-map-tab" data-map-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d54765.73802190347!2d29.50749095183289!3d30.918575556656887!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f5870463d09481%3A0xa8c0f90c90babfc4!2sBorg%20El%20Arab%2C%20Alexandria%20Governorate%2C%20Egypt!5e0!3m2!1sen!2sin!4v1797661293785!5m2!1sen!2sin" data-map-link="https://maps.google.com/?q=Borg+El+Arab+Alexandria+Governorate+Egypt">Borg El Arab Zone</button>
                </div>
            </div>

            <div class="ct-map-card" data-aos="fade-up" data-aos-delay="80">
                <iframe
                    id="ppMapFrame"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3417.0689586567078!2d29.83180557440427!3d31.080008768768515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f5ebb855555555%3A0x8d983c3c4927d3f6!2z2KfZhNis2YbYr9mJINmE2YTYtdmG2KfYudin2Kog2KfZhNmH2YbYr9iz2YrYqQ!5e0!3m2!1sen!2sin!4v1797748254357!5m2!1sen!2sin"
                    title="Prefix Power Factory Location Map"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                <div class="px-4 py-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <span class="text-secondary fw-medium">Industrial Zone 2, Borg El Arab, Alexandria, Egypt</span>
                    <a id="ppMapExternal" href="https://maps.google.com/?q=31.080008768768515,29.83180557440427" target="_blank" rel="noopener noreferrer" class="fw-bold pp-text-navy">Open in Google Maps ↗</a>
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
document.addEventListener('DOMContentLoaded', function () {
    // 1. Interactive map switcher
    var mapFrame = document.getElementById('ppMapFrame');
    var mapExt = document.getElementById('ppMapExternal');
    var mapTabs = document.querySelectorAll('.ct-map-tab[data-map-src]');
    mapTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            mapTabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
            if (mapFrame) mapFrame.src = tab.getAttribute('data-map-src');
            if (mapExt) mapExt.href = tab.getAttribute('data-map-link');
        });
    });

    // 2. Block typing a space as the first character in any input/textarea
    document.querySelectorAll('.no-start-space').forEach(function (field) {
        field.addEventListener('input', function () {
            this.value = this.value.replace(/^\s+/, '');
        });
    });

    // 3. Standard Bootstrap 5 validation feedback (red/green borders + messages)
    var form = document.getElementById('contactPageForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    }
});
</script>
</body>
</html>
