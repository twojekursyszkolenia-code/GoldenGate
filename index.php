<?php
// Rejestrujemy wejście bez zapisywania IP, numeru telefonu ani innych danych osobowych.
$dataFile = __DIR__ . '/data/visits.json';

$visits = [];
if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $visits = $decoded;
    }
}

$group = isset($_GET['grupa']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['grupa']) : 'ogolna';

$visits[] = [
    'date' => date('Y-m-d'),
    'time' => date('H:i:s'),
    'group' => $group
];

file_put_contents(
    $dataFile,
    json_encode($visits, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Potwierdzenie udziału – Golden</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page">
    <section id="confirmation" class="card">
        <div class="brand">GOLDEN</div>
        <div class="line"></div>
        <h1>Potwierdzenie udziału</h1>
        <p class="lead">Cyberbezpieczeństwo w świecie cyfrowym</p>

        <div class="info">
            <div><span>Szkolenie</span><strong>Cyberbezpieczeństwo w świecie cyfrowym</strong></div>
            <div><span>Termin</span><strong>2. szkolenie</strong></div>
        </div>

        <div class="status">Trwa potwierdzanie udziału...</div>
        <div class="loader"></div>
    </section>

    <section id="training" class="card hidden">
        <div class="warning">⚠</div>
        <h1>STOP — TO BYŁ TEST</h1>
        <p class="lead">Właśnie kliknąłeś link znajdujący się w wiadomości SMS.</p>

        <p>W prawdziwej sytuacji taki link może prowadzić do strony wyłudzającej hasło, dane osobowe lub dane bankowe.</p>

        <h2>Co warto sprawdzić przed kliknięciem?</h2>
        <ul>
            <li>Kto wysłał wiadomość?</li>
            <li>Czy spodziewałem się takiej wiadomości?</li>
            <li>Dokąd prowadzi link?</li>
            <li>Czy mogę potwierdzić informację inną drogą?</li>
        </ul>

        <div class="lesson">
            <strong>Zapamiętaj:</strong><br>
            Nie ufaj automatycznie wiadomości tylko dlatego, że wygląda profesjonalnie.
            W razie wątpliwości nie klikaj — sprawdź informację innym sposobem.
        </div>

        <p class="small">To była kontrolowana symulacja przeprowadzona w ramach szkolenia z cyberbezpieczeństwa. Nie pobrano żadnych haseł ani danych osobowych.</p>
    </section>
</main>

<script>
setTimeout(function () {
    document.getElementById('confirmation').classList.add('hidden');
    document.getElementById('training').classList.remove('hidden');
}, 4000);
</script>
</body>
</html>
