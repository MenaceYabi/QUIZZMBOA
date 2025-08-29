<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

try {
    $bdd = new PDO("mysql:host=localhost;dbname=appquizz;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erreur : ".$e->getMessage());
}


if(isset($_POST['user_action'])){
    if($_POST['user_action']=='add'){
        $stmt = $bdd->prepare("INSERT INTO utilisateurs (Nom,Datedenaissance,Email,Numerodetelephone) VALUES (?,?,?,?)");
        $stmt->execute([
            'Nom'=>$_POST['Nom'],
            'Datedenaissance'=>$_POST['Datedenaissance'],
            'Email'=>$_POST['Email'],
            'Numerodetelephone'=>$_POST['Numerodetelephone']
        ]);
    } elseif($_POST['user_action']=='edit'){
        $stmt = $bdd->prepare("UPDATE utilisateurs SET Nom=?,Datedenaissance=? ,Email=?,Numerodetelephone=? WHERE id=:id");
        $stmt->execute([
            'Nom'=>$_POST['Nom'],
            'Datedenaissance'=>$_POST['Datedenaissance'],
            'Email'=>$_POST['Email'],
            'Numerodetelephone'=>$_POST['Numerodetelephone'],
            'id'=>$_POST['id']
        ]);
    } elseif($_POST['user_action']=='delete'){
        $stmt = $bdd->prepare("DELETE FROM utilisateurs WHERE id=:id");
        $stmt->execute(['id'=>$_POST['id']]);
    }
    header("Location: Administrateur.php#users");
    exit;
}

// --- TRAITEMENT CRUD QUESTIONS ---
if(isset($_POST['question_action'])){
    if($_POST['question_action']=='add'){
        $stmt = $bdd->prepare("INSERT INTO questions (theme,question,reponse,documentation,Choix) VALUES (:theme,:questions,:reponse,:Choix)");
        $stmt->execute([
            'theme'=>$_POST['theme'],
            'questions'=>$_POST['questions'],
            'reponse'=>$_POST['reponse_documentation'],
            'Choix'=>$_POST['Choix']
        ]);
    } elseif($_POST['question_action']=='edit'){
        $stmt = $bdd->prepare("UPDATE questions SET theme=:theme,questions=:question,reponse_documentation=:reponse,Choix=:Choix WHERE id=:id");
        $stmt->execute([
            'theme'=>$_POST['theme'],
            'question'=>$_POST['questions'],
            'reponse'=>$_POST['reponse_documentation'],
            'Choix'=>$_POST['Choix'],
            'id'=>$_POST['id']
        ]);
    } elseif($_POST['question_action']=='delete'){
        $stmt = $bdd->prepare("DELETE FROM questions WHERE id=:id");
        $stmt->execute(['id'=>$_POST['id']]);
    }
    header("Location: admin_panel.php#questions");
    exit;
}

// --- RECUPERER LES UTILISATEURS ET QUESTIONS ---
$users = $bdd->query("SELECT * FROM utilisateurs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$questions = $bdd->query("SELECT * FROM questions ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);


