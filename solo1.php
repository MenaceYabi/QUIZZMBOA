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

// Récupération du thème demandé par URL (ex: quiz.php?theme=Tradition)
$theme = isset($_GET['theme']) ? $_GET['theme'] : 'Tradition';

// Préparer la requête pour éviter injection
$stmt = $bdd->prepare("SELECT id, question, choix, reponse, documentation FROM questions WHERE theme = ?");
$stmt->bind_param("s", $theme);
$stmt->execute();   
$res = $stmt->get_result();

$questions = [];
while ($row = $res->fetch_assoc()) {
    // décoder la colonne 'choix' (JSON)
    $opts = json_decode($row['choix'], true);
    if (!is_array($opts)) {
        // si mauvais format, essayer de découper par |
        $opts = explode('|', $row['choix']);
    }
    // s'assurer qu'il y a la bonne réponse dans les options
    if (!in_array($row['reponse'], $opts)) {
        $opts[] = $row['reponse'];
    }
    // format que JS attend : q, options (array), answer, doc
    $questions[] = [
        'id' => (int)$row['id'],
        'q' => $row['question'],
        'options' => $opts,
        'answer' => $row['reponse'],
        'doc' => $row['documentation']
    ];
}

$stmt->close();
$conn->close();

$questions_json = json_encode($questions, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Quiz - <?= htmlspecialchars($theme) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    :root{--bg1:#2e026d;--bg2:#0f0f0f;--card:#1a1a1a;--accent:orange}
    body{font-family: 'Segoe UI', Tahoma, sans-serif; background: linear-gradient(180deg,var(--bg1),var(--bg2)); color:#fff; margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;}
    .container{width:100%;max-width:480px;background:var(--card);border-radius:16px;padding:20px;box-shadow:0 10px 30px rgba(0,0,0,0.6);}
    h1{margin:0 0 12px;font-size:20px}
    .progress{height:14px;background:#333;border-radius:10px;overflow:hidden;display:flex}
    .progress .segment{height:100%;}
    .question{font-size:18px;margin:18px 0;}
    .answers button{display:block;width:100%;padding:12px;margin:8px 0;border-radius:10px;border:0;background:#2e2e2e;color:#fff;font-size:16px;cursor:pointer;transition:transform .12s}
    .answers button:active{transform:scale(.995)}
    .answers button.correct{background:#1e7a1e}
    .answers button.wrong{background:#a32323}
    .next-btn{display:inline-block;margin-top:12px;padding:10px 14px;border-radius:10px;background:var(--accent);border:0;font-weight:700;cursor:pointer}
    .hidden{display:none}
    #result{margin-top:14px}
    .ratee{background:#262626;border-radius:10px;padding:10px;margin:10px 0;text-align:left;cursor:pointer}
    .doc{display:none;background:#333;padding:10px;border-radius:8px;margin-top:6px;font-size:14px}
    .small{font-size:13px;color:#ccc}
    .top-bar{display:flex;justify-content:space-between;align-items:center}
    .btn-ghost{background:transparent;border:1px solid #444;padding:6px 8px;border-radius:8px;color:#fff;cursor:pointer}
  </style>
</head>
<body>
  <div class="container">
    <div class="top-bar">
      <h1>Quiz — <?= htmlspecialchars($theme) ?></h1>
      <button class="btn-ghost" onclick="location.href='<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>'">Recharger</button>
    </div>

    <div class="progress" id="progressBar" aria-hidden="true"></div>

    <div id="quiz">
      <div class="question" id="question">Chargement...</div>
      <div class="answers" id="answers"></div>
      <button class="next-btn hidden" id="nextBtn" onclick="nextQuestion()">Suivant</button>
    </div>

    <div id="result" class="hidden"></div>
    <div id="ratees" class="hidden"></div>
  </div>

<script>
/* Données injectées depuis PHP */
let questions = <?= $questions_json ?>;

// Etat
let current = 0;
let score = 0;
let wrong = []; // stocke les objets de question ratées
let progressSegments = []; // pour garder les segments affichés

// Si aucune question
if (!questions || questions.length === 0) {
  document.getElementById('quiz').innerHTML = '<p>Aucune question trouvée pour ce thème.</p>';
} else {
  // garantir que chaque question a 4 options et mélanger
  questions.forEach(q => {
    // s'assurer que q.options est un tableau
    if (!Array.isArray(q.options)) q.options = [q.answer];
    // remplir jusqu'à 4 en générant faux choix si nécessaire
    while (q.options.length < 4) {
      let fake = 'Option ' + Math.floor(Math.random()*1000);
      if (!q.options.includes(fake)) q.options.push(fake);
    }
    // si plus de 4, tronquer (optionnel)
    q.options = q.options.slice(0,4);
    // mélanger
    q.options.sort(() => Math.random() - 0.5);
  });

  // afficher la première question
  loadQuestion();
}

const qEl = document.getElementById('question');
const answersEl = document.getElementById('answers');
const nextBtn = document.getElementById('nextBtn');
const progressBar = document.getElementById('progressBar');

function segmentWidth() {
  return 100 / questions.length;
}

function renderProgressSegment(color) {
  let seg = document.createElement('div');
  seg.className = 'segment';
  seg.style.width = segmentWidth() + '%';
  seg.style.background = color;
  progressBar.appendChild(seg);
  progressSegments.push(seg);
}

function loadQuestion() {
  nextBtn.classList.add('hidden');
  answersEl.innerHTML = '';

  const q = questions[current];
  qEl.textContent = (current + 1) + '. ' + q.q;

  q.options.forEach(opt => {
    let btn = document.createElement('button');
    btn.innerText = opt;
    btn.onclick = () => checkAnswer(btn, opt, q);
    answersEl.appendChild(btn);
  });

  // accessibilité: focus premier bouton
  const first = answersEl.querySelector('button');
  if (first) first.focus();
}

function checkAnswer(button, answer, q) {
  // empêcher double clic / nouvelles sélections
  Array.from(answersEl.children).forEach(b => b.disabled = true);

  const correct = (answer === q.answer);
  if (correct) {
    button.classList.add('correct');
    score++;
    renderProgressSegment('green');
  } else {
    button.classList.add('wrong');
    renderProgressSegment('red');
    // stocker l'objet (on clone les champs nécessaires pour replay)
    wrong.push({
      id: q.id,
      q: q.q,
      options: q.options.slice(),
      answer: q.answer,
      doc: q.doc
    });
  }

  nextBtn.classList.remove('hidden');
}

function nextQuestion() {
  current++;
  if (current < questions.length) {
    loadQuestion();
  } else {
    finishQuiz();
  }
}

function finishQuiz() {
  document.getElementById('quiz').classList.add('hidden');
  const resultDiv = document.getElementById('result');
  resultDiv.classList.remove('hidden');
  resultDiv.innerHTML = `
    <p class="small">Vous avez obtenu <strong>${score}</strong> / ${questions.length}</p>
    <div style="margin-top:10px">
      <button class="next-btn" onclick="showRatees()">Consulter questions ratées</button>
      <button class="next-btn" onclick="shareScore()">Partager mon score</button>
      <button class="next-btn" onclick="replayAll()">Rejouer tout</button>
      <button class="next-btn" onclick="replayWrong()" ${wrong.length===0? 'disabled' : ''}>Rejouer ratées (${wrong.length})</button>
    </div>
  `;
  // si on veut forcer la barre complète si il n'y a pas assez de segments (sécurité)
  // (déjà remplie par renderProgressSegment)
}

function showRatees() {
  const rateeDiv = document.getElementById('ratees');
  rateeDiv.classList.remove('hidden');
  rateeDiv.innerHTML = '<h3>Questions ratées :</h3>';
  if (wrong.length === 0) {
    rateeDiv.innerHTML += '<p class="small">Aucune question ratée. Bravo !</p>';
    return;
  }
  wrong.forEach((w, idx) => {
    const block = document.createElement('div');
    block.className = 'ratee';
    block.innerHTML = `<strong>❌ Q${idx+1}:</strong> ${w.q}`;
    block.onclick = () => toggleDoc(idx);
    const doc = document.createElement('div');
    doc.className = 'doc';
    doc.id = 'doc-' + idx;
    doc.innerHTML = `<p class="small"><b>Bonne réponse :</b> ${w.answer}</p><p>${w.doc || 'Pas d\'explication disponible.'}</p>`;
    rateeDiv.appendChild(block);
    rateeDiv.appendChild(doc);
  });
  // faire défiler vers la section
  rateeDiv.scrollIntoView({behavior:'smooth'});
}

function toggleDoc(i) {
  const d = document.getElementById('doc-' + i);
  d.style.display = (d.style.display === 'block') ? 'none' : 'block';
}

function shareScore() {
  let shared = JSON.parse(localStorage.getItem('sharedQuizzes') || '[]');
  shared.push({
    theme: "<?= addslashes($theme) ?>",
    score: score,
    total: questions.length,
    wrongCount: wrong.length,
    date: new Date().toLocaleString()
  });
  localStorage.setItem('sharedQuizzes', JSON.stringify(shared));
  alert('Score enregistré localement. Voir "Communauté" (fonctionalité simple).');
}

function replayAll() {
  // reset et rejouer toutes les questions
  current = 0;
  score = 0;
  wrong = [];
  progressBar.innerHTML = '';
  document.getElementById('result').classList.add('hidden');
  document.getElementById('ratees').classList.add('hidden');
  document.getElementById('quiz').classList.remove('hidden');
  // mélanger si tu veux
  questions.sort(() => Math.random() - 0.5);
  loadQuestion();
}

function replayWrong() {
  if (wrong.length === 0) return alert('Rien à rejouer.');
  // remplacer le tableau questions par les questions ratées (clone)
  questions = wrong.map(w => ({
    id: w.id,
    q: w.q,
    options: w.options.slice().sort(() => Math.random() - 0.5),
    answer: w.answer,
    doc: w.doc
  }));
  current = 0;
  score = 0;
  wrong = [];
  progressBar.innerHTML = '';
  document.getElementById('result').classList.add('hidden');
  document.getElementById('ratees').classList.add('hidden');
  document.getElementById('quiz').classList.remove('hidden');
  loadQuestion();
}
</script>
</body>
</html>
