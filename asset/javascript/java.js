function logout(){ window.location.href='Index.html'; }
let slides = document.querySelectorAll(".slide");
let index = 0;

setInterval(() => {
    slides[index].classList.remove("active");
    index = (index + 1) % slides.length;
    slides[index].classList.add("active");
}, 3000);

 // Redirection vers la page d'accueil
    document.getElementById("startBtn").addEventListener("click", () => {
        setTimeout(() => {
            window.location.href = "index.html";
        }, 500); // petit délai pour effet
    });

     // Slider automatique
        document.addEventListener("DOMContentLoaded", function() {
            const slides = document.querySelectorAll('.slide');
            let current = 0;
            const delay = 3500;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
            }

            function nextSlide() {
                current = (current + 1) % slides.length;
                showSlide(current);
            }

            setInterval(nextSlide, delay);
        });

         const modal = document.getElementById("gameModal");
    const gameNameSpan = document.getElementById("gameName");

    function openModal(name) {
      gameNameSpan.textContent = name;
      modal.style.display = "flex";
    }

    function closeModal() {
      modal.style.display = "none";
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        closeModal();
      }
    }