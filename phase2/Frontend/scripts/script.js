(function () {
  "use strict";

  // Indique au CSS que le JavaScript est activé sur le navigateur (gestion des animations)
  document.documentElement.classList.add("js"); //

  // Détecte si l'utilisateur a activé l'option "réduire les animations" dans son système d'exploitation
  var reduit = window.matchMedia("(prefers-reduced-motion: reduce)").matches; //

  /*GESTION DES ANIMATIONS D'APPARITION AU DÉFILEMENT */
  
  // Liste des sélecteurs CSS à animer lorsqu'ils deviennent visibles à l'écran
  var selecteurs = [
    ".card", ".promo", ".dish", ".event", ".order-row", ".menu__box",
    ".points", ".rules", ".gain", ".code-card", ".recap",
    ".item", ".summary", ".done", ".profile > *", ".plat",
    ".history tbody tr", ".list tbody tr", ".rec tbody tr",
    ".title", ".history-title", ".list-title", ".tabs"
  ].join(","); //

  var elements = document.querySelectorAll(selecteurs); //
  var observateur = null; //

  // Utilisation de l'API IntersectionObserver pour détecter l'apparition des éléments à l'écran
  if ("IntersectionObserver" in window) { //
    observateur = new IntersectionObserver(function (entrees) { //
      entrees.forEach(function (entree) { //
        if (entree.isIntersecting) { //
          // Ajoute la classe .is-visible pour déclencher l'animation CSS
          entree.target.classList.add("is-visible"); //
          observateur.unobserve(entree.target); // Stoppe l'observation une fois animé
        }
      });
    }, { threshold: 0.12 }); // Se déclenche quand 12% de l'élément est visible
  }

  // Initialise chaque élément à observer avec un délai d'affichage en cascade
  elements.forEach(function (el, i) { //
    el.classList.add("reveal"); //
    el.style.setProperty("--i", i % 6); // Définit l'index pour le décalage CSS
    if (observateur) { observateur.observe(el); } //
    else { el.classList.add("is-visible"); } // Fallback si l'observer n'est pas supporté
  });

  /*ANIMATION DU COMPTEUR DE POINTS ( 1240 et 200 points*/
  document.querySelectorAll(".points__value, .gain__value").forEach(function (el) { //
    var trouve = el.textContent.match(/\d+/); // Extraction du premier nombre présent
    if (!trouve || reduit) return; //

    var cible = parseInt(trouve[0], 10); // Valeur finale
    var texte = el.textContent; //
    var duree = 1400; // Durée totale de l'animation en millisecondes
    var debut = null; //

    // Fonction d'incrémentation fluide
    function pas(temps) { //
      if (!debut) debut = temps; //
      var p = Math.min((temps - debut) / duree, 1); //
      var douce = 1 - Math.pow(1 - p, 3); // Effet de ralenti en fin de compteur
      el.textContent = texte.replace(trouve[0], Math.round(cible * douce)); //
      if (p < 1) requestAnimationFrame(pas); //
    }
    requestAnimationFrame(pas); //
  });

  /*TRANSITION DE FONDU LORS Des changements de pages*/
  document.addEventListener("click", function (e) { //
    var lien = e.target.closest("a[href]"); //
    if (!lien || reduit) return; //

    var adresse = lien.getAttribute("href"); //
    var interne = adresse && adresse.indexOf(".html") !== -1 && adresse.indexOf("http") !== 0; //
    var normal = e.button === 0 && !e.ctrlKey && !e.metaKey && !e.shiftKey && !lien.target; //
    if (!interne || !normal) return; //

    e.preventDefault(); // Interrompt la redirection directe
    document.body.classList.add("sortie"); // Lance le fondu de sortie en CSS
    setTimeout(function () { window.location.href = adresse; }, 250); // Redirige après 250ms
  });

  // Annule la transition si l'utilisateur fait un retour arrière navigateur
  window.addEventListener("pageshow", function () { //
    document.body.classList.remove("sortie"); //
  });

  /* GESTION DU PANIER, DU TOTAL ET DE PAIEMENT */
  document.addEventListener("DOMContentLoaded", function () { //

    // Récupération des articles sauvegardés dans le LocalStorage de l'utilisateur
    var cartItems = JSON.parse(localStorage.getItem("cartItems") || "[]");

    // Récupération des éléments du DOM
    var cartBadge = document.getElementById("cart-badge");
    var cartLink = document.getElementById("cart-nav-link");
    var clearBtn = document.getElementById("clear-cart-btn");
    var addButtons = document.querySelectorAll(".add-to-cart-btn");

    // Fonction de mise à jour de la pastille (Badge) du panier dans la Sidebar
    function updateBadge() {
      if (!cartBadge) return;
      
      // Calcul de la somme totale de toutes les quantités d'articles
      var totalQty = cartItems.reduce(function (acc, item) { return acc + item.qty; }, 0);
      cartBadge.textContent = totalQty;

      // Affichage ou masquage de la pastille
      if (totalQty > 0) {
        cartBadge.classList.add("is-active");
      } else {
        cartBadge.classList.remove("is-active");
      }
    }

    // Exécution initiale de la pastille
    updateBadge();

    /*Clic sur le bouton "+" sur Commander.html*/
    addButtons.forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        e.stopPropagation(); // Évite tout comportement indésirable de clic parent

        // Recherche de la carte du plat cliqué
        var platArticle = btn.closest(".plat");
        if (platArticle) {
          // Extrait le Nom, le Prix et l'Image du plat depuis la page HTML
          var name = platArticle.querySelector(".plat__name") ? platArticle.querySelector(".plat__name").textContent.trim() : "Plat";
          var priceText = platArticle.querySelector(".plat__price") ? platArticle.querySelector(".plat__price").textContent.trim() : "0F";
          var price = parseInt(priceText.replace(/[^0-9]/g, ""), 10) || 0;
          var imgSrc = platArticle.querySelector(".plat__img") ? platArticle.querySelector(".plat__img").getAttribute("src") : "";

          // Vérification si le plat est déjà présent dans le tableau
          var existing = cartItems.find(function (i) { return i.name === name; });
          if (existing) {
            existing.qty += 1; // Si oui, on augmente la quantité
          } else {
            cartItems.push({ name: name, price: price, imgSrc: imgSrc, qty: 1 }); // Sinon, on l'ajoute
          }

          // Enregistrement de la liste mise à jour dans le LocalStorage
          localStorage.setItem("cartItems", JSON.stringify(cartItems));
        }

        // ANIMATION telle que la Trajectoire de la bille volante ---
        if (cartLink) {
          var btnRect = btn.getBoundingClientRect();
          var cartRect = cartLink.getBoundingClientRect();

          // Création de l'élément bille
          var particle = document.createElement("div");
          particle.className = "flying-particle";
          particle.style.left = (btnRect.left + btnRect.width / 2 - 7) + "px";
          particle.style.top = (btnRect.top + btnRect.height / 2 - 7) + "px";
          document.body.appendChild(particle);

          // Animation du déplacement vers le menu latéral
          setTimeout(function () {
            particle.style.left = (cartRect.left + cartRect.width / 2 - 7) + "px";
            particle.style.top = (cartRect.top + cartRect.height / 2 - 7) + "px";
            particle.style.transform = "scale(0.3)";
            particle.style.opacity = "0.4";
          }, 20);

          // Suppression de la bille et rebond de la pastille à l'arrivée
          setTimeout(function () {
            particle.remove();
            updateBadge();
            if (cartBadge) {
              cartBadge.classList.remove("bounce");
              void cartBadge.offsetWidth; // Déclenche un reflow pour rejouer l'animation CSS
              cartBadge.classList.add("bounce");
            }
          }, 620);
        } else {
          updateBadge();
        }
      });
    });

    /*Clic sur le bouton "Vider le panier"*/
    if (clearBtn) {
      clearBtn.addEventListener("click", function () {
        cartItems = [];
        localStorage.removeItem("cartItems");
        localStorage.setItem("usePoints", "false");
        updateBadge();
        renderCartPage(); // Rafraîchit immédiatement le contenu du panier s'il est affiché
      });
    }

    /*Rendu direct et calculs sur la page Panier.html*/
    function renderCartPage() {
      var cartContainer = document.getElementById("cart-items-container");
      var totalEl = document.getElementById("total");
      var redEl = document.getElementById("red");
      var redLabelEl = document.getElementById("redLabel");
      var usePtsCheckbox = document.getElementById("usePts");

      // Vérifie qu'on est bien sur la page Panier.html
      if (!cartContainer) return;

      cartContainer.innerHTML = "";
      var sousTotal = 0;

      // si le panier est vide
      if (cartItems.length === 0) {
        cartContainer.innerHTML = "<p style='padding: 20px; text-align: center; color: var(--gris);'>Votre panier est vide.</p>";
      } else {
        // panier rempli
        cartItems.forEach(function (item, index) {
          var itemTotal = item.price * item.qty;
          sousTotal += itemTotal;

          var html = `
            <article class="item" style="display: flex; align-items: center; justify-content: space-between; padding: 12px; margin-bottom: 10px; border-bottom: 1px solid var(--bordure);">
              <div style="display: flex; align-items: center; gap: 12px;">
                <img src="${item.imgSrc}" alt="${item.name}" style="width: 45px; height: 45px; object-fit: cover; border-radius: 6px;">
                <div>
                  <h2 class="item__name" style="font-size: 14px; margin-bottom: 2px;">${item.name}</h2>
                  <p class="item__price" style="font-size: 11px; color: var(--gris);">${item.price}F</p>
                </div>
              </div>
              <div class="qty" style="display: flex; align-items: center; gap: 8px;">
                <button type="button" class="btn-qty-minus" data-index="${index}">-</button>
                <span>${item.qty}</span>
                <button type="button" class="btn-qty-plus" data-index="${index}">+</button>
              </div>
              <p class="item__total" style="font-size: 14px; font-weight: 500;">${itemTotal}F</p>
            </article>
          `;
          cartContainer.innerHTML += html;
        });
      }

      // calcul de la réduction et total final 
      var utilisePts = usePtsCheckbox ? usePtsCheckbox.checked : false;
      var reduction = (utilisePts && sousTotal > 0) ? Math.min(1000, sousTotal) : 0; // Plafond à 1000F
      var totalFinal = Math.max(0, sousTotal - reduction);

      // Mise à jour de l'affichage HTML
      if (totalEl) totalEl.textContent = totalFinal + "F";
      if (redEl) redEl.textContent = reduction + " F";
      if (redLabelEl) redLabelEl.textContent = "Réduction(-" + (utilisePts ? 15 : 0) + " points)";

      // Sauvegarde des montants pour la page de paiement
      localStorage.setItem("usePoints", utilisePts ? "true" : "false");
      localStorage.setItem("cartTotalFinal", totalFinal);
      localStorage.setItem("cartReduction", reduction);

      // les BOUTONS DE quantité (-) ET (+) sur Panier.html
      document.querySelectorAll(".btn-qty-minus").forEach(function (btn) {
        btn.addEventListener("click", function () {
          var idx = btn.getAttribute("data-index");
          if (cartItems[idx].qty > 1) {
            cartItems[idx].qty -= 1;
          } else {
            cartItems.splice(idx, 1); // Retire le produit si la quantité atteint 0
          }
          localStorage.setItem("cartItems", JSON.stringify(cartItems));
          updateBadge();
          renderCartPage(); // Actualise l'affichage
        });
      });

      document.querySelectorAll(".btn-qty-plus").forEach(function (btn) {
        btn.addEventListener("click", function () {
          var idx = btn.getAttribute("data-index");
          cartItems[idx].qty += 1;
          localStorage.setItem("cartItems", JSON.stringify(cartItems));
          updateBadge();
          renderCartPage(); // Actualise l'affichage
        });
      });
    }

    // Gestion du changement d'état de la case à cocher "Utiliser mes points"
    var usePtsCheckbox = document.getElementById("usePts");
    if (usePtsCheckbox) {
      usePtsCheckbox.addEventListener("change", function () {
        renderCartPage();
      });
    }

    // Lancement du rendu du panier
    renderCartPage();

    /*le rendu sur la page Paiement.html */
    function renderPaymentPage() {
      var recapBox = document.querySelector(".pay__left .recap");
      if (!recapBox) return; // Se déclenche seulement sur la page Paiement.html

      var totalFinal = localStorage.getItem("cartTotalFinal") || "0";
      var reduction = localStorage.getItem("cartReduction") || "0";

      var html = `<h2 class="recap__title">Récapitulatif</h2>`;

      if (cartItems.length === 0) {
        html += `<p><span>Panier vide</span></p>`;
      } else {
        // Injection dynamique de chaque article commandé
        cartItems.forEach(function (item) {
          html += `<p><span>${item.qty} x ${item.name}</span><span>${item.price * item.qty}F</span></p>`;
        });
      }

      // Ajout de la ligne de réduction si cochée précédemment
      if (parseInt(reduction, 10) > 0) {
        html += `<p><span>Réduction points</span><span>-${reduction}F</span></p>`;
      }

      // Ajout de la ligne de Total ajusté
      html += `<p class="recap__total"><span>Total</span><span>${totalFinal}F</span></p>`;

      // Mise à jour du bloc récapitulatif
      recapBox.innerHTML = html;
    }

    // Lancement du rendu de paiement
    renderPaymentPage();
  });
})();