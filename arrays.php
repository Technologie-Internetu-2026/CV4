<?php
// Obyčajné pole obsahuje názvy etáp analýzy.
$items = ['zber dát', 'čistenie', 'modelovanie', 'validácia', 'interpretácia'];
$items[] = 'nasadenie';
// Asociatívne pole opisuje ukážkový model.
$item = ['name' => 'Regresný model', 'order' => 1, 'category' => 'časový rad', 'price' => 0.0, 'available' => true];
// Číselné pole ukazuje numerické triedenie.
$numbers = [10, 2, 7, 33, 4];
$sortedNumbers = $numbers;
sort($sortedNumbers);
$integerMetrics = [2, 11, 100];
$stringMetrics = ['2', '11', '100'];
sort($integerMetrics);
sort($stringMetrics);
?>
<!doctype html>
<html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Polia</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-5"><h1>Polia v predikčnom projekte</h1><h2 class="h4">Etapy analýzy</h2><ul><?php foreach ($items as $entry): ?><li><?= htmlspecialchars($entry, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><p>Počet krokov: <?= count($items) ?>. Postup: <?= htmlspecialchars(implode(' → ', $items), ENT_QUOTES, 'UTF-8') ?>.</p><p>Prvý krok: <?= htmlspecialchars($items[0], ENT_QUOTES, 'UTF-8') ?>; posledný: <?= htmlspecialchars($items[count($items) - 1], ENT_QUOTES, 'UTF-8') ?>.</p><h2 class="h4">Vlastnosti modelu</h2><ul><?php foreach ($item as $key => $value): ?><li><?= htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars(is_bool($value) ? ($value ? 'áno' : 'nie') : (string) $value, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><p>Zoradené čísla: <?= implode(', ', $sortedNumbers) ?>.</p><p>Int: <?= implode(', ', $integerMetrics) ?>. String: <?= implode(', ', $stringMetrics) ?>. Reťazce sa radia lexikograficky, preto sa poradie číslic nezhoduje s číselným poradím.</p></body></html>