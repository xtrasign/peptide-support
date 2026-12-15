(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initHeroCanvas() {
        const canvas = document.getElementById('hero-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        let width = 0;
        let height = 0;
        let dpr = Math.min(window.devicePixelRatio || 1, 2);
        let running = true;
        let rafId = 0;

        const pointer = { x: 0, y: 0, tx: 0, ty: 0 };

        function resize() {
            const rect = canvas.getBoundingClientRect();
            width = Math.max(1, rect.width);
            height = Math.max(1, rect.height);
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.round(width * dpr);
            canvas.height = Math.round(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        window.addEventListener('resize', resize, { passive: true });
        resize();

        window.addEventListener('pointermove', (e) => {
            pointer.tx = (e.clientX / Math.max(1, window.innerWidth) - 0.5) * 2;
            pointer.ty = (e.clientY / Math.max(1, window.innerHeight) - 0.5) * 2;
        }, { passive: true });

        const observer = new IntersectionObserver((entries) => {
            running = entries[0]?.isIntersecting ?? true;
            if (running && !reducedMotion && !rafId) {
                rafId = requestAnimationFrame(render);
            }
        }, { threshold: 0.02 });
        observer.observe(canvas);

        function drawRing(cx, cy, rx, ry, rot, baseStroke, arcStart, arcLen, glowStroke, beacon) {
            ctx.save();
            ctx.translate(cx, cy);
            ctx.rotate(rot);

            ctx.beginPath();
            ctx.ellipse(0, 0, rx, ry, 0, 0, Math.PI * 2);
            ctx.strokeStyle = baseStroke;
            ctx.lineWidth = 1;
            ctx.stroke();

            if (glowStroke) {
                ctx.beginPath();
                ctx.ellipse(0, 0, rx, ry, 0, arcStart, arcStart + arcLen);
                ctx.strokeStyle = glowStroke;
                ctx.lineWidth = 1.45;
                ctx.stroke();

                if (beacon) {
                    const angle = arcStart + arcLen;
                    const px = Math.cos(angle) * rx;
                    const py = Math.sin(angle) * ry;
                    ctx.beginPath();
                    ctx.arc(px, py, 6, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(184, 156, 255, 0.22)';
                    ctx.fill();

                    ctx.beginPath();
                    ctx.arc(px, py, 2.2, 0, Math.PI * 2);
                    ctx.fillStyle = '#E4D8FF';
                    ctx.fill();
                }
            }
            ctx.restore();
        }

        function render(now) {
            rafId = 0;
            const t = (now || 0) * 0.001;

            pointer.x += (pointer.tx - pointer.x) * 0.045;
            pointer.y += (pointer.ty - pointer.y) * 0.045;

            ctx.clearRect(0, 0, width, height);

            const isDesktop = width >= 960;
            const cx = width * (isDesktop ? 0.72 : 0.5) + pointer.x * 16;
            const cy = height * (isDesktop ? 0.43 : 0.56) + pointer.y * 12;
            const unit = Math.min(width, height) * (isDesktop ? 0.42 : 0.52);

            const glow = ctx.createRadialGradient(cx, cy, unit * 0.04, cx, cy, unit * 1.15);
            glow.addColorStop(0, 'rgba(98, 50, 216, 0.20)');
            glow.addColorStop(0.48, 'rgba(62, 26, 148, 0.08)');
            glow.addColorStop(1, 'rgba(7, 6, 11, 0)');
            ctx.fillStyle = glow;
            ctx.fillRect(0, 0, width, height);

            drawRing(
                cx, cy, unit * 1.18, unit * 1.18, 0,
                'rgba(184, 156, 255, 0.075)',
                t * 0.18, 0.9,
                'rgba(184, 156, 255, 0.26)', true
            );

            drawRing(
                cx, cy, unit * 0.88, unit * 0.88, 0,
                'rgba(184, 156, 255, 0.11)',
                -t * 0.24 + 1.9, 1.15,
                'rgba(147, 102, 255, 0.42)', true
            );

            drawRing(
                cx, cy, unit * 0.96, unit * 0.44, -0.34,
                'rgba(184, 156, 255, 0.08)',
                t * 0.34 + 0.5, 0.85,
                'rgba(211, 194, 255, 0.44)', false
            );

            drawRing(
                cx, cy, unit * 1.48, unit * 1.48, 0,
                'rgba(255, 255, 255, 0.032)',
                t * 0.09 + 3.6, 0.65,
                'rgba(119, 70, 238, 0.18)', false
            );

            if (running && !reducedMotion) {
                rafId = requestAnimationFrame(render);
            }
        }

        render(0);
    }

    function initAmbientCanvases() {
        document.querySelectorAll('[data-ambient-canvas]').forEach((canvas) => {
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            let width = 0;
            let height = 0;
            let running = false;
            let rafId = 0;

            function resize() {
                const rect = canvas.getBoundingClientRect();
                width = Math.max(1, rect.width);
                height = Math.max(1, rect.height);
                const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
                canvas.width = Math.round(width * dpr);
                canvas.height = Math.round(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }

            window.addEventListener('resize', resize, { passive: true });
            resize();

            function draw(now) {
                rafId = 0;
                const t = (now || 0) * 0.00045;
                ctx.clearRect(0, 0, width, height);

                const mode = canvas.getAttribute('data-ambient-canvas');
                const cx = mode === 'compliance' ? width * 0.18 : width * 0.82;
                const cy = height * 0.45;
                const r = Math.min(width, 920) * 0.42;

                const pool = ctx.createRadialGradient(cx, cy, 10, cx, cy, r * 1.25);
                pool.addColorStop(0, 'rgba(98, 50, 216, 0.12)');
                pool.addColorStop(1, 'rgba(7, 6, 11, 0)');
                ctx.fillStyle = pool;
                ctx.fillRect(0, 0, width, height);

                for (let i = 0; i < 3; i++) {
                    const s = 0.66 + i * 0.28;
                    ctx.save();
                    ctx.translate(cx, cy);
                    ctx.rotate(i * 0.34 - 0.18);

                    ctx.beginPath();
                    ctx.ellipse(0, 0, r * s, r * s * 0.52, 0, 0, Math.PI * 2);
                    ctx.strokeStyle = 'rgba(184, 156, 255, 0.05)';
                    ctx.lineWidth = 1;
                    ctx.stroke();

                    const start = t * (i % 2 === 0 ? 0.55 : -0.38) + i * 2.1;
                    ctx.beginPath();
                    ctx.ellipse(0, 0, r * s, r * s * 0.52, 0, start, start + 0.85);
                    ctx.strokeStyle = 'rgba(184, 156, 255, 0.24)';
                    ctx.lineWidth = 1.25;
                    ctx.stroke();
                    ctx.restore();
                }

                if (running && !reducedMotion) {
                    rafId = requestAnimationFrame(draw);
                }
            }

            const obs = new IntersectionObserver((entries) => {
                running = entries[0]?.isIntersecting ?? false;
                if (running && !reducedMotion && !rafId) {
                    rafId = requestAnimationFrame(draw);
                }
            }, { threshold: 0.01 });
            obs.observe(canvas);
            draw(0);
        });
    }

    initHeroCanvas();
    initAmbientCanvases();
})();
