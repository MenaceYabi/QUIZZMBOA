// Récupération des éléments
const langue = document.getElementById('langue');
const theme = document.getElementById('theme');
const sound = document.getElementById('sound');
const notifications = document.getElementById('notifications');
const resetButton = document.getElementById('reset');

// Charger les préférences depuis localStorage
window.onload = () => {
  if (localStorage.getItem('langue')) langue.value = localStorage.getItem('langue');
  if (localStorage.getItem('theme')) {
    theme.value = localStorage.getItem('theme');
    applyTheme(theme.value);
  }
  if (localStorage.getItem('sound') === 'false') sound.checked = false;
  else sound.checked = true;

  if (localStorage.getItem('notifications') === 'false') notifications.checked = false;
  else notifications.checked = true;
};

// Sauvegarder les changements
langue.onchange = () => {
  localStorage.setItem('langue', langue.value);
};

theme.onchange = () => {
  localStorage.setItem('theme', theme.value);
  applyTheme(theme.value);
};

sound.onchange = () => {
  localStorage.setItem('sound', sound.checked);
};

notifications.onchange = () => {
  localStorage.setItem('notifications', notifications.checked);
};

// Appliquer le thème
function applyTheme(value) {
  if (value === 'dark') {
    document.body.classList.add('dark-mode');
  } else {
    document.body.classList.remove('dark-mode');
  }
}

// Réinitialiser les scores
resetButton.onclick = () => {
  localStorage.removeItem('quizScores');
  alert("Les scores ont été réinitialisés !");
};

