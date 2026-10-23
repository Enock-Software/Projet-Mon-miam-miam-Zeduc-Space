/* Scripts/layout.js
   Chargé sur toutes les pages protégées (après store.js et auth.js) :
   - protège les pages (il faut être connecté, avec le bon rôle)
   - branche les boutons de déconnexion
   - affiche le nom de la personne connectée
   - fournit UI.toast() et UI.formError() */

// ---------- Petits composants (messages d'erreur, notifications) ----------
const UI = (() => {
  const css = `
    .mm-error { margin: 0 0 14px; padding: 10px 12px; border: 1px solid #f0b4ae; border-radius: 10px; background: #fdecea; color: #b42318; font-size: 12px; }
    .mm-toast { position: fixed; right: 24px; bottom: 24px; z-index: 1000; max-width: 340px; padding: 12px 16px; border-radius: 12px; background: #000; color: #fff; font-family: inherit; font-size: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.2); }
    .mm-toast--error { background: #b42318; }
    @media (max-width: 600px) { .mm-toast { left: 12px; right: 12px; max-width: none; } }`;
  const style = document.createElement('style');
  style.textContent = css;
  document.head.appendChild(style);

  let timer;
  return {
    // Notification qui disparaît seule
    toast(message, type = 'ok') {
      document.querySelector('.mm-toast')?.remove();
      const t = document.createElement('div');
      t.className = 'mm-toast' + (type === 'error' ? ' mm-toast--error' : '');
      t.setAttribute('role', 'status');
      t.textContent = message;
      document.body.appendChild(t);
      clearTimeout(timer);
      timer = setTimeout(() => t.remove(), 3500);
    },

    // Message d'erreur au-dessus du bouton d'envoi du formulaire (message = '' pour l'effacer)
    formError(form, message) {
      form.querySelector('.mm-error')?.remove();
      if (!message) return;
      const p = document.createElement('p');
      p.className = 'mm-error';
      p.setAttribute('role', 'alert');
      p.textContent = message;
      const submit = form.querySelector('[type="submit"]');
      form.insertBefore(p, submit);
    },
  };
})();

// ---------- Protection des pages ----------
(() => {
  const ROUTES = {
    'dashboard.html': ['employe', 'admin'],
    'commandes.html': ['employe', 'admin'],
    'gestion-menu.html': ['employe', 'admin'],
    'reclamations.html': ['employe', 'admin'],
    'statistiques.html': ['employe', 'admin'],
    'profil.html': ['employe', 'admin'],
    'dashboard-admin.html': ['admin'],
    'parametres-fidelite.html': ['admin'],
  };
  const page = location.pathname.split('/').pop();
  const roles = ROUTES[page];
  if (!roles) return; // page publique

  const user = Auth.current();
  if (!user) {
    location.replace('connexion.html');
  } else if (!roles.includes(user.role)) {
    location.replace(Auth.homeFor(user));
  }
})();

// ---------- Déconnexion + nom de la personne connectée ----------
document.addEventListener('DOMContentLoaded', () => {
  const user = Auth.current();

  // Tout lien "déconnexion" de la sidebar ferme la session avant de partir
  document.addEventListener('click', (e) => {
    if (e.target.closest('.sidebar a[href="connexion.html"]')) Auth.logout();
  });

  if (!user) return;
  const ROLES = { admin: 'Administratrice', employe: 'Employé', etudiant: 'Étudiant', personnel: 'Personnel' };

  // Espace employé : pastille en bas de la sidebar
  const pastille = document.querySelector('.sidebar__profile');
  if (pastille) {
    pastille.querySelector('strong').textContent = user.prenom;
    pastille.querySelector('small').textContent = ROLES[user.role];
  }

  // Espace admin : topbar
  document.querySelector('.topbar__name')?.replaceChildren(user.prenom);
  document.querySelector('.topbar__user strong')?.replaceChildren(user.prenom);
  document.querySelector('.topbar__user small')?.replaceChildren(ROLES[user.role]);
  document.querySelectorAll('.avatar').forEach((a) => { a.textContent = user.prenom[0].toUpperCase(); });
});