<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
$site = require __DIR__ . '/config/site.php';
require __DIR__ . '/includes/svg.php';

$isHome = false;
$pageTitle = 'Terms & Scope — ' . $site['brand']['name'];
$pageDescription = 'Operational scope, RUO and clinic compliance boundaries, and client ownership terms for PeptideSupport.';
$canonicalPath = '/terms';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="legal-page" id="top">
    <div class="container legal-shell">
        <h1 class="legal-title">Terms &amp; Scope</h1>
        <p class="legal-meta">Effective December 2026 &middot; <?= e($site['brand']['domain']) ?></p>

        <div class="legal-body">
            <h2>1. Scope of Managed Operations</h2>
            <p>PeptideSupport provides automated and specialist-backed email and two-way SMS customer support, including automated order lookups, live carrier track-and-trace linking, third-party COA delivery, and compliant customer Q&amp;A for research peptide vendors and telehealth peptide clinics.</p>

            <h2>2. Strict Non-Medical Boundary</h2>
            <p>PeptideSupport does not practice medicine, prescribe compounds, recommend reconstitution ratios, or advise on human dosing. Research-use-only vendor desks enforce strict non-medical guardrails; telehealth clinic desks resolve non-clinical logistics and route medical questions to licensed clinic staff.</p>

            <h2>3. Client Ownership of Automations</h2>
            <p>All email macros, SMS flows, order-lookup webhooks, COA routing rules, and SOPs constructed inside a client's accounts remain the sole property of the client upon engagement completion or cancellation.</p>

            <h2>4. Month-to-Month Continuity</h2>
            <p>Unless otherwise specified in a multi-brand agreement, managed desks operate month-to-month after the initial 30-day implementation and may be paused or ended with 14 days written notice to <a href="mailto:<?= e($site['brand']['email']) ?>"><?= e($site['brand']['email']) ?></a>.</p>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
