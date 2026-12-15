<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
$site = require __DIR__ . '/config/site.php';
require __DIR__ . '/includes/svg.php';

$isHome = false;
$pageTitle = 'Privacy Policy — ' . $site['brand']['name'];
$pageDescription = 'Data handling, least-privilege workspace access, and privacy practices for PeptideSupport.';
$canonicalPath = '/privacy';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="legal-page" id="top">
    <div class="container legal-shell">
        <h1 class="legal-title">Privacy Policy</h1>
        <p class="legal-meta">Effective December 2026 &middot; <?= e($site['brand']['domain']) ?></p>

        <div class="legal-body">
            <h2>1. Information We Collect</h2>
            <p>When you submit a desk audit request on peptidesupport.net, we collect only the contact and operational details you voluntarily provide: your name, work email, storefront or clinic URL, estimated monthly ticket volume, active email/SMS setup, and optional workflow notes.</p>

            <h2>2. Client Workspace &amp; Customer Data</h2>
            <p>During active managed-support engagements, PeptideSupport operates strictly inside your designated email helpdesk, SMS provider, and read-only order/tracking endpoints under least-privilege role permissions. We never sell, share, or cross-pollinate end-customer records across brands.</p>

            <h2>3. Security &amp; Order Data Isolation</h2>
            <p>Our order lookup, track-and-trace linking, and COA dispatch automations use scoped API tokens limited strictly to fulfillment status and shipment tracking. PeptideSupport never requests or stores full payment card details or bank credentials.</p>

            <h2>4. Retention &amp; Deletion</h2>
            <p>Audit intake records are kept strictly for onboarding correspondence. To request immediate removal or execute a mutual NDA before sharing ticket exports, email <a href="mailto:<?= e($site['brand']['email']) ?>"><?= e($site['brand']['email']) ?></a>.</p>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
