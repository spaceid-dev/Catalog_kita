<!DOCTYPE html>
<html lang="id" class="scroll-pt-28">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @php
        $faviconUrl = \App\Models\SiteSetting::assetUrl($settings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
    @endphp
    <title>{{ $settings['site_nama'] ?? 'Bright Pantura' }} —
        {{ $settings['site_tagline'] ?? 'Event Organizer & Stage Production' }}</title>
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}" />
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="overflow-x-clip bg-[#F4F6FB] font-sans text-slate-900 antialiased selection:bg-blue-600 selection:text-white">

    @include('landing.sections._navbar')
    @include('landing.sections._hero')
    @include('landing.sections._services')
    @include('landing.sections._catalog')
    @include('landing.sections._gallery')
    @include('landing.sections._partners')
    @include('landing.sections._footer')

    {{-- GALLERY LIGHTBOX MODAL --}}
    <div id="gallery-modal"
        class="pointer-events-none invisible fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4 opacity-0 backdrop-blur-sm transition-[opacity,visibility] duration-300 ease-out"
        onclick="if(event.target === this) closeGalleryModal()">
        <div id="gallery-modal-box"
            class="relative w-full max-w-3xl translate-y-4 scale-95 overflow-hidden rounded-3xl border border-white/10 bg-[#060B28] text-white opacity-0 shadow-2xl transition-[opacity,transform] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]">
            <button type="button" onclick="closeGalleryModal()" aria-label="Tutup galeri"
                class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-slate-900/80 text-white transition hover:bg-blue-600">
                ✕
            </button>
            <div class="relative bg-slate-950">
                <img id="gallery-modal-img" src="" alt="" class="max-h-[65vh] w-full object-contain sm:object-cover" />
                <button type="button" id="gallery-modal-prev" onclick="stepGalleryModal(-1)" aria-label="Foto sebelumnya"
                    class="hidden absolute top-1/2 left-3 z-10 h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-900/80 text-lg text-white transition hover:bg-blue-600">
                    ‹
                </button>
                <button type="button" id="gallery-modal-next" onclick="stepGalleryModal(1)" aria-label="Foto berikutnya"
                    class="hidden absolute top-1/2 right-3 z-10 h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-900/80 text-lg text-white transition hover:bg-blue-600">
                    ›
                </button>
                <span id="gallery-modal-counter"
                    class="hidden absolute bottom-3 left-3 rounded-full bg-slate-950/80 px-3 py-1 font-mono text-[11px] font-semibold text-white backdrop-blur-sm">
                    1 / 1
                </span>
            </div>
            <div class="p-5 sm:p-6">
                <h3 id="gallery-modal-title" class="text-lg font-bold text-white"></h3>
                <p id="gallery-modal-meta" class="mt-1 text-xs text-slate-300"></p>
                <div id="gallery-modal-thumbs" class="mt-4 hidden grid-cols-4 gap-2"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gsap = window.gsap;
            const ScrollTrigger = window.ScrollTrigger;
            const Lenis = window.Lenis;

            // 1. Lenis Smooth Scroll (Single RAF via GSAP Ticker)
            const lenis = new Lenis({
                autoRaf: false,
                lerp: 0.08,
                smoothWheel: true,
                wheelMultiplier: 0.95,
            });
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add((time) => lenis.raf(time * 1000));
            gsap.ticker.lagSmoothing(0);

            document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
                anchor.addEventListener('click', (e) => {
                    const href = anchor.getAttribute('href');
                    if (!href) return;
                    if (href === '#') {
                        e.preventDefault();
                        lenis.scrollTo(0);
                        return;
                    }
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        lenis.scrollTo(target, { offset: -100 });
                    }
                });
            });

            // 2. Active Section Highlight on Scroll
            const navLinks = document.querySelectorAll('.nav-link');
            const trackedSections = ['layanan', 'catalog', 'galeri', 'mitra']
                .map((id) => document.getElementById(id))
                .filter(Boolean);

            function updateActiveNav() {
                let current = 'top';
                const scrollPos = window.scrollY + 180;
                trackedSections.forEach((sec) => {
                    if (scrollPos >= sec.offsetTop) current = sec.id;
                });
                navLinks.forEach((link) => {
                    const isActive = link.getAttribute('data-nav') === current;
                    link.classList.toggle('text-blue-600', isActive);
                    link.classList.toggle('font-semibold', isActive);
                });
            }
            window.addEventListener('scroll', updateActiveNav, { passive: true });
            updateActiveNav();

            // 3. Mobile Menu Toggle
            const navbar = document.getElementById('main-navbar');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileLinks = document.querySelectorAll('#mobile-menu .mobile-nav-link');
            const iconOpen = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');
            let isMenuOpen = false;

            function setMobileMenu(open) {
                isMenuOpen = open;
                if (!mobileMenu || !mobileMenuBtn) return;
                mobileMenuBtn.setAttribute('aria-expanded', String(open));
                mobileMenu.classList.toggle('pointer-events-none', !open);
                mobileMenu.classList.toggle('invisible', !open);
                mobileMenu.classList.toggle('opacity-0', !open);
                mobileMenu.classList.toggle('-translate-y-2', !open);
                mobileMenu.classList.toggle('scale-[0.97]', !open);
                mobileMenu.classList.toggle('pointer-events-auto', open);
                mobileMenu.classList.toggle('visible', open);
                mobileMenu.classList.toggle('opacity-100', open);
                mobileMenu.classList.toggle('translate-y-0', open);
                mobileMenu.classList.toggle('scale-100', open);
                mobileMenu.classList.toggle('is-open', open);
                mobileLinks.forEach((link, i) => {
                    link.style.transitionDelay = open ? `${40 + i * 35}ms` : '0ms';
                });
                if (iconOpen && iconClose) {
                    iconOpen.classList.toggle('hidden', open);
                    iconClose.classList.toggle('hidden', !open);
                }
            }

            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    setMobileMenu(!isMenuOpen);
                });
                mobileLinks.forEach((link) => link.addEventListener('click', () => setMobileMenu(false)));
                document.addEventListener('click', (e) => {
                    if (isMenuOpen && navbar && !navbar.contains(e.target)) setMobileMenu(false);
                });
            }

            // 4. Pre-fill selected catalog package or service from URL (?layanan=...)
            const briefNotes = document.getElementById('brief-notes');
            const urlParams = new URLSearchParams(window.location.search);
            const layananParam = urlParams.get('layanan');
            if (briefNotes && layananParam && !briefNotes.value) {
                briefNotes.value = `Tertarik dengan layanan: ${layananParam}. Mohon kirimkan rincian kebutuhan teknis & ketersediaan jadwal.`;
            }
            document.querySelectorAll('.select-package').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const pkg = btn.getAttribute('data-package');
                    if (briefNotes && pkg) {
                        briefNotes.value = `Tertarik dengan paket: ${pkg}. Mohon kirimkan estimasi RAB & ketersediaan tanggal.`;
                        briefNotes.focus();
                    }
                });
            });

            // 5. Brief Form AJAX Submit to Database
            const briefForm = document.getElementById('brief-form');
            const briefSuccess = document.getElementById('brief-success');
            const briefError = document.getElementById('brief-error');
            const briefSubmitBtn = document.getElementById('brief-submit-btn');

            if (briefForm) {
                briefForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    briefSuccess.classList.add('hidden');
                    briefError.classList.add('hidden');
                    briefSubmitBtn.disabled = true;

                    try {
                        const response = await fetch(briefForm.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: new FormData(briefForm),
                        });

                        const payload = await response.json();
                        if (!response.ok) {
                            throw new Error(payload.message || 'Mohon periksa kembali isian formulir.');
                        }

                        briefSuccess.textContent = `✓ ${payload.message}`;
                        briefSuccess.classList.remove('hidden');
                        briefForm.reset();
                    } catch (err) {
                        briefError.textContent = err.message;
                        briefError.classList.remove('hidden');
                    } finally {
                        briefSubmitBtn.disabled = false;
                    }
                });
            }

            // 6. Filter Catalog (GSAP Smooth Stagger)
            const filterButtons = document.querySelectorAll('.catalog-tab');
            const catalogItems = document.querySelectorAll('.catalog-item');

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const filter = btn.getAttribute('data-filter');
                    filterButtons.forEach((b) => {
                        b.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
                        b.classList.add('border', 'border-slate-200', 'bg-white', 'text-slate-600');
                    });
                    btn.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
                    btn.classList.remove('border', 'border-slate-200', 'bg-white', 'text-slate-600');

                    const matched = [];
                    catalogItems.forEach((item) => {
                        const match = filter === 'all' || item.getAttribute('data-category') === filter;
                        item.classList.toggle('hidden', !match);
                        if (match) matched.push(item);
                    });

                    gsap.fromTo(matched, { opacity: 0, y: 18, scale: 0.98 }, {
                        opacity: 1, y: 0, scale: 1, duration: 0.5, stagger: 0.06, ease: 'power3.out', clearProps: 'transform'
                    });
                    ScrollTrigger.refresh();
                });
            });

            // 7. Gallery Lightbox (supports up to 4 photos per theme)
            const modal = document.getElementById('gallery-modal');
            const modalBox = document.getElementById('gallery-modal-box');
            const modalImg = document.getElementById('gallery-modal-img');
            const modalTitle = document.getElementById('gallery-modal-title');
            const modalMeta = document.getElementById('gallery-modal-meta');
            const modalPrev = document.getElementById('gallery-modal-prev');
            const modalNext = document.getElementById('gallery-modal-next');
            const modalCounter = document.getElementById('gallery-modal-counter');
            const modalThumbs = document.getElementById('gallery-modal-thumbs');
            let modalImages = [];
            let modalIndex = 0;

            function renderGalleryModalSlide() {
                if (!modalImages.length) return;
                modalImg.src = modalImages[modalIndex];
                const hasMulti = modalImages.length > 1;
                [modalPrev, modalNext].forEach((btn) => {
                    if (!btn) return;
                    btn.classList.toggle('hidden', !hasMulti);
                    btn.classList.toggle('flex', hasMulti);
                });
                if (modalCounter) {
                    modalCounter.classList.toggle('hidden', !hasMulti);
                    modalCounter.textContent = `${modalIndex + 1} / ${modalImages.length}`;
                }
                if (modalThumbs) {
                    modalThumbs.classList.toggle('hidden', !hasMulti);
                    modalThumbs.classList.toggle('grid', hasMulti);
                    if (hasMulti) {
                        modalThumbs.innerHTML = modalImages.map((url, idx) => `
                            <button type="button" onclick="goGalleryModalSlide(${idx})"
                                class="overflow-hidden rounded-xl border-2 transition ${idx === modalIndex ? 'border-blue-400 opacity-100' : 'border-white/10 opacity-60 hover:opacity-100'}">
                                <img src="${url}" alt="Foto ${idx + 1}" class="aspect-[16/10] w-full object-cover" />
                            </button>
                        `).join('');
                    } else {
                        modalThumbs.innerHTML = '';
                    }
                }
            }

            window.goGalleryModalSlide = function (idx) {
                if (!modalImages.length) return;
                modalIndex = (idx + modalImages.length) % modalImages.length;
                renderGalleryModalSlide();
            };

            window.stepGalleryModal = function (dir) {
                window.goGalleryModalSlide(modalIndex + dir);
            };

            window.openGalleryModal = function (el) {
                try {
                    const parsed = JSON.parse(el.getAttribute('data-images') || '[]');
                    modalImages = Array.isArray(parsed) && parsed.length ? parsed : [el.getAttribute('data-src')];
                } catch {
                    modalImages = [el.getAttribute('data-src')];
                }
                modalIndex = Math.max(0, Math.min(parseInt(el.getAttribute('data-index') || '0', 10) || 0, modalImages.length - 1));
                modalImg.alt = el.getAttribute('data-title') || '';
                modalTitle.textContent = el.getAttribute('data-title') || '';
                modalMeta.textContent = el.getAttribute('data-meta') || '';
                renderGalleryModalSlide();
                modal.classList.remove('pointer-events-none', 'invisible', 'opacity-0');
                modal.classList.add('pointer-events-auto', 'visible', 'opacity-100');
                if (modalBox) {
                    modalBox.classList.remove('translate-y-4', 'scale-95', 'opacity-0');
                    modalBox.classList.add('translate-y-0', 'scale-100', 'opacity-100');
                }
                lenis.stop();
            };

            window.closeGalleryModal = function () {
                modal.classList.add('pointer-events-none', 'invisible', 'opacity-0');
                modal.classList.remove('pointer-events-auto', 'visible', 'opacity-100');
                if (modalBox) {
                    modalBox.classList.add('translate-y-4', 'scale-95', 'opacity-0');
                    modalBox.classList.remove('translate-y-0', 'scale-100', 'opacity-100');
                }
                lenis.start();
            };
            document.addEventListener('keydown', (e) => {
                if (modal.classList.contains('invisible')) return;
                if (e.key === 'Escape') window.closeGalleryModal();
                if (e.key === 'ArrowLeft') window.stepGalleryModal(-1);
                if (e.key === 'ArrowRight') window.stepGalleryModal(1);
            });

            // 8. Services 3D Coverflow Carousel
            const serviceSlides = Array.from(document.querySelectorAll('.service-slide'));
            const serviceDots = Array.from(document.querySelectorAll('.service-dot'));
            const servicePrevBtn = document.getElementById('service-prev-btn');
            const serviceNextBtn = document.getElementById('service-next-btn');
            const coverflowEl = document.getElementById('services-coverflow');

            if (serviceSlides.length > 0) {
                let activeServiceIdx = 0;
                let autoPlayTimer = null;
                const totalSlides = serviceSlides.length;

                function renderCoverflow() {
                    const isMobile = window.innerWidth < 640;
                    const xStep = isMobile ? 38 : 175;

                    serviceSlides.forEach((slide, i) => {
                        let offset = i - activeServiceIdx;
                        if (offset > totalSlides / 2) offset -= totalSlides;
                        if (offset < -totalSlides / 2) offset += totalSlides;

                        const absOffset = Math.abs(offset);
                        const isCenter = offset === 0;
                        const isSide = absOffset === 1;

                        const translateX = offset * xStep;
                        const scale = isCenter ? 1 : (isSide ? 0.85 : 0.75);
                        const opacity = isCenter ? 1 : (isSide ? 0.72 : 0);
                        const zIndex = isCenter ? 30 : (isSide ? 20 : 10);

                        slide.style.transform = `translate3d(calc(-50% + ${translateX}px), -50%, 0) scale(${scale})`;
                        slide.style.opacity = String(opacity);
                        slide.style.zIndex = String(zIndex);
                        slide.style.filter = isCenter ? 'grayscale(0)' : 'grayscale(1)';
                        slide.style.pointerEvents = (isCenter || isSide) ? 'auto' : 'none';
                    });

                    serviceDots.forEach((dot, i) => {
                        const active = i === activeServiceIdx;
                        dot.classList.toggle('w-6', active);
                        dot.classList.toggle('bg-blue-600', active);
                        dot.classList.toggle('w-2', !active);
                        dot.classList.toggle('bg-slate-300', !active);
                    });
                }

                function goToService(idx) {
                    activeServiceIdx = (idx + totalSlides) % totalSlides;
                    renderCoverflow();
                }

                function startAutoPlay() {
                    stopAutoPlay();
                    autoPlayTimer = setInterval(() => goToService(activeServiceIdx + 1), 4200);
                }

                function stopAutoPlay() {
                    if (autoPlayTimer) {
                        clearInterval(autoPlayTimer);
                        autoPlayTimer = null;
                    }
                }

                serviceSlides.forEach((slide, i) => {
                    slide.addEventListener('click', (e) => {
                        if (i !== activeServiceIdx) {
                            e.preventDefault();
                            goToService(i);
                            startAutoPlay();
                        }
                    });
                });

                serviceDots.forEach((dot, i) => {
                    dot.addEventListener('click', () => {
                        goToService(i);
                        startAutoPlay();
                    });
                });

                if (servicePrevBtn) {
                    servicePrevBtn.addEventListener('click', () => {
                        goToService(activeServiceIdx - 1);
                        startAutoPlay();
                    });
                }
                if (serviceNextBtn) {
                    serviceNextBtn.addEventListener('click', () => {
                        goToService(activeServiceIdx + 1);
                        startAutoPlay();
                    });
                }

                if (coverflowEl) {
                    coverflowEl.addEventListener('mouseenter', stopAutoPlay);
                    coverflowEl.addEventListener('mouseleave', startAutoPlay);

                    let touchStartX = 0;
                    coverflowEl.addEventListener('touchstart', (e) => {
                        touchStartX = e.changedTouches[0].screenX;
                        stopAutoPlay();
                    }, { passive: true });
                    coverflowEl.addEventListener('touchend', (e) => {
                        const diff = e.changedTouches[0].screenX - touchStartX;
                        if (Math.abs(diff) > 40) {
                            goToService(diff < 0 ? activeServiceIdx + 1 : activeServiceIdx - 1);
                        }
                        startAutoPlay();
                    }, { passive: true });
                }

                window.addEventListener('resize', renderCoverflow);
                renderCoverflow();
                startAutoPlay();
            }

            // 9. GSAP Animations (Zero CSS Conflict + ScrollTrigger.batch + Smooth Parallax)
            const mm = gsap.matchMedia();
            mm.add('(prefers-reduced-motion: no-preference)', () => {
                const heroTl = gsap.timeline({ defaults: { ease: 'expo.out', duration: 0.9 } });
                heroTl
                    .from('.hero-item', { y: 24, opacity: 0, stagger: 0.08, clearProps: 'transform,opacity' })
                    .from('.hero-mesh + section .grid > div', { y: 30, opacity: 0, stagger: 0.1, duration: 0.95, clearProps: 'transform,opacity' }, '-=0.55');

                // Subtle scroll-linked parallax on Hero Content
                gsap.to('#hero-content', {
                    y: 45,
                    opacity: 0.25,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '#hero-section',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.8,
                    },
                });

                // Section Headers (smooth once-reveal)
                ['#layanan > div > div:first-child', '#catalog > div > div:first-child', '#galeri > div:first-child', '#mitra > div:first-child'].forEach((selector) => {
                    const el = document.querySelector(selector);
                    if (!el) return;
                    gsap.from(el, {
                        y: 22,
                        opacity: 0,
                        duration: 0.8,
                        ease: 'expo.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: { trigger: el, start: 'top 90%', once: true },
                    });
                });

                // Row-by-row ScrollTrigger.batch for Card Grids
                ['#catalog-grid > article'].forEach((selector) => {
                    const els = gsap.utils.toArray(selector);
                    if (!els.length) return;
                    gsap.set(els, { opacity: 0, y: 26 });
                    ScrollTrigger.batch(els, {
                        start: 'top 90%',
                        once: true,
                        onEnter: (batch) => {
                            gsap.to(batch, {
                                opacity: 1,
                                y: 0,
                                duration: 0.8,
                                stagger: 0.07,
                                ease: 'expo.out',
                                overwrite: 'auto',
                                clearProps: 'transform',
                            });
                        },
                    });
                });

                // Sticky Stacked Cards Depth Animation for Galeri (Mobile & Desktop)
                const stackCards = gsap.utils.toArray('.gallery-stack-card');
                stackCards.forEach((card, i) => {
                    const nextCard = stackCards[i + 1];
                    if (!nextCard) return;

                    gsap.to(card.firstElementChild, {
                        scale: 0.94,
                        transformOrigin: 'top center',
                        ease: 'none',
                        scrollTrigger: {
                            trigger: nextCard,
                            start: 'top 85%',
                            end: 'top 140px',
                            scrub: 0.5,
                        },
                    });
                });

                const konsultasiCard = document.querySelector('#konsultasi > div');
                if (konsultasiCard) {
                    gsap.from(konsultasiCard, {
                        y: 28,
                        opacity: 0,
                        duration: 0.85,
                        ease: 'expo.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: { trigger: konsultasiCard, start: 'top 88%', once: true },
                    });
                }

                window.addEventListener('load', () => ScrollTrigger.refresh());
            });
        });
    </script>
</body>

</html>