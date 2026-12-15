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
            'deflection' => '68%',
            'hours' => '145 hrs',
            'sms_sla' => '< 50s',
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
    'under_1000' => ['label' => '400–1,000 / mo', 'deflection' => '64%', 'hours' => '65 hrs', 'sms_sla' => '< 55s'],
    '1000_3000' => ['label' => '1,000–3,000 / mo', 'deflection' => '68%', 'hours' => '145 hrs', 'sms_sla' => '< 48s'],
    '3000_10000' => ['label' => '3,000–10,000 / mo', 'deflection' => '71%', 'hours' => '340 hrs', 'sms_sla' => '< 45s'],
    '10000_plus' => ['label' => '10,000+ / mo', 'deflection' => '74%', 'hours' => '680+ hrs', 'sms_sla' => '< 40s'],
];

$allowedChannels = ['email', 'sms', 'chat', 'whatsapp'];
$allowedPlatforms = ['woocommerce', 'shopify', 'custom', 'multi'];
$allowedBottlenecks = ['disputes', 'compliance', 'payments', 'wismo_coa'];

$volume = (string)($_POST['volume'] ?? '1000_3000');
if (!isset($allowedVolumes[$volume])) {
    $volume = '1000_3000';
}

$rawChannels = $_POST['channels'] ?? [];
$channels = is_array($rawChannels)
    ? array_values(array_intersect($allowedChannels, array_map('strval', $rawChannels)))
    : [];
if (empty($channels)) {
    respond(422, ['ok' => false, 'error' => 'Select at least one support channel.']);
}

$platform = (string)($_POST['platform'] ?? 'woocommerce');
if (!in_array($platform, $allowedPlatforms, true)) {
    $platform = 'woocommerce';
}

$bottleneck = (string)($_POST['bottleneck'] ?? 'disputes');
if (!in_array($bottleneck, $allowedBottlenecks, true)) {
    $bottleneck = 'disputes';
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
    respond(422, ['ok' => false, 'error' => 'Enter a valid storefront domain.']);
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
    'message' => "Thanks, {$firstName}. Our operations lead is reviewing {$website} and will email your automation ceiling, exact pricing fit, and 14-day takeover plan to {$email} within 4 business hours.",
    'projection' => [
        'deflection' => $projection['deflection'],
        'hours' => $projection['hours'],
        'sms_sla' => $projection['sms_sla'],
        'handover' => $projection['handover'],
    ],
]);
