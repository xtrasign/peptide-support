<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
$site = require __DIR__ . '/config/site.php';
require __DIR__ . '/includes/svg.php';

$isHome = true;
$pageTitle = 'PeptideSupport — Automated Email & SMS Support for Peptide Brands';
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
                        We automate and manage your email and SMS customer support &mdash; instant order lookups, live track-and-trace links, automated COA PDFs, and compliant answers in under 60 seconds.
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

                        <?php $firstFeed = $site['live_feed'][0]; ?>
                        <div class="inbound-card" id="live-console" aria-live="polite">
                            <div class="inbound-card__beam" aria-hidden="true"></div>
                            <div class="inbound-card__scan" id="console-scan" aria-hidden="true"></div>

                            <div class="inbound-card__inner">
                                <div class="inbound-card__head">
                                    <span class="live-badge">
                                        <span class="live-badge__dot" aria-hidden="true"></span>
                                        <span id="console-badge"><?= e($firstFeed['badge']) ?></span>
                                    </span>
                                    <div class="inbound-card__right-meta">
                                        <span class="inbound-card__chan" id="console-channel"><?= e($firstFeed['channel']) ?></span>
                                        <span class="inbound-card__timer is-done" id="console-timer"><?= e($firstFeed['latency']) ?></span>
                                    </div>
                                </div>

                                <div class="inbound-msg" id="console-msg">
                                    <div class="inbound-msg__meta">
                                        <span class="inbound-msg__sender" id="console-sender"><?= e($firstFeed['sender']) ?></span>
                                        <span class="inbound-msg__dir">INBOUND</span>
                                    </div>
                                    <p class="inbound-card__query" id="console-query"><?= e($firstFeed['query']) ?></p>
                                </div>

                                <div class="pipe-rail" id="console-steps" aria-label="Automated resolution pipeline">
                                    <?php foreach ($firstFeed['steps'] as $sIdx => $stepText): ?>
                                        <div class="pipe-node is-done" data-pipe-step="<?= $sIdx ?>">
                                            <div class="pipe-node__top">
                                                <span class="pipe-node__orb" aria-hidden="true">
                                                    <span class="pipe-node__spinner"></span>
                                                    <svg class="pipe-node__check" viewBox="0 0 12 12" fill="none">
                                                        <path d="M2.5 6.3L4.9 8.7L9.5 3.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                                <?php if ($sIdx < count($firstFeed['steps']) - 1): ?>
                                                    <span class="pipe-node__track" aria-hidden="true">
                                                        <span class="pipe-node__fill"></span>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="pipe-node__label"><?= e($stepText) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="inbound-reply is-ready" id="console-reply">
                                    <div class="inbound-reply__sheen" id="console-reply-sheen" aria-hidden="true"></div>
                                    <div class="inbound-reply__head">
                                        <span class="inbound-reply__label">
                                            <span class="inbound-reply__dot" aria-hidden="true"></span>
                                            <span id="console-reply-label"><?= e($firstFeed['reply_label']) ?></span>
                                        </span>
                                        <span class="inbound-reply__status is-sent" id="console-reply-status">SENT</span>
                                    </div>
                                    <p class="inbound-card__line">
                                        <span id="console-line"><?= e($firstFeed['line']) ?></span><span class="stream-caret" id="console-caret" aria-hidden="true"></span>
                                    </p>
                                    <div class="inbound-attachments" id="console-artifacts">
                                        <?php foreach ($firstFeed['artifacts'] as $artifact): ?>
                                            <span class="attach-pill is-visible">
                                                <span class="attach-pill__dot" aria-hidden="true"></span>
                                                <span><?= e($artifact) ?></span>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="inbound-card__foot">
                                    <div class="inbound-card__nav">
                                        <div class="inbound-card__dots" role="tablist" aria-label="Live inbound examples">
                                            <?php foreach ($site['live_feed'] as $idx => $item): ?>
                                                <button
                                                    type="button"
                                                    role="tab"
                                                    class="console-dot<?= $idx === 0 ? ' is-active' : '' ?>"
                                                    data-feed-index="<?= $idx ?>"
                                                    aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                                                    aria-label="Inspect ticket <?= e($item['id']) ?>"
                                                >
                                                    <span class="console-dot__fill"></span>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                        <span class="inbound-card__count" id="console-count">01 / 0<?= count($site['live_feed']) ?></span>
                                    </div>

                                    <canvas class="inbound-card__wave-canvas" id="console-wave-canvas" width="124" height="24" aria-hidden="true"></canvas>
                                </div>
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
                    Every card below reflects real daily Email and SMS requests we automate and resolve: order lookups, live track-and-trace links, COA PDFs, and compliant customer answers. Click any ticket to inspect the full thread.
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
                        Built for peptide operations where slow tracking answers create disputes and one careless reply puts a merchant account at risk.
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
                    <p>No annual lock-ins. Every email macro, SMS flow, and order-lookup integration stays inside your workspace.</p>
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
                        In standard ecommerce, a slow reply loses one order. In peptides, one reckless dosing text or unanswered tracking email triggers chargebacks and merchant reviews. Toggle each example to compare.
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
                            <span class="handover-readout__label" id="onboarding-phase-name">Audit &amp; Guardrail Lock</span>
                            <span class="handover-readout__pct" id="onboarding-pct">01 / 04</span>
                        </div>
                    </div>

                    <div class="capillary-bar" aria-hidden="true">
                        <span class="capillary-bar__fill" id="onboarding-bar-fill">
                            <span class="capillary-bar__pulse"></span>
                        </span>
                        <div class="capillary-bar__nodes">
                            <?php foreach ($site['onboarding'] as $idx => $phase): ?>
                                <button type="button" class="capillary-node<?= $idx === 0 ? ' is-active' : '' ?>" data-phase-jump="<?= $idx ?>" aria-label="Jump to phase <?= $idx + 1 ?>: <?= e($phase['title']) ?>">
                                    <span class="capillary-node__ring"></span>
                                    <span class="capillary-node__core"></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="phase-grid" id="onboarding-phases">
                        <?php foreach ($site['onboarding'] as $idx => $phase): ?>
                            <article
                                class="phase-card spotlight-card<?= $idx === 0 ? ' is-active' : '' ?>"
                                data-phase-index="<?= $idx ?>"
                                data-phase-title="<?= e($phase['title']) ?>"
                                tabindex="0"
                            >
                                <div class="phase-card__beam" aria-hidden="true"></div>
                                <div class="phase-card__inner">
                                    <div class="phase-card__meta">
                                        <span class="phase-card__day"><?= e($phase['phase']) ?></span>
                                        <span class="phase-card__num">/<?= e($phase['step']) ?></span>
                                    </div>
                                    <h3 class="phase-card__title"><?= e($phase['title']) ?></h3>
                                    <p class="phase-card__summary"><?= e($phase['summary']) ?></p>
                                    <div class="phase-card__meter" aria-hidden="true">
                                        <span class="phase-card__meter-fill"></span>
                                    </div>
                                    <ul class="phase-card__list">
                                        <?php foreach ($phase['deliverables'] as $dIdx => $del): ?>
                                            <li style="--item-i: <?= $dIdx ?>"><?= e($del) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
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
                    <p>Every Friday at 16:00 EST you get four hard numbers in Slack or email &mdash; automation rate, response speed, compliance guardrails triggered, and carrier or packaging issues buyers surfaced.</p>
                </div>
                <div class="weekly-wrap__grid">
                    <?php foreach ($site['weekly_report'] as $item): ?>
                        <div class="weekly-cell spotlight-card">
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
                    Automated Email and Two-Way SMS workflows wired straight into your store, carrier tracking, and COA PDF library &mdash; backed by trained peptide specialists.
                </p>
            </div>

            <div class="stack-panel dot-glow-top reveal-up" id="stack-panel">
                <span class="stack-panel__beam" id="stack-beam" aria-hidden="true"></span>
                <div class="stack-grid" id="stack-grid">
                    <?php foreach ($site['channels'] as $cIdx => $col): ?>
                        <article class="stack-col spotlight-card<?= $cIdx === 0 ? ' is-featured-col' : '' ?>" data-stack-col="<?= $cIdx ?>" tabindex="0">
                            <div class="stack-col__head">
                                <span class="stack-col__idx"><?= e($col['index']) ?></span>
                                <div class="stack-viz stack-viz--<?= e($col['anim']) ?>" aria-hidden="true">
                                    <?php if ($col['anim'] === 'email'): ?>
                                        <span class="viz-bar viz-bar--1"></span>
                                        <span class="viz-bar viz-bar--2"></span>
                                        <span class="viz-bar viz-bar--3"></span>
                                    <?php elseif ($col['anim'] === 'sms'): ?>
                                        <span class="viz-bubble viz-bubble--in"></span>
                                        <span class="viz-bubble viz-bubble--out"></span>
                                        <span class="viz-ripple"></span>
                                    <?php elseif ($col['anim'] === 'tracking'): ?>
                                        <span class="viz-route"></span>
                                        <span class="viz-node viz-node--a"></span>
                                        <span class="viz-node viz-node--b"></span>
                                        <span class="viz-node viz-node--c"></span>
                                        <span class="viz-packet"></span>
                                    <?php elseif ($col['anim'] === 'coa'): ?>
                                        <span class="viz-doc">
                                            <span class="viz-doc__laser"></span>
                                            <span class="viz-doc__check"></span>
                                        </span>
                                    <?php else: ?>
                                        <span class="viz-gate">
                                            <span class="viz-gate__beam"></span>
                                            <span class="viz-gate__core"></span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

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
                    <span class="clip-line"><span class="clip-line__inner">Packages built for</span></span>
                    <span class="clip-line"><span class="clip-line__inner is-dim">every stage.</span></span>
                </h2>
                <p class="section-sub reveal-up">
                    Flat monthly retainers starting for smaller peptide brands at $330/mo and scaling seamlessly to high-volume stores and multi-brand clinic networks. Month-to-month after Day 30.
                </p>
            </div>

            <div class="pricing-grid pricing-grid--four">
                <?php foreach ($site['pricing'] as $idx => $tier): ?>
                    <?php $isWide = !empty($tier['wide']); ?>
                    <article class="price-card spotlight-card<?= $tier['featured'] ? ' is-featured' : '' ?><?= $isWide ? ' price-card--wide' : '' ?> reveal-up" style="--delay: <?= number_format($idx * 0.06, 2) ?>s">
                        <?php if ($isWide): ?>
                            <div class="price-card__wide-main">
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

                                <a
                                    href="#audit"
                                    class="btn btn--ghost btn--pill btn--lg magnetic price-card__wide-cta"
                                    data-select-volume="<?= e($tier['volume_key']) ?>"
                                >
                                    <span class="btn__label"><?= e($tier['cta']) ?></span>
                                    <?= ps_arrow_icon('btn__arrow') ?>
                                </a>
                            </div>

                            <ul class="price-card__list price-card__list--two-col">
                                <?php foreach ($tier['features'] as $feat): ?>
                                    <li>
                                        <span class="price-check" aria-hidden="true"><?= ps_check_icon('ico-check') ?></span>
                                        <span><?= e($feat) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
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
                        <?php endif; ?>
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
                            Complete the 5-step profile and our operations lead will send back your Email &amp; SMS automation ceiling, exact package fit, and 14-day setup plan within 4 business hours.
                        </p>
                    </div>

                    <div class="estimator-box" id="live-estimator" aria-live="polite">
                        <div class="estimator-box__head">
                            <span class="est-label">Live desk projection</span>
                            <span class="est-tier" id="est-tier">300–1,200 / MO</span>
                        </div>
                        <dl class="estimator-box__grid">
                            <div>
                                <dt>Auto-deflected</dt>
                                <dd id="est-deflection">71%</dd>
                            </div>
                            <div>
                                <dt>Hours saved / mo</dt>
                                <dd id="est-hours">95 hrs</dd>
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
                            <h3 class="form-step__q">How many support emails and texts hit your brand each month?</h3>
                            <p class="form-step__hint">Pick the volume tier closest to your current monthly queue.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="under_100" data-deflection="65%" data-hours="14 hrs" data-sla="< 60s" data-tier="UP TO 100 / MO">
                                    <span><strong>Up to 100</strong><small>Basic Desk &middot; $330/mo</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="100_300" data-deflection="68%" data-hours="35 hrs" data-sla="< 55s" data-tier="100–300 / MO">
                                    <span><strong>100 – 300</strong><small>Starter Desk &middot; $690/mo</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="300_1200" checked data-deflection="71%" data-hours="95 hrs" data-sla="< 48s" data-tier="300–1,200 / MO">
                                    <span><strong>300 – 1,200</strong><small>Growth Desk &middot; $1,490/mo</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="volume" value="1200_4000" data-deflection="73%" data-hours="240 hrs" data-sla="< 45s" data-tier="1,200–4,000 / MO">
                                    <span><strong>1,200 – 4,000</strong><small>Scale Desk &middot; $2,900/mo</small></span>
                                </label>
                                <label class="choice-chip choice-chip--full">
                                    <input type="radio" name="volume" value="4000_plus" data-deflection="75%" data-hours="520+ hrs" data-sla="< 40s" data-tier="4,000+ / MO">
                                    <span><strong>4,000+</strong><small>Enterprise Pod &middot; $5,500+/mo</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="2" data-step-label="AUTOMATED WORKFLOWS">
                            <h3 class="form-step__q">Which Email and SMS workflows do you want us to automate?</h3>
                            <p class="form-step__hint">Select everything you want handled by the desk.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="email" checked>
                                    <span><strong>Automated Email Support</strong><small>Gorgias, Zendesk, HelpScout, IMAP</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="sms" checked>
                                    <span><strong>Two-Way SMS Support</strong><small>Twilio, OpenPhone, Postscript, Klaviyo</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="tracking" checked>
                                    <span><strong>Order Lookups &amp; Track-and-Trace</strong><small>Instant live carrier tracking links</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="checkbox" name="channels[]" value="coa" checked>
                                    <span><strong>Automated COA &amp; Q&amp;A</strong><small>Instant lot PDFs &amp; compliant answers</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="3" data-step-label="WEBSITE & STORE STACK">
                            <h3 class="form-step__q">What website or storefront platform are you running?</h3>
                            <p class="form-step__hint">Helps us map exact order lookup and track-and-trace integrations.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="woocommerce" checked>
                                    <span><strong>WooCommerce</strong><small>Order API &amp; carrier tracking hooks</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="shopify">
                                    <span><strong>Shopify / Headless</strong><small>Storefront webhooks &amp; tracking sync</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="custom_site">
                                    <span><strong>Custom-Built Website</strong><small>Custom PHP, React, or REST API hooks</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="platform" value="clinic_portal">
                                    <span><strong>Telehealth / Clinic Portal</strong><small>Refill tracking &amp; RN routing</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="4" data-step-label="PRIMARY BOTTLENECK">
                            <h3 class="form-step__q">What takes up the most time in your inbox right now?</h3>
                            <p class="form-step__hint">Pick the first workflow you want automated in Week 1.</p>
                            <div class="choice-grid">
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="wismo_tracking" checked>
                                    <span><strong>WISMO &amp; Track-and-Trace</strong><small>Constant order status &amp; tracking emails</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="coa_flood">
                                    <span><strong>COA &amp; Lab PDF Requests</strong><small>Manually sending purity certificates</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="compliance">
                                    <span><strong>RUO / Compliance Questions</strong><small>Need strict non-medical reply guardrails</small></span>
                                </label>
                                <label class="choice-chip">
                                    <input type="radio" name="bottleneck" value="disputes">
                                    <span><strong>Slow Replies &amp; Disputes</strong><small>Delayed answers turning into chargebacks</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-step" data-step="5" data-step-label="BRAND CONTACT">
                            <h3 class="form-step__q">Where should we send your custom desk blueprint?</h3>
                            <p class="form-step__hint">One senior ops lead reviews your site and replies within 4 business hours.</p>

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
                                    <label for="intake-website">Website or clinic URL</label>
                                    <input type="text" id="intake-website" name="website" placeholder="yourpeptidebrand.com" required>
                                </div>
                                <div class="field">
                                    <label for="intake-notes">Current email/SMS tools or notes (optional)</label>
                                    <input type="text" id="intake-notes" name="notes" placeholder="e.g. Custom PHP site + Twilio SMS + ShipStation">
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
                <span class="ticket-card__time" id="modal-latency">16s</span>
            </div>
            <button type="button" class="ticket-modal__close" id="modal-close" aria-label="Close transcript">&times;</button>
        </div>

        <h3 class="ticket-modal__title" id="modal-ticket-title">Ticket Transcript</h3>

        <div class="ticket-modal__section">
            <span class="modal-step-tag">Inbound message</span>
            <p id="modal-incoming"></p>
        </div>

        <div class="ticket-modal__section ticket-modal__section--action">
            <span class="modal-step-tag">Automated lookup &amp; execution</span>
            <p id="modal-action"></p>
        </div>

        <div class="ticket-modal__section ticket-modal__section--reply">
            <span class="modal-step-tag">Compliant reply sent</span>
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
