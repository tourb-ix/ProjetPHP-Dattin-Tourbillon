//Ajouter plusieurs acteurs et ou réalisateurs

function addActor() {
  let div = document.createElement("div"); // Création d'une balise div

  // Contenu HTML injecté dans la div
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

  document // Ajoute cette nouvelle div à la liste des acteurs
    .getElementById("actors")
    //Cette méthode cherche et sélectionne dans la page
    //l'élément HTML qui possède l'attribut id="actors"
    .appendChild(div);
  //Cette méthode prend l'élément stocké dans la variable div
  // (créé avec document.createElement("div"))
  // et l'ajoute tout à la fin, à l'intérieur de l'élément "actors".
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

function addCategory() {
  let div = document.createElement("div");

  div.innerHTML = `
        <select name="categories[]">

            <option value="">-- Select a Category --</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= $category['id_category'] ?>">
                    <?= $category['name'] ?>
                </option>

            <?php endforeach; ?>

        </select>
    `;

  document.getElementById("categories").appendChild(div);
}
