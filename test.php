<?php
if ($conn = mysqli_connect("localhost", "root", "", "sakafo")){
    
    $sql_categories = "select * from categories";
    $result_categories = mysqli_query($conn, $sql_categories);
    $sql_recettes = "select * from recettes";
    $result_recettes = mysqli_query($conn, $sql_recettes);
    $sql_etapes = "select * from etapes";
    $result_etapes = mysqli_query($conn, $sql_etapes);
  $sql_ingredients = "select * from ingredients";
    $result_ingredients = mysqli_query($conn, $sql_ingredients);
     $sql_recette_ingredients = "select * from recette_ingredients";
    $result_recette_ingredients = mysqli_query($conn, $sql_recette_ingredients);
   

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de données</title>
    
</head>
<body>
    <div class="row">
<div class="col">

    <h3>Catégories </h3>
    <table border="1">
        <tr>
        <th>id_catégorie</th>
        <th>nom</th>
</tr>
<?php while ($data = mysqli_fetch_assoc($result_categories)){ ?>
<tr>

<td><?php echo $data["id"]; ?></td>
<td><?php echo $data["nom"]; ?></td>
        </tr>
   <?php } ?>
</div>

    </table>
    <h2>Recettes</h2>
    <table border="1">
        <tr>
            <th>id_recette</th>
            <th>nom</th>
            <th>description</th>
            <th>image</th>
            <th>niveau</th>
            <th>catégorie_id</th>
            <th>instruction</th>
        </tr>
        <?php while ($data = mysqli_fetch_assoc($result_recettes)){ ?>
<tr>

<td><?php echo $data["id"]; ?></td>
<td><?php echo $data["nom"]; ?></td>
<td><?php echo $data["description"]; ?></td>
<td><?php echo $data["image"]; ?></td>
<td><?php echo $data["niveau"]; ?></td>
<td><?php echo $data["categorie_id"]; ?></td>
<td><?php echo $data["instructions"]; ?></td>

        </tr>
   <?php } ?>

    </table>
    <h3>Etapes</h3>
    <table border="1">
        <tr>
            <th>id</th>
            <th>recette_id</th>
            <th>numéro</th>
            <th>description</th>
        </tr>
                <?php while ($data = mysqli_fetch_assoc($result_etapes)){ ?>
<tr>

<td><?php echo $data["id"]; ?></td>
<td><?php echo $data["recette_id"]; ?></td>
<td><?php echo $data["numero"]; ?></td>
<td><?php echo $data["description"]; ?></td>
        </tr>
   <?php } ?>
    </table>
    <h3>Ingrédients</h3>
    <table border="1">
        <tr>
            <th>id_ingredient</th>
            <th>nom</th>
        </tr>
                        <?php while ($data = mysqli_fetch_assoc($result_ingredients)){ ?>
<tr>

<td><?php echo $data["id"]; ?></td>
<td><?php echo $data["nom"]; ?></td>

        </tr>
   <?php } ?>
    </table>
    <h3>Recette_ingredient</h3>
    <table border="1">
        <tr>
  <th>id</th>
        <th>recette_id</th>
        <th>ingredient_id</th>
        <th>quantité</th>
        </tr>
     <?php while ($data = mysqli_fetch_assoc($result_recette_ingredients)){ ?>
<tr>

<td><?php echo $data["id"]; ?></td>
<td><?php echo $data["recette_id"]; ?></td>
<td><?php echo $data["ingredient_id"]; ?></td>
<td><?php echo $data["quantite"]; ?></td>


        </tr>
   <?php } ?>
    </table>
    </div>

</body>
</html>