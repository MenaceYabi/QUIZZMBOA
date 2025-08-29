<?php
session_start();

try {
    $bdd = new PDO("mysql:host=localhost;dbname=appquizz;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erreur : ".$e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['Nom'];
    $email = $_POST['Email'];
    $password = $_POST['password'];

    $stmt = $bdd->prepare("SELECT * FROM admin WHERE Nom = :nom AND Email = :email");
    $stmt->execute(['nom'=>$nom, 'email'=>$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nom'] = $admin['Nom'];
        header("Location: Administrateur.php");
        exit;
    } else {
        $error = "Nom, Email ou mot de passe incorrect !";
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
    <h2>Connexion Admin</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="Nom" placeholder="Nom" required>
        <input type="email" name="Email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>
</div>
</body>
</html>
