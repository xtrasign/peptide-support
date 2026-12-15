(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const coarsePointer = window.matchMedia('(pointer: coarse)').matches;

    function initHeroEntrance() {
        const lines = document.querySelectorAll('.hero .clip-line__inner');
        const reveals = document.querySelectorAll('.hero .reveal-up');
        requestAnimationFrame(() => {
            lines.forEach((el) => el.classList.add('is-ready'));
            reveals.forEach((el) => el.classList.add('is-visible'));
        });
    }

    function initPrismTilt() {
        if (reducedMotion || coarsePointer) return;
        const hero = document.getElementById('hero');
        const tiltEl = document.getElementById('prism-tilt');
        if (!hero || !tiltEl) return;

        let rx = 0;
        let ry = 0;
        let tx = 0;
        let ty = 0;
        let active = false;

        hero.addEventListener('pointermove', (e) => {
            const rect = hero.getBoundingClientRect();
            const nx = (e.clientX - rect.left) / Math.max(1, rect.width) - 0.5;
            const ny = (e.clientY - rect.top) / Math.max(1, rect.height) - 0.5;
            tx = -ny * 10;
            ty = nx * 13;
            if (!active) {
                active = true;
                requestAnimationFrame(loop);
            }
        }, { passive: true });

        hero.addEventListener('pointerleave', () => {
            tx = 0;
            ty = 0;
        }, { passive: true });

        function loop() {
            rx += (tx - rx) * 0.08;
            ry += (ty - ry) * 0.08;
            tiltEl.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
            if (Math.abs(tx - rx) > 0.04 || Math.abs(ty - ry) > 0.04) {
                requestAnimationFrame(loop);
            } else {
                active = false;
            }
        }
    }

    function initSpotlightCards() {
        if (reducedMotion || coarsePointer) return;
        document.querySelectorAll('.spotlight-card').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                card.style.setProperty('--my', `${e.clientY - rect.top}px`);
            }, { passive: true });
        });
    }

    function initScrollReveals() {
        const targets = document.querySelectorAll('.reveal-up:not(.hero .reveal-up), .reveal-mask');
        if (!targets.length) return;

        if (reducedMotion) {
            targets.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -36px 0px' });

        targets.forEach((el) => obs.observe(el));
    }

    function initCounters() {
        const counters = document.querySelectorAll('[data-count-to]');
        if (!counters.length) return;

        function formatVal(val, decimals, suffix) {
            const fixed = decimals > 0 ? val.toFixed(decimals) : Math.round(val).toString();
            const parts = fixed.split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            return parts.join('.') + suffix;
        }

        if (reducedMotion) {
            counters.forEach((el) => {
                el.textContent = formatVal(
                    Number(el.getAttribute('data-count-to')),
                    Number(el.getAttribute('data-count-decimals') || 0),
                    el.getAttribute('data-count-suffix') || ''
                );
            });
            return;
        }

        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                observer.unobserve(el);

                const target = Number(el.getAttribute('data-count-to'));
                const decimals = Number(el.getAttribute('data-count-decimals') || 0);
                const suffix = el.getAttribute('data-count-suffix') || '';
                const start = performance.now();
                const duration = 1200;

                function step(now) {
                    const p = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - p, 4);
                    el.textContent = formatVal(target * eased, decimals, suffix);
                    if (p < 1) requestAnimationFrame(step);
                    else el.textContent = formatVal(target, decimals, suffix);
                }
                requestAnimationFrame(step);
            });
        }, { threshold: 0.3 });

        counters.forEach((el) => obs.observe(el));
    }

    function initHeaderAndScrollRail() {
        const header = document.getElementById('site-header');
        const railBar = document.getElementById('scroll-rail-bar');
        const navRail = document.getElementById('header-nav-rail');
        const indicator = document.getElementById('header-nav-indicator');
        const links = navRail ? Array.from(navRail.querySelectorAll('[data-nav-target]')) : [];
        const sections = links
            .map((a) => ({ link: a, el: document.getElementById(a.getAttribute('data-nav-target')) }))
            .filter((item) => item.el);

        function moveIndicator(activeLink) {
            if (!indicator || !navRail) return;
            if (!activeLink) {
                indicator.style.opacity = '0';
                return;
            }
            const railRect = navRail.getBoundingClientRect();
            const linkRect = activeLink.getBoundingClientRect();
            indicator.style.width = `${linkRect.width}px`;
            indicator.style.transform = `translate3d(${linkRect.left - railRect.left - 4}px, 0, 0)`;
            indicator.style.opacity = '1';
        }

        function onScroll() {
            const y = window.scrollY;
            if (header) header.classList.toggle('is-scrolled', y > 24);

            if (railBar) {
                const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                railBar.style.transform = `scaleX(${Math.min(1, Math.max(0, y / max))})`;
            }

            if (sections.length) {
                let current = links[0] || null;
                const pivot = y + window.innerHeight * 0.34;
                for (const item of sections) {
                    if (item.el.offsetTop <= pivot) current = item.link;
                }
                links.forEach((a) => a.classList.toggle('is-active', a === current));
                moveIndicator(current);
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        requestAnimationFrame(onScroll);
    }

    function initMobileMenu() {
        const toggle = document.getElementById('nav-toggle');
        const drawer = document.getElementById('mobile-drawer');
        if (!toggle || !drawer) return;

        function setOpen(open) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            drawer.hidden = !open;
            document.body.style.overflow = open ? 'hidden' : '';
        }

        toggle.addEventListener('click', () => {
            setOpen(toggle.getAttribute('aria-expanded') !== 'true');
        });

        drawer.querySelectorAll('a').forEach((a) => {
            a.addEventListener('click', () => setOpen(false));
        });

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !drawer.hidden) setOpen(false);
        });
    }

    function initOnboardingPin() {
        const track = document.getElementById('onboarding-pin-track');
        const fill = document.getElementById('onboarding-bar-fill');
        const pctLabel = document.getElementById('onboarding-pct');
        const nameLabel = document.getElementById('onboarding-phase-name');
        const cards = Array.from(document.querySelectorAll('#onboarding-phases .phase-card'));
        const nodes = Array.from(document.querySelectorAll('.capillary-node'));
        if (!track || !cards.length) return;

        let lastActiveIdx = -1;

        function setPhase(activeIdx, continuousPct) {
            if (fill) fill.style.width = `${Math.max(12, Math.min(100, continuousPct))}%`;
            if (pctLabel) pctLabel.textContent = `0${activeIdx + 1} / 0${cards.length}`;

            if (activeIdx !== lastActiveIdx) {
                lastActiveIdx = activeIdx;
                if (nameLabel) {
                    nameLabel.textContent = cards[activeIdx]?.getAttribute('data-phase-title') || '';
                }
            }

            cards.forEach((card, i) => {
                card.classList.toggle('is-active', i === activeIdx);
                card.classList.toggle('is-passed', i < activeIdx);
            });

            nodes.forEach((node, i) => {
                node.classList.toggle('is-active', i === activeIdx);
                node.classList.toggle('is-passed', i < activeIdx);
            });
        }

        function jumpToPhase(idx) {
            if (window.innerWidth >= 1080) {
                const trackTop = window.scrollY + track.getBoundingClientRect().top;
                const scrollable = Math.max(1, track.offsetHeight - window.innerHeight);
                window.scrollTo({ top: trackTop + ((idx + 0.22) / cards.length) * scrollable, behavior: 'smooth' });
            } else {
                setPhase(idx, ((idx + 1) / cards.length) * 100);
            }
        }

        function update() {
            if (window.innerWidth < 1080) {
                if (lastActiveIdx < 0) setPhase(0, 100);
                return;
            }

            const rect = track.getBoundingClientRect();
            const scrollable = Math.max(1, rect.height - window.innerHeight);
            const raw = Math.min(1, Math.max(0, -rect.top / scrollable));
            const idx = Math.min(cards.length - 1, Math.floor(raw * cards.length));
            setPhase(idx, 12 + raw * 88);
        }

        nodes.forEach((btn) => {
            btn.addEventListener('click', () => {
                jumpToPhase(Number(btn.getAttribute('data-phase-jump')));
            });
        });

        cards.forEach((card) => {
            card.addEventListener('click', () => {
                jumpToPhase(Number(card.getAttribute('data-phase-index')));
            });
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    jumpToPhase(Number(card.getAttribute('data-phase-index')));
                }
            });
        });

        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        update();
    }

    function initStackPanel() {
        const panel = document.getElementById('stack-panel');
        const beam = document.getElementById('stack-beam');
        const cols = Array.from(document.querySelectorAll('[data-stack-col]'));
        if (!panel || !cols.length) return;

        let activeIdx = 0;
        let userHovering = false;
        let inView = false;
        let autoTimer = null;

        function positionBeam(col) {
            if (!beam || !col || window.innerWidth < 960) return;
            const panelRect = panel.getBoundingClientRect();
            const colRect = col.getBoundingClientRect();
            beam.style.width = `${colRect.width}px`;
            beam.style.transform = `translate3d(${colRect.left - panelRect.left}px, 0, 0)`;
        }

        function activateCol(idx) {
            activeIdx = idx;
            cols.forEach((col, i) => {
                col.classList.toggle('is-featured-col', i === idx);
            });
            requestAnimationFrame(() => positionBeam(cols[idx]));
            setTimeout(() => positionBeam(cols[idx]), 260);
        }

        cols.forEach((col, i) => {
            col.addEventListener('mouseenter', () => {
                userHovering = true;
                activateCol(i);
            });
            col.addEventListener('focus', () => {
                userHovering = true;
                activateCol(i);
            });
            col.addEventListener('click', () => {
                activateCol(i);
            });
        });

        panel.addEventListener('mouseleave', () => {
            userHovering = false;
        });

        window.addEventListener('resize', () => positionBeam(cols[activeIdx]), { passive: true });

        if (!reducedMotion) {
            const obs = new IntersectionObserver((entries) => {
                inView = entries[0]?.isIntersecting ?? false;
            }, { threshold: 0.25 });
            obs.observe(panel);

            autoTimer = setInterval(() => {
                if (inView && !userHovering && window.innerWidth >= 960) {
                    activateCol((activeIdx + 1) % cols.length);
                }
            }, 3400);
        }

        activateCol(0);
    }

    function initMagneticButtons() {
        if (reducedMotion || coarsePointer) return;
        document.querySelectorAll('.magnetic').forEach((btn) => {
            btn.addEventListener('pointermove', (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = ((e.clientX - rect.left) / rect.width - 0.5) * 7;
                const dy = ((e.clientY - rect.top) / rect.height - 0.5) * 5;
                btn.style.transform = `translate3d(${dx.toFixed(1)}px, ${dy.toFixed(1)}px, 0)`;
            });
            btn.addEventListener('pointerleave', () => {
                btn.style.transform = '';
            });
        });
    }

    function initComplianceDiffs() {
        document.querySelectorAll('[data-diff-card]').forEach((card) => {
            const box = card.querySelector('[data-diff-box]');
            const btns = card.querySelectorAll('[data-diff-mode]');
            if (!box) return;

            btns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const mode = btn.getAttribute('data-diff-mode');
                    btns.forEach((b) => b.classList.toggle('is-active', b === btn));
                    box.classList.toggle('is-bad', mode === 'bad');
                    box.classList.toggle('is-good', mode !== 'bad');
                });
            });
        });
    }

    function initTicketModal() {
        const modal = document.getElementById('ticket-modal');
        const dataEl = document.getElementById('ps-tickets-data');
        if (!modal || !dataEl) return;

        let tickets = [];
        try {
            tickets = JSON.parse(dataEl.textContent || '[]');
        } catch {
            return;
        }
        if (!tickets.length) return;

        let activeIndex = 0;

        const elChan = document.getElementById('modal-channel');
        const elId = document.getElementById('modal-id');
        const elLatency = document.getElementById('modal-latency');
        const elTitle = document.getElementById('modal-ticket-title');
        const elIncoming = document.getElementById('modal-incoming');
        const elAction = document.getElementById('modal-action');
        const elReply = document.getElementById('modal-reply');
        const elOutcome = document.getElementById('modal-outcome');

        function renderTicket(idx) {
            activeIndex = (idx + tickets.length) % tickets.length;
            const t = tickets[activeIndex];
            elChan.textContent = t.channel;
            elId.textContent = `#${t.id}`;
            elLatency.textContent = `${t.latency} · ${t.mode}`;
            elTitle.textContent = t.summary;
            elIncoming.textContent = `"${t.incoming}"`;
            elAction.textContent = t.action;
            elReply.textContent = t.reply;
            elOutcome.textContent = t.outcome;
        }

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-ticket-open]');
            if (!trigger) return;
            const id = trigger.getAttribute('data-ticket-open');
            const found = tickets.findIndex((t) => t.id === id);
            renderTicket(found >= 0 ? found : 0);
            modal.showModal();
        });

        document.getElementById('modal-close')?.addEventListener('click', () => modal.close());
        document.getElementById('modal-prev')?.addEventListener('click', () => renderTicket(activeIndex - 1));
        document.getElementById('modal-next')?.addEventListener('click', () => renderTicket(activeIndex + 1));

        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.close();
        });
    }

    function initFaqAccordion() {
        const items = Array.from(document.querySelectorAll('[data-faq-item]'));
        items.forEach((item) => {
            const btn = item.querySelector('.faq-trigger');
            if (!btn) return;
            btn.addEventListener('click', () => {
                const isOpen = item.classList.contains('is-open');
                items.forEach((other) => {
                    other.classList.remove('is-open');
                    other.querySelector('.faq-trigger')?.setAttribute('aria-expanded', 'false');
                });
                if (!isOpen) {
                    item.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });
    }

    function initCopyChips() {
        document.querySelectorAll('[data-copy]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const text = btn.getAttribute('data-copy') || '';
                try {
                    await navigator.clipboard.writeText(text);
                } catch {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                }
                const orig = btn.textContent;
                btn.textContent = 'Copied';
                setTimeout(() => { btn.textContent = orig; }, 1800);
            });
        });
    }

    function initAuditForm() {
        const form = document.getElementById('audit-form');
        if (!form) return;

        const steps = Array.from(form.querySelectorAll('.form-step'));
        const prevBtn = document.getElementById('form-prev');
        const nextBtn = document.getElementById('form-next');
        const submitBtn = document.getElementById('form-submit');
        const errBox = document.getElementById('form-error');
        const stepCounter = document.getElementById('form-step-counter');
        const stepName = document.getElementById('form-step-name');
        const progressFill = document.getElementById('form-progress-fill');
        const successBox = document.getElementById('form-success');
        const resetBtn = document.getElementById('form-reset');

        const estTier = document.getElementById('est-tier');
        const estDeflection = document.getElementById('est-deflection');
        const estHours = document.getElementById('est-hours');
        const estSla = document.getElementById('est-sla');

        let currentStep = 1;
        const totalSteps = steps.length;

        function updateEstimator() {
            const vol = form.querySelector('input[name="volume"]:checked');
            if (!vol) return;
            if (estTier) estTier.textContent = vol.getAttribute('data-tier') || '';
            if (estDeflection) estDeflection.textContent = vol.getAttribute('data-deflection') || '71%';
            if (estHours) estHours.textContent = vol.getAttribute('data-hours') || '95 hrs';
            if (estSla) estSla.textContent = vol.getAttribute('data-sla') || '< 48s';
        }

        form.querySelectorAll('input[name="volume"]').forEach((r) => {
            r.addEventListener('change', updateEstimator);
        });
        updateEstimator();

        document.querySelectorAll('[data-select-volume]').forEach((cta) => {
            cta.addEventListener('click', () => {
                const key = cta.getAttribute('data-select-volume');
                const radio = form.querySelector(`input[name="volume"][value="${key}"]`);
                if (radio) {
                    radio.checked = true;
                    updateEstimator();
                }
            });
        });

        function showError(msg) {
            if (!errBox) return;
            errBox.textContent = msg;
            errBox.hidden = !msg;
        }

        function setStep(num) {
            currentStep = Math.min(totalSteps, Math.max(1, num));
            showError('');

            steps.forEach((s) => {
                const active = Number(s.getAttribute('data-step')) === currentStep;
                s.classList.toggle('is-active', active);
                if (active && stepName) {
                    stepName.textContent = s.getAttribute('data-step-label') || '';
                }
            });

            if (stepCounter) stepCounter.textContent = `STEP 0${currentStep} OF 0${totalSteps}`;
            if (progressFill) progressFill.style.width = `${(currentStep / totalSteps) * 100}%`;
            if (prevBtn) prevBtn.disabled = currentStep === 1;
            if (nextBtn) nextBtn.hidden = currentStep === totalSteps;
            if (submitBtn) submitBtn.hidden = currentStep !== totalSteps;

            if (currentStep === totalSteps) {
                document.getElementById('intake-name')?.focus();
            }
        }

        function validateStep(stepNum) {
            if (stepNum === 2) {
                const checked = form.querySelectorAll('input[name="channels[]"]:checked');
                if (!checked.length) {
                    showError('Select at least one support workflow so we can size your desk.');
                    return false;
                }
            }
            if (stepNum === totalSteps) {
                const name = document.getElementById('intake-name')?.value.trim() || '';
                const email = document.getElementById('intake-email')?.value.trim() || '';
                const website = document.getElementById('intake-website')?.value.trim() || '';
                if (!name) {
                    showError('Enter your name so our ops lead knows who to address.');
                    return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showError('Enter a valid work email address.');
                    return false;
                }
                if (website.length < 3 || !website.includes('.')) {
                    showError('Enter your website domain (for example, yourbrand.com).');
                    return false;
                }
            }
            return true;
        }

        prevBtn?.addEventListener('click', () => setStep(currentStep - 1));
        nextBtn?.addEventListener('click', () => {
            if (validateStep(currentStep)) setStep(currentStep + 1);
        });

        form.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && currentStep < totalSteps) {
                e.preventDefault();
                if (validateStep(currentStep)) setStep(currentStep + 1);
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!validateStep(totalSteps)) return;

            showError('');
            submitBtn.disabled = true;
            const origLabel = submitBtn.querySelector('.btn__label')?.textContent || 'Request desk audit';
            if (submitBtn.querySelector('.btn__label')) {
                submitBtn.querySelector('.btn__label').textContent = 'Submitting...';
            }

            try {
                const params = new URLSearchParams();
                for (const [key, value] of new FormData(form).entries()) {
                    if (typeof value === 'string') params.append(key, value);
                }
                const res = await fetch(form.getAttribute('action') || '/api/intake', {
                    method: 'POST',
                    body: params,
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const rawText = await res.text();
                let payload = null;
                try {
                    payload = JSON.parse(rawText);
                } catch {
                    payload = null;
                }

                if (!res.ok || !payload || !payload.ok) {
                    showError(payload?.error || `Server responded with status ${res.status}. Email ops@peptidesupport.net directly.`);
                    submitBtn.disabled = false;
                    if (submitBtn.querySelector('.btn__label')) {
                        submitBtn.querySelector('.btn__label').textContent = origLabel;
                    }
                    return;
                }

                form.hidden = true;
                successBox.hidden = false;
                document.getElementById('success-ref').textContent = payload.reference;
                document.getElementById('success-message').textContent = payload.message;

                const metricsDl = document.getElementById('success-metrics');
                metricsDl.innerHTML = `
                    <div><dt>PROJECTED AUTOMATION</dt><dd>${payload.projection.deflection}</dd></div>
                    <div><dt>HOURS RECLAIMED / MO</dt><dd>${payload.projection.hours}</dd></div>
                    <div><dt>TARGET SMS SLA</dt><dd>${payload.projection.sms_sla}</dd></div>
                    <div><dt>HANDOVER WINDOW</dt><dd>${payload.projection.handover}</dd></div>
                `;
            } catch {
                showError('Network error submitting your request. Email ops@peptidesupport.net directly.');
                submitBtn.disabled = false;
                if (submitBtn.querySelector('.btn__label')) {
                    submitBtn.querySelector('.btn__label').textContent = origLabel;
                }
            }
        });

        resetBtn?.addEventListener('click', () => {
            form.reset();
            updateEstimator();
            form.hidden = false;
            successBox.hidden = true;
            submitBtn.disabled = false;
            if (submitBtn.querySelector('.btn__label')) {
                submitBtn.querySelector('.btn__label').textContent = 'Request desk audit';
            }
            setStep(1);
        });
    }

    initHeroEntrance();
    initPrismTilt();
    initSpotlightCards();
    initScrollReveals();
    initCounters();
    initHeaderAndScrollRail();
    initMobileMenu();
    initOnboardingPin();
    initStackPanel();
    initMagneticButtons();
    initComplianceDiffs();
    initTicketModal();
    initFaqAccordion();
    initCopyChips();
    initAuditForm();
})();
