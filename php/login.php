<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = trim($_POST['pseudo']);
    $mot_de_passe = $_POST['mot_de_passe'];

    if (empty($pseudo) || empty($mot_de_passe)) {
        $response['error'] = "Veuillez remplir tous les champs.";
        echo json_encode($response);
        exit;
    }

    try {
        $sql = "SELECT * FROM users WHERE pseudo = :pseudo";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':pseudo', $pseudo);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($mot_de_passe, $user['mot_de_passe'])) {
            $response['error'] = "Pseudo ou mot de passe incorrect.";
            echo json_encode($response);
            exit;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['pseudo'] = $user['pseudo'];
        $_SESSION['prenom'] = $user['prenom'];

        $response['success'] = true;
        $response['prenom'] = $user['prenom'];
        $response['photo'] = $user['photo_profil'] ?: '../images/user.jpg';

        echo json_encode($response);
        exit;

    } catch (PDOException $e) {
        $response['error'] = "Erreur serveur : " . $e->getMessage();
        echo json_encode($response);
        exit;
    }
} else {
    $response['error'] = "Requête invalide.";
    echo json_encode($response);
}
?>
