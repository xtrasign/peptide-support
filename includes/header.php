<?php
declare(strict_types=1);
$isHome = $isHome ?? true;
?>
<header class="site-header" id="site-header">
    <div class="container site-header__inner">
        <a href="/" class="brand" aria-label="<?= e($site['brand']['name']) ?> Home">
            <?= ps_logo_mark('brand__mark') ?>
            <span class="brand__stack">
                <span class="brand__word"><?= e($site['brand']['wordmark_top']) ?></span>
                <span class="brand__word"><?= e($site['brand']['wordmark_bottom']) ?></span>
            </span>
        </a>

        <?php if ($isHome): ?>
        <nav class="header-nav" aria-label="Primary navigation">
            <div class="header-nav__rail" id="header-nav-rail">
                <span class="header-nav__indicator" id="header-nav-indicator" aria-hidden="true"></span>
                <?php foreach ($site['nav'] as $idx => $item): ?>
                    <a href="<?= e($item['href']) ?>" class="header-nav__link<?= $idx === 0 ? ' is-active' : '' ?>" data-nav-target="<?= e($item['id']) ?>">
                        <span class="header-nav__dot" aria-hidden="true"></span>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
        <?php else: ?>
        <nav class="header-nav" aria-label="Primary navigation">
            <div class="header-nav__rail">
                <a href="/" class="header-nav__link"><span>Overview</span></a>
                <a href="/#pricing" class="header-nav__link"><span>Pricing</span></a>
                <a href="/privacy" class="header-nav__link"><span>Privacy</span></a>
                <a href="/terms" class="header-nav__link"><span>Terms</span></a>
            </div>
        </nav>
        <?php endif; ?>

        <div class="header-actions">
            <a href="<?= $isHome ? '#audit' : '/#audit' ?>" class="btn btn--white btn--pill btn--sm magnetic" id="header-cta">
                <span class="btn__label">Book an audit call</span>
                <?= ps_arrow_icon('btn__arrow') ?>
            </a>
            <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="mobile-drawer" aria-label="Toggle navigation menu">
                <span class="nav-toggle__line"></span>
                <span class="nav-toggle__line"></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-drawer" id="mobile-drawer" hidden>
    <div class="mobile-drawer__inner">
        <nav class="mobile-drawer__links" aria-label="Mobile navigation">
            <?php foreach ($site['nav'] as $item): ?>
                <a href="<?= $isHome ? e($item['href']) : '/' . e($item['href']) ?>" class="mobile-drawer__link">
                    <span><?= e($item['label']) ?></span>
                    <?= ps_arrow_icon('mobile-drawer__arrow') ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="mobile-drawer__footer">
            <a href="<?= $isHome ? '#audit' : '/#audit' ?>" class="btn btn--violet btn--pill btn--full">
                <span class="btn__label">Book a desk audit</span>
                <?= ps_arrow_icon('btn__arrow') ?>
            </a>
            <p class="mobile-drawer__hours"><?= e($site['brand']['hours']) ?></p>
        </div>
    </div>
</div>
