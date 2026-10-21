/* Scripts/inscription.js : page inscription.html */
(() => {
  const form = document.querySelector('form');
  const [prenom, nom, parrainage] = form.querySelectorAll('input[type="text"]');
  const email = form.querySelector('input[type="email"]');
  const tel = form.querySelector('input[type="tel"]');
  const [pwd, confirm] = form.querySelectorAll('input[type="password"]');
  const cgu = form.querySelector('input[type="checkbox"]');
  const boutons = form.querySelectorAll('.form-toggle__btn');

  if (Auth.current()) { location.replace(Auth.homeFor(Auth.current())); return; }

  // La maquette contient des valeurs d'exemple : on les enlève
  prenom.value = ''; prenom.placeholder = 'Prénom';
  nom.value = ''; nom.placeholder = 'Nom';
  [pwd, confirm].forEach((i) => { if (i.value.includes('•')) i.value = ''; });

  // Choix Étudiant / Personnel
  let role = 'etudiant';
  boutons.forEach((btn, i) => {
    btn.addEventListener('click', () => {
      boutons.forEach((b) => b.classList.remove('form-toggle__btn--active'));
      btn.classList.add('form-toggle__btn--active');
      role = i === 0 ? 'etudiant' : 'personnel';
    });
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    UI.formError(form, '');

    const res = Auth.register({
      role,
      prenom: prenom.value, nom: nom.value,
      email: email.value, telephone: tel.value,
      password: pwd.value, confirm: confirm.value,
      parrainage: parrainage.value, cgu: cgu.checked,
    });
    if (!res.ok) { UI.formError(form, res.error); return; }

    // Compte créé : on connecte directement la personne et on l'envoie sur l'accueil
    Auth.startSession(res.user, true);
    location.href = Auth.homeFor(res.user);
  });

  form.querySelector('.btn-google').addEventListener('click', () => {
    UI.toast("L'inscription avec Google sera bientôt disponible.");
  });
})();