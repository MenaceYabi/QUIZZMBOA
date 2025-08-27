// ---------------------
// CAROUSEL
// ---------------------
let currentIndex = 0;
const slides = document.querySelectorAll(".slide");

// Afficher une slide précise
function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.remove("active");
        if (i === index) {
            slide.classList.add("active");
        }
    });
    currentIndex = index;
}

// Passer à la slide suivante
function nextSlide() {
    let newIndex = currentIndex + 1;
    if (newIndex >= slides.length) {
        newIndex = 0;
    }
    showSlide(newIndex);
}

// Passer à la slide précédente
function prevSlide() {
    let newIndex = currentIndex - 1;
    if (newIndex < 0) {
        newIndex = slides.length - 1;
    }
    showSlide(newIndex);
}

// Défilement automatique toutes les 5s
setInterval(nextSlide, 5000);


// ---------------------
// RECHERCHE PAR THÈME
// ---------------------
const searchInput = document.getElementById("search-input");
const selectInput = document.getElementById("Recherche");
const searchButton = document.querySelector(".BTN");

function searchTheme() {
    let text = searchInput.value.toLowerCase();
    let selected = selectInput.value.toLowerCase();

    for (let i = 0; i < slides.length; i++) {
        let title = slides[i].querySelector("h2").innerText.toLowerCase();
        let description = slides[i].querySelector("p").innerText.toLowerCase();

        // Vérifie si la recherche correspond
        if ((title.includes(text) || description.includes(text) || text === "") &&
            (title.includes(selected) || selected === "")) {
            showSlide(i);
            break; // Stoppe dès qu’on trouve un match
        }
    }
}

// Clique sur le bouton recherche
searchButton.addEventListener("click", searchTheme);

// Appuie sur "Entrée" dans le champ texte
searchInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
        searchTheme();
    }
});
