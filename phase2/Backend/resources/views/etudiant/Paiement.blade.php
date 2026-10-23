<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Paiement</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Paiement.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
</head>
<body>
  <div class="page">
    <aside class="sidebar">
      <div class="logo">
        <img src="{{ asset('images/Logo.png') }}" alt="">
        <span>Mon <em>Miam</em> Miam</span>
      </div>
      <p class="sidebar__title">Espace Étudiants</p>
      <nav class="nav">
        <a href="{{ route('etudiant.index') }}">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}">Commander</a>
        <a href="{{ route('etudiant.commandes') }}">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}" class="is-active">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue !!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>

      @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif
      @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
      @endif

      <form action="{{ route('etudiant.commande.store') }}" method="POST" id="order-form">
        @csrf
        <section class="pay">
          <div class="pay__left">
            <article class="recap">
              <h2 class="recap__title">Récapitulatif</h2>
              @php($total = 0)
              @foreach ($articles as $article)
                @if ($article['plat'])
                  @php($ligne = $article['plat']->prix * $article['quantite'])
                  @php($total += $ligne)
                  <p><span>{{ $article['quantite'] }} x {{ $article['plat']->nom }}</span><span>{{ number_format($ligne, 0, ',', ' ') }} F</span></p>
                @endif
              @endforeach
              <p class="recap__total"><span>Total</span><span>{{ number_format($total, 0, ',', ' ') }} F</span></p>
            </article>

            <h2 class="label">Mode de service</h2>
            <div class="choices" data-group="service">
              <button class="opt is-selected" type="button" data-value="sur_place">Sur place</button>
              <button class="opt" type="button" data-value="livraison">Livraison</button>
            </div>
            <input type="hidden" name="mode_service" id="mode_service" value="{{ old('mode_service', 'sur_place') }}">

            <div class="field" id="fieldHeure">
              <label class="label" for="heure">Heure d’arrivée</label>
              <input class="input" id="heure" name="heure_arrivee" type="time" value="{{ old('heure_arrivee', '12:30') }}">
            </div>
            <div class="field" id="fieldLieu" hidden>
              <label class="label" for="lieu">Lieu de livraison</label>
              <input class="input" id="lieu" name="adresse_livraison" type="text" value="{{ old('adresse_livraison', $utilisateur->localisation) }}" placeholder="Cité Makira">
            </div>
            <label class="points-opt">
              <input type="checkbox" name="utiliser_points" value="1" @checked(old('utiliser_points'))>
              <span>Utiliser mes points ({{ $utilisateur->points_fidelite }} disponibles, {{ $pointsPourReduction }} points = {{ number_format($montantReduction, 0, ',', ' ') }} F)</span>
            </label>
          </div>

          <div class="pay__right">
            <h2 class="label">Paiement</h2>
            <div class="choices" data-group="paiement">
              <button class="opt is-selected" type="button" data-value="orange">Orange Money</button>
              <button class="opt" type="button" data-value="mtn">MTN Money</button>
              <button class="opt" type="button" data-value="cash">Cash</button>
              <button class="opt" type="button" data-value="points">Points uniquement</button>
            </div>
            <input type="hidden" name="mode_paiement" id="mode_paiement" value="{{ old('mode_paiement', 'orange') }}">

            <div class="field" id="fieldNum">
              <label class="small" id="numLabel" for="num">Numéro Orange</label>
              <input class="input" id="num" name="numero_paiement" type="tel" value="{{ old('numero_paiement') }}" autocomplete="tel">
            </div>
          </div>

          <div class="pay__actions">
            <a class="pill pill--ghost" href="{{ route('etudiant.panier') }}">Retour au panier</a>
            <button class="pill pill--primary" type="submit">Confirmer la commande</button>
          </div>
        </section>
      </form>
    </main>
  </div>
  <script>
    document.getElementById("order-form").addEventListener("submit", function (event) {
      if (!window.confirm("Confirmer l’envoi de cette commande ? Elle sera enregistrée dans Mes commandes.")) {
        event.preventDefault();
      }
    });

    var fieldHeure = document.getElementById("fieldHeure");
    var fieldLieu = document.getElementById("fieldLieu");
    var fieldNum = document.getElementById("fieldNum");
    var numLabel = document.getElementById("numLabel");
    var numInput = document.getElementById("num");

    function maj(groupe, valeur) {
      if (groupe === "service") {
        document.getElementById("mode_service").value = valeur;
        fieldHeure.hidden = valeur !== "sur_place";
        fieldLieu.hidden = valeur !== "livraison";
      } else {
        document.getElementById("mode_paiement").value = valeur;
        var noms = { orange: "Numéro Orange", mtn: "Numéro MTN" };
        fieldNum.hidden = !noms[valeur];
        numInput.required = Boolean(noms[valeur]);
        if (noms[valeur]) numLabel.textContent = noms[valeur];
      }
    }

    document.querySelectorAll(".choices").forEach(function (groupe) {
      var valeurInitiale = document.getElementById(groupe.dataset.group === "service" ? "mode_service" : "mode_paiement").value;
      groupe.querySelectorAll(".opt").forEach(function (option) {
        option.classList.toggle("is-selected", option.dataset.value === valeurInitiale);
      });
      groupe.addEventListener("click", function (event) {
        var bouton = event.target.closest(".opt");
        if (!bouton) return;
        groupe.querySelectorAll(".opt").forEach(function (option) { option.classList.remove("is-selected"); });
        bouton.classList.add("is-selected");
        maj(groupe.dataset.group, bouton.dataset.value);
      });
    });
    maj("service", document.getElementById("mode_service").value);
    maj("paiement", document.getElementById("mode_paiement").value);
  </script>
</body>
</html>
