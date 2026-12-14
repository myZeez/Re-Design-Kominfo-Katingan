/**
 * DISKOMINFOSANTIK Kabupaten Katingan — Client Interaction Engine
 * Follows DESIGN.md motion choreography & Modern Web Guidance patterns.
 */

// 1. Native <dialog> light-dismiss fallback for browsers without closedby="any"
function initDialogHelpers() {
    const outside = (e, dialog) => {
        const r = dialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };

    if (!('closedBy' in HTMLDialogElement.prototype)) {
        document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => {
                pressedOutside = outside(e, dialog);
            });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && outside(e, dialog)) dialog.close();
            });
        });
    }

    // Declarative triggers: [data-dialog-open="id"] & [data-dialog-close]
    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-dialog-open]');
        if (opener) {
            const dlg = document.getElementById(opener.dataset.dialogOpen);
            if (dlg && typeof dlg.showModal === 'function') {
                dlg.showModal();
            }
            return;
        }
        const closer = e.target.closest('[data-dialog-close]');
        if (closer) {
            const dlg = closer.closest('dialog');
            if (dlg) dlg.close();
        }
    });

    // Stop YouTube playback when video dialog closes
    const ytDialog = document.getElementById('video-profil-dialog');
    if (ytDialog) {
        ytDialog.addEventListener('close', () => {
            const iframe = ytDialog.querySelector('iframe');
            if (iframe) {
                const src = iframe.dataset.src || iframe.src;
                iframe.src = '';
                iframe.dataset.src = src;
            }
        });
        document.querySelectorAll('[data-dialog-open="video-profil-dialog"]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const iframe = ytDialog.querySelector('iframe');
                if (iframe && iframe.dataset.src && !iframe.src) {
                    iframe.src = iframe.dataset.src;
                }
            });
        });
    }
}

// 2. Global Command Search (Ctrl+K / Cmd+K)
function initGlobalSearch() {
    const dialog = document.getElementById('global-search-dialog');
    const input = document.getElementById('global-search-input');
    const resultsBox = document.getElementById('global-search-results');
    const dataEl = document.getElementById('global-search-data');

    if (!dialog || !input || !resultsBox || !dataEl) return;

    let items = [];
    try {
        items = JSON.parse(dataEl.textContent || '[]');
    } catch {
        items = [];
    }

    const render = (query) => {
        const q = (query || '').trim().toLowerCase();
        const filtered = q
            ? items.filter(
                  (i) =>
                      i.title.toLowerCase().includes(q) ||
                      i.subtitle.toLowerCase().includes(q) ||
                      i.type.toLowerCase().includes(q)
              )
            : items.slice(0, 8);

        if (!filtered.length) {
            resultsBox.innerHTML =
                '<p class="py-10 text-center text-sm text-[#6e6e6e]">Tidak ditemukan hasil untuk kata kunci tersebut.</p>';
            return;
        }

        resultsBox.innerHTML = filtered
            .slice(0, 12)
            .map(
                (item) => `
                <a href="${item.url}" class="flex items-start justify-between gap-4 rounded-xl px-3.5 py-3 hover:bg-[#f6f6f1] transition-colors">
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-[#141414] truncate">${item.title}</div>
                        <div class="text-xs text-[#6e6e6e] truncate mt-0.5">${item.subtitle}</div>
                    </div>
                    <span class="shrink-0 font-mono-tech text-[10.5px] px-2 py-0.5 rounded-md bg-[#f4f4f4] text-[#4a4a4a]">${item.type}</span>
                </a>`
            )
            .join('');
    };

    input.addEventListener('input', () => render(input.value));

    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (dialog.open) {
                dialog.close();
            } else {
                dialog.showModal();
                render(input.value);
                input.focus();
            }
        }
    });

    document.querySelectorAll('[data-dialog-open="global-search-dialog"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            render(input.value);
            setTimeout(() => input.focus(), 40);
        });
    });

    render('');
}

