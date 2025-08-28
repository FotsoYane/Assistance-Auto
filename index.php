<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AssistAuto — Assistance Routière</title>
  <!-- Police moderne & icônes proches du rendu de la maquette -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <!-- Feuille de style principale -->
  <link rel="stylesheet" href="Code-Assist-Auto.css" />
</head>
<body>
  <!--HEADER (logo + menu + inscription/connexion) -->
  <header class="header">
    <div class="container header__inner">
      <!-- Logo + nom -->
      <a class="brand" href="#">
        <img src="logo assist-auto.jpg" alt="ASSIST-AUTO">
        <span>ASSIST-AUTO</span>
      </a>

      <!-- Navigation principale -->
      <nav class="nav" id="nav">
        <a href="#" class="nav__link active"><b>ACCEUIL</b></a>
        <a href="#about" class="nav__link"><b>À PROPOS</b></a>
        <a href="#services" class="nav__link"><b>SERVICES</b></a>
        <a href="#contact" class="nav__link"><b>CONTACT</b></a>
      </nav>

      <!-- Actions à droite (inscription/connexion) -->
      <div class="header__actions">
        <a class="btn btn--outline" href="Assit-connexion.php">SE CONNECTER</a>
        <button class="burger" id="burger" aria-label="Ouvrir le menu">
          <i class='bx bx-menu-alt-right'></i>
        </button>
      </div>
    </div>
  </header>

  <!--HERO (bannière principale)-->
  <section class="hero">
    <!-- Image de fond (remplace par ta photo) -->
    <img class="hero__bg" src="photo-assist-auto1.jpg" alt="Assistance auto - visuel">
    <div class="container hero__content">
      <p class="eyebrow">BIENVENUE SUR ASSIST-AUTO</p>
      <h1>Assistance routière <br> rapide & fiable.</h1>
      <p class="subtitle">
        <b>Panne, crevaison, batterie à plat, remorquage : notre réseau d'intervenants
        vous dépanne 24/7 partout au Cameroun.</b>
      </p>

      <!-- Boutons principaux -->
      <div class="hero__cta">
        <a href="#contact" class="btn btn--primary">Intervention immédiate</a>
        <a href="#contact" class="btn btn--ghost">Obtenir un devis</a>
      </div>

      <!-- Onglets (mêmes positions que la maquette) -->
      <div class="hero__tabs">
        <a href="#contact" class="tab active"><i class='bx bx-wrench'></i> Dépannage</a>
        <a href="#contact" class="tab"><i class='bx bx-car'></i> Remorquage</a>
        <a href="#contact" class="tab"><i class='bx bx-message-dots'></i> Conseils</a>
      </div>
    </div>
  </section>

  <!--FEATURES (3 cartes d’avantages)-->
  <section class="features">
    <div class="container features__grid">
      <!-- Carte 1 -->
      <article class="card">
        <div class="card__icon"><i class='bx bx-tachometer'></i></div>
        <h3>Intervention Rapide</h3>
        <p>Temps moyen d'arrivée: &lt; 30 min en zone urbaine, grâce à la géolocalisation.</p>
        <a href="#services" class="card__link" aria-label="Voir services"><i class='bx bx-right-arrow-alt'></i></a>
      </article>

      <!-- Carte 2 -->
      <article class="card">
        <div class="card__icon"><i class='bx bx-user-voice'></i></div>
        <h3>Experts Vérifiés</h3>
        <p>Partenaires certifiés et évalués, pour un service de qualité et sécurisé.</p>
        <a href="#services" class="card__link" aria-label="Voir services"><i class='bx bx-home-alt-2'></i></a>
      </article>

      <!-- Carte 3 -->
      <article class="card">
        <div class="card__icon"><i class='bx bx-shield-quarter'></i></div>
        <h3>Assistance 24/7</h3>
        <p>Support par chat / appel en continu avec suivi en temps réel.</p>
        <a href="#services" class="card__link" aria-label="Voir services"><i class='bx bx-cog'></i></a>
      </article>
    </div>
  </section>

  <!--ABOUT (texte + visuel + badges)-->
  <section class="about">
  <div class="about-text">
    <h5>À PROPOS DE NOUS</h5>
    <h2>Nous offrons une assistance automobile d'exception.</h2>
    <p>
      De l'intervention express à la maintenance préventive, AssistAuto regroupe 
      professionnels, outils et technologie pour réduire votre immobilisation et sécuriser vos trajets.
    </p>
    <ul>
      <li>✔ Suivi temps réel des interventions.</li>
      <li>✔ App mobile & web pour déclencher une demande.</li>
      <li>✔ Support 24/7 et paiement sécurisé.</li>
    </ul>
    <a href="#" class="btn">En savoir plus</a>
  </div>

  <div class="about-image">
    <img src="photo-assist-auto2.jpg" alt="Mécanicien au garage" >
    <div class="badge">5+ Années d'expérience</div>
  </div>
</section>

  <!--SERVICES (3 cartes visuelles)-->
  <section id="services" class="services">
    <div class="container">
      <p class="eyebrow"><b>Services</b></p>
      <h2 class="solution">Solutions d'assistance automobile</h2>

      <div class="services__grid">
        <!-- Service 1 -->
        <article class="service">
          <div class="service__img"><img src="photo-assist-auto1.jpg" alt="Intervention rapide"></div>
          <div class="service__content">
            <h3>Crevaison & roue de secours</h3>
            <p>Remplacement de pneu sur place, vérification pression et serrage sécurisé.</p>
            <a href="#contact" class="btn btn--pill">Demander</a>
          </div>
        </article>

        <!-- Service 2 -->
        <article class="service">
          <div class="service__img"><img src="photo-assist-auto2.jpg" alt="Remorquage"></div>
          <div class="service__content">
            <h3>Remorquage</h3>
            <p>Transport sécurisé vers le garage de votre choix ou un partenaire agréé.</p>
            <a href="#contact" class="btn btn--pill">Demander</a>
          </div>
        </article>

        <!-- Service 3 -->
        <article class="service">
          <div class="service__img"><img src="photo-assist-auto3.jpg" alt="Batterie"></div>
          <div class="service__content">
            <h3>Démarrage / Batterie</h3>
            <p>Booster sur place, test batterie/alternateur et remplacement si nécessaire.</p>
            <a href="#contact" class="btn btn--pill">Demander</a>
          </div>
        </article>
      </div>
    </div>
  </section>
  

  <!--FOOTER (formulaire + liens)-->
    <div class="contact-container">
      <div class="contact-form">
        <h2>Contactez-nous</h2>
        <p>Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
        <form action="#" method="POST">
          <label for="name">Nom complet</label>
          <input type="text" id="name" name="name" placeholder="Votre nom" required>

          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Votre email" required>

          <label for="subject">Sujet</label>
          <input type="text" id="subject" name="subject" placeholder="Sujet de votre message" required>

          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" placeholder="Votre message..." required></textarea>

          <button type="submit">Envoyer</button>
        </form>
      </div>
    </div>

  <!-- Barre du bas -->
    <footer>
      <div class="contact-info">
        <h3><b>NOS COORDONNEES</b></h3>
        <p><b>Email: assistauto@.com</b></p>
        <p><b>Téléphone: +237 6 97 67 39 60</b></p>
        <p><b>Ville: bonaberie-Douala</b>,<b> Pays: Cameroun</b></p>
        <p><b>© 2025 — AssistAuto — Tous droits réservés.</b></p>
      </div>  
    </footer>
    


  <!-- Script d’interactions -->
  <script src="Code-Assit-Auto.js"></script>
</body>
</html>