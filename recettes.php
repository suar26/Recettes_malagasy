<?php
include('fonctions.php');
if (isset($_GET["categorie"])) {
    $id_categorie = intval($_GET["categorie"]);
    $recettes_categorie = get_recettes_categories($id_categorie);
   $categories = get_all_categories();
    } else {
      $recettes_categorie = [];
    }

?>
<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recettes</title>
<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">

<style>
.card img {
    height: 180px;
    object-fit: cover;
}
.card:hover {
    transform: scale(1.03);
    transition: 0.3s;
}
</style>
</head>

<body class="bg-light">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">

  <div class="container">

    <a class="navbar-brand" href="#">
      <img src="images/sakafoLogo.png" width="80">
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
        <li class="nav-item">
          <a href="contact.php" class="nav-link text-white mx-3">Contact</a>
        </li>

      </ul>

    </div>

  </div>

</nav>
    </header>
<div class="container my-5">

  <h2 class="text-center mb-5 fw-bold">🍽️ Nos Recettes</h2>

  <div class="row g-4 d-flex text-center justify-content-center">

    <?php if (!empty($recettes_categorie)) { ?>

      <?php foreach ($recettes_categorie as  $rec_cat) { ?>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">

          <a href="etapes.php?recette_id=<?= $rec_cat['id'] ?>"
             class="text-decoration-none text-dark">

            <div class="card h-100 shadow-sm border-0 rounded-4 recipe-card">

              <img src="images/<?= $rec_cat["image"] ?>"
                   class="card-img-top rounded-top-4"
                   alt="<?= $rec_cat["nom"] ?>">

              <div class="card-body text-center">

                <h6 class="fw-bold mb-2">
                  <?= $rec_cat["nom"] ?>
                </h6>

                <p class="text-muted small">
                  <?= substr($rec_cat["description"], 0, 80) ?>...
                </p>

              </div>

            </div>

          </a>

        </div>

      <?php } ?>

    <?php } else { ?>

      <p class="text-center text-muted">
        Aucune recette trouvée 😢
      </p>

    <?php } ?>

  </div>

</div>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>