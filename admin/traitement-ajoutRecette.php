<?php
include('../fonctions.php');
// if (!empty($_GET["recette"]) && !empty($_GET["id_categorie"]) and !empty($_GET["description"]) && !empty($_GET["ingredients"]) && !empty($_GET["etapes"])) {
$recette = $_GET["recette"];
$id_categorie = $_GET["id_categorie"];
$description = $_GET["description"];
$ingredients = $_GET["ingredients"];
$etapes = $_GET["etapes"];
echo $recette;
echo $id_categorie;
echo $description;
var_dump($ingredients);
var_dump($etapes);

ajouter_recette("mofo2", "ambava", "mofo.jpg", 2, 1); 
ajouter_ingredients("coco2");
// }
?>