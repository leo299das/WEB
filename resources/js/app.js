import './bootstrap';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ---------------------------------------------------------------------------
// 1. Lenis Smooth Inertial Scrolling + ScrollTrigger Sync
// ---------------------------------------------------------------------------
let lenis = null;
if (!prefersReduced) {
    lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        touchMultiplier: 1.4,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

// Smooth scroll anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
        const id = anchor.getAttribute('href');
        if (!id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        if (lenis) {
            lenis.scrollTo(target, { offset: -72, duration: 1.2 });
        } else {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// ---------------------------------------------------------------------------
// 2. Crisp Opening Preloader + Hero Entrance Choreography
// ---------------------------------------------------------------------------
function runHeroEntrance() {
    const heroLines = document.querySelectorAll('.hero-line-inner');
    const heroFade = document.querySelectorAll('.hero-fade');
    const heroImg = document.querySelector('.hero-bg-img');

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    if (heroImg) {
        tl.fromTo(heroImg, { scale: 1.14 }, { scale: 1.02, duration: 1.5, ease: 'power3.out' }, 0);
    }
    if (heroLines.length) {
        tl.fromTo(
            heroLines,
            { yPercent: 115, opacity: 0 },
            { yPercent: 0, opacity: 1, duration: 1.0, stagger: 0.09 },
            0.12
        );
    }
    if (heroFade.length) {
        tl.fromTo(
            heroFade,
            { y: 24, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.8, stagger: 0.07 },
            0.35
        );
    }
}

const preloader = document.getElementById('dx-preloader');
if (preloader && !prefersReduced && !sessionStorage.getItem('dx_loaded')) {
    sessionStorage.setItem('dx_loaded', '1');
    const counter = { n: 0 };
    const countEl = document.getElementById('dx-preloader-count');
    const barEl = document.getElementById('dx-preloader-bar');

    gsap.timeline()
        .to(counter, {
            n: 100,
            duration: 0.85,
            ease: 'power2.inOut',
            onUpdate: () => {
                const v = Math.round(counter.n);
                if (countEl) countEl.textContent = String(v).padStart(3, '0');
                if (barEl) barEl.style.transform = `scaleX(${v / 100})`;
            },
        })
        .to(preloader, {
            yPercent: -100,
            duration: 0.75,
            ease: 'power4.inOut',
            onComplete: () => preloader.classList.add('is-done'),
        })
        .add(runHeroEntrance, '-=0.45');
} else {
    if (preloader) preloader.classList.add('is-done');
    runHeroEntrance();
}

// ---------------------------------------------------------------------------
// 3. Global Scroll Progress Rail + Navbar Transition + Chapter Indicator
// ---------------------------------------------------------------------------
const progressBar = document.getElementById('scroll-progress-bar');
const navbar = document.getElementById('dx-navbar');
const chapterLabel = document.getElementById('nav-chapter');

window.addEventListener(
    'scroll',
    () => {
        const scrollTop = window.scrollY;
        const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        if (progressBar) {
            progressBar.style.transform = `scaleX(${Math.min(1, scrollTop / maxScroll)})`;
        }
        if (navbar) {
            navbar.classList.toggle('is-scrolled', scrollTop > 40);
        }
    },
    { passive: true }
);

// Update active chapter indicator on scroll
document.querySelectorAll('[data-chapter]').forEach((sec) => {
    ScrollTrigger.create({
        trigger: sec,
        start: 'top 45%',
        end: 'bottom 45%',
        onEnter: () => {
            if (chapterLabel) chapterLabel.textContent = sec.dataset.chapter;
        },
        onEnterBack: () => {
            if (chapterLabel) chapterLabel.textContent = sec.dataset.chapter;
        },
    });
});

// ---------------------------------------------------------------------------
// 4. Hero Parallax & Scroll Reveals
// ---------------------------------------------------------------------------
if (!prefersReduced) {
    // Hero image subtle vertical parallax on scroll
    const heroParallax = document.querySelector('.hero-parallax-wrap');
    if (heroParallax) {
        gsap.to(heroParallax, {
            yPercent: 18,
            ease: 'none',
            scrollTrigger: {
                trigger: '#hero',
                start: 'top top',
                end: 'bottom top',
                scrub: true,
            },
        });
    }

    // Generic scroll-fade-up reveals
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        const delay = parseFloat(el.dataset.delay || '0');
        gsap.from(el, {
            y: 42,
            opacity: 0,
            duration: 0.9,
            delay,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
        });
    });

    // Staggered groups
    document.querySelectorAll('[data-stagger]').forEach((group) => {
        const children = group.querySelectorAll('[data-stagger-item]');
        if (!children.length) return;
        gsap.from(children, {
            y: 36,
            opacity: 0,
            duration: 0.85,
            stagger: 0.08,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: group,
                start: 'top 84%',
                once: true,
            },
        });
    });

    // Editorial image curtain reveals + inner parallax
    document.querySelectorAll('.img-reveal').forEach((wrap) => {
        const img = wrap.querySelector('img');
        gsap.fromTo(
            wrap,
            { clipPath: 'inset(12% 0% 0% 0%)' },
            {
                clipPath: 'inset(0% 0% 0% 0%)',
                duration: 1.05,
                ease: 'power4.out',
                scrollTrigger: {
                    trigger: wrap,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
        if (img && !wrap.classList.contains('no-parallax')) {
            gsap.fromTo(
                img,
                { scale: 1.12, yPercent: -4 },
                {
                    scale: 1.02,
                    yPercent: 4,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: wrap,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: true,
                    },
                }
            );
        }
    });

    // Giant footer wordmark letter-by-letter wave reveal animation
    const footerWordmark = document.getElementById('footer-wordmark');
    if (footerWordmark) {
        const chars = footerWordmark.querySelectorAll('.footer-char');
        if (chars.length) {
            gsap.fromTo(
                chars,
                { yPercent: 105, opacity: 0, rotateX: -35 },
                {
                    yPercent: 0,
                    opacity: 1,
                    rotateX: 0,
                    duration: 0.9,
                    stagger: 0.055,
                    ease: 'power4.out',
                    scrollTrigger: {
                        trigger: footerWordmark,
                        start: 'top 95%',
                        once: true,
                    },
                }
            );
            const dot = footerWordmark.querySelector('.footer-dot');
            if (dot) {
                gsap.to(dot, {
                    scale: 1.18,
                    duration: 1.2,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: 0.9,
                });
            }
        }
    }
}

// ---------------------------------------------------------------------------
// 5. Velocity-Reactive Infinite Marquee
// ---------------------------------------------------------------------------
document.querySelectorAll('[data-marquee]').forEach((track) => {
    const speed = parseFloat(track.dataset.speed || '28');
    const dir = track.dataset.direction === 'right' ? 1 : -1;
    let tween;
    if (dir === 1) {
        gsap.set(track, { xPercent: -50 });
        tween = gsap.to(track, { xPercent: 0, repeat: -1, duration: speed, ease: 'none' });
    } else {
        tween = gsap.to(track, { xPercent: -50, repeat: -1, duration: speed, ease: 'none' });
    }

    if (lenis && !prefersReduced) {
        lenis.on('scroll', ({ velocity }) => {
            const boost = Math.min(4.5, Math.abs(velocity) * 0.08);
            gsap.to(tween, { timeScale: 1 + boost, duration: 0.25, overwrite: true });
            clearTimeout(track._resetTimer);
            track._resetTimer = setTimeout(() => {
                gsap.to(tween, { timeScale: 1, duration: 0.7 });
            }, 140);
        });
    }
});

// ---------------------------------------------------------------------------
// 6. Animated Metric Counters
// ---------------------------------------------------------------------------
document.querySelectorAll('[data-count-to]').forEach((el) => {
    const target = parseFloat(el.dataset.countTo);
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const suffix = el.dataset.suffix || '';
    const state = { val: 0 };

    ScrollTrigger.create({
        trigger: el,
        start: 'top 88%',
        once: true,
        onEnter: () => {
            gsap.to(state, {
                val: target,
                duration: 1.4,
                ease: 'power3.out',
                onUpdate: () => {
                    el.textContent = state.val.toFixed(decimals) + suffix;
                },
            });
        },
    });
});

// ---------------------------------------------------------------------------
// 7. Pinned Horizontal Scrolling — Workforce Intelligence Suite
// ---------------------------------------------------------------------------
const suitePin = document.getElementById('suite-pin-section');
const suiteTrack = document.getElementById('suite-horizontal-track');
const suiteProgress = document.getElementById('suite-progress-fill');

if (suitePin && suiteTrack && !prefersReduced) {
    ScrollTrigger.matchMedia({
        '(min-width: 1024px)': () => {
            const getDistance = () => Math.max(0, suiteTrack.scrollWidth - window.innerWidth + 96);
            gsap.to(suiteTrack, {
                x: () => -getDistance(),
                ease: 'none',
                scrollTrigger: {
                    trigger: suitePin,
                    start: 'top top',
                    end: () => `+=${getDistance() + 300}`,
                    scrub: 1,
                    pin: true,
                    invalidateOnRefresh: true,
                    onUpdate: (self) => {
                        if (suiteProgress) {
                            suiteProgress.style.transform = `scaleX(${self.progress})`;
                        }
                    },
                },
            });
        },
    });
}

// ---------------------------------------------------------------------------
// 8. Sticky Split-Screen Enterprise Services Interactive Switcher
// ---------------------------------------------------------------------------
const serviceRows = document.querySelectorAll('[data-service-row]');
const servicePreviewImg = document.getElementById('service-preview-img');
const servicePreviewIndex = document.getElementById('service-preview-index');
const servicePreviewTitle = document.getElementById('service-preview-title');
const servicePreviewTagline = document.getElementById('service-preview-tagline');
const servicePreviewStack = document.getElementById('service-preview-stack');
const servicePreviewLink = document.getElementById('service-preview-link');

function activateService(row) {
    if (!row || !servicePreviewImg) return;
    serviceRows.forEach((r) => r.classList.remove('is-active'));
    row.classList.add('is-active');

    const imgSrc = row.dataset.image;
    if (servicePreviewImg.getAttribute('src') !== imgSrc) {
        gsap.to(servicePreviewImg, {
            opacity: 0.15,
            scale: 1.05,
            duration: 0.18,
            onComplete: () => {
                servicePreviewImg.setAttribute('src', imgSrc);
                gsap.to(servicePreviewImg, { opacity: 1, scale: 1, duration: 0.45, ease: 'power3.out' });
            },
        });
    }
    if (servicePreviewIndex) servicePreviewIndex.textContent = row.dataset.index;
    if (servicePreviewTitle) servicePreviewTitle.textContent = row.dataset.title;
    if (servicePreviewTagline) servicePreviewTagline.textContent = row.dataset.tagline;
    if (servicePreviewLink) servicePreviewLink.setAttribute('href', row.dataset.url);
    if (servicePreviewStack) {
        const items = JSON.parse(row.dataset.stack || '[]');
        servicePreviewStack.innerHTML = items
            .slice(0, 4)
            .map(
                (t) =>
                    `<span class="border border-white/15 px-2.5 py-1 text-[10px] font-mono-tech uppercase text-white/75">${t}</span>`
            )
            .join('');
    }
}

serviceRows.forEach((row) => {
    row.addEventListener('mouseenter', () => activateService(row));
    row.addEventListener('focus', () => activateService(row));
});

// ---------------------------------------------------------------------------
// 9. Interactive Custom Cursor + Magnetic Buttons
// ---------------------------------------------------------------------------
const cursor = document.getElementById('dx-cursor');
const cursorLabel = document.getElementById('dx-cursor-label');
if (cursor && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const posX = gsap.quickTo(cursor, 'left', { duration: 0.22, ease: 'power3' });
    const posY = gsap.quickTo(cursor, 'top', { duration: 0.22, ease: 'power3' });

    window.addEventListener('mousemove', (e) => {
        cursor.classList.add('is-visible');
        posX(e.clientX);
        posY(e.clientY);
    });
    document.addEventListener('mouseleave', () => cursor.classList.remove('is-visible'));

    document.querySelectorAll('[data-cursor]').forEach((el) => {
        el.addEventListener('mouseenter', () => {
            if (cursorLabel) cursorLabel.textContent = el.dataset.cursor;
            cursor.classList.add('is-labeled');
        });
        el.addEventListener('mouseleave', () => {
            cursor.classList.remove('is-labeled');
        });
    });

    // Magnetic button pull
    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.22;
            const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.22;
            gsap.to(btn, { x: dx, y: dy, duration: 0.3, ease: 'power2.out' });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1, 0.45)' });
        });
    });
}

