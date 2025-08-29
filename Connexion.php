<?php
session_start();

try {
    $bdd = new PDO("mysql:host=localhost;dbname=appquizz;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erreur : " . $e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['Nom']);
    $email = trim($_POST['Email']);

    // Vérifier si l'email est valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Email invalide !";
    } else {
        // Vérifier dans la base
        $stmt = $bdd->prepare("SELECT * FROM utilisateurs WHERE Nom = ? AND Email = ?");
        $stmt->execute([$nom, $email]);
        $utilisateurs = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utilisateurs) {
            // Stocker dans la session
            $_SESSION['utilisateurs_id']  = $utilisateurs['id'];
            $_SESSION['utilisateurs_nom'] = $utilisateurs['Nom'];
            $_SESSION['utilisateurs_email'] = $utilisateurs['Email'];

            header("Location: Index.php");
            exit;
        } else {
            $error = "Nom ou Email incorrect !";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - MBOA QUIZZ</title>
<link rel="stylesheet" href="asset/css/Login.css">
</head>
<body>
<div class="login-container">
    <h2>Connexion Joueur</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="Nom" placeholder="Nom" required>
        <input type="email" name="Email" placeholder="Email" required>
        <button type="submit">Se connecter</button>
    </form>
    <p> Need an  anccount? <a href="Formulaire.php">Sign up </a></p>
</div>
</body>
</html>