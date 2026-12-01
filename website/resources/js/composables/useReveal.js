// Port of the original page script: scroll reveal with stagger + number counters.
const SELECTOR = 'main h2,main .lead,.card,.step,.prod,.formcard,details,.irow,.arow,.stats>div,.tick li,.badge';

let io = null;

function reducedMotion() {
    return window.matchMedia('(prefers-reduced-motion:reduce)').matches;
}

function countUp(el) {
    const n = Number(el.dataset.n);
    if (Number.isNaN(n)) return;
    if (reducedMotion()) {
        el.textContent = n;
        return;
    }
    let t0 = null;
    const step = (t) => {
        if (!t0) t0 = t;
        const p = Math.min((t - t0) / 1200, 1);
        el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}

/** Mark new elements and observe them; safe to call after every navigation/update. */
export function runReveal() {
    const d = document;
    d.documentElement.classList.add('js');
    d.querySelectorAll(SELECTOR).forEach((e, i) => {
        if (e.closest('.hero') || e.classList.contains('rv')) return;
        e.classList.add('rv');
        e.style.setProperty('--d', (i % 4) * 90 + 'ms');
    });

    const pending = d.querySelectorAll('.rv:not(.in),.cnt:not([data-counted])');
    if (reducedMotion() || !('IntersectionObserver' in window)) {
        pending.forEach((e) => {
            e.classList.add('in');
            if (e.classList.contains('cnt')) {
                e.dataset.counted = '1';
                countUp(e);
            }
        });
        return;
    }

    io ??= new IntersectionObserver(
        (entries) => {
            entries.forEach((x) => {
                if (!x.isIntersecting) return;
                x.target.classList.add('in');
                if (x.target.classList.contains('cnt') && !x.target.dataset.counted) {
                    x.target.dataset.counted = '1';
                    countUp(x.target);
                }
                io.unobserve(x.target);
            });
        },
        { threshold: 0.15 },
    );
    pending.forEach((e) => io.observe(e));
}
