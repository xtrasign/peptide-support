<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
$site = require __DIR__ . '/config/site.php';
require __DIR__ . '/includes/svg.php';

$isHome = true;
$pageTitle = 'PeptideSupport — Support Built for Peptide Brands';
$pageDescription = $site['brand']['description'];
$canonicalPath = '/';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

$allTickets = array_merge($site['ticket_stream']['row1'], $site['ticket_stream']['row2']);
?>

<main id="top">
    <section class="hero" id="hero">
        <canvas class="hero__canvas" id="hero-canvas" aria-hidden="true"></canvas>

        <div class="container hero__stage">
            <div class="hero__grid">
                <div class="hero__copy">
                    <h1 class="hero__title">
                        <span class="clip-line"><span class="clip-line__inner" style="--delay: 0.05s">Support built for</span></span>
                        <span class="clip-line"><span class="clip-line__inner" style="--delay: 0.14s">peptide brands.</span></span>
                    </h1>

                    <p class="hero__lede reveal-up" style="--delay: 0.24s">
                        We run and automate your email, SMS, and text support desk for research vendors and peptide clinics &mdash; under 60s replies, zero compliance slips.
                    </p>

                    <div class="hero__action-row reveal-up" style="--delay: 0.34s">
                        <a href="#audit" class="btn btn--violet btn--pill btn--lg magnetic" id="hero-cta-audit">
                            <span class="btn__label">Book a desk audit</span>
                            <?= ps_arrow_icon('btn__arrow') ?>
                        </a>

                        <div class="hero__tags" aria-label="Core capabilities">
                            <?php foreach ($site['hero_tags'] as $tag): ?>
                                <span class="hero-tag"><?= e($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="hero__visual reveal-up" style="--delay: 0.18s">
                    <div class="prism-stage" id="prism-stage">
                        <div class="prism-frame" id="prism-tilt">
                            <img
                                src="/assets/plates/prism-plate.png"
                                alt="Faceted obsidian crystal prism illuminated by violet orbital rings"
                                class="prism-plate"
                                width="1152"
                                height="864"
                                fetchpriority="high"
                            >
                        </div>

                        <div class="inbound-card" id="live-console" aria-live="polite">
                            <div class="inbound-card__head">
                                <span class="live-badge">
                                    <span class="live-badge__dot" aria-hidden="true"></span>
                                    <span id="console-badge"><?= e($site['live_feed'][0]['badge']) ?></span>
                                </span>
                                <span class="inbound-card__chan" id="console-channel"><?= e($site['live_feed'][0]['channel']) ?></span>
                            </div>

                            <p class="inbound-card__line" id="console-line"><?= e($site['live_feed'][0]['line']) ?></p>

                            <div class="inbound-card__foot">
                                <div class="inbound-card__dots" role="tablist" aria-label="Live inbound examples">
                                    <?php foreach ($site['live_feed'] as $idx => $item): ?>
                                        <button
                                            type="button"
                                            role="tab"
                                            class="console-dot<?= $idx === 0 ? ' is-active' : '' ?>"
                                            data-feed-index="<?= $idx ?>"
                                            aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                                            aria-label="Inspect ticket <?= e($item['id']) ?>"
                                        ></button>
                                    <?php endforeach; ?>
                                </div>

                                <svg class="inbound-card__wave" id="console-wave" viewBox="0 0 112 22" fill="none" aria-hidden="true">
                                    <path class="wave-bg" d="M2 15C14 15 18 11 28 13C38 15 44 6 54 11C64 16 74 4 86 9C96 13 102 10 110 12" stroke="rgba(184,156,255,0.22)" stroke-width="1.2"/>
                                    <path class="wave-fg" id="console-wave-path" d="M2 15C14 15 18 11 28 13C38 15 44 6 54 11C64 16 74 4 86 9C96 13 102 10 110 12" stroke="#B89CFF" stroke-width="1.45" stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-metrics" id="ledger">
            <div class="container">
                <dl class="metrics-grid">
                    <?php foreach ($site['kpis'] as $idx => $kpi): ?>
                        <div class="metric-cell reveal-up" style="--delay: <?= number_format(0.28 + $idx * 0.06, 2) ?>s">
                            <dd class="metric-cell__value<?= $kpi['accent'] ? ' is-accent' : '' ?>"
                                data-count-to="<?= e($kpi['value']) ?>"
                                data-count-suffix="<?= e($kpi['suffix']) ?>"
                                data-count-decimals="<?= (int)$kpi['decimals'] ?>">
                                <?= e($kpi['value']) . e($kpi['suffix']) ?>
                            </dd>
                            <dt class="metric-cell__label"><?= e($kpi['label']) ?></dt>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>
    </section>

    <section class="section section--results" id="results">
        <div class="container">
            <div class="section-head section-head--split">
                <h2 class="section-title reveal-mask">
                    <span class="clip-line"><span class="clip-line__inner">Real tickets.</span></span>
                    <span class="clip-line"><span class="clip-line__inner is-dim">Sub-minute turnaround.</span></span>
                </h2>
                <p class="section-sub reveal-up">
                    Every resolution below reflects a daily pattern across our research peptide vendor and telehealth clinic desks. Select any card to read the inbound message, automated actions, and exact reply sent.
                </p>
            </div>
        </div>

        <div class="marquee-shell" aria-label="Live ticket resolutions">
            <div class="marquee-row marquee-row--left">
                <div class="marquee-track">
                    <?php for ($dup = 0; $dup < 2; $dup++): ?>
                        <?php foreach ($site['ticket_stream']['row1'] as $ticket): ?>
                            <button
                                type="button"
                                class="ticket-card spotlight-card"
                                data-ticket-open="<?= e($ticket['id']) ?>"
                                <?= $dup === 1 ? 'tabindex="-1" aria-hidden="true"' : '' ?>
                            >
                                <div class="ticket-card__top">
                                    <span class="ticket-card__channel"><?= e($ticket['channel']) ?></span>
                                    <span class="ticket-card__cat"><?= e($ticket['category']) ?></span>
                                    <span class="ticket-card__time"><?= e($ticket['latency']) ?></span>
                                </div>
                                <p class="ticket-card__summary"><?= e($ticket['summary']) ?></p>
                                <div class="ticket-card__foot">
                                    <span class="ticket-card__meta">#<?= e($ticket['id']) ?> &middot; <?= e($ticket['mode']) ?></span>
                                    <span class="ticket-card__inspect">Inspect &rarr;</span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="marquee-row marquee-row--right">
                <div class="marquee-track">
                    <?php for ($dup = 0; $dup < 2; $dup++): ?>
                        <?php foreach ($site['ticket_stream']['row2'] as $ticket): ?>
                            <button
                                type="button"
                                class="ticket-card spotlight-card"
                                data-ticket-open="<?= e($ticket['id']) ?>"
                                <?= $dup === 1 ? 'tabindex="-1" aria-hidden="true"' : '' ?>
                            >
                                <div class="ticket-card__top">
                                    <span class="ticket-card__channel"><?= e($ticket['channel']) ?></span>
                                    <span class="ticket-card__cat"><?= e($ticket['category']) ?></span>
                                    <span class="ticket-card__time"><?= e($ticket['latency']) ?></span>
                                </div>
                                <p class="ticket-card__summary"><?= e($ticket['summary']) ?></p>
                                <div class="ticket-card__foot">
                                    <span class="ticket-card__meta">#<?= e($ticket['id']) ?> &middot; <?= e($ticket['mode']) ?></span>
                                    <span class="ticket-card__inspect">Inspect &rarr;</span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--model" id="how-it-runs">
        <div class="container">
            <div class="model-intro">
                <div class="model-intro__copy">
                    <h2 class="section-title reveal-mask">
                        <span class="clip-line"><span class="clip-line__inner">Four operating rules</span></span>
                        <span class="clip-line"><span class="clip-line__inner is-dim">every desk enforces.</span></span>
                    </h2>
                    <p class="section-sub reveal-up">
                        Built for high-velocity peptide operations where one missed billing inquiry creates a dispute and one careless message puts a merchant account at risk.
                    </p>
                </div>

                <div class="model-intro__plate reveal-up">
                    <img
                        src="/assets/plates/vial-routing.png"
                        alt="Frosted smoked-glass lyophilized peptide vial surrounded by luminous violet orbital signal paths"
                        class="feature-plate"
                        width="1152"
                        height="864"
                        decoding="async"
                    >
                </div>
            </div>

            <div class="commitments">
                <?php foreach ($site['commitments'] as $idx => $item): ?>
                    <article class="commitment spotlight-card reveal-up" style="--delay: <?= number_format($idx * 0.06, 2) ?>s">
                        <div class="commitment__head">
                            <span class="commitment__num"><?= e($item['num']) ?></span>
                            <span class="commitment__check" aria-hidden="true"><?= ps_check_icon('ico-check') ?></span>
                        </div>
                        <h3 class="commitment__title"><?= e($item['title']) ?></h3>
                        <p class="commitment__body"><?= e($item['body']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="compare-wrap reveal-up">
                <div class="compare-wrap__head">
                    <h3 class="compare-wrap__title">PeptideSupport compared with the standard setup</h3>
                </div>

                <div class="compare-scroll">
                    <table class="compare-table">
                        <thead>
                            <tr>
                                <th scope="col">Capability</th>
                                <th scope="col" class="is-featured"><?= e($site['comparison']['columns'][0]) ?></th>
                                <th scope="col"><?= e($site['comparison']['columns'][1]) ?></th>
                                <th scope="col"><?= e($site['comparison']['columns'][2]) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($site['comparison']['rows'] as $row): ?>
                                <tr>
                                    <th scope="row"><?= e($row['metric']) ?></th>
                                    <td class="is-featured">
                                        <span class="compare-check" aria-hidden="true"><?= ps_check_icon('ico-check') ?></span>
                                        <span><?= e($row['us']) ?></span>
                                    </td>
                                    <td><?= e($row['va']) ?></td>
                                    <td><?= e($row['inhouse']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="compare-wrap__foot">
                    <p>No annual lock-ins. Every macro, Twilio flow, and compliance playbook stays inside your workspace.</p>
                    <a href="#audit" class="btn btn--white btn--pill btn--sm magnetic">
                        <span class="btn__label">Book an audit call</span>
                        <?= ps_arrow_icon('btn__arrow') ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--compliance" id="compliance">
        <canvas class="ambient-canvas" data-ambient-canvas="compliance" aria-hidden="true"></canvas>

        <div class="container">
            <div class="sticky-split">
                <div class="sticky-split__left">
                    <h2 class="section-title reveal-mask">
                        <span class="clip-line"><span class="clip-line__inner">Three ways sloppy</span></span>
                        <span class="clip-line"><span class="clip-line__inner is-dim">support breaks a</span></span>
                        <span class="clip-line"><span class="clip-line__inner is-dim">peptide brand.</span></span>
                    </h2>
                    <p class="section-sub reveal-up">
                        In standard ecommerce, a clumsy reply loses one order. In peptides, one reckless dosing text or ignored billing inquiry freezes merchant payouts. Toggle each transcript to compare.
                    </p>
                    <div class="shield-plate-wrap reveal-up">
                        <img
                            src="/assets/plates/guardrail-shield.png"
                            alt="Three interlocking smoked-obsidian hexagonal optical shields refracting an ultraviolet compliance beam"
                            class="feature-plate"
                            width="1152"
                            height="864"
                            decoding="async"
                        >
                    </div>
                </div>

                <div class="sticky-split__right">
                    <?php foreach ($site['risks'] as $idx => $risk): ?>
                        <article class="risk-row reveal-up" data-diff-card>
                            <div class="risk-row__bar">
                                <div class="diff-toggle" role="group" aria-label="Compare PeptideSupport output against typical desk">
                                    <button type="button" class="diff-toggle__btn is-active" data-diff-mode="good">PeptideSupport</button>
                                    <button type="button" class="diff-toggle__btn" data-diff-mode="bad">Typical Desk</button>
                                </div>
                            </div>
                            <h3 class="risk-row__title"><?= e($risk['title']) ?></h3>
                            <p class="risk-row__body"><?= e($risk['body']) ?></p>

                            <div class="diff-box is-good" data-diff-box>
                                <div class="diff-box__panel diff-box__panel--good">
                                    <span class="diff-box__tag diff-box__tag--good"><?= e($risk['good_label']) ?></span>
                                    <p><?= e($risk['good_text']) ?></p>
                                </div>
                                <div class="diff-box__panel diff-box__panel--bad">
                                    <span class="diff-box__tag diff-box__tag--bad"><?= e($risk['bad_label']) ?></span>
                                    <p><?= e($risk['bad_text']) ?></p>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--handover" id="handover">
        <div class="pin-track" id="onboarding-pin-track">
            <div class="pin-stage">
                <div class="container">
                    <div class="handover-head">
                        <h2 class="section-title reveal-mask">
                            <span class="clip-line"><span class="clip-line__inner">The first <span class="is-dim">14 days</span></span></span>
                        </h2>
                        <div class="handover-readout">
                            <span class="handover-readout__pct" id="onboarding-pct">01 / 04</span>
                        </div>
                    </div>

                    <div class="capillary-bar" aria-hidden="true">
                        <span class="capillary-bar__fill" id="onboarding-bar-fill"></span>
                        <div class="capillary-bar__nodes">
                            <?php foreach ($site['onboarding'] as $idx => $phase): ?>
                                <button type="button" class="capillary-node<?= $idx === 0 ? ' is-active' : '' ?>" data-phase-jump="<?= $idx ?>" aria-label="Phase <?= $idx + 1 ?>">
                                    <span></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="phase-grid" id="onboarding-phases">
                        <?php foreach ($site['onboarding'] as $idx => $phase): ?>
                            <article class="phase-card<?= $idx === 0 ? ' is-active' : '' ?>" data-phase-index="<?= $idx ?>">
                                <div class="phase-card__meta">
                                    <span class="phase-card__day"><?= e($phase['phase']) ?></span>
                                    <span class="phase-card__num">/<?= e($phase['step']) ?></span>
                                </div>
                                <h3 class="phase-card__title"><?= e($phase['title']) ?></h3>
                                <p class="phase-card__summary"><?= e($phase['summary']) ?></p>
                                <ul class="phase-card__list">
                                    <?php foreach ($phase['deliverables'] as $del): ?>
                                        <li><?= e($del) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="weekly-wrap reveal-up">
                <div class="weekly-wrap__left">
                    <h3 class="weekly-wrap__title">The Friday update</h3>
                    <p>Every Friday at 16:00 EST you get four hard numbers in Slack or your inbox. No fluff decks &mdash; just deflection, SLA speed, disputes stopped, and fulfillment bugs buyers surfaced.</p>
                </div>
                <div class="weekly-wrap__grid">
                    <?php foreach ($site['weekly_report'] as $item): ?>
                        <div class="weekly-cell">
                            <span class="weekly-cell__tag"><?= e($item['label']) ?></span>
                            <h4><?= e($item['title']) ?></h4>
                            <p><?= e($item['detail']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--channels" id="channels">
        <div class="container">
            <div class="section-head section-head--split">
                <h2 class="section-title reveal-mask">
                    <span class="clip-line"><span class="clip-line__inner">Everything inside</span></span>
                    <span class="clip-line"><span class="clip-line__inner is-dim">the desk.</span></span>
                </h2>
                <p class="section-sub reveal-up">
                    Engineered automation paired with trained peptide specialists operating across every text-based channel as one cohesive queue.
                </p>
            </div>

            <div class="stack-panel dot-glow-top reveal-up">
                <div class="stack-grid">
                    <?php foreach ($site['channels'] as $col): ?>
                        <article class="stack-col spotlight-card">
                            <span class="stack-col__idx"><?= e($col['index']) ?></span>
                            <h3 class="stack-col__title"><?= e($col['title']) ?></h3>
                            <p class="stack-col__summary"><?= e($col['summary']) ?></p>
                            <ul class="stack-col__specs">
                                <?php foreach ($col['specs'] as $spec): ?>
                                    <li><?= e($spec) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--pricing" id="pricing">
        <div class="container">
            <div class="section-head section-head--split">
                <h2 class="section-title reveal-mask">
                    <span class="clip-line"><span class="clip-line__inner">Straight monthly</span></span>
                    <span class="clip-line"><span class="clip-line__inner is-dim">pricing.</span></span>
                </h2>
                <p class="section-sub reveal-up">
                    Flat monthly retainers covering full automation engineering, compliance filtering, and 7-day managed support. Month-to-month after Day 30.
                </p>
            </div>

            <div class="pricing-grid">
                <?php foreach ($site['pricing'] as $idx => $tier): ?>
                    <article class="price-card spotlight-card<?= $tier['featured'] ? ' is-featured' : '' ?> reveal-up" style="--delay: <?= number_format($idx * 0.08, 2) ?>s">
                        <div class="price-card__head">
                            <h3 class="price-card__name"><?= e($tier['name']) ?></h3>
                            <?php if (!empty($tier['badge'])): ?>
                                <span class="price-card__badge"><?= e($tier['badge']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="price-card__figure">
                            <span class="price-card__amount"><?= e($tier['price']) ?></span>
                            <span class="price-card__cadence"><?= e($tier['cadence']) ?></span>
                        </div>
                        <p class="price-card__vol"><?= e($tier['volume_label']) ?></p>
                        <p class="price-card__summary"><?= e($tier['summary']) ?></p>

                        <ul class="price-card__list">
                            <?php foreach ($tier['features'] as $feat): ?>
                                <li>
                                    <span class="price-check" aria-hidden="true"><?= ps_check_icon('ico-check') ?></span>
                                    <span><?= e($feat) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <a
                            href="#audit"
                            class="btn <?= $tier['featured'] ? 'btn--violet' : 'btn--ghost' ?> btn--pill btn--full magnetic"
                            data-select-volume="<?= e($tier['volume_key']) ?>"
                        >
                            <span class="btn__label"><?= e($tier['cta']) ?></span>
                            <?= ps_arrow_icon('btn__arrow') ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--faq" id="faq">
        <div class="container">
            <div class="faq-shell dot-glow-top reveal-up">
                <h2 class="section-title faq-shell__title">
                    Questions <span class="is-dim">before the call</span>
                </h2>

                <div class="faq-list" id="faq-accordion">
                    <?php foreach ($site['faqs'] as $idx => $faq): ?>
                        <div class="faq-item<?= $idx === 0 ? ' is-open' : '' ?>" data-faq-item>
                            <button
                                type="button"
                                class="faq-trigger"
                                id="faq-trigger-<?= $idx ?>"
                                aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                                aria-controls="faq-panel-<?= $idx ?>"
                            >
                                <span class="faq-trigger__q"><?= e($faq['q']) ?></span>
                                <span class="faq-trigger__icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-panel" id="faq-panel-<?= $idx ?>" role="region" aria-labelledby="faq-trigger-<?= $idx ?>">
                                <div class="faq-panel__inner">
                                    <p><?= e($faq['a']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--audit" id="audit">
        <canvas class="ambient-canvas" data-ambient-canvas="audit" aria-hidden="true"></canvas>

        <div class="container">
            <div class="audit-grid">
                <aside class="audit-summary dot-glow-top reveal-up">
                    <div>
                        <h2 class="audit-summary__title">
                            Book a <span class="is-dim">desk audit</span>
                        </h2>
                        <p class="audit-summary__lead">
                            Complete the 5-step intake and our senior operations lead will send back your automation ceiling, exact pricing fit, and 14-day takeover plan within 4 business hours.
                        </p>
                    </div>

                    <div class="estimator-box" id="live-estimator" aria-live="polite">
                        <div class="estimator-box__head">
                            <span class="est-label">Live desk projection</span>
                            <span class="est-tier" id="est-tier">1,000–3,000 / MO</span>
                        </div>
                        <dl class="estimator-box__grid">
                            <div>
                                <dt>Auto-deflected</dt>
                                <dd id="est-deflection">68%</dd>
                            </div>
                            <div>
                                <dt>Hours saved / mo</dt>
                                <dd id="est-hours">145 hrs</dd>
                            </div>
                            <div>
                                <dt>Target SMS SLA</dt>
                                <dd id="est-sla">&lt; 48s</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="audit-direct">
                        <span class="audit-direct__label">Prefer direct email?</span>
                        <div class="copy-email-row">
                            <span class="copy-email-row__addr"><?= e($site['brand']['email']) ?></span>
                            <button type="button" class="copy-chip" data-copy="<?= e($site['brand']['email']) ?>" id="audit-copy-email">
                                Copy
                            </button>
                        </div>
                    </div>
                </aside>

                <div class="audit-form-shell reveal-up">
                    <div class="audit-progress">
                        <div class="audit-progress__meta">
                            <span id="form-step-counter">STEP 01 OF 05</span>
                            <span id="form-step-name">TICKET VOLUME</span>
                        </div>
                        <div class="audit-progress__track">
                            <span class="audit-progress__fill" id="form-progress-fill"></span>
                        </div>
                    </div>

                    <form id="audit-form" action="/api/intake" method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="text" name="company_fax" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <div class="form-step is-active" data-step="1" data-step-label="TICKET VOLUME">
                            <h3 class="form-step__q">How many support inquiries hit your brand each month?</h3>
                            <p class="form-step__hint">Include email, SMS replies, web chat, and order or patient DMs combined.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="under_1000" data-deflection="64%" data-hours="65 hrs" data-sla="< 55s" data-tier="400–1,000 / MO">
                                    <span><strong>400 – 1,000</strong><small>Growth Desk · $2,800/mo</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="1000_3000" checked data-deflection="68%" data-hours="145 hrs" data-sla="< 48s" data-tier="1,000–3,000 / MO">
                                    <span><strong>1,000 – 3,000</strong><small>Growth / Scale fit</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="3000_10000" data-deflection="71%" data-hours="340 hrs" data-sla="< 45s" data-tier="3,000–10,000 / MO">
                                    <span><strong>3,000 – 10,000</strong><small>Scale Desk · $4,900/mo</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="10000_plus" data-deflection="74%" data-hours="680+ hrs" data-sla="< 40s" data-tier="10,000+ / MO">
                                    <span><strong>10,000+</strong><small>Multi-Brand Pod · $8,500+/mo</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="2" data-step-label="ACTIVE CHANNELS">
                            <h3 class="form-step__q">Which channels do you want managed and automated?</h3>
                            <p class="form-step__hint">Select every channel open today or channels you want switched on.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="email" checked>
                                    <span><strong>Email Support</strong><small>Gorgias, Zendesk, Front, IMAP</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="sms" checked>
                                    <span><strong>Two-Way SMS &amp; MMS</strong><small>Twilio, OpenPhone, Postscript</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="chat">
                                    <span><strong>Live Web Chat</strong><small>Checkout &amp; patient portal rescue</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="whatsapp">
                                    <span><strong>WhatsApp / Telegram</strong><small>Direct VIP &amp; wholesale concierge</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="3" data-step-label="COMMERCE & CLINIC STACK">
                            <h3 class="form-step__q">What storefront or clinic platform are you running?</h3>
                            <p class="form-step__hint">Helps us map exact webhook, fulfillment, and compliance requirements.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="woocommerce" checked>
                                    <span><strong>WooCommerce</strong><small>High-risk MID / Zelle / Crypto</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="shopify">
                                    <span><strong>Shopify / Headless</strong><small>3rd-party gateway + ShipStation</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="custom">
                                    <span><strong>Telehealth / EHR Portal</strong><small>Compounding pharmacy &amp; refills</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="multi">
                                    <span><strong>Multi-Storefront</strong><small>2+ brands sharing one 3PL</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="4" data-step-label="PRIMARY BOTTLENECK">
                            <h3 class="form-step__q">What is hurting your support queue most right now?</h3>
                            <p class="form-step__hint">Pick the first problem you want eliminated during Week 1.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="disputes" checked>
                                    <span><strong>Chargebacks &amp; Descriptors</strong><small>Slow replies triggering bank disputes</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="compliance">
                                    <span><strong>RUO / Clinical Compliance</strong><small>Need airtight non-medical guardrails</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="payments">
                                    <span><strong>Zelle / eCheck / Crypto Lag</strong><small>Manual payment matching backlog</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="wismo_coa">
                                    <span><strong>WISMO, Refills &amp; COA Flood</strong><small>Repetitive tracking &amp; lab PDF requests</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="5" data-step-label="BRAND CONTACT">
                            <h3 class="form-step__q">Where should we send your custom desk blueprint?</h3>
                            <p class="form-step__hint">One senior ops lead reviews your storefront and replies within 4 business hours.</p>

                            <div class="field-stack">
                                <div class="field">
                                    <label for="intake-name">Your name</label>
                                    <input type="text" id="intake-name" name="name" placeholder="Alex Mercer" required autocomplete="name">
                                </div>
                                <div class="field">
                                    <label for="intake-email">Work email</label>
                                    <input type="email" id="intake-email" name="email" placeholder="alex@yourpeptidebrand.com" required autocomplete="email">
                                </div>
                                <div class="field">
                                    <label for="intake-website">Storefront or clinic URL</label>
                                    <input type="text" id="intake-website" name="website" placeholder="yourpeptidebrand.com" required>
                                </div>
                                <div class="field">
                                    <label for="intake-notes">Current helpdesk or notes (optional)</label>
                                    <input type="text" id="intake-notes" name="notes" placeholder="e.g. Gorgias + ShipStation + Twilio SMS">
                                </div>
                            </div>
                        </div>

                        <div class="form-error" id="form-error" role="alert" hidden></div>

                        <div class="form-controls" id="form-controls">
                            <button type="button" class="btn btn--ghost btn--pill btn--sm" id="form-prev" disabled>
                                &larr; Back
                            </button>
                            <div class="form-controls__right">
                                <span class="form-kbd">ENTER &crarr;</span>
                                <button type="button" class="btn btn--violet btn--pill btn--sm" id="form-next">
                                    <span class="btn__label">Next</span>
                                    <?= ps_arrow_icon('btn__arrow') ?>
                                </button>
                                <button type="submit" class="btn btn--violet btn--pill btn--sm" id="form-submit" hidden>
                                    <span class="btn__label">Request desk audit</span>
                                    <?= ps_arrow_icon('btn__arrow') ?>
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="form-success" id="form-success" hidden>
                        <div class="form-success__badge">
                            <span class="live-badge__dot" aria-hidden="true"></span>
                            <span>AUDIT QUEUED &middot; REFERENCE <span id="success-ref">#PS-0000</span></span>
                        </div>
                        <h3 class="form-success__title">Your desk audit is logged.</h3>
                        <p class="form-success__copy" id="success-message"></p>
                        <dl class="form-success__metrics" id="success-metrics"></dl>
                        <button type="button" class="btn btn--ghost btn--pill btn--sm" id="form-reset">Submit another brand</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<dialog class="ticket-modal" id="ticket-modal" aria-labelledby="modal-ticket-title">
    <div class="ticket-modal__sheet">
        <div class="ticket-modal__head">
            <div class="ticket-modal__ids">
                <span class="ticket-card__channel" id="modal-channel">SMS</span>
                <span class="ticket-card__meta" id="modal-id">#PS-9104</span>
                <span class="ticket-card__time" id="modal-latency">29s</span>
            </div>
            <button type="button" class="ticket-modal__close" id="modal-close" aria-label="Close transcript">&times;</button>
        </div>

        <h3 class="ticket-modal__title" id="modal-ticket-title">Ticket Transcript</h3>

        <div class="ticket-modal__section">
            <span class="modal-step-tag">Inbound message</span>
            <p id="modal-incoming"></p>
        </div>

        <div class="ticket-modal__section ticket-modal__section--action">
            <span class="modal-step-tag">Automation &amp; specialist execution</span>
            <p id="modal-action"></p>
        </div>

        <div class="ticket-modal__section ticket-modal__section--reply">
            <span class="modal-step-tag">Compliant reply dispatched</span>
            <p id="modal-reply"></p>
        </div>

        <div class="ticket-modal__foot">
            <span class="ticket-modal__outcome" id="modal-outcome"></span>
            <div class="ticket-modal__nav">
                <button type="button" class="btn btn--ghost btn--pill btn--sm" id="modal-prev">&larr; Prev</button>
                <button type="button" class="btn btn--ghost btn--pill btn--sm" id="modal-next">Next &rarr;</button>
            </div>
        </div>
    </div>
</dialog>

<script type="application/json" id="ps-live-feed-data"><?= json_encode($site['live_feed'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="ps-tickets-data"><?= json_encode($allTickets, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
