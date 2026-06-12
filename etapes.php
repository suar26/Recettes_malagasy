<?php
include('fonctions.php');
    if (isset($_GET["recette_id"])) {
        $id_recette = $_GET["recette_id"];

        //$sql1 = "select numero, description from etapes where recette_id = $id_recette";
        //$result = mysqli_query($conn, $sql1);
        $etapes_recette = get_etapes_recette($id_recette);
        //$sql2 = "select quantite, ingredient_id from recette_ingredients where recette_id = $id_recette";
        //$result2 = mysqli_query($conn, $sql2);
        //$sql3 = "select i.nom, ri.quantite from recette_ingredients ri join ingredients i on ri.ingredient_id = i.id where ri.recette_id = $id_recette";
        //$result3 = mysqli_query($conn, $sql3);
        $ingredients_recette = get_ingredients_recette($id_recette);
        

        //$sqlimage = "select image from recettes where id = $id_recette";
        //$resultimage = mysqli_query($conn, $sqlimage);

        $image_recette = get_image_recette($id_recette);


    
   // $sql_categories = "select * from categories";
    //$result_categories = mysqli_query($conn, $sql_categories);
    $categories = get_all_categories();


}
    

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Etapes + ingredients</title>
</head>
<style>


.card {
  transition: 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
</style>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-danger shadow-sm">

  <div class="container">

    <a class="navbar-brand" href="#">
      <img src="images/sakafoLogo.png" width="80" alt="Logo">
    </a>

    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">

      <ul class="navbar-nav mx-auto">

        <li class="nav-item">
          <a href="home.php" class="nav-link text-white mx-3">Accueil</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white mx-3"
             href="#" data-bs-toggle="dropdown">
            Recettes
          </a>

          <ul class="dropdown-menu">
            <?php foreach($categories as $cat) { ?>
              <li>
                <a class="dropdown-item"
                   href="recettes.php?categorie=<?= $cat['id'] ?>">
                  <?= $cat['nom'] ?>
                </a>
              </li>
            <?php } ?>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link  text-white mx-3" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link text-white mx-3" href="connexion.php">Ajouter</a></li>

      </ul>

    </div>

  </div>

</nav>
        <div class="container my-4">

  <div class="text-center mb-4">

      <img src="images/<?= $image_recette[0]["image"] ?>"
           class="img-fluid rounded-4 shadow-lg"
           style="max-height: 250px;width: 450px; object-fit: cover;">
   
  </div>

</div>
<div class="container">

  <div class="row g-4">



    <!-- INGREDIENTS -->
    <div class="col-lg-6">

      <div class="card border-0 shadow-lg rounded-4 h-100">

        <div class="card-header bg-white border-0">
          <h4 class="text-center fw-bold">🧂 Ingrédients</h4>
        </div>

        <div class="card-body">

          <?php foreach($ingredients_recette as $ing_rec) { ?>

            <div class="d-flex justify-content-between align-items-center border-bottom py-2">

              <span class="fw-semibold">
                <?= $ing_rec["nom"]; ?>
              </span>

              <span class="badge bg-success rounded-pill">
                <?= $ing_rec["quantite"]; ?>
              </span>

            </div>

          <?php } ?>

        </div>

      </div>

    </div>
        <!-- ETAPES -->
    <div class="col-lg-6">

      <div class="card border-0 shadow-lg rounded-4 h-100">

        <div class="card-header bg-white border-0">
          <h4 class="text-center fw-bold">👨‍🍳 Étapes de préparation</h4>
        </div>

        <div class="card-body">

          <?php foreach($etapes_recette as $etape_rec) { ?>

            <div class="d-flex mb-3">
              <div class="badge bg-dark rounded-circle me-3"
                   style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                <?= $etape_rec["numero"]; ?>
              </div>

              <div class="bg-light p-2 rounded-3 w-100 shadow-sm">
                <?= $etape_rec["description"]; ?>
              </div>
            </div>

          <?php } ?>

        </div>

      </div>

    </div>

  </div>

</div>
</body>

</html>