// ---------------------------------------------------------------------------
// 10. Interactive BPO & AI ROI Estimator
// ---------------------------------------------------------------------------
const roiSeats = document.getElementById('roi-seats');
const roiCost = document.getElementById('roi-cost');
const roiAht = document.getElementById('roi-aht');
const roiCurrency = document.getElementById('roi-currency');

function updateROI() {
    if (!roiSeats || !roiCost || !roiAht) return;
    const seats = parseInt(roiSeats.value, 10);
    const hourlyUsd = parseInt(roiCost.value, 10);
    const ahtPct = parseInt(roiAht.value, 10);
    const isInr = roiCurrency && roiCurrency.value === 'INR';

    const seatsOut = document.getElementById('roi-seats-val');
    const costOut = document.getElementById('roi-cost-val');
    const ahtOut = document.getElementById('roi-aht-val');
    if (seatsOut) seatsOut.textContent = seats.toLocaleString();
    if (costOut) costOut.textContent = isInr ? `₹${(hourlyUsd * 84).toLocaleString()}/hr` : `$${hourlyUsd}/hr`;
    if (ahtOut) ahtOut.textContent = `${ahtPct}%`;

    // Annual operational baseline: seats * hourly * 2080 hrs/yr
    const annualSpend = seats * hourlyUsd * 2080;
    const manplanGain = annualSpend * 0.065;     // Seat & shrinkage optimization
    const daxatrailGain = annualSpend * 0.05;    // Idle/AUX leakage recovery
    const qualdxGain = annualSpend * (ahtPct / 100) * 0.45; // AI QA & deflection efficiency
    const totalUsd = manplanGain + daxatrailGain + qualdxGain;

    const fmt = (usd) => {
        if (isInr) {
            const cr = (usd * 84) / 1e7;
            if (cr >= 1) return `₹${cr.toFixed(2)} Cr`;
            return `₹${Math.round((usd * 84) / 1e5)} L`;
        }
        if (usd >= 1e6) return `$${(usd / 1e6).toFixed(2)}M`;
        return `$${Math.round(usd / 1e3)}K`;
    };

    const setTxt = (id, txt) => {
        const node = document.getElementById(id);
        if (node) node.textContent = txt;
    };
    setTxt('roi-total', fmt(totalUsd));
    setTxt('roi-manplan', fmt(manplanGain));
    setTxt('roi-daxatrail', fmt(daxatrailGain));
    setTxt('roi-qualdx', fmt(qualdxGain));
    setTxt('roi-payback', seats >= 300 ? '3.4 months' : '4.8 months');
}

