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
    const timerEl = document.getElementById('console-timer');
    const queryEl = document.getElementById('console-query');
    const stepsEl = document.getElementById('console-steps');
    const lineEl = document.getElementById('console-line');
    const scanEl = document.getElementById('console-scan');
    const waveCanvas = document.getElementById('console-wave-canvas');
    const dots = Array.from(consoleEl.querySelectorAll('[data-feed-index]'));

    const CYCLE_MS = 6400;
    let idx = 0;
    let paused = false;
    let cycleElapsed = 0;
    let lastTick = performance.now();
    let streamRaf = 0;
    let stepTimers = [];
    let waveEnergy = 1;

    // 60fps reactive dual-harmonic oscilloscope waveform
    let waveCtx = null;
    let waveW = 132;
    let waveH = 28;
    if (waveCanvas) {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        waveCanvas.width = waveW * dpr;
        waveCanvas.height = waveH * dpr;
        waveCtx = waveCanvas.getContext('2d');
        if (waveCtx) waveCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function drawWave(now) {
        if (!waveCtx) return;
        const t = now * 0.0042;
        waveEnergy += (0.28 - waveEnergy) * 0.04;

        waveCtx.clearRect(0, 0, waveW, waveH);

        const layers = [
            { color: 'rgba(119, 70, 238, 0.35)', width: 1.1, freq: 0.09, speed: 1.1, amp: 5 + waveEnergy * 6 },
            { color: '#B89CFF', width: 1.6, freq: 0.125, speed: 1.55, amp: 3.5 + waveEnergy * 8.5 },
        ];

        layers.forEach((layer) => {
            waveCtx.beginPath();
            for (let x = 0; x <= waveW; x += 2) {
                const env = Math.sin((x / waveW) * Math.PI);
                const y = waveH * 0.5
                    + Math.sin(x * layer.freq - t * layer.speed) * layer.amp * env
                    + Math.sin(x * layer.freq * 2.1 + t * 0.9) * (layer.amp * 0.35) * env;
                if (x === 0) waveCtx.moveTo(x, y);
                else waveCtx.lineTo(x, y);
            }
            waveCtx.strokeStyle = layer.color;
            waveCtx.lineWidth = layer.width;
            waveCtx.stroke();
        });
    }

    function clearStepTimers() {
        stepTimers.forEach((t) => clearTimeout(t));
        stepTimers = [];
    }

    function showItem(nextIdx, animate) {
        const item = feed[nextIdx];
        if (!item) return;
        idx = nextIdx;
        cycleElapsed = 0;
        clearStepTimers();

        dots.forEach((btn, i) => {
            const active = i === nextIdx;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            const fill = btn.querySelector('.console-dot__fill');
            if (fill) fill.style.transform = active ? 'scaleX(0)' : 'scaleX(0)';
        });

        if (badgeEl) badgeEl.textContent = item.badge;
        if (chanEl) chanEl.textContent = item.channel;

        if (queryEl) {
            queryEl.style.opacity = '0';
            queryEl.style.transform = 'translateY(5px)';
            requestAnimationFrame(() => {
                queryEl.textContent = item.query;
                queryEl.style.opacity = '1';
                queryEl.style.transform = 'translateY(0)';
            });
        }

        if (stepsEl && Array.isArray(item.steps)) {
            stepsEl.innerHTML = item.steps
                .map((txt, sIdx) => `<span class="pipe-chip${animate && !reducedMotion ? '' : ' is-done'}" data-pipe-step="${sIdx}"><span class="pipe-chip__dot" aria-hidden="true"></span><span>${txt}</span></span>`)
                .join('');

            if (animate && !reducedMotion) {
                const chips = Array.from(stepsEl.querySelectorAll('.pipe-chip'));
                chips.forEach((chip, sIdx) => {
                    const tid = setTimeout(() => {
                        chip.classList.add('is-done');
                        waveEnergy = Math.min(1.25, waveEnergy + 0.35);
                    }, 150 + sIdx * 210);
                    stepTimers.push(tid);
                });
            }
        }

        if (streamRaf) {
            cancelAnimationFrame(streamRaf);
            streamRaf = 0;
        }

        if (!animate || reducedMotion) {
            if (lineEl) lineEl.textContent = item.line;
            if (timerEl) timerEl.textContent = item.latency;
            return;
        }

        waveEnergy = 1.15;
        consoleEl.classList.add('is-pulse');
        setTimeout(() => consoleEl.classList.remove('is-pulse'), 280);

        if (scanEl) {
            scanEl.classList.remove('is-sweeping');
            void scanEl.offsetWidth;
            scanEl.classList.add('is-sweeping');
        }

        const full = item.line;
        const targetSec = parseInt(item.latency, 10) || 18;
        const start = performance.now();
        const duration = Math.min(1350, Math.max(760, full.length * 13));

        function step(now) {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 2);
            const chars = Math.max(1, Math.floor(full.length * eased));
            if (lineEl) lineEl.textContent = full.slice(0, chars);
            if (timerEl) timerEl.textContent = `${Math.max(1, Math.round(targetSec * eased))}s`;

            if (p < 1) {
                streamRaf = requestAnimationFrame(step);
            } else {
                if (lineEl) lineEl.textContent = full;
                if (timerEl) timerEl.textContent = item.latency;
                streamRaf = 0;
            }
        }
        streamRaf = requestAnimationFrame(step);
    }

    dots.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = Number(btn.getAttribute('data-feed-index'));
            showItem(target, true);
        });
    });

    consoleEl.addEventListener('mouseenter', () => { paused = true; });
    consoleEl.addEventListener('mouseleave', () => { paused = false; lastTick = performance.now(); });
    consoleEl.addEventListener('focusin', () => { paused = true; });
    consoleEl.addEventListener('focusout', () => { paused = false; lastTick = performance.now(); });

    if (reducedMotion) {
        drawWave(0);
        const activeFill = dots[0]?.querySelector('.console-dot__fill');
        if (activeFill) activeFill.style.transform = 'scaleX(1)';
        return;
    }

    function loop(now) {
        const dt = Math.min(64, Math.max(0, now - lastTick));
        lastTick = now;

        drawWave(now);

        if (!paused) {
            cycleElapsed += dt;
            const pct = Math.min(1, cycleElapsed / CYCLE_MS);
            const activeFill = dots[idx]?.querySelector('.console-dot__fill');
            if (activeFill) activeFill.style.transform = `scaleX(${pct.toFixed(4)})`;

            if (cycleElapsed >= CYCLE_MS) {
                showItem((idx + 1) % feed.length, true);
            }
        }

        requestAnimationFrame(loop);
    }

    requestAnimationFrame(loop);
})();
