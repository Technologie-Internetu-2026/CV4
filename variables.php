<?php
// Premenné ukazujú dátové typy používané v projekte.
$projectName = 'Predikčné analýzy'; // string: názov projektu.
$targetName = 'Mesačný dopyt'; // string: predikovaná veličina.
$sampleCount = 120; // int: počet historických pozorovaní.
$averageError = 4.25; // float: ukážková priemerná chyba.
$modelValidated = true; // bool: príznak dokončeného overenia.
$startYear = 2022; // int: rok začiatku dát.
$yearsObserved = (int) date('Y') - $startYear; // Rozdiel rokov od začiatku dát.
$roundedError = round($averageError * 1.15, 1); // Zaokrúhlený odhad chyby.
?>
<!doctype html>
<html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Premenné</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-5"><h1>Premenné modelu</h1><p>Projekt: <?= htmlspecialchars($projectName, ENT_QUOTES, 'UTF-8') ?>; cieľ: <?= htmlspecialchars($targetName, ENT_QUOTES, 'UTF-8') ?>.</p><p>Počet pozorovaní: <?= $sampleCount ?>. Model je overený: <?= $modelValidated ? 'áno' : 'nie' ?>.<br>Dátový rad má <?= $yearsObserved ?> rokov.</p><p>Základná chyba je <?= number_format($averageError, 2, ',', ' ') ?>; upravený odhad je <?= number_format($roundedError, 1, ',', ' ') ?>.</p><p><strong>var_dump:</strong> <?php var_dump($projectName, $targetName, $sampleCount, $averageError, $modelValidated, $startYear, $yearsObserved, $roundedError); ?></p></body></html>