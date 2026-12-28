import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Admin KPI Count-Up
    document.querySelectorAll('[data-count-up]').forEach((el) => {
        const target = parseInt(el.getAttribute('data-count-up'), 10);
        if (Number.isNaN(target) || target <= 0) return;
        const duration = 650;
        const startTime = performance.now();
        el.textContent = '0';
        const tick = (now) => {
            const p = Math.min((now - startTime) / duration, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toString();
            if (p < 1) requestAnimationFrame(tick); else el.textContent = target.toString();
        };
        requestAnimationFrame(tick);
    });

    // Auto-dismiss admin toast
    const toast = document.getElementById('adminSuccessToast');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-8px)';
            setTimeout(() => toast.remove(), 350);
        }, 5000);
    }

    // Cmd+K command palette
    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (typeof window.toggleCommandPalette === 'function') window.toggleCommandPalette();
        }
        if (e.key === 'Escape' && typeof window.toggleCommandPalette === 'function') {
            window.toggleCommandPalette(false);
        }
    });

    // Smartnet UI: Top Scroll Progress Bar, Sticky Header Elevation, Back-to-Top & Hero Parallax
    const scrollProgress = document.getElementById('epScrollProgress');
    const epHeader = document.getElementById('epHeader');
    const backToTop = document.getElementById('epBackToTop');
    const parallaxEls = document.querySelectorAll('[data-hw-parallax]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (scrollProgress || epHeader || backToTop || parallaxEls.length) {
        let ticking = false;
        const updateScrollUI = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            if (scrollProgress) {
                const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
                const progress = Math.min(Math.max(scrollTop / maxScroll, 0), 1);
                scrollProgress.style.transform = `scaleX(${progress.toFixed(4)})`;
            }
            if (epHeader) {
                epHeader.classList.toggle('is-scrolled', scrollTop > 20);
            }
            if (backToTop) {
                const show = scrollTop > 420;
                backToTop.classList.toggle('opacity-0', !show);
                backToTop.classList.toggle('translate-y-3', !show);
                backToTop.classList.toggle('pointer-events-none', !show);
            }
            if (parallaxEls.length && !reduceMotion && scrollTop < window.innerHeight * 1.2) {
                const offset = (scrollTop * 0.14).toFixed(1);
                parallaxEls.forEach((el) => {
                    el.style.transform = `translate3d(0, ${offset}px, 0)`;
                });
            }
            ticking = false;
        };
        window.addEventListener('scroll', () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(updateScrollUI);
            }
        }, { passive: true });
        updateScrollUI();
    }
    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Halwill UI: Scroll Reveal (Up / Left / Right / Scale / Thick Horizontal Bars)
    const revealEls = document.querySelectorAll('.ep-reveal, .ep-reveal-left, .ep-reveal-right, .ep-reveal-scale, .hw-bar:not(.hw-bar-hero)');
    if (revealEls.length > 0 && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
        );
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Smartnet UI: Cursor-Follow Spotlight Glow on Dark Feature Cards
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.ep-spotlight-card').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--spot-x', `${e.clientX - rect.left}px`);
                card.style.setProperty('--spot-y', `${e.clientY - rect.top}px`);
            });
        });
    }

    // Electrapower UI: Formatted Stats Count-Up
    const statEls = document.querySelectorAll('[data-ep-count]');
    if (statEls.length > 0 && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const animateStat = (el) => {
            const raw = (el.getAttribute('data-ep-count') || '').trim();
            if (raw.includes('/')) return;
            const m = raw.match(/^([^\d]*)(\d+(?:\.\d+)?)(.*)$/);
            if (!m) return;
            const [, prefix, numStr, suffix] = m;
            const target = parseFloat(numStr);
            const decimals = numStr.includes('.') ? numStr.split('.')[1].length : 0;
            const start = performance.now();
            const dur = 900;
            const tick = (now) => {
                const p = Math.min((now - start) / dur, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = `${prefix}${(target * eased).toFixed(decimals)}${suffix}`;
                if (p < 1) requestAnimationFrame(tick); else el.textContent = raw;
            };
            requestAnimationFrame(tick);
        };
        const statIo = new IntersectionObserver(
            (entries) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) {
                        animateStat(e.target);
                        statIo.unobserve(e.target);
                    }
                });
            },
            { threshold: 0.35 }
        );
        statEls.forEach((el) => statIo.observe(el));
    }
});
