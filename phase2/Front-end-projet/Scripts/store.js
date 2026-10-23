/* Scripts/store.js
   Mini base de données dans le navigateur (localStorage).
   Tant qu'il n'y a pas de backend, toutes les pages lisent et écrivent ici.
   Plus tard : on remplace ces fonctions par des appels à l'API, les pages ne changent pas. */
const MODE = 'local';   // 'local' = localStorage, 'api' = vrai backend
const API = 'http://localhost:8000/api';
   const Store = (() => {
  const KEY = 'mmm_db_v1';

  // Données de départ (reprises des pages existantes)
  const seed = () => ({
    settings: {
      fidelite: { actif: true, gain: 10, minCmd: 2000, parrain: 50, valPt: 5, minPts: 100, maxPct: 30 },
    },
    users: [
      { id: 1, prenom: 'Awa', nom: '', email: 'awa@miam.cm', telephone: '', password: 'Awa12345', role: 'employe', points: 0, codeParrainage: 'MIAM-AWA1' },
      { id: 2, prenom: 'Eloisha', nom: '', email: 'eloisha@miam.cm', telephone: '', password: 'Admin123', role: 'admin', points: 0, codeParrainage: 'MIAM-ELO1' },
    ],
    commandes: [
      { id: 207, client: 'Farida SANKE-NKWEA', articles: [{ nom: 'Jus de bissap', qte: 1, prix: 800 }], montant: 800, heure: '23:09', statut: 'attente' },
      { id: 206, client: 'Farida SANKE-NKWEA', articles: [{ nom: 'Jus de bissap', qte: 1, prix: 800 }], montant: 800, heure: '23:09', statut: 'attente' },
      { id: 205, client: 'Jean', articles: [{ nom: 'Beignets haricots', qte: 1, prix: 500 }, { nom: 'Jus de bissap', qte: 1, prix: 800 }], montant: 1800, heure: '14:18', statut: 'annulee' },
      { id: 204, client: 'Sandrine', articles: [{ nom: 'Poulet DG', qte: 2, prix: 2000 }], montant: 4300, heure: '13:18', statut: 'servie' },
      { id: 203, client: 'Patrick', articles: [{ nom: 'Riz jazé', qte: 2, prix: 1500 }], montant: 3000, heure: '11:18', statut: 'validee' },
      { id: 202, client: 'Athena', articles: [{ nom: 'Jus de bissap', qte: 1, prix: 800 }], montant: 800, heure: '15:18', statut: 'annulee' },
    ],
    menu: [
      { id: 1, nom: 'Jus de bissap', categorie: 'Boisson', prix: 800, description: 'Fait maison, servi bien frais', menuDuJour: true, disponible: true },
      { id: 2, nom: 'Jus de pamplemousse', categorie: 'Boisson', prix: 1000, description: 'Pressé du jour', menuDuJour: false, disponible: true },
      { id: 3, nom: 'Beignets haricots', categorie: 'Entrée', prix: 500, description: 'Le classique du matin, sauce maison', menuDuJour: true, disponible: false },
      { id: 4, nom: 'Ndolé', categorie: 'Plat', prix: 1000, description: 'Arachides, crevettes, bœuf, plantain', menuDuJour: true, disponible: true },
      { id: 5, nom: 'Poulet DG', categorie: 'Plat', prix: 2000, description: 'Riz, plantain mûr, légumes de saison', menuDuJour: true, disponible: true },
      { id: 6, nom: 'Riz jazé', categorie: 'Plat', prix: 1500, description: 'Riz parfumé, viande marinée', menuDuJour: false, disponible: true },
    ],
    promos: [
      { id: 1, badge: '-20 %', titre: 'Happy Hour Étudiant', description: 'Sur tous les plats entre 14h et 17h.', validite: "Jusqu'au 15 oct." },
      { id: 2, badge: '-15 %', titre: 'Menu Duo', description: 'Deux plats + deux boissons à partager.', validite: "Jusqu'au 31 oct." },
      { id: 3, badge: '× 2', titre: 'Points doublés', description: 'Chaque commande du vendredi rapporte le double.', validite: 'Tous les vendredis' },
    ],
    evenements: [
      { id: 1, titre: 'Soirée Champions League', jour: 12, mois: 'OCT', lieu: 'Terrasse – Écran Géant', heure: '20h00' },
      { id: 2, titre: 'Tournoi de billard', jour: 18, mois: 'OCT', lieu: 'Salle billard', heure: '16h00' },
      { id: 3, titre: 'Coucher de soleil sur la Dibamba', jour: 25, mois: 'OCT', lieu: 'Terrasse', heure: '18h00' },
    ],
    reclamations: [
      { id: 209, commande: 209, motif: 'Plat froid', client: 'Brice I.', message: 'Mon poulet DG est arrivé froid, je voudrais une compensation.', statut: 'attente', reponse: '' },
      { id: 205, commande: 205, motif: 'Article manquant', client: 'Carine M.', message: "Il manquait un article dans ma commande.", statut: 'attente', reponse: '' },
      { id: 198, commande: 198, motif: 'Erreur de montant', client: 'Daniel K.', message: "Le montant facturé ne correspond pas à ma commande.", statut: 'encours', reponse: '' },
    ],
    resets: [],
  });

  const read = () => {
    try {
      const db = JSON.parse(localStorage.getItem(KEY));
      if (db) return db;
    } catch (e) { /* données corrompues : on repart de zéro */ }
    const db = seed();
    localStorage.setItem(KEY, JSON.stringify(db));
    return db;
  };
  const write = (db) => localStorage.setItem(KEY, JSON.stringify(db));
  const nextId = (rows) => rows.reduce((m, r) => Math.max(m, +r.id || 0), 0) + 1;

  return {
    // Lire une table (tableau) ou tout
    get: (table) => read()[table],
    find: (table, pred) => read()[table].find(pred),

    // Ajouter une ligne (l'id est créé automatiquement)
    add(table, row) {
      const db = read();
      const line = { ...row, id: row.id ?? nextId(db[table]) };
      db[table].push(line);
      write(db);
      return line;
    },

    // Modifier une ligne par son id
    update(table, id, patch) {
      const db = read();
      const line = db[table].find((r) => r.id === id);
      if (!line) return null;
      Object.assign(line, patch);
      write(db);
      return line;
    },

    // Supprimer une ligne par son id
    remove(table, id) {
      const db = read();
      db[table] = db[table].filter((r) => r.id !== id);
      write(db);
    },

    // Réglages (ex : Store.setting('fidelite'))
    setting: (name) => read().settings[name],
    setSetting(name, value) {
      const db = read();
      db.settings[name] = value;
      write(db);
    },

    // Remettre les données de départ (utile pour les tests)
    reset() {
      localStorage.removeItem(KEY);
      return read();
    },
  };
})();