<?php
// Spoločný rám stránok; obsah a názov nastavuje jednotlivá vstupná stránka.
$messages = [];
?>
<!doctype html>
<html lang="sk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Dátový denník</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar links to each page; the active class marks the current location. -->
  <nav class="navbar navbar-expand-md navbar-dark fixed-top site-nav" aria-label="Hlavná navigácia">
    <div class="container"><a class="navbar-brand" href="index.php">Dátový denník</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu" aria-controls="siteMenu" aria-expanded="false" aria-label="Otvoriť menu"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="siteMenu"><ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= $active === 'index' ? 'active' : '' ?>" href="index.php">Domov</a></li>
        <li class="nav-item"><a class="nav-link <?= $active === 'routes' ? 'active' : '' ?>" href="routes.php">Metódy</a></li>
        <li class="nav-item"><a class="nav-link <?= $active === 'form' ? 'active' : '' ?>" href="form.php">Registrácia</a></li>
        <li class="nav-item"><a class="nav-link <?= $active === 'contact' ? 'active' : '' ?>" href="contact.php">Kontakt</a></li>
      </ul></div>
    </div>
  </nav>
  <main class="container py-5">
    <h1 class="display-6 fw-bold mb-4"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <?php include $content; ?>
  </main>
  <!-- Footer displays the author and current year. -->
  <footer class="site-footer py-4"><div class="container d-flex justify-content-between"><span>Ales Jandera</span><span><?= date('Y') ?></span></div></footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>