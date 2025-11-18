
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Pour debug : voir ce que le formulaire envoie
echo "<pre>";
print_r($_POST);
echo "</pre>";

include 'db.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupération et nettoyage des données
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $age = intval($_POST['age']);
    $genre = $_POST['genre'];
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $adresse_complete = trim($_POST['adresse_complete']);
    $ville = trim($_POST['ville']);
    $pays = trim($_POST['pays']);
    $pseudo = trim($_POST['pseudo']);
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $profession = trim($_POST['profession']);
    $lien_profil = trim($_POST['lien_profil']);
    $centres_interets = trim($_POST['centres_interets']);
    $newsletter = isset($_POST['newsletter']) ? true : false;

    // Vérification si pseudo ou email existent déjà
    $check = $conn->prepare("SELECT * FROM users WHERE pseudo = :pseudo OR email = :email");
    $check->execute([':pseudo' => $pseudo, ':email' => $email]);
    if ($check->rowCount() > 0) {
        die("Pseudo ou email déjà utilisé !");
    }

    // Gestion de la photo
    $photo = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($file_ext), $allowed)) {
            die("Type de fichier non autorisé !");
        }

        $photo = 'uploads/' . uniqid() . '_' . basename($_FILES['photo']['name']);
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photo)) {
            die("Erreur lors de l'upload de la photo.");
        }
    }

    // Préparation et exécution de la requête
    $sql = "INSERT INTO users 
        (nom, prenom, age, genre, photo_profil, telephone, email, adresse_complete, ville, pays, pseudo, mot_de_passe, profession, lien_profil, centres_interets, newsletter)
        VALUES
        (:nom, :prenom, :age, :genre, :photo, :telephone, :email, :adresse_complete, :ville, :pays, :pseudo, :mot_de_passe, :profession, :lien_profil, :centres_interets, :newsletter)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':age', $age);
    $stmt->bindParam(':genre', $genre);
    $stmt->bindParam(':photo', $photo);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':adresse_complete', $adresse_complete);
    $stmt->bindParam(':ville', $ville);
    $stmt->bindParam(':pays', $pays);
    $stmt->bindParam(':pseudo', $pseudo);
    $stmt->bindParam(':mot_de_passe', $mot_de_passe);
    $stmt->bindParam(':profession', $profession);
    $stmt->bindParam(':lien_profil', $lien_profil);
    $stmt->bindParam(':centres_interets', $centres_interets);
    $stmt->bindParam(':newsletter', $newsletter, PDO::PARAM_BOOL);

   if ($stmt->execute()) {
     header("Location: ../php/login.php");
        exit;


} else {
    $error = $stmt->errorInfo();
    echo "❌ Erreur : " . $error[2];
}

}
?>
