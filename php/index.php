<?php
session_start();
include 'db.php'; // connexion PostgreSQL

// Récupération des infos utilisateur si connecté
$user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CleanPick</title>
  <link rel="stylesheet" href="../static/css/style.css">
  <style>
    /* Styles simples pour modal */
    .modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6); }
    .modal-content { background: #fff; margin: 10% auto; padding: 20px; width: 300px; border-radius: 8px; position: relative; }
    .close { position: absolute; top: 10px; right: 15px; cursor: pointer; font-size: 20px; }
  </style>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="marquee">
        <p>🌱 Bienvenue chez CleanPick – Des solutions écologiques pour un monde plus propre ! 🌍</p>
        <p>♻️ Profitez de nos services de nettoyage 100% respectueux de l’environnement.</p>
        <p>🚀 Rejoignez le mouvement CleanPick pour un futur plus vert !</p>
    </div>
</div>

<!-- Header -->
<header class="header">
  <div class="logo">
    <img src="../images/logo.png" alt="Logo CleanPick">
  </div>

  <!-- Menu principal -->
  <nav class="menu" aria-label="Navigation principale">
    <ul>
      <li><a href="#">Accueil</a></li>
      
      <li class="dropdown">
        <a href="#">Services ▾</a>
        <ul class="submenu">
          <li><a href="#">Nettoyage écologique</a></li>
          <li><a href="#">Collecte des déchets</a></li>
          <li><a href="#">Recyclage</a></li>
        </ul>
      </li>
      
      <li><a href="#">Pourquoi CleanPick ?</a></li>
      
      <li class="dropdown">
        <a href="#">Nos solutions ▾</a>
        <ul class="submenu">
          <li><a href="#">Solutions pour entreprises</a></li>
          <li><a href="#">Solutions pour particuliers</a></li>
          <li><a href="#">Solutions événementielles</a></li>
        </ul>
      </li>
      
      <li><a href="#">Contact</a></li>
    </ul>
  </nav>

  <!-- Zone utilisateur -->
  <div class="user-area">
    <?php if ($user): ?>
        <!-- Utilisateur connecté -->
        <img src="<?php echo htmlspecialchars($user['photo_profil'] ?: '../images/user.jpg'); ?>" class="avatar" alt="Avatar">
        <div class="user-menu">
            <ul>
                <li><?php echo htmlspecialchars($user['prenom']); ?></li>
                <li><a href="#" id="link-settings">Paramètres</a></li>
                <li><a href="logout.php" id="btn-logout">Déconnexion</a></li>
            </ul>
        </div>
    <?php else: ?>
        <!-- Utilisateur non connecté -->
        <img src="../images/user.jpg" class="avatar" alt="Avatar">
        <div class="user-menu">
            <ul>
                <li><a href="#" id="btn-login" onclick="openLoginModal()">Se connecter</a></li>
                <li><a href="signup.html" id="btn-signup">S'inscrire</a></li>
            </ul>
        </div>
    <?php endif; ?>
  </div>
</header>

<!-- Contenu principal -->
<main>
  <section>
    <h1>Bienvenue sur CleanPick</h1>
    <p>Découvrez nos solutions écologiques pour un monde plus propre.</p>
  </section>
</main>

<!-- Modal de connexion -->
<div id="login-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeLoginModal()">&times;</span>
        <h2>Connexion</h2>
        <form action="login.php" method="POST">
            <label>Email</label><br>
            <input type="email" name="email" required><br><br>
            <label>Mot de passe</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</div>

<script>
function openLoginModal() {
    document.getElementById('login-modal').style.display = 'block';
}
function closeLoginModal() {
    document.getElementById('login-modal').style.display = 'none';
}

// Fermer le modal en cliquant en dehors
window.onclick = function(event) {
    const modal = document.getElementById('login-modal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</body>
</html>
