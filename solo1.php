<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Quiz Moderne</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-image: url(asset/images/Traditions.jpg);
      background-size: cover;
      background-repeat: no-repeat;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .container {
      width: 400px;
      background: #1a1a1a;
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.5);
      text-align: center;
    }
    .progress {
      display: flex;
      height: 10px;
      background: #333;
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: 20px;
    }
    .progress div {
      height: 100%;
    }
    .question {
      font-size: 20px;
      margin: 20px 0;
    }
    .answers button {
      display: block;
      width: 100%;
      margin: 8px 0;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      background: #2e2e2e;
      color: white;
      cursor: pointer;
      transition: all 0.3s;
    }
    .answers button.correct { background: #1e7a1e; }
    .answers button.wrong { background: #a32323; }
    .next-btn {
      margin-top: 15px;
      padding: 12px;
      background: orange;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
    }
    .hidden { display: none; }
    .result {
      font-size: 18px;
      margin: 20px 0;
    }
    .ratee {
      background: #262626;
      margin: 10px 0;
      padding: 10px;
      border-radius: 10px;
      cursor: pointer;
    }
    .doc {
      display: none;
      background: #333;
      padding: 10px;
      border-radius: 10px;
      margin-top: 5px;
      font-size: 14px;
      text-align: left;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="progress" id="progressBar"></div>
    <div id="quiz">
      <div class="question" id="question">Question ici</div>
      <div class="answers" id="answers"></div>
      <button class="next-btn hidden" onclick="nextQuestion()">Suivant</button>
    </div>
    <div id="result" class="hidden"></div>
    <div id="ratees" class="hidden"></div>
  </div>

  <script>
   
   let questions = [
  {
    q: "Quelle danse traditionnelle de l’Ouest est souvent exécutée lors des funérailles et grandes cérémonies ?",
    options: ["Assiko", "Bikutsi", "Njang", "Tso’o"],
    answer: "Njang",
    doc: "Le Njang est une danse Bamiléké, très pratiquée lors des cérémonies traditionnelles et funérailles."
  },
  {
    q: "Quelle danse traditionnelle du Centre et du Sud est accompagnée de tambours et connue pour ses rythmes rapides ?",
    options: ["Makossa", "Bikutsi", "Assiko", "Njang"],
    answer: "Bikutsi",
    doc: "Le Bikutsi est une danse et musique traditionnelle Beti, caractérisée par des rythmes rapides et des percussions."
  },
  {
    q: "Quelle danse traditionnelle des Bassa se pratique avec des pas rapides et accompagnement de guitare ?",
    options: ["Assiko", "Makossa", "Mbaya", "Bikutsi"],
    answer: "Assiko",
    doc: "L’Assiko est une danse traditionnelle Bassa qui combine rythme, agilité et accompagnement de guitare acoustique."
  },
  {
    q: "Quel vêtement traditionnel est porté par les hommes Bamiléké lors des cérémonies ?",
    options: ["Kaba", "Toghu", "Boubou", "Sanza"],
    answer: "Toghu",
    doc: "Le Toghu est un vêtement traditionnel brodé porté par les Bamiléké et les peuples du Nord-Ouest lors des grandes cérémonies."
  },
  {
    q: "Quel vêtement féminin populaire au Cameroun est une robe ample et colorée ?",
    options: ["Sanza", "Kaba", "Ndop", "Pagnes"],
    answer: "Kaba",
    doc: "La Kaba est une robe ample, héritée de l’époque coloniale, devenue un habit féminin courant au Cameroun."
  },
  {
    q: "Quel instrument de musique traditionnel est une cithare à 8 cordes utilisée par les Beti ?",
    options: ["Mvet", "Balafon", "Ngoma", "Kora"],
    answer: "Mvet",
    doc: "Le Mvet est un instrument traditionnel à cordes utilisé par les Beti, souvent associé à des récits épiques et poétiques."
  },
  {
    q: "Quel instrument de musique camerounais est constitué de lames de bois frappées avec des baguettes ?",
    options: ["Mvet", "Balafon", "Tam-tam", "Ngoma"],
    answer: "Balafon",
    doc: "Le Balafon est un xylophone africain traditionnel très répandu au Cameroun, utilisé dans les cérémonies et fêtes."
  },
  {
    q: "Quel rite traditionnel des peuples du Nord marque le passage de l’adolescence à l’âge adulte ?",
    options: ["Ngondo", "Koo", "Initiation", "Circumcision"],
    answer: "Initiation",
    doc: "Dans plusieurs ethnies du Nord Cameroun, des rites d’initiation marquent le passage à l’âge adulte avec enseignements et cérémonies."
  },
  {
    q: "Quelle fête traditionnelle des Sawa se déroule chaque année à Douala ?",
    options: ["Ngondo", "Njang", "Koo", "Sanza"],
    answer: "Ngondo",
    doc: "Le Ngondo est une grande fête culturelle Sawa, célébrée sur les rives du Wouri, avec des cérémonies traditionnelles et courses de pirogues."
  },
  {
    q: "Quel tissu traditionnel des Grassfields (Ouest et Nord-Ouest) est décoré de motifs géométriques colorés ?",
    options: ["Kaba", "Ndop", "Pagnes", "Toghu"],
    answer: "Ndop",
    doc: "Le Ndop est un tissu traditionnel des Grassfields, riche en symboles et couleurs, utilisé lors des cérémonies et comme tenue de prestige."
  }
];


    let current = 0;
    let score = 0;
    let ratees = [];

    function loadQuestion() {
      document.getElementById("question").innerText = questions[current].q;
      let answersDiv = document.getElementById("answers");
      answersDiv.innerHTML = "";
      questions[current].options.forEach(opt => {
        let btn = document.createElement("button");
        btn.innerText = opt;
        btn.onclick = () => checkAnswer(btn, opt);
        answersDiv.appendChild(btn);
      });
    }

    function checkAnswer(button, answer) {
      let correct = questions[current].answer;
      let progress = document.getElementById("progressBar");
      if (answer === correct) {
        button.classList.add("correct");
        score++;
        progress.innerHTML += `<div style="width:${100/questions.length}%; background:green;"></div>`;
      } else {
        button.classList.add("wrong");
        progress.innerHTML += `<div style="width:${100/questions.length}%; background:red;"></div>`;
        ratees.push(questions[current]);
      }
      Array.from(document.getElementById("answers").children).forEach(b => b.disabled = true);
      document.querySelector(".next-btn").classList.remove("hidden");
    }

    function nextQuestion() {
      current++;
      if (current < questions.length) {
        loadQuestion();
        document.querySelector(".next-btn").classList.add("hidden");
      } else {
        showResult();
      }
    }

    function showResult() {
      document.getElementById("quiz").classList.add("hidden");
      let resultDiv = document.getElementById("result");
      resultDiv.classList.remove("hidden");
      resultDiv.innerHTML = `
        <p class="result">Score : ${score} / ${questions.length}</p>
        <button onclick="showRatees()">Consulter questions ratées</button>
      `;
    }

    function showRatees() {
      let rateeDiv = document.getElementById("ratees");
      rateeDiv.classList.remove("hidden");
      rateeDiv.innerHTML = "<h3>Questions ratées :</h3>";
      ratees.forEach((q, i) => {
        let block = document.createElement("div");
        block.className = "ratee";
        block.innerHTML = `❌ ${q.q}`;
        block.onclick = () => toggleDoc(i);
        let doc = document.createElement("div");
        doc.className = "doc";
        doc.id = "doc-"+i;
        doc.innerHTML = `<p><b>Bonne réponse :</b> ${q.answer}</p><p>${q.doc}</p>`;
        rateeDiv.appendChild(block);
        rateeDiv.appendChild(doc);
      });
    }

    <!-- Ajout dans la fonction showResult() -->
function showResult() {
  document.getElementById("quiz").classList.add("hidden");
  let resultDiv = document.getElementById("result");
  resultDiv.classList.remove("hidden");
  resultDiv.innerHTML = `
    <p class="result">Score : ${score} / ${questions.length}</p>
    <button onclick="showRatees()">Consulter questions ratées</button>
    <button id="shareScoreBtn" class="next-btn">Partager mon score</button>
  `;

  // Ajouter l'événement pour partager le score
  document.getElementById("shareScoreBtn").addEventListener("click", () => {
    let sharedQuizzes = JSON.parse(localStorage.getItem("sharedQuizzes")) || [];

    sharedQuizzes.push({
      score: score,
      total: questions.length,
      correctQuestions: questions.filter(q => !ratees.includes(q)),
      wrongQuestions: ratees,
      date: new Date().toLocaleString()
    });

    localStorage.setItem("sharedQuizzes", JSON.stringify(sharedQuizzes));
    alert("Votre score a été partagé ! Vous pouvez voir la Communauté.");
  });
}


    function toggleDoc(i) {
      let doc = document.getElementById("doc-"+i);
      doc.style.display = (doc.style.display === "block") ? "none" : "block";
    }

    loadQuestion();
  </script>
</body>
</html>

