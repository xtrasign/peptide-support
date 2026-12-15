(() => {
    const dataEl = document.getElementById('ps-live-feed-data');
    const consoleEl = document.getElementById('live-console');
    if (!dataEl || !consoleEl) return;

    let feed = [];
    try {
        feed = JSON.parse(dataEl.textContent || '[]');
    } catch {
        return;
    }
    if (!feed.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const badgeEl = document.getElementById('console-badge');
    const chanEl = document.getElementById('console-channel');
    const lineEl = document.getElementById('console-line');
    const wavePath = document.getElementById('console-wave-path');
    const dots = Array.from(consoleEl.querySelectorAll('[data-feed-index]'));

    let idx = 0;
    let paused = false;
    let streamRaf = 0;
    let timer = null;

    function triggerWave() {
        if (!wavePath || reducedMotion) return;
        wavePath.classList.remove('is-pulsing');
        void wavePath.getBoundingClientRect();
        wavePath.classList.add('is-pulsing');
    }

    function showItem(nextIdx, animate) {
        const item = feed[nextIdx];
        if (!item) return;
        idx = nextIdx;

        dots.forEach((btn, i) => {
            const active = i === nextIdx;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        if (badgeEl) badgeEl.textContent = item.badge;
        if (chanEl) chanEl.textContent = item.channel;

        if (streamRaf) {
            cancelAnimationFrame(streamRaf);
            streamRaf = 0;
        }

        triggerWave();

        if (!animate || reducedMotion || !lineEl) {
            if (lineEl) lineEl.textContent = item.line;
            return;
        }

        const full = item.line;
        const start = performance.now();
        const duration = Math.min(1300, Math.max(680, full.length * 14));

        function step(now) {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 2);
            const chars = Math.max(1, Math.floor(full.length * eased));
            lineEl.textContent = full.slice(0, chars);
            if (p < 1) {
                streamRaf = requestAnimationFrame(step);
            } else {
                lineEl.textContent = full;
                streamRaf = 0;
            }
        }
        streamRaf = requestAnimationFrame(step);
    }

    function scheduleNext() {
        clearTimeout(timer);
        if (reducedMotion) return;
        timer = setTimeout(() => {
            if (!paused) {
                showItem((idx + 1) % feed.length, true);
            }
            scheduleNext();
        }, 5600);
    }

    dots.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = Number(btn.getAttribute('data-feed-index'));
            showItem(target, true);
            scheduleNext();
        });
    });

    consoleEl.addEventListener('mouseenter', () => { paused = true; });
    consoleEl.addEventListener('mouseleave', () => { paused = false; });
    consoleEl.addEventListener('focusin', () => { paused = true; });
    consoleEl.addEventListener('focusout', () => { paused = false; });

    scheduleNext();
})();