// 3. Atmospheric Editorial Scroll Story Engine (Homepage '/')
function initScrollStory() {
    const track = document.getElementById('floo-story-track');
    if (!track) return;

    const hero = document.getElementById('story-hero');
    const scene = document.getElementById('story-scene');
    const badge = document.getElementById('story-badge');
    const h1Lines = Array.from(document.querySelectorAll('#story-h1 > span'));
    const cta = document.getElementById('story-cta');
    const hint = document.getElementById('story-hint');
    const crm = document.getElementById('story-crm');
    const cur = document.getElementById('story-cursor');
    const h2 = document.getElementById('story-h2');
    const h2Lines = Array.from(document.querySelectorAll('#story-h2 > span'));
    const bentoWrap = document.getElementById('story-bento');
    const tabs = Array.from(document.querySelectorAll('[data-story-tab]'));
    const bars = Array.from(document.querySelectorAll('[data-story-bar]'));
    const copies = Array.from(document.querySelectorAll('[data-story-copy]'));
    const visuals = Array.from(document.querySelectorAll('[data-story-visual]'));
    const picRock = document.getElementById('story-rock');

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isDesktop = () => window.innerWidth >= 1024;

    const cl = (x) => (x < 0 ? 0 : x > 1 ? 1 : x);
    const seg = (t, a, b) => cl((t - a) / (b - a));
    const eo = (x) => 1 - Math.pow(1 - x, 3);
    const eio = (x) => (x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2);

    // Tab switching helper (used on mobile, reduced-motion, and direct click on desktop)
    let activeChapter = 0;
    const setChapterStatic = (idx) => {
        activeChapter = idx;
        tabs.forEach((tab, i) => {
            tab.classList.toggle('text-[#1a1a1a]', i === idx);
            tab.classList.toggle('text-[#8d8d8d]', i !== idx);
            tab.setAttribute('aria-selected', i === idx ? 'true' : 'false');
        });
        bars.forEach((bar, i) => {
            bar.style.width = i === idx ? '100%' : i < idx ? '100%' : '0%';
            bar.style.backgroundColor = i === idx ? '#627e4a' : '#8fa17f';
        });
        copies.forEach((el, i) => {
            el.style.display = i === idx ? 'flex' : 'none';
            el.style.opacity = i === idx ? '1' : '0';
            el.style.transform = 'none';
            el.style.filter = 'none';
        });
        visuals.forEach((el, i) => {
            el.style.display = i === idx ? 'flex' : 'none';
            el.style.opacity = i === idx ? '1' : '0';
            el.style.transform = 'none';
            el.style.filter = 'none';
        });
    };

    // Click handlers on tabs
    const chapterScrollTargets = [0.46, 0.64, 0.82, 0.98];
    tabs.forEach((tab, idx) => {
        tab.addEventListener('click', () => {
            if (!isDesktop() || prefersReduced) {
                setChapterStatic(idx);
                return;
            }
            const rect = track.getBoundingClientRect();
            const top = window.scrollY + rect.top;
            const maxScroll = Math.max(1, track.offsetHeight - window.innerHeight);
            window.scrollTo({
                top: top + chapterScrollTargets[idx] * maxScroll,
                behavior: 'smooth',
            });
        });
    });

    if (prefersReduced || !isDesktop()) {
        setChapterStatic(0);
        if (!isDesktop()) {
            window.addEventListener('resize', () => {
                if (isDesktop() && !prefersReduced) initDesktopLoop();
            }, { once: true });
        }
        return;
    }

    function applyBlurLift(el, k, amt = 12, dy = 0, outMul = 1) {
        if (!el) return;
        el.style.opacity = (k * outMul).toFixed(3);
        el.style.filter = `blur(${((1 - k) * amt).toFixed(2)}px)`;
        el.style.transform = `translateY(${((1 - k) * 10 + dy).toFixed(2)}px)`;
    }

    function initDesktopLoop() {
        const t0 = performance.now();
        const INTRO = 2.2;
        let sT = 0;
        let sC = 0;
        let raf = 0;

        const computeTarget = () => {
            const rect = track.getBoundingClientRect();
            const maxScroll = Math.max(1, track.offsetHeight - window.innerHeight);
            return cl(-rect.top / maxScroll);
        };

        const render = (t, s) => {
            if (!isDesktop()) {
                setChapterStatic(activeChapter);
                return;
            }

            const stickyH = hero?.parentElement?.clientHeight || 860;
            const collapse = eio(seg(s, 0.18, 0.34));
            const heroFullH = stickyH;
            const heroFoldH = Math.min(310, stickyH * 0.35);

            if (hero) {
                const introGrow = eo(seg(t, 0.05, 0.7));
                const h = heroFullH * introGrow - (heroFullH - heroFoldH) * collapse;
                hero.style.height = `${Math.max(heroFoldH, h).toFixed(1)}px`;
            }

            // Hero text lift & exit
            const out = 1 - eio(seg(s, 0.015, 0.12));
            const lift = -95 * eio(seg(s, 0, 0.14));
            applyBlurLift(badge, eo(seg(t, 0.45, 0.85)), 10, lift * 1.15, out);
            h1Lines.forEach((line, i) => {
                applyBlurLift(line, eo(seg(t, 0.55 + i * 0.18, 1.05 + i * 0.18)), 12, lift * (1 - i * 0.08), out);
            });
            applyBlurLift(cta, eo(seg(t, 1.15, 1.55)), 10, lift * 0.72, out);

            if (hint) {
                hint.style.opacity = (seg(t, 1.4, 1.9) * (1 - seg(s, 0, 0.025))).toFixed(3);
            }

            // Floating Workspace Preview Card rising out of meadow
            const up = eo(seg(t, 0.8, 1.5));
            const climb = eio(seg(s, 0.02, 0.14));
            const sink = eio(seg(s, 0.16, 0.25));
            if (crm) {
                const ty = 90 * (1 - up) - 165 * climb + 260 * sink;
                const sc = 1 + climb * 0.035;
                crm.style.transform = `translateY(${ty.toFixed(1)}px) scale(${sc.toFixed(4)})`;
                crm.style.opacity = (up * (1 - seg(s, 0.18, 0.25))).toFixed(3);
            }
            if (scene) {
                scene.style.transform = `scale(${(1 + 0.04 * climb * (1 - collapse)).toFixed(4)})`;
            }
            if (cur) {
                const ck = eio(seg(s, 0.04, 0.16));
                cur.style.opacity = (eo(seg(s, 0.03, 0.07)) * (1 - seg(s, 0.16, 0.2))).toFixed(3);
                cur.style.transform = `translate(${(-40 * ck).toFixed(1)}px, ${(90 * ck).toFixed(1)}px)`;
            }

            // Folded H2 headline arrival
            if (h2) {
                h2.style.opacity = s > 0.26 ? '1' : '0';
                h2Lines.forEach((line, i) => {
                    applyBlurLift(line, eo(seg(s, 0.27 + i * 0.025, 0.34 + i * 0.025)), 10, 0, 1);
                });
            }

            // Lower Bento Split reveal
            const bk = eo(seg(s, 0.31, 0.4));
            if (bentoWrap) {
                bentoWrap.style.opacity = bk.toFixed(3);
                bentoWrap.style.transform = `translateY(${((1 - bk) * 28).toFixed(1)}px)`;
                bentoWrap.style.pointerEvents = s > 0.31 ? 'auto' : 'none';
            }

            // 4 Story Chapters across s = 0.38 -> 1.00
            const start = 0.38;
            const span = (1 - start) / 4; // 0.155 per chapter
            const activeIdx = Math.min(3, Math.max(0, Math.floor((s - start) / span)));

            tabs.forEach((tab, i) => {
                const isOn = i === activeIdx;
                tab.classList.toggle('text-[#1a1a1a]', isOn);
                tab.classList.toggle('text-[#8d8d8d]', !isOn);
                tab.setAttribute('aria-selected', isOn ? 'true' : 'false');
            });

            bars.forEach((bar, i) => {
                const a = start + i * span;
                const b = a + span;
                const pct = seg(s, a, b) * 100;
                bar.style.width = `${pct.toFixed(1)}%`;
                bar.style.backgroundColor = i < activeIdx ? '#8fa17f' : '#627e4a';
            });

            copies.forEach((el, i) => {
                const isOn = i === activeIdx;
                el.style.display = isOn ? 'flex' : 'none';
                el.style.opacity = isOn ? '1' : '0';
            });

            visuals.forEach((el, i) => {
                const isOn = i === activeIdx;
                el.style.display = isOn ? 'flex' : 'none';
                el.style.opacity = isOn ? '1' : '0';
            });

            if (picRock) {
                const rz = 1 + 0.045 * seg(s, 0.38, 1);
                picRock.style.transform = `scale(${rz.toFixed(4)})`;
            }
        };

        const tick = (now) => {
            const t = (now - t0) / 1000;
            sT = computeTarget();
            sC += (sT - sC) * 0.14;
            if (Math.abs(sT - sC) < 0.0004) sC = sT;
            render(t, sC);
            raf = t < INTRO || sC !== sT ? requestAnimationFrame(tick) : 0;
        };

        const wake = () => {
            if (!raf) raf = requestAnimationFrame(tick);
        };

        window.addEventListener('scroll', wake, { passive: true });
        window.addEventListener('resize', wake, { passive: true });
        raf = requestAnimationFrame(tick);
    }

    initDesktopLoop();
}