[roiSeats, roiCost, roiAht, roiCurrency].forEach((el) => {
    if (el) el.addEventListener('input', updateROI);
});
updateROI();

// ---------------------------------------------------------------------------
// 11. Instagram Gallery Filter & Lightbox Modal
// ---------------------------------------------------------------------------
const igButtons = document.querySelectorAll('[data-ig-filter]');
const igItems = document.querySelectorAll('[data-ig-item]');
igButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const cat = btn.dataset.igFilter;
        igButtons.forEach((b) => {
            b.classList.remove('bg-ink', 'text-paper', 'border-ink');
            b.classList.add('border-ink/20', 'text-ink/70');
        });
        btn.classList.add('bg-ink', 'text-paper', 'border-ink');
        btn.classList.remove('border-ink/20', 'text-ink/70');

        igItems.forEach((card) => {
            const match = cat === 'All' || card.dataset.category === cat;
            card.style.display = match ? '' : 'none';
            if (match) {
                gsap.fromTo(card, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.4, ease: 'power2.out' });
            }
        });
    });
});

// Copy Instagram Handle button
document.querySelectorAll('[data-copy-handle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        navigator.clipboard?.writeText('@daxtonitss');
        const original = btn.innerHTML;
        btn.innerHTML = '<span>Copied @daxtonitss</span>';
        setTimeout(() => (btn.innerHTML = original), 1800);
    });
});

