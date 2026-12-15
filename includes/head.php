<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? ($site['brand']['name'] . ' — ' . $site['brand']['tagline']);
$pageDescription = $pageDescription ?? $site['brand']['description'];
$canonicalPath = $canonicalPath ?? '/';
$canonicalUrl = rtrim($site['brand']['url'], '/') . $canonicalPath;

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $site['brand']['name'],
    'url' => $site['brand']['url'],
    'email' => $site['brand']['email'],
    'description' => $site['brand']['description'],
    'areaServed' => ['US', 'CA', 'EU', 'UK'],
    'serviceType' => 'Outsourced Customer Support & Automation for Peptide Brands',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#07060B">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['brand']['name']) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36' fill='none'%3E%3Crect width='36' height='36' rx='8' fill='%2307060B'/%3E%3Cpolygon points='18,4 30,18 18,32 6,18' fill='%235B2BB5' stroke='%23B89CFF' stroke-width='1.5'/%3E%3C/svg%3E">

    <link rel="preload" href="/assets/fonts/vend-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/azeret-mono-latin.woff2" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="<?= e(asset_url('/assets/css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('/assets/css/site.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('/assets/css/motion.css')) ?>">

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="ps-body">
    <div class="scroll-rail" aria-hidden="true"><span class="scroll-rail__bar" id="scroll-rail-bar"></span></div>
