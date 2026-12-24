// ==========================================================================
// PREFIX POWER — SIMPLE, CLEAN JAVASCRIPT (EASY TO READ & EXPLAIN)
// ==========================================================================

// 1. GOOGLE TRANSLATE (EN / AR switcher — layout stays Left-to-Right)
function updateLangButtons(lang) {
    var buttons = document.querySelectorAll('.pp-lang-btn[data-lang]');
    buttons.forEach(function (btn) {
        btn.classList.toggle('active', btn.getAttribute('data-lang') === lang);
    });
    document.documentElement.setAttribute('dir', 'ltr');
    document.documentElement.setAttribute('lang', lang === 'ar' ? 'ar' : 'en');
}

function googleTranslateElementInit() {
    if (!window.google || !window.google.translate) return;
    new window.google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,ar',
        autoDisplay: false
    }, 'google_translate_element');

    var savedLang = localStorage.getItem('prefix_lang') || 'en';
    updateLangButtons(savedLang);

    if (savedLang === 'ar') {
        var tries = 0;
        var timer = setInterval(function () {
            var select = document.querySelector('.goog-te-combo');
            tries++;
            if (select) {
                select.value = 'ar';
                select.dispatchEvent(new Event('change'));
                clearInterval(timer);
            } else if (tries > 20) {
                clearInterval(timer);
            }
        }, 200);
    }
}

function ppChangeLang(lang) {
    localStorage.setItem('prefix_lang', lang);
    updateLangButtons(lang);

    if (lang === 'en') {
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        location.reload();
        return;
    }

    var select = document.querySelector('.goog-te-combo');
    if (select) {
        select.value = lang;
        select.dispatchEvent(new Event('change'));
    } else {
        location.reload();
    }
}

