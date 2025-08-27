<?php
$servername = "localhost";
$username = "root";  // Utilisateur par défaut pour XAMPP
$password = "";      // Mot de passe par défaut (souvent vide)
$bddname = "appquizz"; // Nom de la base de données

try {
    // Créer une connexion à la base de données
    $bdd = new PDO("mysql:host=$servername;dbname=appquizz", $username, $password);
    // Définir le mode d'erreur de PDO pour lancer des exceptions
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Gérer les erreurs de connexion
    echo "Échec de la connexion : " . $e->getMessage();
    exit();             
}
?>