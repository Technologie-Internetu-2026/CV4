<!-- Jednoduchý formulár z cv03 zostáva zatiaľ bez spracovania. -->
<form method="get" action="">
  <div class="mb-3"><label class="form-label" for="full_name">Meno</label><input class="form-control" id="full_name" name="full_name" type="text" required></div>
  <div class="mb-3"><label class="form-label" for="email">E-mail</label><input class="form-control" id="email" name="email" type="email" required></div>
  <div class="mb-3"><label class="form-label" for="topic">Oblasť predikcie</label><select class="form-select" id="topic" name="topic"><option value="">-- vyber --</option><option value="energy">Energia</option><option value="sales">Predaj</option><option value="weather">Počasie</option></select></div>
  <button class="btn btn-dark" type="submit">Odoslať</button>
</form>