// 4. Accessible Form Validation Enhancement (blur validate, input clear, submit focus first invalid)
function initAccessibleForms() {
    document.querySelectorAll('form[data-enhance-validation]').forEach((form) => {
        const fields = form.querySelectorAll('input, select, textarea');

        fields.forEach((field) => {
            field.addEventListener('blur', () => {
                if (field.value.trim() !== '' || field.hasAttribute('required')) {
                    const valid = field.checkValidity();
                    field.setAttribute('aria-invalid', valid ? 'false' : 'true');
                }
            });

            field.addEventListener('input', () => {
                if (field.getAttribute('aria-invalid') === 'true' && field.checkValidity()) {
                    field.setAttribute('aria-invalid', 'false');
                }
            });
        });

        form.addEventListener('submit', (e) => {
            if (!form.checkValidity()) {
                e.preventDefault();
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.setAttribute('aria-invalid', 'true');
                    firstInvalid.focus();
                }
            }
        });
    });
}

// 5. Gallery Lightbox with Keyboard Arrows
function initGalleryLightbox() {
    const dialog = document.getElementById('gallery-lightbox');
    if (!dialog) return;

    const triggers = Array.from(document.querySelectorAll('[data-gallery-index]'));
    if (!triggers.length) return;

    const imgEl = dialog.querySelector('[data-lb-img]');
    const titleEl = dialog.querySelector('[data-lb-title]');
    const metaEl = dialog.querySelector('[data-lb-meta]');
    const prevBtn = dialog.querySelector('[data-lb-prev]');
    const nextBtn = dialog.querySelector('[data-lb-next]');

    let current = 0;

    const show = (index) => {
        current = (index + triggers.length) % triggers.length;
        const item = triggers[current];
        imgEl.src = item.dataset.galleryImg;
        imgEl.alt = item.dataset.galleryTitle;
        titleEl.textContent = item.dataset.galleryTitle;
        metaEl.textContent = `${item.dataset.galleryCategory} · ${item.dataset.galleryDate} (${current + 1}/${triggers.length})`;
    };

    triggers.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            show(idx);
            dialog.showModal();
        });
    });

    prevBtn?.addEventListener('click', () => show(current - 1));
    nextBtn?.addEventListener('click', () => show(current + 1));

    dialog.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initDialogHelpers();
    initGlobalSearch();
    initScrollStory();
    initAccessibleForms();
    initGalleryLightbox();
});