// Lightbox Modal
const lightbox = document.getElementById('dx-lightbox');
const lightboxImg = document.getElementById('dx-lightbox-img');
const lightboxCaption = document.getElementById('dx-lightbox-caption');
const lightboxTag = document.getElementById('dx-lightbox-tag');

document.querySelectorAll('[data-lightbox-src]').forEach((el) => {
    el.addEventListener('click', () => {
        if (!lightbox || !lightboxImg) return;
        lightboxImg.src = el.dataset.lightboxSrc;
        if (lightboxCaption) lightboxCaption.textContent = el.dataset.lightboxCaption || '';
        if (lightboxTag) lightboxTag.textContent = el.dataset.lightboxTag || '@daxtonitss';
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        gsap.fromTo(lightbox, { opacity: 0 }, { opacity: 1, duration: 0.25 });
    });
});
document.querySelectorAll('[data-lightbox-close]').forEach((btn) => {
    btn.addEventListener('click', () => {
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
    });
});

// ---------------------------------------------------------------------------
// 12. Mobile Menu Drawer
// ---------------------------------------------------------------------------
const menuOpen = document.getElementById('mobile-menu-open');
const menuClose = document.getElementById('mobile-menu-close');
const mobileDrawer = document.getElementById('mobile-menu-drawer');

