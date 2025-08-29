<?php
  include"traitement.php";
 $boolerro= false;
// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST" ) {         
    if (!empty($_POST['nom']) && !empty($_POST['email']) && !empty($_POST['telephone']) && !empty($_POST['date_naissance'])) {
        // Récupérer les données du formulaire
        $nom = $_POST['nom'];
        $email = $_POST['email']; 
        $telephone = $_POST['telephone'];
        $date_naissance = $_POST['date_naissance'];
        
        
          $stmt = $bdd->prepare("INSERT INTO utilisateurs (Nom, Email, Numerodetelephone, Datedenaissance) VALUES (?,?,?,?)");
          $stmt->execute([$nom, $email, $telephone, $date_naissance]); 
           // Préparer la requête SQL pour insérer les données
        
        
          // Exécuter la requête
          if ($stmt) {
              // Si l'insertion est réussie, rediriger vers la page d'accueil
              header("Location: Index.php");
              exit();
          } else {
              // Si l'insertion échoue, afficher un message d'erreur
              $error = "Erreur lors de l'inscription. Veuillez réessayer.";
              $boolerro = true;
          }
        }
        
    }else {
            // Si le formulaire n'est pas correctement rempli
            $error= "Veuillez remplir tous les champs du formulaire.";
            $boolerro= true;
      }
    
  
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - MBOA QUIZZ</title>
  <style>
    body {
      font-family: Arial, sans-serif;
       background: #121212;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
       background: #1e1e1e;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      width: 350px;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #f3f4f5ff;
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
      color: white;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    button {
      margin-top: 15px;
      width: 100%;
      padding: 12px;
      background: #3498db;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Inscription au Quiz</h2>
    <?php if ($boolerro): ?>
      <p style="color: red; text-align: center;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form  method="POST">
      <label for="nom">Nom complet :</label>
      <input type="text" id="nom" name="nom">

      <label for="date_naissance">Date de naissance :</label>
      <input type="date" id="date_naissance" name="date_naissance">

      <label for="email">Email :</label>
      <input type="email" id="email" name="email">


      <label for="telephone">Numéro de téléphone :</label>
      <input type="tel" id="telephone" name="telephone" placeholder="+237 699..." >
       <button type="submit">S'inscrire</button>
    </form>
  </div>
</body>
</html>