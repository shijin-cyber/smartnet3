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

    // Electrapower UI: Scroll Reveal
    const revealEls = document.querySelectorAll('.ep-reveal');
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
            { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
        );
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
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