if (menuOpen && mobileDrawer) {
    menuOpen.addEventListener('click', () => {
        mobileDrawer.classList.remove('hidden');
        gsap.fromTo(mobileDrawer, { xPercent: 100 }, { xPercent: 0, duration: 0.45, ease: 'power4.out' });
    });
}
if (menuClose && mobileDrawer) {
    menuClose.addEventListener('click', () => {
        gsap.to(mobileDrawer, {
            xPercent: 100,
            duration: 0.35,
            ease: 'power3.in',
            onComplete: () => mobileDrawer.classList.add('hidden'),
        });
    });
}

// ---------------------------------------------------------------------------
// 13. Floating Appi AI Assistant Drawer
// ---------------------------------------------------------------------------
const appiToggle = document.getElementById('appi-toggle');
const appiDrawer = document.getElementById('appi-drawer');
const appiClose = document.getElementById('appi-close');
const appiForm = document.getElementById('appi-form');
const appiInput = document.getElementById('appi-input');
const appiMessages = document.getElementById('appi-messages');

function appendAppiMsg(role, text) {
    if (!appiMessages) return;
    const div = document.createElement('div');
    const safeHtml = text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\*\*(.*?)\*\*/g, '<strong class="font-semibold">$1</strong>')
        .replace(/\n/g, '<br>');

    div.className =
        role === 'user'
            ? 'ml-auto max-w-[85%] bg-ink text-paper px-3.5 py-2.5 text-xs leading-relaxed'
            : 'mr-auto max-w-[90%] bg-white border border-ink/10 text-ink px-3.5 py-2.5 text-xs leading-relaxed';
    div.innerHTML = safeHtml;
    appiMessages.appendChild(div);
    appiMessages.scrollTop = appiMessages.scrollHeight;
}

if (appiToggle && appiDrawer) {
    appiToggle.addEventListener('click', () => {
        const hidden = appiDrawer.classList.contains('hidden');
        if (hidden) {
            appiDrawer.classList.remove('hidden');
            gsap.fromTo(appiDrawer, { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35, ease: 'power3.out' });
        } else {
            appiDrawer.classList.add('hidden');
        }
    });
}
if (appiClose && appiDrawer) {
    appiClose.addEventListener('click', () => appiDrawer.classList.add('hidden'));
}

