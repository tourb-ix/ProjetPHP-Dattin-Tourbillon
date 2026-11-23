/**************************************************************
*  fonctions pour ajout plusieurs acteurs et ou réalisateurs  * 
**************************************************************/


function addActor() {
  let div = document.createElement("div"); //création d'une balise div

  // le contenu HTML est injecté dans la div
  div.innerHTML = ` 
        
        <input type="text"
               name="actor_firstname[]"
               list="actorsList"
               placeholder="Firstname">

        <input type="text"
               name="actor_lastname[]"
               placeholder="Lastname">

        <input type="date"
               name="actor_birthdate[]">
    `;

  document // ajoute la nouvelle div à la liste des acteurs
    .getElementById("actors")
    .appendChild(div);//On cherche et sélectionne dans la page
                      //l'élément HTML qui possède l'attribut id="actors"
  // on prend l'élément stocké dans la variable div
  // (créé avec document.createElement("div"))
  // et on l'ajoute tout à la fin, à l'intérieur de l'élément "actors".
}

function addDirector() {
  let div = document.createElement("div");

  div.innerHTML = `
        
        <input type="text"
               name="director_firstname[]"
               list="directorsList"
               placeholder="Firstname">

        <input type="text"
               name="director_lastname[]"
               placeholder="Lastname">

        <input type="date"
               name="director_birthdate[]">
    `;

  document.getElementById("directors").appendChild(div);
}


/*************************************************************
*             Fonction pour ajout de catégories              * 
**************************************************************/
function addCategory() {  // Fonction appelée quand on clique sur le bouton "Ajouter une catégorie"

    const firstSelect = document.querySelector('#categories select'); // Sélectionne le premier menu déroulant (select)
                                                                      // situé à l'intérieur de l'élément ayant l'id "categories".
                                                                      // Il servira de modèle pour créer un nouveau select.
    const newSelect = firstSelect.cloneNode(true);  // Clone complètement ce qui est selectionné au dessus.
                                                    // Le paramètre "true" indique que tous les éléments enfants
                                                    // (les options <option>) sont également copiés.
    newSelect.selectedIndex = 0;  // on réinitialise le nouveau menu déroulant.
                                  // L'index 0 correspond à la première option "Choisir une catégorie".
    const div = document.createElement("div");  // Crée une nouvelle balise <div>.
                                                // Cette div servira de conteneur pour le nouveau select.
    div.appendChild(newSelect); // Ajoute le nouveau select à l'intérieur de la div.
    document.getElementById("categories").appendChild(div); // Ajoute la div contenant le nouveau select
                                                            // à la fin de l'élément ayant l'id "categories".
}
