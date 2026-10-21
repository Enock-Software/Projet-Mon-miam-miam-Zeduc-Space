/* Scripts/auth.js
   Connexion, inscription, session, déconnexion. Dépend de store.js.
   ⚠ Les mots de passe sont stockés en clair ICI uniquement parce qu'il n'y a pas encore de backend.
   Avec le vrai backend, ils seront hachés côté serveur et ce fichier appellera l'API. */
const Auth = (() => {
  const SESSION = 'mmm_session';
  const norm = (email) => String(email).trim().toLowerCase();

  // Page d'accueil de chaque rôle
  const HOME = { admin: 'dashboard-admin.html', employe: 'dashboard.html' };
  const homeFor = (user) => HOME[user.role] || 'accueil.html';

  // Règles du mot de passe (les mêmes que sur reset-password.html)
  const checkPassword = (pwd) => ({
    longueur: pwd.length >= 8,
    majuscule: /[A-Z]/.test(pwd),
    chiffre: /\d/.test(pwd),
  });
  const passwordOk = (pwd) => Object.values(checkPassword(pwd)).every(Boolean);

  function current() {
    const id = localStorage.getItem(SESSION) || sessionStorage.getItem(SESSION);
    return id ? Store.find('users', (u) => u.id === +id) || null : null;
  }

  function startSession(user, remember) {
    localStorage.removeItem(SESSION);
    sessionStorage.removeItem(SESSION);
    (remember ? localStorage : sessionStorage).setItem(SESSION, user.id);
  }

  function login(email, password, remember) {
    const user = Store.find('users', (u) => u.email === norm(email));
    // Même message dans les 2 cas : on ne révèle pas si l'e-mail existe
    if (!user || user.password !== password) {
      return { ok: false, error: 'Adresse e-mail ou mot de passe incorrect.' };
    }
    startSession(user, remember);
    return { ok: true, user };
  }

  function logout() {
    localStorage.removeItem(SESSION);
    sessionStorage.removeItem(SESSION);
  }

  function register({ role, prenom, nom, email, telephone, password, confirm, parrainage, cgu }) {
    if (!prenom.trim() || !nom.trim()) return { ok: false, error: 'Indiquez votre prénom et votre nom.' };
    if (!email.trim()) return { ok: false, error: 'Indiquez votre adresse e-mail.' };
    if (Store.find('users', (u) => u.email === norm(email))) {
      return { ok: false, error: 'Un compte existe déjà avec cette adresse e-mail.' };
    }
    if (telephone.trim()) {
      const digits = telephone.replace(/[\s.-]/g, '').replace(/^\+?237/, '');
      if (!/^6\d{8}$/.test(digits)) return { ok: false, error: 'Téléphone invalide (format : +237 6XX XX XX XX).' };
    }
    if (!passwordOk(password)) {
      return { ok: false, error: 'Mot de passe : au moins 8 caractères, une majuscule et un chiffre.' };
    }
    if (password !== confirm) return { ok: false, error: 'Les deux mots de passe ne sont pas identiques.' };

    // Code de parrainage (facultatif) : bonus pour le nouveau et pour le parrain
    let bonus = 0;
    const code = parrainage.trim().toUpperCase();
    if (code) {
      const parrain = Store.find('users', (u) => u.codeParrainage === code);
      if (!parrain) return { ok: false, error: 'Code de parrainage invalide.' };
      bonus = Store.setting('fidelite').parrain;
      Store.update('users', parrain.id, { points: (parrain.points || 0) + bonus });
    }
    if (!cgu) return { ok: false, error: "Acceptez les conditions d'utilisation pour continuer." };

    const user = Store.add('users', {
      prenom: prenom.trim(),
      nom: nom.trim(),
      email: norm(email),
      telephone: telephone.trim(),
      password,
      role, // 'etudiant' ou 'personnel'
      points: bonus,
      codeParrainage: 'MIAM-' + Math.random().toString(36).slice(2, 6).toUpperCase(),
    });
    return { ok: true, user };
  }

  return { current, login, logout, register, startSession, homeFor, checkPassword, passwordOk, norm };
})();