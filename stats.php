<?php
// Zmień hasło przed publikacją.
$adminPassword = 'ZMIEN_TO_HASLO';

if (!isset($_GET['haslo']) || !hash_equals($adminPassword, $_GET['haslo'])) {
    http_response_code(403);
    exit('Brak dostępu.');
}

$dataFile = __DIR__ . '/data/visits.json';
$visits = [];

if (file_exists($dataFile)) {
    $decoded = json_decode(file_get_contents($dataFile), true);
    if (is_array($decoded)) $visits = $decoded;
}

$total = count($visits);
$today = date('Y-m-d');
$todayCount = 0;
$days = [];

foreach ($visits as $visit) {
    $date = $visit['date'] ?? '';
    if ($date === $today) $todayCount++;
    if ($date !== '') {
        $days[$date] = ($days[$date] ?? 0) + 1;
    }
}

krsort($days);
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Statystyki symulacji</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f5f7;margin:0;padding:30px;color:#222}
.wrap{max-width:850px;margin:auto}
.cards{display:flex;gap:15px;flex-wrap:wrap}
.card{background:white;border-radius:10px;padding:22px;flex:1;min-width:180px;box-shadow:0 4px 18px rgba(0,0,0,.08)}
.number{font-size:32px;font-weight:bold;margin-top:8px}
table{width:100%;border-collapse:collapse;background:white;margin-top:25px}
th,td{text-align:left;padding:12px;border-bottom:1px solid #ddd}
</style>
</head>
<body>
<div class="wrap">
<h1>Statystyki symulacji</h1>
<div class="cards">
<div class="card">Wszystkie wejścia<div class="number"><?= $total ?></div></div>
<div class="card">Wejścia dzisiaj<div class="number"><?= $todayCount ?></div></div>
</div>

<table>
<tr><th>Data</th><th>Liczba wejść</th></tr>
<?php foreach ($days as $date => $count): ?>
<tr><td><?= htmlspecialchars($date) ?></td><td><?= $count ?></td></tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
