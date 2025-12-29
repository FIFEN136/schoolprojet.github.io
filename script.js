// Exécute le code quand le DOM est complètement chargé
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#contactForm');
  const nom = document.querySelector('#nom');
  const email = document.querySelector('#email');
  const fichier = document.querySelector('#fichier');

  const msgNom = nom?.closest('.field')?.querySelector('.message');
  const msgEmail = document.querySelector('#emailHelp');

  // ⚠️ On ajoute une zone message pour le fichier si elle n’existe pas
  let msgFichier = fichier.closest('.field').querySelector('.message');
  if (!msgFichier) {
    msgFichier = document.createElement("div");
    msgFichier.classList.add("message");
    fichier.closest('.field').appendChild(msgFichier);
  }

  const result = document.querySelector('#result');

  const reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  // Affiche une erreur
  function setErreur(input, zone, texte) {
    if (!input || !zone) return;
    input.classList.add('erreur');
    zone.textContent = texte;
  }

  // Efface une erreur
  function clearErreur(input, zone) {
    if (!input || !zone) return;
    input.classList.remove('erreur');
    zone.textContent = '';
  }

  // Validation en temps réel
  nom?.addEventListener('input', () => {
    if (nom.value.trim() === '') setErreur(nom, msgNom, 'Champ obligatoire');
    else clearErreur(nom, msgNom);
  });

  email?.addEventListener('input', () => {
    if (!reEmail.test(email.value.trim())) setErreur(email, msgEmail, 'Format e-mail invalide');
    else clearErreur(email, msgEmail);
  });

  fichier?.addEventListener('change', () => {
    if (!fichier.value) setErreur(fichier, msgFichier, 'Veuillez sélectionner un fichier');
    else clearErreur(fichier, msgFichier);
  });

  // Validation au submit
  form?.addEventListener('submit', (e) => {
    let erreurs = 0;

    // ❌ PLUS de preventDefault → on laisse soumettre si OK

    if (nom.value.trim() === '') {
      setErreur(nom, msgNom, 'Champ obligatoire');
      erreurs++;
    }

    if (!reEmail.test(email.value.trim())) {
      setErreur(email, msgEmail, 'Format e-mail invalide');
      erreurs++;
    }

    if (!fichier.value) {
      setErreur(fichier, msgFichier, 'Veuillez sélectionner un fichier');
      erreurs++;
    }

    if (erreurs > 0) {
      e.preventDefault(); // ❗ Empêche l’envoi seulement si erreurs
      result.textContent = 'Veuillez corriger les erreurs avant l’envoi.';
    } else {
      // Laisse le formulaire partir vers traitement.php !
      result.textContent = `Merci ${nom.value.trim()}, votre message est en cours d’envoi…`;
    }
  });
});
