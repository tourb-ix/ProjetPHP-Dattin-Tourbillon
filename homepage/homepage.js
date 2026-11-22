/*****************************************************************************************************************
 *                                      fonction js pour la création du slide                                     *
 *************************************************************************************************************** */

const slidesContainer = document.querySelector(".carousel-slides"); //sélection du conteneur qui contient toutes les slides du carrousel
const slides = document.querySelectorAll(".slide"); // sélection des slides présentes dans le carrousel
const nextButton = document.querySelector(".next"); // sélection bouton "suivant"
const prevButton = document.querySelector(".prev"); // sélection bouton "précédent"

let currentIndex = 1; // index de la slide actuellement affichée
// on commence à 1 car la slide 0 est un clone du dernier film

slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`; // place le carrousel sur la première vraie slide
// translateX(-100%) décale le conteneur d'une largeur de slide vers la gauche

function showSlide() {
  // Fonction chargée d'afficher la slide correspondant à currentIndex
  slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
} // Déplace horizontalement le conteneur de slides -100% slide 1 , -200% slide 2, ...

nextButton.addEventListener("click", function () {
  // lorsqu'on clique sur le bouton suivant,
  currentIndex++; // Passe à la slide suivante incrémentation de l'index
  showSlide(); //on affiche la nouvelle slide
});

prevButton.addEventListener("click", function () {
  // lorsqu'on clique sur le bouton précédant,
  currentIndex--; // Passe à la slide suivante décrémentation de l'index
  showSlide(); //on affiche la nouvelle slide
});

/*****************************************************************************************************************
 *          fonction js pour ne pas avoir un effet de défilement horible quand on arrive au bout du slide         *
 *************************************************************************************************************** */

slidesContainer.addEventListener(
  "transitionend", // lorsque le déplacement du carrousel est terminé
  function () {
    if (
      currentIndex ===
      slides.length - 1
    ) // si on se retrouve sur la dernière slide du tableau,
    // celle-ci est en réalité une copie du premier film
    {
      slidesContainer.style.transition = "none"; // on désactive temporairement l'animation
      currentIndex = 1; // on retourne discrètement sur le vrai premier film
      showSlide(); //on affiche la vraie slide
      void slidesContainer.offsetWidth; // puis on force le navigateur à recalculer le rendu
      // pour que le changement soit appliqué
      slidesContainer.style.transition = "transform 0.6s ease-in-out"; // enfin, on réactive les animations normales
    }

    if (
      currentIndex === 0
    ) // Si on se retrouve sur la première slide du tableau
    // celle-ci est en réalité une copie du dernier film
    {
      slidesContainer.style.transition = "none"; // on désactive temporairement l'animation
      currentIndex = slides.length - 2; // on retourne discrètement sur le vrai dernier film
      showSlide(); //on affiche la vraie slide
      void slidesContainer.offsetWidth;
      slidesContainer.style.transition = "transform 0.6s ease-in-out";
    }
  },
);
