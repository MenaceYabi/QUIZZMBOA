<?php
try {
    $bdd = new PDO("mysql:host=localhost;dbname=appquizz;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erreur : ".$e->getMessage());
}

// Infos de l'admin
$nom = "DJEUBACHE";
$email = "DJEUBACHEAXEL@gmail.com";
$password = "12345";

// Hash du mot de passe
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insérer dans la table admin
$stmt = $bdd->prepare("INSERT INTO admin (Nom, Email, password) VALUES (:nom, :email, :password)");
$stmt->execute([
    'nom' => $nom,
    'email' => $email,
    'password' => $hashedPassword
]);

echo "Admin ajouté avec succès !";
?>
