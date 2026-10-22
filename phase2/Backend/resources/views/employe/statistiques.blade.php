<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistiques - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/statistiques.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="app-layout">
    @include('layouts.sidebar-employe')

    <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Statistiques</h1>
        <p class="page-header__subtitle">Chiffres de la semaine.</p>
      </header>

      <section class="kpi-grid">
        <div class="kpi-card">
          <div class="kpi-card__title">COMMANDES <span>(7j)</span></div>
          <div class="kpi-card__value">3</div>
        </div>

        <div class="kpi-card">
          <div class="kpi-card__title">Chiffre d'affaires <span>(7j)</span></div>
          <div class="kpi-card__value">2 400 F</div>
        </div>

        <div class="kpi-card">
          <div class="kpi-card__title">Réclamations traitées</div>
          <div class="kpi-card__value">0</div>
        </div>

        <div class="kpi-card">
          <div class="kpi-card__title">Plat le plus VENDU</div>
          <div class="kpi-card__value kpi-card__value--serif">Jus de bissap</div>
        </div>
      </section>
    </main>
  </div>

</body>
</html>