// Récupérer utilisateurs
$users = $bdd->query("SELECT * FROM utilisateurs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - MBOA QUIZZ</title>
<link rel="stylesheet" href="asset/css/Admin.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <h2>MBOA QUIZZ Admin</h2>
    <ul>
        <li onclick="showSection('dashboard')">Tableau de bord</li>
        <li onclick="showSection('users')">Gérer les utilisateurs</li>
        <li onclick="showSection('questions')">Gérer les questions</li>
        <li onclick="logout()">Déconnexion</li>
    </ul>
</div>

<div class="main-content">
    <!-- Dashboard -->
        <section id="dashboard" class="section active">
    <h1>Bienvenue, <?php echo $_SESSION['admin_nom']; ?> !</h1>

    <!-- STATS -->
    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $bdd->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn(); ?></h3>
            <p>Utilisateurs totaux</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $bdd->query("SELECT COUNT(*) FROM questions")->fetchColumn(); ?></h3>
            <p>Questions totales</p>
        </div>
        <!-- Exemple compteur ajouté / modifié / supprimé (à implémenter selon ton historique) -->
        <div class="stat-card">
            <h3>5</h3>
            <p>Questions ajoutées</p>
        </div>
        <div class="stat-card">
            <h3>2</h3>
            <p>Utilisateurs modifiés</p>
        </div>
    </div>

    <!-- HISTORIQUE DES ACTIONS ADMIN -->
    <h2>Historique des actions</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Action</th><th>Table</th><th>Date</th></tr>
        </thead>
        <tbody>
        <?php
        // Exemple : récupérer l'historique dans une table 'admin_logs'
        $logs = $bdd->query("SELECT * FROM admin ORDER BY Date DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
        foreach($logs as $log):
        ?>
            <tr>
                <td><?php echo $log['id']; ?></td>
                <td><?php echo $log['action']; ?></td>
                <td><?php echo $log['table_name']; ?></td>
                <td><?php echo $log['Date']; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>


    <!-- Utilisateurs -->
    <section id="users" class="section">
        <h1>Utilisateurs</h1>
        <button onclick="openModal('addUserModal')">Ajouter Utilisateur</button>
        <table>
            <thead>
                <tr><th>ID</th><th>Nom</th><th>Date de naissance</th><th>Email</th><th>Téléphone</th><th>Score</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['Nom']; ?></td>
                    <td><?php echo $user['Datedenaissance']; ?></td>
                    <td><?php echo $user['Email']; ?></td>
                    <td><?php echo $user['Numerodetelephone']; ?></td>
                    <td><?php echo $user['score'] ?? 0; ?></td>
                    <td>
                        <button onclick="openEditUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">Modifier</button>
                        <button onclick="openDeleteUser(<?php echo $user['id']; ?>)">Supprimer</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <!-- Questions -->
    <section id="questions" class="section">
        <h1>Questions</h1>
        <button onclick="openModal('addQuestionModal')">Ajouter Question</button>
        <table>
            <thead>
                <tr><th>ID</th><th>Thème</th><th>Question</th><th>Réponse</th><th>Documentation</th><th>Choix</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($questions as $q): ?>
                <tr>
                    <td><?php echo $q['id']; ?></td>
                    <td><?php echo $q['theme']; ?></td>
                    <td><?php echo $q['question']; ?></td>
                    <td><?php echo $q['reponse']; ?></td>
                    <td><?php echo $q['documentation']; ?></td>
                    <td><?php echo $q['Choix']; ?></td>
                    <td>
                        <button onclick="openEditQuestion(<?php echo htmlspecialchars(json_encode($q)); ?>)">Modifier</button>
                        <button onclick="openDeleteQuestion(<?php echo $q['id']; ?>)">Supprimer</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>

<!-- --- MODAL AJOUT UTILISATEUR --- -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addUserModal')">&times;</span>
        <h2>Ajouter Utilisateur</h2>
        <form method="POST">
            <input type="hidden" name="user_action" value="add">
            <input type="text" name="Nom" placeholder="Nom" required>
            <input type="date" name="Datedenaissance" placeholder="Date de naissance" required>
            <input type="email" name="Email" placeholder="Email" required>
            <input type="text" name="Numerodetelephone" placeholder="Téléphone" required>
            <button type="submit">Ajouter</button>
        </form>
    </div>
</div>

<!-- --- MODAL AJOUT QUESTION --- -->
<div id="addQuestionModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addQuestionModal')">&times;</span>
        <h2>Ajouter Question</h2>
        <form method="POST">
            <input type="hidden" name="question_action" value="add">
            <input type="text" name="theme" placeholder="Thème" required>
            <input type="text" name="questions" placeholder="Question" required>
            <input type="text" name="reponse_documentation" placeholder="Réponse / Documentation" required>
            <input type="text" name="Choix" placeholder="Choix séparés par des virgules" required>
            <button type="submit">Ajouter</button>
        </form>
    </div>
</div>

<script src="asset/javascript/Admin.js">
</script>

</body>
</html>