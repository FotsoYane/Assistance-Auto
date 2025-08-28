
    // Vérification mot de passe
    const formulaire = document.getElementById('formulaire-inscription');
    const champMotDePasse = document.querySelector('.champ-mot-de-passe');
    const champConfirmationMotDePasse = document.querySelector('.champ-confirmation-mot-de-passe');
    const messageErreur = document.getElementById('message-erreur');

    formulaire.addEventListener('submit', function(e){
      messageErreur.style.display = 'none';
      messageErreur.textContent = '';

      if (champMotDePasse.value !== champConfirmationMotDePasse.value) {
        e.preventDefault();
        messageErreur.style.display = 'block';
        messageErreur.textContent = 'Les mots de passe ne correspondent pas.';
        champConfirmationMotDePasse.focus();
        return;
      }

      e.preventDefault();
      alert("Formulaire prêt à être envoyé (démo).");
    });
