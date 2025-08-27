
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Quiz Cameroun</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
   
  </style>
  <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

  <!-- Navbar avec logo lion -->
  <div class="navbar">
    <a href="Profil.html">
          <div class="profil">
      <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="Lion Rugissant">
      <strong>EricMC256</strong>
    </div>
    </a>

     <div class="hamburger" id="hamburger">
      <div class="bar"></div>
      <div class="bar"></div>
      <div class="bar"></div>
  </div>
    <ul>
      <a href=""><li>Accueil</li></a>
      <a href=""><li>Paramètres</li></a>
     <a href="Communaute.html"> <li>Communauté</li></a>
      <a href="Documentation.html"><li>Documentation</li></a>
      <a href=""><li>Plus d'infos</li></a>
    </ul>
  </div>

  <!-- Titre du jeu -->
  <div class="logo">
    <h1>Quiz Cameroun</h1>
    <a href="https://www.design.com/maker/social/dlxddfpof3"></a>
  </div>

  <!-- Thèmes -->
  <div class="themes">
    <div class="theme">
      <img src="asset/images/Histoire.jpg" alt="Histoire">
      <div class="content">
        <h3>Histoire</h3>
        <p>Les héros et les batailles qui ont forgé le Cameroun.</p>
        <a href="histoire.html">  <button onclick="openModal('Histoire')">Jouer</button></a>
      </div>
    </div>

    <div class="theme">
      <img src="asset/images/Traditions.jpg" alt="Traditions">
      <div class="content">
        <h3>Traditions</h3>
        <p>Danses, rites, habits, et coutumes des peuples.</p>
        <a href="Traditions.php"><button onclick="openModal('Traditions')">Jouer</button></a>
      </div>
    </div>

    <div class="theme">
      <img src="asset/images/geographie.jpg" alt="Géographie">
      <div class="content">
        <h3>Géographie</h3>
        <p>Explorez les paysages et les régions camerounaises.</p>
        <button onclick="openModal('Géographie')">Jouer</button>
      </div>
    </div>

    <div class="theme">
      <img src="asset/images/gastronomie.jpg" alt="Gastronomie">
      <div class="content">
        <h3>Gastronomie</h3>
        <p>Plats traditionnels, saveurs et spécialités régionales.</p>
        <button onclick="openModal('Gastronomie')">Jouer</button>
      </div>
    </div>

    <div class="theme">
      <img src="asset/images/Social.jpg" alt="Social">
      <div class="content">
        <h3>Social</h3>
        <p>Découvrir les peuples, cultures et langues du pays.</p>
        <button onclick="openModal('Social')">Jouer</button>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div id="gameModal" class="modal">
    <div class="modal-content">
      <h2>Confirmation</h2>
      <p>Voulez-vous vraiment jouer à <span id="gameName"></span> ?</p>
      <button class="btn-yes">Oui</button>
      <button class="btn-no" onclick="closeModal()">Non</button>
    </div>
  </div>

  <script src="asset/javascript/java.js">
  </script>
</body>
</html>
