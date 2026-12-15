<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed.']);
}

$honeypot = trim((string)($_POST['company_fax'] ?? ''));
if ($honeypot !== '') {
    respond(200, [
        'ok' => true,
        'reference' => '#PS-0000',
        'message' => 'Received.',
        'projection' => [
            'deflection' => '71%',
            'hours' => '95 hrs',
            'sms_sla' => '< 48s',
            'handover' => '14 days',
        ],
    ]);
}

$submittedToken = (string)($_POST['csrf_token'] ?? '');
$sessionToken = csrf_token();
if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    respond(403, ['ok' => false, 'error' => 'Session expired. Reload the page and try again.']);
}

$allowedVolumes = [
    'under_100' => ['label' => 'Up to 100 / mo', 'deflection' => '65%', 'hours' => '14 hrs', 'sms_sla' => '< 60s'],
    '100_300' => ['label' => '100–300 / mo', 'deflection' => '68%', 'hours' => '35 hrs', 'sms_sla' => '< 55s'],
    'under_300' => ['label' => 'Up to 300 / mo', 'deflection' => '68%', 'hours' => '35 hrs', 'sms_sla' => '< 55s'],
    '300_1200' => ['label' => '300–1,200 / mo', 'deflection' => '71%', 'hours' => '95 hrs', 'sms_sla' => '< 48s'],
    '1200_4000' => ['label' => '1,200–4,000 / mo', 'deflection' => '73%', 'hours' => '240 hrs', 'sms_sla' => '< 45s'],
    '4000_plus' => ['label' => '4,000+ / mo', 'deflection' => '75%', 'hours' => '520+ hrs', 'sms_sla' => '< 40s'],
];

$allowedChannels = ['email', 'sms', 'tracking', 'coa'];
$allowedPlatforms = ['woocommerce', 'shopify', 'custom_site', 'clinic_portal'];
$allowedBottlenecks = ['wismo_tracking', 'coa_flood', 'compliance', 'disputes'];

$volume = (string)($_POST['volume'] ?? '300_1200');
if (!isset($allowedVolumes[$volume])) {
    $volume = '300_1200';
}

$rawChannels = $_POST['channels'] ?? [];
$channels = is_array($rawChannels)
    ? array_values(array_intersect($allowedChannels, array_map('strval', $rawChannels)))
    : [];
if (empty($channels)) {
    respond(422, ['ok' => false, 'error' => 'Select at least one support workflow.']);
}

$platform = (string)($_POST['platform'] ?? 'woocommerce');
if (!in_array($platform, $allowedPlatforms, true)) {
    $platform = 'woocommerce';
}

$bottleneck = (string)($_POST['bottleneck'] ?? 'wismo_tracking');
if (!in_array($bottleneck, $allowedBottlenecks, true)) {
    $bottleneck = 'wismo_tracking';
}

$name = trim(strip_tags((string)($_POST['name'] ?? '')));
$email = trim((string)($_POST['email'] ?? ''));
$website = trim(strip_tags((string)($_POST['website'] ?? '')));
$notes = trim(strip_tags((string)($_POST['notes'] ?? '')));

if ($name === '' || mb_strlen($name) > 120) {
    respond(422, ['ok' => false, 'error' => 'Enter your name (up to 120 characters).']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
    respond(422, ['ok' => false, 'error' => 'Enter a valid work email address.']);
}

if ($website === '' || !str_contains($website, '.') || mb_strlen($website) > 180) {
    respond(422, ['ok' => false, 'error' => 'Enter a valid website domain.']);
}

if (mb_strlen($notes) > 400) {
    $notes = mb_substr($notes, 0, 400);
}

$reference = '#PS-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
$projection = $allowedVolumes[$volume];
$projection['handover'] = '14 days';

$record = [
    'reference' => $reference,
    'submitted_at' => gmdate('c'),
    'name' => $name,
    'email' => $email,
    'website' => $website,
    'volume' => $volume,
    'channels' => $channels,
    'platform' => $platform,
    'bottleneck' => $bottleneck,
    'notes' => $notes,
    'ip_hash' => hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'local')),
];

$storageDir = dirname(__DIR__) . '/storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0750, true);
}

$logFile = $storageDir . '/submissions.jsonl';
@file_put_contents(
    $logFile,
    json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);

$firstName = explode(' ', $name)[0] ?: $name;

respond(200, [
    'ok' => true,
    'reference' => $reference,
    'message' => "Thanks, {$firstName}. Our operations lead is reviewing {$website} and will email your Email & SMS automation plan, exact pricing fit, and 14-day setup timeline to {$email} within 4 business hours.",
    'projection' => [
        'deflection' => $projection['deflection'],
        'hours' => $projection['hours'],
        'sms_sla' => $projection['sms_sla'],
        'handover' => $projection['handover'],
    ],
]);
