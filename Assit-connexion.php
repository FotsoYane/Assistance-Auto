<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Formulaire de connexion</title>
  <link rel="stylesheet" href="Assist-connexion.css">
</head>
<body>

  <section class="bloc-formulaire-connexion" aria-labelledby="titre-formulaire">
    <h1 id="titre-formulaire" class="titre-formulaire-connexion">Connexion</h1>

    <form id="formulaire-connexion">
      <!-- Email -->
      <div class="zone-saisie">
        <div class="icone-zone" aria-hidden>📧</div>
        <input class="champ-adresse-email" type="email" name="email" placeholder="Email" aria-label="Adresse email" required />
      </div>

      <!-- Mot de passe -->
      <div class="zone-saisie">
        <div class="icone-zone" aria-hidden>🔒</div>
        <input class="champ-mot-de-passe" type="password" name="motdepasse" placeholder="Mot de passe" aria-label="Mot de passe" required />
      </div>

      <!-- Bouton -->
     
      <button type="submit" class="bouton-se-connecter">Se connecter</button>
      <!-- Texte légal + inscription -->
      <p class="texte-informations-legales">
        En cliquant sur <strong>Se connecter</strong>, vous acceptez nos
        <a href="#" target="_blank" rel="noopener">Conditions générales</a>, notre
        <a href="#" target="_blank" rel="noopener">Politique de confidentialité</a>
        et notre <a href="#" target="_blank" rel="noopener">Politique d'utilisation des cookies</a>.
      </p>

      <p class="texte-informations-legales" style="margin-top:8px;">
        Pas encore de compte ? <a href="Assit-auto-inscription.php" target="_blank" rel="noopener">S'inscrire</a>
      </p>
    </form>
  </section>

</body>
</html>