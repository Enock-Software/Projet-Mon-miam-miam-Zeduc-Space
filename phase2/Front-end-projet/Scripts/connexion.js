/* Scripts/connexion.js : page connexion.html */
(() => {
  const form = document.querySelector('form');
  const email = form.querySelector('input[type="email"]');
  const pwd = form.querySelector('input[type="password"]');
  const remember = form.querySelector('input[type="checkbox"]');

  // Déjà connecté : on va directement dans son espace
  const deja = Auth.current();
  if (deja) { location.replace(Auth.homeFor(deja)); return; }

  // La maquette contient des valeurs d'exemple : on les enlève
  if (pwd.value.includes('•')) pwd.value = '';
  pwd.placeholder = 'Votre mot de passe';

  form.addEventListener('submit', (e) => {
    e.preventDefault(); // on bloque l'envoi direct vers dashboard.html
    UI.formError(form, '');

    if (!email.value.trim() || !pwd.value) {
      UI.formError(form, 'Renseignez votre e-mail et votre mot de passe.');
      return;
    }
    const res = Auth.login(email.value, pwd.value, remember.checked);
    if (!res.ok) {
      UI.formError(form, res.error);
      pwd.value = '';
      pwd.focus();
      return;
    }
    location.href = Auth.homeFor(res.user); // employé -> dashboard.html, admin -> dashboard-admin.html
  });

  form.querySelector('.btn-google').addEventListener('click', () => {
    UI.toast('La connexion avec Google sera bientôt disponible.');
  });
})();