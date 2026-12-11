<?php
// Príklady vstupných veličín v malej analytickej tabuľke.
$stages = ['príprava dát', 'výber modelu', 'trénovanie', 'validácia', 'predikcia'];
?>
<!doctype html>
<html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Cykly</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-5"><h1>Cykly v analytike</h1><table class="table"><thead><tr><th scope="col">Obdobie</th><th scope="col">Počet vzoriek</th></tr></thead><tbody><?php for ($i = 10; $i >= 1; $i--): ?><tr class="<?= $i % 2 === 0 ? 'table-light' : '' ?>"><td><?= $i ?></td><td><?= $i * 12 ?></td></tr><?php endfor; ?></tbody></table><h2 class="h4">Etapy</h2><ol><?php foreach ($stages as $i => $value): ?><li><?= $i + 1 ?>. <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ol><h2 class="h4">Odpočítavanie</h2><p><?php $countdown = 5; while ($countdown >= 1): ?><?= $countdown ?><?php if ($countdown > 1): ?>, <?php endif; ?><?php $countdown -= 2; endwhile; ?></p></body></html>