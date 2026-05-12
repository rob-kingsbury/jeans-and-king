<?php
// CLI: php bin/sync-tour-dates.php
// Pulls tour rows from the configured Google Sheet and writes data/tour-dates.json.

declare(strict_types=1);

require_once __DIR__ . '/../lib/google-jwt.php';

$configPath = __DIR__ . '/../config.php';
if (!is_file($configPath)) {
    fwrite(STDERR, "Missing config.php. Copy config.example.php → config.php and fill in.\n");
    exit(2);
}
$cfg = require $configPath;

try {
    $token = jk_get_google_access_token($cfg['service_account_path']);
    $rows  = jk_fetch_sheet_values($token, $cfg['sheet_id'], $cfg['sheet_range']);
} catch (Throwable $e) {
    fwrite(STDERR, "Sync failed: " . $e->getMessage() . "\n");
    exit(1);
}

if (count($rows) < 2) {
    fwrite(STDERR, "Sheet has no data rows.\n");
    exit(1);
}

$header = array_map(fn($h) => strtolower(trim((string)$h)), array_shift($rows));
$shows = [];

$monthsLong  = [1=>'January','February','March','April','May','June','July','August','September','October','November','December'];
$monthsShort = [1=>'Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

$today = new DateTimeImmutable('today');

foreach ($rows as $row) {
    $r = [];
    foreach ($header as $i => $col) {
        $r[$col] = isset($row[$i]) ? trim((string)$row[$i]) : '';
    }
    if (empty($r['date']) || empty($r['venue'])) continue;

    try {
        $d = new DateTimeImmutable($r['date']);
    } catch (Exception $e) {
        fwrite(STDERR, "Skipping row with bad date: {$r['date']}\n");
        continue;
    }

    if (empty($cfg['include_past']) && $d < $today) continue;

    $m = (int)$d->format('n');
    $shows[] = [
        'date'        => $d->format('Y-m-d'),
        'day'         => $d->format('d'),
        'month'       => $monthsLong[$m],
        'month_short' => $monthsShort[$m],
        'year'        => $d->format('Y'),
        'venue'       => $r['venue'] ?? '',
        'loc'         => $r['loc'] ?? '',
        'doors'       => $r['doors'] ?? '',
        'age'         => $r['age'] ?? '',
        'cover'       => $r['cover'] ?? '',
        'note'        => $r['note'] ?? '',
        'tickets_url' => $r['tickets_url'] ?? '',
        'map_url'     => $r['map_url'] ?? '',
    ];
}

usort($shows, fn($a, $b) => strcmp($a['date'], $b['date']));

$payload = [
    'updated' => gmdate('c'),
    'source'  => 'google-sheets',
    'shows'   => $shows,
];

file_put_contents(
    $cfg['output_path'],
    json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n"
);

echo "Wrote " . count($shows) . " shows to " . $cfg['output_path'] . "\n";
