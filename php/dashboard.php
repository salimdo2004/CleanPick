<?php
session_start();
include 'db.php'; // connexion PostgreSQL

// Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html"); // redirige si pas connecté
    exit;
}

// Récupération des infos utilisateur depuis la DB si besoin
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->bindParam(':id', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Si utilisateur non trouvé (rare)
if (!$user) {
    echo "Utilisateur introuvable.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../static/css/style.css">
</head>
<body>
    <h1>Bienvenue, <?php echo htmlspecialchars($user['prenom']); ?> !</h1>
    <p>Pseudo : <?php echo htmlspecialchars($user['pseudo']); ?></p>
    <p>Email : <?php echo htmlspecialchars($user['email']); ?></p>

    <?php if ($user['photo_profil']): ?>
        <img src="../php/<?php echo htmlspecialchars($user['photo_profil']); ?>" alt="Photo de profil" width="150">
    <?php endif; ?>

    <p><a href="logout.php">Déconnexion</a></p>
</body>
</html>
