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
    const msgEl = document.getElementById('console-msg');
    const senderEl = document.getElementById('console-sender');
    const queryEl = document.getElementById('console-query');
    const stepsEl = document.getElementById('console-steps');
    const replyBoxEl = document.getElementById('console-reply');
    const replyLabelEl = document.getElementById('console-reply-label');
    const replyStatusEl = document.getElementById('console-reply-status');
    const replySheenEl = document.getElementById('console-reply-sheen');
    const lineEl = document.getElementById('console-line');
    const caretEl = document.getElementById('console-caret');
    const artifactsEl = document.getElementById('console-artifacts');
    const scanEl = document.getElementById('console-scan');
    const countEl = document.getElementById('console-count');
    const waveCanvas = document.getElementById('console-wave-canvas');
    const dots = Array.from(consoleEl.querySelectorAll('[data-feed-index]'));

    const CYCLE_MS = 7400;
    let idx = 0;
    let paused = false;
    let cycleElapsed = 0;
    let lastTick = performance.now();
    let streamRaf = 0;
    let timers = [];
    let waveEnergy = 0.45;

    let waveCtx = null;
    const waveW = 124;
    const waveH = 24;
    if (waveCanvas) {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        waveCanvas.width = waveW * dpr;
        waveCanvas.height = waveH * dpr;
        waveCtx = waveCanvas.getContext('2d');
        if (waveCtx) waveCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function drawWave(now) {
        if (!waveCtx) return;
        const t = now * 0.0044;
        waveEnergy += (0.24 - waveEnergy) * 0.045;

        waveCtx.clearRect(0, 0, waveW, waveH);

        // Subtle center baseline
        waveCtx.beginPath();
        waveCtx.moveTo(0, waveH * 0.5);
        waveCtx.lineTo(waveW, waveH * 0.5);
        waveCtx.strokeStyle = 'rgba(184, 156, 255, 0.14)';
        waveCtx.lineWidth = 1;
        waveCtx.stroke();

        const layers = [
            { color: 'rgba(119, 70, 238, 0.42)', width: 1.15, freq: 0.095, speed: 1.15, amp: 3.5 + waveEnergy * 5.8 },
            { color: '#B89CFF', width: 1.6, freq: 0.13, speed: 1.65, amp: 2.6 + waveEnergy * 7.4 },
        ];

        layers.forEach((layer) => {
            waveCtx.beginPath();
            for (let x = 0; x <= waveW; x += 2) {
                const env = Math.sin((x / waveW) * Math.PI);
                const y = waveH * 0.5
                    + Math.sin(x * layer.freq - t * layer.speed) * layer.amp * env
                    + Math.sin(x * layer.freq * 2.05 + t * 0.95) * (layer.amp * 0.32) * env;
                if (x === 0) waveCtx.moveTo(x, y);
                else waveCtx.lineTo(x, y);
            }
            waveCtx.strokeStyle = layer.color;
            waveCtx.lineWidth = layer.width;
            waveCtx.stroke();
        });
    }

    function clearAllTimers() {
        timers.forEach((tid) => clearTimeout(tid));
        timers = [];
        if (streamRaf) {
            cancelAnimationFrame(streamRaf);
            streamRaf = 0;
        }
    }

    function schedule(fn, delay) {
        const tid = setTimeout(fn, delay);
        timers.push(tid);
        return tid;
    }

    function renderStepsMarkup(steps, doneAll) {
        return steps.map((label, sIdx) => {
            const hasTrack = sIdx < steps.length - 1;
            const cls = doneAll ? 'pipe-node is-done' : 'pipe-node';
            return `
                <div class="${cls}" data-pipe-step="${sIdx}">
                    <div class="pipe-node__top">
                        <span class="pipe-node__orb" aria-hidden="true">
                            <span class="pipe-node__spinner"></span>
                            <svg class="pipe-node__check" viewBox="0 0 12 12" fill="none">
                                <path d="M2.5 6.3L4.9 8.7L9.5 3.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        ${hasTrack ? '<span class="pipe-node__track" aria-hidden="true"><span class="pipe-node__fill"></span></span>' : ''}
                    </div>
                    <span class="pipe-node__label">${escapeHtml(label)}</span>
                </div>
            `;
        }).join('');
    }

    function renderArtifactsMarkup(artifacts, visibleAll) {
        return (artifacts || []).map((txt) => `
            <span class="attach-pill${visibleAll ? ' is-visible' : ''}">
                <span class="attach-pill__dot" aria-hidden="true"></span>
                <span>${escapeHtml(txt)}</span>
            </span>
        `).join('');
    }

    function triggerSheen(el) {
        if (!el) return;
        el.classList.remove('is-sweeping');
        void el.offsetWidth;
        el.classList.add('is-sweeping');
    }

    function showItem(nextIdx, animate) {
        const item = feed[nextIdx];
        if (!item) return;

        idx = nextIdx;
        cycleElapsed = 0;
        clearAllTimers();

        dots.forEach((btn, i) => {
            const active = i === nextIdx;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            const fill = btn.querySelector('.console-dot__fill');
            if (fill) fill.style.transform = active && (!animate || reducedMotion) ? 'scaleX(1)' : 'scaleX(0)';
        });

        if (countEl) {
            countEl.textContent = `0${nextIdx + 1} / 0${feed.length}`;
        }
        if (badgeEl) badgeEl.textContent = item.badge;
        if (chanEl) chanEl.textContent = item.channel;
        if (senderEl) senderEl.textContent = item.sender || `Customer · ${item.id}`;
        if (replyLabelEl) replyLabelEl.textContent = item.reply_label || 'Automated reply';

        // Instant static render for reduced motion or non-animated render
        if (!animate || reducedMotion) {
            if (queryEl) queryEl.textContent = item.query;
            if (stepsEl && Array.isArray(item.steps)) {
                stepsEl.innerHTML = renderStepsMarkup(item.steps, true);
            }
            if (lineEl) {
                lineEl.classList.remove('is-status');
                lineEl.textContent = item.line;
            }
            if (caretEl) caretEl.classList.remove('is-active');
            if (artifactsEl) artifactsEl.innerHTML = renderArtifactsMarkup(item.artifacts, true);
            if (replyBoxEl) {
                replyBoxEl.classList.remove('is-pending');
                replyBoxEl.classList.add('is-ready');
            }
            if (replyStatusEl) {
                replyStatusEl.textContent = 'SENT';
                replyStatusEl.classList.add('is-sent');
            }
            if (timerEl) {
                timerEl.textContent = item.latency;
                timerEl.classList.add('is-done');
            }
            return;
        }

        // Phase 0: Crisp entrance for inbound message + card optical sweep
        waveEnergy = 1.1;
        consoleEl.classList.add('is-pulse');
        schedule(() => consoleEl.classList.remove('is-pulse'), 280);
        triggerSheen(scanEl);

        if (msgEl && queryEl) {
            msgEl.classList.add('is-entering');
            queryEl.textContent = item.query;
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    msgEl.classList.remove('is-entering');
                });
            });
        }

        if (timerEl) {
            timerEl.classList.remove('is-done');
            timerEl.textContent = '01s';
        }

        if (replyBoxEl) {
            replyBoxEl.classList.remove('is-ready');
            replyBoxEl.classList.add('is-pending');
        }
        if (replyStatusEl) {
            replyStatusEl.textContent = 'DRAFTING';
            replyStatusEl.classList.remove('is-sent');
        }
        if (lineEl) {
            lineEl.classList.add('is-status');
            lineEl.textContent = 'Reading incoming thread...';
        }
        if (caretEl) caretEl.classList.add('is-active');
        if (artifactsEl) artifactsEl.innerHTML = renderArtifactsMarkup(item.artifacts, false);

        // Phase 1: Sequenced 3-step pipeline execution (spinner -> drawn checkmark -> glowing connector)
        const steps = Array.isArray(item.steps) ? item.steps : [];
        if (stepsEl) {
            stepsEl.innerHTML = renderStepsMarkup(steps, false);
        }
        const nodes = stepsEl ? Array.from(stepsEl.querySelectorAll('.pipe-node')) : [];
        const targetSec = parseInt(item.latency, 10) || 18;

        const stepInterval = 430;
        const firstStepStart = 120;

        nodes.forEach((node, sIdx) => {
            schedule(() => {
                node.classList.add('is-running');
                waveEnergy = Math.min(1.25, waveEnergy + 0.25);
                if (lineEl) {
                    lineEl.classList.add('is-status');
                    lineEl.textContent = `Running ${steps[sIdx]}...`;
                }
                if (timerEl) {
                    const partial = Math.max(2, Math.round(targetSec * ((sIdx + 1) * 0.22)));
                    timerEl.textContent = `${String(partial).padStart(2, '0')}s`;
                }
            }, firstStepStart + sIdx * stepInterval);

            schedule(() => {
                node.classList.remove('is-running');
                node.classList.add('is-done');
                waveEnergy = Math.min(1.3, waveEnergy + 0.32);
            }, firstStepStart + sIdx * stepInterval + 360);
        });

        // Phase 2: Stream compliant outbound reply smoothly once lookups lock in
        const streamStartDelay = firstStepStart + Math.max(0, nodes.length - 1) * stepInterval + 220;
        schedule(() => {
            if (replyBoxEl) {
                replyBoxEl.classList.remove('is-pending');
                replyBoxEl.classList.add('is-ready');
            }
            if (lineEl) {
                lineEl.classList.remove('is-status');
                lineEl.textContent = '';
            }
            const full = item.line || '';
            const start = performance.now();
            const duration = Math.min(1150, Math.max(680, full.length * 10));
            const startSec = Math.max(3, Math.round(targetSec * 0.65));

            function streamStep(now) {
                const p = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 2);
                const chars = Math.max(1, Math.floor(full.length * eased));
                if (lineEl) lineEl.textContent = full.slice(0, chars);
                if (timerEl) {
                    const sec = Math.round(startSec + (targetSec - startSec) * eased);
                    timerEl.textContent = `${String(sec).padStart(2, '0')}s`;
                }
                waveEnergy = Math.max(waveEnergy, 0.72);

                if (p < 1) {
                    streamRaf = requestAnimationFrame(streamStep);
                } else {
                    if (lineEl) lineEl.textContent = full;
                    if (caretEl) caretEl.classList.remove('is-active');
                    if (timerEl) {
                        timerEl.textContent = item.latency;
                        timerEl.classList.add('is-done');
                    }
                    if (replyStatusEl) {
                        replyStatusEl.textContent = 'SENT';
                        replyStatusEl.classList.add('is-sent');
                    }
                    triggerSheen(replySheenEl);

                    // Phase 3: Pop in attached tracking / COA chips
                    const pills = artifactsEl ? Array.from(artifactsEl.querySelectorAll('.attach-pill')) : [];
                    pills.forEach((pill, pIdx) => {
                        schedule(() => pill.classList.add('is-visible'), 60 + pIdx * 100);
                    });

                    streamRaf = 0;
                }
            }

            streamRaf = requestAnimationFrame(streamStep);
        }, streamStartDelay);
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

    // Play Ticket 1 live resolution immediately after initial paint so hero feels alive on arrival
    schedule(() => showItem(0, true), 320);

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
