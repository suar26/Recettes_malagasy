<?php
include('../fonctions.php');
$categories = get_all_categories();


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout Recette</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
    <link rel="stylesheet" href="boo">
</head>

<body>
    <form action="traitement-ajoutRecette.php" method="get">
        <label for="recette">Recette: </label>
        <input type="text" name="recette" id="recette">
        <label for="id_categorie">categorie: </label>
        <select name="id_categorie" id="id_categorie">
            <?php foreach ($categories as $cat) { ?>
                <option value="<?= $cat["id"]; ?>"><?= $cat["nom"]; ?></option>
            <?php } ?>
        </select>
        <label for="description">Description: </label>
        <textarea name="description" id="description"></textarea>
        <h4>Ingredients: </h4>
        <div id="ingredients-container">
            <input type="text" name="ingredients[]" id="ingredients" placeholder="ingredients">
        </div>
        <button type="button" onclick="addIngredient()">+</button>
        <h4>Etapes: </h4>
        <div id="etapes-container">
            <input type="text" name="etapes[]" id="etapes" placeholder="etapes">
        </div>
        <button type="button" onclick="addEtape()">+</button>
        <br><br>
        <button type="submit">Enregistrer</button>
    </form>
</body>
<script>
    function addIngredient() {
        let container = document.getElementById('ingredients-container');
        let input = document.createElement("input");

        input.type = "text";
        input.name = "ingredients[]";
        input.placeholder = "ingredient";
        input.id = "ingredient";

        container.appendChild(input);
    }

    function addEtape() {
        let container = document.getElementById('etapes-container');
        let input = document.createElement("input");

        input.type = "text";
        input.name = "etapes[]";
        input.placeholder = "etapes";
        input.id = "etapes";

        container.appendChild(input);
    }
</script>

</html>