// Run all page features after HTML is ready
document.addEventListener('DOMContentLoaded', function () {
    updateLangButtons(localStorage.getItem('prefix_lang') || 'en');

    // 2. SIMPLE SCROLL ANIMATIONS (AOS)
    if (window.AOS) {
        window.AOS.init({ once: true, duration: 600 });
    }

    // 3. PAGE PRELOADER (hide logo circle after page loads)
    var loader = document.getElementById('ppLoader');
    if (loader) {
        function hideLoader() {
            loader.classList.add('is-hidden');
            if (window.AOS) window.AOS.refresh();
        }
        window.addEventListener('load', function () {
            setTimeout(hideLoader, 450);
        });
        setTimeout(hideLoader, 2500);
    }

    // 4. NAVBAR FLOAT + BACK-TO-TOP RING + MOBILE HEADER HEIGHT
    var header = document.getElementById('siteHeader');
    var backToTop = document.getElementById('ppBackToTop');
    var ringFill = document.getElementById('ppRingFill');
    var ringSize = 131.95;

    function fixMobileTopSpace() {
        if (!header) return;
        if (window.innerWidth < 992) {
            if (!header.classList.contains('is-floating')) {
                var h = Math.ceil(header.getBoundingClientRect().height);
                if (h >= 85 && h <= 160) {
                    document.body.style.paddingTop = h + 'px';
                }
            }
        } else {
            document.body.style.paddingTop = '';
        }
    }

    function onScroll() {
        var y = window.scrollY;
        if (header) {
            if (y > 90) header.classList.add('is-floating');
            else if (y < 30) header.classList.remove('is-floating');
        }
        if (backToTop) {
            backToTop.classList.toggle('is-visible', y > 260);
        }
        if (ringFill) {
            var maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            var pct = maxScroll > 0 ? Math.min(1, y / maxScroll) : 0;
            ringFill.style.strokeDashoffset = String(ringSize * (1 - pct));
        }
    }

    fixMobileTopSpace();
    onScroll();
    window.addEventListener('load', fixMobileTopSpace);
    window.addEventListener('resize', fixMobileTopSpace, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });

    // Subtle mouse glow (desktop only)
    var glow = document.getElementById('ppCursorGlow');
    if (glow && window.matchMedia('(hover: hover)').matches) {
        window.addEventListener('mousemove', function (e) {
            glow.style.transform = 'translate3d(' + (e.clientX - 170) + 'px, ' + (e.clientY - 170) + 'px, 0)';
        }, { passive: true });
    }

    // 5. BRAKE DISC FRAME PLAYER (30 WebP frames on <canvas>)
    var canvas = document.getElementById('discCanvas');
    var stage = document.getElementById('canvasStage');
    var btn = document.getElementById('explodeBtn');
    var loadBar = document.getElementById('discLoadBar');
    var loadFill = document.getElementById('discLoadFill');
    var progressFill = document.getElementById('discProgressFill');
    var callouts = document.querySelectorAll('[data-callout]');
    var frameUrls = Array.isArray(window.DISC_FRAMES) ? window.DISC_FRAMES : [];
    var totalFrames = frameUrls.length;

    if (canvas && totalFrames > 0) {
        var ctx = canvas.getContext('2d');
        var images = [];
        var loaded = 0;
        var state = { frame: 1 };
        var isOpen = false;
        var tween = null;

        // Draw one frame on the canvas + update bar, button text, and labels
        function drawFrame(num) {
            var idx = Math.max(0, Math.min(totalFrames - 1, Math.round(num) - 1));
            var img = images[idx];

            // If this frame is still downloading, show the closest loaded frame
            if (!img || !img.complete || img.naturalWidth === 0) {
                for (var step = 1; step < totalFrames; step++) {
                    if (images[idx - step] && images[idx - step].complete && images[idx - step].naturalWidth > 0) {
                        img = images[idx - step];
                        break;
                    }
                    if (images[idx + step] && images[idx + step].complete && images[idx + step].naturalWidth > 0) {
                        img = images[idx + step];
                        break;
                    }
                }
            }

            if (img && img.complete && img.naturalWidth > 0) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            }

            var pct = (idx + 1) / totalFrames;
            if (progressFill) progressFill.style.width = (pct * 100).toFixed(1) + '%';
            if (btn) btn.textContent = pct > 0.5 ? 'Assemble Rotor' : 'Inspect Inside';

            var showLabels = pct > 0.68;
            callouts.forEach(function (el) {
                el.classList.toggle('is-visible', showLabels);
            });
        }

        // Smooth open or close animation using GSAP (kills old animation first so rapid clicks never get stuck!)
        var lastToggleAt = 0;

        function goToFrame(target) {
            if (window.gsap) {
                window.gsap.killTweensOf(state);
            }
            if (tween) {
                tween.kill();
                tween = null;
            }

            // Shorter distance = faster, snappier reverse when clicked mid-way
            var distance = Math.abs(target - state.frame) / Math.max(1, totalFrames - 1);
            var seconds = Math.max(0.25, distance * 0.85);

            if (window.gsap) {
                tween = window.gsap.to(state, {
                    frame: target,
                    duration: seconds,
                    ease: 'power2.out',
                    overwrite: true,
                    onUpdate: function () { drawFrame(state.frame); },
                    onComplete: function () {
                        state.frame = target;
                        drawFrame(target);
                        tween = null;
                    }
                });
            } else {
                state.frame = target;
                drawFrame(target);
            }
        }

        function toggleDisc() {
            var now = Date.now();
            // 200ms guard stops accidental double-events (touch + click) from canceling each other
            if (now - lastToggleAt < 200) return;
            lastToggleAt = now;

            isOpen = !isOpen;
            goToFrame(isOpen ? totalFrames : 1);
        }

        // Load frame 1 immediately, then load the remaining frames
        function loadImage(i) {
            var img = new Image();
            img.decoding = 'async';
            img.onload = function () {
                loaded++;
                if (loadFill) loadFill.style.width = Math.round((loaded / totalFrames) * 100) + '%';
                if (i === 0) drawFrame(1);
                if (loaded === totalFrames && loadBar) loadBar.classList.add('is-done');
            };
            img.src = frameUrls[i];
            images[i] = img;
        }

        loadImage(0);
        for (var k = 1; k < totalFrames; k++) {
            loadImage(k);
        }

        // Button click always toggles open / close
        if (btn) btn.addEventListener('click', toggleDisc);

        // Desktop: drag disc left/right to scrub smoothly
        if (stage) {
            var dragging = false;
            var startX = 0;
            var startFrame = 1;
            var moved = 0;

            stage.addEventListener('pointerdown', function (e) {
                if (e.pointerType !== 'mouse') return;
                dragging = true;
                startX = e.clientX;
                startFrame = state.frame;
                moved = 0;
                stage.classList.add('is-dragging');
            });

            window.addEventListener('pointermove', function (e) {
                if (!dragging) return;
                var dx = e.clientX - startX;
                moved = Math.max(moved, Math.abs(dx));
                if (moved > 6) {
                    if (window.gsap) window.gsap.killTweensOf(state);
                    if (tween) { tween.kill(); tween = null; }
                    state.frame = Math.max(1, Math.min(totalFrames, startFrame + (dx / 220) * totalFrames));
                    isOpen = state.frame / totalFrames > 0.5;
                    drawFrame(state.frame);
                }
            });

            window.addEventListener('pointerup', function () {
                if (!dragging) return;
                dragging = false;
                stage.classList.remove('is-dragging');
            });
        }

        // Whole hero area click/tap toggle (desktop & mobile — includes area below the two buttons!)
        var hero = document.getElementById('home-hero');
        if (hero) {
            var wasDragged = false;
            var startTapX = 0;
            var startTapY = 0;
            var openedOnTouchStart = false;
            var scrolledDown = false;
            var lastY = 0;

            hero.addEventListener('pointerdown', function (e) {
                if (e.target.closest('a, button')) return;
                startTapX = e.clientX;
                startTapY = e.clientY;
                wasDragged = false;
                openedOnTouchStart = false;

                // On mobile touch, if disc is closed, start spreading immediately on finger down
                if (window.innerWidth < 992 && e.pointerType === 'touch' && !isOpen) {
                    openedOnTouchStart = true;
                    toggleDisc();
                }
            }, { passive: true });

            hero.addEventListener('pointermove', function (e) {
                if (Math.abs(e.clientX - startTapX) > 10 || Math.abs(e.clientY - startTapY) > 10) {
                    wasDragged = true;
                }
            }, { passive: true });

            hero.addEventListener('pointerup', function (e) {
                if (e.target.closest('a, button')) return;
                // Clean click/tap anywhere in hero (including below the two buttons) toggles spread <-> merge
                if (!wasDragged && !openedOnTouchStart) {
                    toggleDisc();
                }
            });

            window.addEventListener('scroll', function () {
                var y = window.scrollY;
                var goingUp = y < lastY;
                lastY = y;

                if (y > 220) scrolledDown = true;

                if (!isOpen && !goingUp && y > 20) {
                    isOpen = true;
                    lastToggleAt = Date.now();
                    goToFrame(totalFrames);
                } else if (isOpen && scrolledDown && goingUp && y <= 170) {
                    scrolledDown = false;
                    isOpen = false;
                    lastToggleAt = Date.now();
                    goToFrame(1);
                }
            }, { passive: true });
        }
    }

    // 6. PRODUCT SLIDER (auto move + grab drag + seamless loop on ALL screen sizes)
    var viewport = document.getElementById('prodMarqueeViewport');
    var track = document.getElementById('prodMarqueeTrack');

    if (viewport && track) {
        var baseHTML = track.innerHTML;
        var cardGap = 20;
        var singleSetWidth = 0;

        function buildSeamlessCopies() {
            track.innerHTML = baseHTML;
            // Measure one full set + the trailing flex gap between sets
            var rawWidth = track.scrollWidth;
            singleSetWidth = rawWidth + cardGap;

            // Fill at least 2.5× viewport width so big monitors (1920px / 2560px) never show blank space
            var viewW = viewport.offsetWidth || window.innerWidth || 1200;
            var copies = Math.max(3, Math.ceil((viewW * 2.5) / Math.max(1, singleSetWidth)));
            var fullHTML = '';
            for (var c = 0; c < copies; c++) {
                fullHTML += baseHTML;
            }
            track.innerHTML = fullHTML;
        }

        buildSeamlessCopies();
        window.addEventListener('resize', function () {
            buildSeamlessCopies();
            if (singleSetWidth > 0) {
                offset = offset % singleSetWidth;
            }
        }, { passive: true });

        var offset = 0;
        var paused = false;
        var hovering = false;
        var isDragging = false;
        var dragX = 0;
        var startOff = 0;
        var dragMoved = 0;
        var resumeTimer = null;

        function wrapOffset() {
            if (singleSetWidth <= 0) return;
            while (offset > 0) offset -= singleSetWidth;
            while (Math.abs(offset) >= singleSetWidth) offset += singleSetWidth;
        }

        function moveSlider() {
            if (!paused && !isDragging && singleSetWidth > 0) {
                offset -= 0.75;
                wrapOffset();
                track.style.transform = 'translate3d(' + offset + 'px, 0, 0)';
            }
            requestAnimationFrame(moveSlider);
        }
        requestAnimationFrame(moveSlider);

        // Only pause on real mouse hover (never on touch taps or double-clicks)
        viewport.addEventListener('pointerenter', function (e) {
            if (e.pointerType === 'mouse') {
                hovering = true;
                paused = true;
            }
        });
        viewport.addEventListener('pointerleave', function (e) {
            if (e.pointerType === 'mouse') {
                hovering = false;
                paused = false;
            }
        });

        viewport.addEventListener('pointerdown', function (e) {
            if (resumeTimer) {
                clearTimeout(resumeTimer);
                resumeTimer = null;
            }
            if (e.pointerType !== 'mouse') {
                hovering = false;
            }
            isDragging = true;
            paused = true;
            dragX = e.clientX;
            startOff = offset;
            dragMoved = 0;
            viewport.classList.add('is-dragging');
        });

        window.addEventListener('pointermove', function (e) {
            if (!isDragging) return;
            var dx = e.clientX - dragX;
            dragMoved = Math.abs(dx);
            offset = startOff + dx;
            wrapOffset();
            track.style.transform = 'translate3d(' + offset + 'px, 0, 0)';
        }, { passive: true });

        function stopDrag(e) {
            if (!isDragging) return;
            isDragging = false;
            viewport.classList.remove('is-dragging');
            var isTouch = e && e.pointerType !== 'mouse';
            if (resumeTimer) clearTimeout(resumeTimer);
            resumeTimer = setTimeout(function () {
                if (isTouch || !hovering) paused = false;
                resumeTimer = null;
            }, 350);
        }
        window.addEventListener('pointerup', stopDrag);
        window.addEventListener('pointercancel', stopDrag);

        var specs = [
            { code: 'Series 01', title: 'Brake Disc', desc: 'High-grade cast iron rotors with double-disc ground parallelism and non-directional finish.', finish: 'Non-Directional', qc: '100% Runout & Balanced', app: 'EU · JP · Passenger' },
            { code: 'Series 02', title: 'Brake Drum', desc: 'Heavy cast drums engineered for thermal stability, concentric bore accuracy, and quiet stops.', finish: 'Precision Turned', qc: 'Dimensional & Balance', app: 'Passenger & LCV' },
            { code: 'Series 03', title: 'Wheel Hub', desc: 'Precision CNC wheel hubs with tight bearing-seat tolerances and ABS tone-ring readiness.', finish: 'VMC Machined', qc: '100% Bore Check', app: '3 & 4 Wheelers' },
            { code: 'Series 04', title: 'Heavy Commercial Brake Disc', desc: 'OE-grade ventilated discs built to endure severe heat loads across heavy trucks and fleets.', finish: 'Anti-Corrosion Ready', qc: 'Metallurgical & Runout', app: 'Heavy Trucks' }
        ];

        track.addEventListener('click', function (e) {
            if (dragMoved > 6) return;
            var card = e.target.closest('.product-card[data-product-index]');
            if (!card) return;
            var i = Number(card.getAttribute('data-product-index'));
            var item = specs[i];
            if (!item) return;

            track.querySelectorAll('.product-card').forEach(function (c) {
                c.classList.toggle('active', Number(c.getAttribute('data-product-index')) === i);
            });
            document.getElementById('specCode').textContent = item.code;
            document.getElementById('specTitle').textContent = item.title;
            document.getElementById('specDesc').textContent = item.desc;
            document.getElementById('specFinish').textContent = item.finish;
            document.getElementById('specQc').textContent = item.qc;
            document.getElementById('specApp').textContent = item.app;
        });
    }

    // 7. EIGHT STANDARDS (tap toggle on mobile so red card doesn't get stuck)
    var stdCards = document.querySelectorAll('.std-exp-card');
    stdCards.forEach(function (card) {
        card.addEventListener('click', function () {
            if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            var active = card.classList.contains('is-active');
            stdCards.forEach(function (c) { c.classList.remove('is-active'); });
            if (!active) card.classList.add('is-active');
            card.blur();
        });
    });

    // 8. R&D 3-PANEL ACCORDION (hover or tap)
    var rdPanels = document.querySelectorAll('.rd-panel');
    rdPanels.forEach(function (panel) {
        function openThis() {
            rdPanels.forEach(function (p) { p.classList.remove('is-open'); });
            panel.classList.add('is-open');
        }
        panel.addEventListener('mouseenter', openThis);
        panel.addEventListener('click', openThis);
    });

    // 9. SIMPLE NUMBER COUNTER (180,000 Brake Discs / Year)
    var counters = document.querySelectorAll('[data-count-target]');
    if (counters.length && 'IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                var target = Number(el.getAttribute('data-count-target'));
                var count = 0;
                var step = Math.ceil(target / 40);
                var timer = setInterval(function () {
                    count += step;
                    if (count >= target) {
                        el.textContent = target.toLocaleString('en-US');
                        clearInterval(timer);
                    } else {
                        el.textContent = count.toLocaleString('en-US');
                    }
                }, 30);
                obs.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { obs.observe(el); });
    }
});
