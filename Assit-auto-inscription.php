<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Formulaire d'inscription</title>
  <link rel="stylesheet" href="Assist-auto-inscription.css">
</head>
<body>

  <section class="bloc-inscription" aria-labelledby="titre-formulaire">
    <h1 id="titre-formulaire" class="titre-inscription">Inscription</h1>

    <form id="formulaire-inscription" novalidate>
      <!-- Email -->
      <div class="champ-saisi">
        <div class="icone-champ" aria-hidden>👤</div>
        <input class="champ-email" type="email" name="email" placeholder="Email" aria-label="Email" required />
      </div>

      <!-- Mot de passe -->
      <div class="champ-saisi">
        <div class="icone-champ" aria-hidden>🔒</div>
        <input class="champ-mot-de-passe" type="password" name="motdepasse" placeholder="Mot de passe" aria-label="Mot de passe" minlength="6" required />
      </div>

      <!-- Confirmer mot de passe -->
      <div class="champ-saisi">
        <div class="icone-champ" aria-hidden>🔒</div>
        <input class="champ-confirmation-mot-de-passe" type="password" name="motdepasse_conf" placeholder="Répétez votre mot de passe" aria-label="Répétez votre mot de passe" minlength="6" required />
      </div>

      <!-- Téléphone -->
      <div class="champ-saisi">
        <div class="icone-champ" aria-hidden>📞</div>
        <input class="champ-telephone" type="tel" name="telephone" placeholder="Téléphone" aria-label="Téléphone" pattern="[\+0-9\-\s]{6,20}" />
      </div>

      <!-- Rôle -->
      <div class="champ-saisi">
        <div class="icone-champ" aria-hidden>👥</div>
        <select name="role" class="champ-role" aria-label="Rôle">
          <option value="utilisateur">Sélectionnez votre rôle</option>
          <option value="automobiliste" selected>Station-Service</option>
          <option value="passager">Automobiliste</option>
          <option value="professionnel">Mecanicien</option>
        </select>
      </div>

      <!-- Marque et modèle -->
      <div class="champ-saisi">
        <div class="icone-champ" aria-hidden>🚗</div>
        <input class="champ-vehicule" type="text" name="vehicule" placeholder="Marque et modèle du véhicule" aria-label="Marque et modèle du véhicule" />
      </div>

      <!-- Erreur affichage -->
      <div id="message-erreur" class="message-erreur" role="alert" aria-live="polite" style="display:none;"></div>

      <!-- Bouton -->
      <button type="submit" class="bouton-valider">S'inscrire</button>

      <!-- Texte légal + connexion -->
      <p class="texte-informations">
        En cliquant sur S'inscrire, vous acceptez nos
        <a href="#" target="_blank" rel="noopener">Conditions générales</a>, notre
        <a href="#" target="_blank" rel="noopener">Politique de confidentialité</a>
        et notre <a href="#" target="_blank" rel="noopener">politique d'utilisation des cookies</a>.
      </p>

      <p class="texte-informations" style="margin-top:8px;">
        Avez-vous déjà un compte ? <a href="Assit-connexion.php" target="_blank" rel="noopener">Connexion</a>
      </p>
    </form>
  </section>
  <script src="Assist-auto-inscription.js"></script>
</body>
</html>