const appiChipsWrap = document.getElementById('appi-chips');
const appiLeadForm = document.getElementById('appi-lead-form');
let appiLastTopic = 'Appi AI Callback';

function bindAppiChips() {
    document.querySelectorAll('[data-appi-chip]').forEach((chip) => {
        chip.onclick = () => {
            if (!appiInput || !appiForm) return;
            appiInput.value = chip.dataset.appiChip;
            appiForm.dispatchEvent(new Event('submit', { cancelable: true }));
        };
    });
}
bindAppiChips();

if (appiForm && appiInput) {
    appiForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = appiInput.value.trim();
        if (!msg) return;
        appendAppiMsg('user', msg);
        appiInput.value = '';

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const res = await fetch('/api/appi-chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    Accept: 'application/json',
                },
                body: JSON.stringify({ message: msg }),
            });
            const data = await res.json();
            appendAppiMsg('assistant', data.reply || 'Please reach us at contact@daxtonitss.com.');
            if (data.topic) appiLastTopic = data.topic;
            if (data.offer_lead && appiLeadForm) appiLeadForm.classList.remove('hidden');
            if (Array.isArray(data.chips) && appiChipsWrap) {
                appiChipsWrap.innerHTML = data.chips
                    .map(
                        (c) =>
                            `<button type="button" data-appi-chip="${c.replace(/"/g, '&quot;')}" class="rounded-full text-[10px] font-mono-tech border border-ink/15 bg-white px-3 py-1 hover:bg-crimson hover:text-white hover:border-crimson transition">${c}</button>`
                    )
                    .join('');
                bindAppiChips();
            }
        } catch {
            appendAppiMsg('assistant', 'Connection interrupted. Email **contact@daxtonitss.com** or call **+91 92092 77079**.');
        }
    });
}

if (appiLeadForm) {
    appiLeadForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const payload = {
            name: document.getElementById('al-name')?.value || '',
            email: document.getElementById('al-email')?.value || '',
            phone: document.getElementById('al-phone')?.value || '',
            service_interest: appiLastTopic,
        };
        try {
            const res = await fetch('/api/appi-lead', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            appendAppiMsg('assistant', data.message || 'Callback logged!');
            appiLeadForm.reset();
            appiLeadForm.classList.add('hidden');
        } catch {
            appendAppiMsg('assistant', 'Could not send lead. Please use **/contact**.');
        }
    });
}

// ---------------------------------------------------------------------------
// 14. FAQ Accordions & Career Apply Modal
// ---------------------------------------------------------------------------
document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const panel = btn.nextElementSibling;
        const icon = btn.querySelector('[data-faq-icon]');
        if (!panel) return;
        const open = !panel.classList.contains('hidden');
        panel.classList.toggle('hidden', open);
        if (icon) icon.style.transform = open ? 'rotate(0deg)' : 'rotate(45deg)';
    });
});

const careerModal = document.getElementById('career-modal');
const careerRoleInput = document.getElementById('career-role-input');
const careerRoleTitle = document.getElementById('career-role-title');

document.querySelectorAll('[data-apply-role]').forEach((btn) => {
    btn.addEventListener('click', () => {
        if (!careerModal) return;
        if (careerRoleInput) careerRoleInput.value = btn.dataset.applyRole;
        if (careerRoleTitle) careerRoleTitle.textContent = btn.dataset.applyRole;
        careerModal.classList.remove('hidden');
        careerModal.classList.add('flex');
    });
});
document.querySelectorAll('[data-career-close]').forEach((btn) => {
    btn.addEventListener('click', () => {
        if (!careerModal) return;
        careerModal.classList.add('hidden');
        careerModal.classList.remove('flex');
    });
});

// ---------------------------------------------------------------------------
// 15. Live Pune/Satara IST Clock
// ---------------------------------------------------------------------------
const istClock = document.getElementById('ist-clock');
if (istClock) {
    const tick = () => {
        istClock.textContent = new Intl.DateTimeFormat('en-IN', {
            timeZone: 'Asia/Kolkata',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
        }).format(new Date()) + ' IST';
    };
    tick();
    setInterval(tick, 1000);
}
