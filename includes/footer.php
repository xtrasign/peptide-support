<?php
declare(strict_types=1);
$year = date('Y');
?>
<footer class="site-footer" id="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-col--brand">
                <a href="/" class="brand">
                    <?= ps_logo_mark('brand__mark') ?>
                    <span class="brand__stack">
                        <span class="brand__word"><?= e($site['brand']['wordmark_top']) ?></span>
                        <span class="brand__word"><?= e($site['brand']['wordmark_bottom']) ?></span>
                    </span>
                </a>
                <p class="footer-lead">
                    Automated email and two-way SMS support built for peptide vendors and clinics &mdash; live order lookups, track-and-trace links, and instant COA delivery.
                </p>
                <div class="copy-email-row">
                    <span class="copy-email-row__addr"><?= e($site['brand']['email']) ?></span>
                    <button type="button" class="copy-chip" data-copy="<?= e($site['brand']['email']) ?>" id="footer-copy-email">
                        Copy
                    </button>
                </div>
            </div>

            <div class="footer-col">
                <span class="footer-col__title">Operations</span>
                <ul class="footer-links">
                    <li><a href="/#results">Live Ticket Log</a></li>
                    <li><a href="/#how-it-runs">How It Runs</a></li>
                    <li><a href="/#compliance">Guardrails</a></li>
                    <li><a href="/#handover">First 14 Days</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <span class="footer-col__title">Service</span>
                <ul class="footer-links">
                    <li><a href="/#channels">Email &amp; SMS Stack</a></li>
                    <li><a href="/#pricing">Monthly Pricing</a></li>
                    <li><a href="/#faq">Questions</a></li>
                    <li><a href="/#audit">Book an Audit Call</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <span class="footer-col__title">Legal</span>
                <ul class="footer-links">
                    <li><a href="/privacy">Privacy Policy</a></li>
                    <li><a href="/terms">Terms &amp; Scope</a></li>
                    <li><span class="footer-static"><?= e($site['brand']['location']) ?></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-watermark" aria-hidden="true">
            <span class="footer-watermark__word">PEPTIDE SUPPORT</span>
        </div>

        <div class="footer-bottom">
            <p class="footer-disclaimer">
                PeptideSupport provides automated and specialist-backed email and SMS customer support, order tracking assistance, and COA delivery for research-use-only peptide suppliers and licensed telehealth clinics. We never provide medical, clinical, reconstitution, or human-dosing advice.
            </p>
            <div class="footer-meta-bar">
                <span class="footer-copy">&copy; <?= e($year) ?> <?= e($site['brand']['domain']) ?>. All rights reserved.</span>
                <a href="#top" class="back-to-top" id="back-to-top">
                    <span>Back to top</span>
                    <span aria-hidden="true">&uarr;</span>
                </a>
            </div>
        </div>
    </div>
</footer>

<script src="<?= e(asset_url('/assets/js/canvas-engine.js')) ?>" defer></script>
<script src="<?= e(asset_url('/assets/js/triage-theater.js')) ?>" defer></script>
<script src="<?= e(asset_url('/assets/js/main.js')) ?>" defer></script>
</body>
</html>
