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