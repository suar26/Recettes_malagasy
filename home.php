<?php
include('fonctions.php');

$categories = get_all_categories();
$recettes = get_all_recettes();
$etapes = get_all_etapes();
$ingredients = get_all_ingredients();
$recette_ingredients = get_all_recette_ingredients();



?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sakafo Malagasy</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
  <link rel="stylesheet" href="boo">
  <style>
    .hero {
      background: url('images/image.jpeg') no-repeat center center/cover;
      height: 50vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      text-shadow: 2px 2px 6px #000;
      border-radius: 0 0 800px 0;
    }

    .hero h1 {
      font-size: 2rem;
      font-weight: bolder;
    }
    .card img {
  height: 180px;
  object-fit: cover;
}
.card {
  transition: 0.3s;
}

.card:hover {
  transform: scale(1.05);
}

  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-white">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="images/sakafoLogo.png" width="80" alt="Logo" class="me-5 ">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse ms-5 ps-5 " id="menu">
        <ul class="navbar-nav mx-auto ">
          <li class="nav-item"><a href="home.php" class="nav-link mx-3 text-black">Accueil</a></li>
        <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle mx-3 text-black" href="#" id="recettesDropdown" role="button" data-bs-toggle="dropdown">
    Recettes
  </a>

  <ul class="dropdown-menu">
    <?php for ($i=0; $i < count($categories); $i++) { ?>
      <li>
        <a class="dropdown-item" href="recettes.php?categorie=<?= $categories[$i]['id'] ?>">
          <?= $categories[$i]['nom'] ?>
        </a>
      </li>
    <?php } ?>
  </ul>
</li>
          <li class="nav-item"><a href="contact.php" class="nav-link mx-3 text-black">Contact</a></li>
          <li class="nav-item"><a href="apropos.php" class="nav-link mx-3 text-black">A propos de nous</a></li>
          <li class="nav-item"><a href="connexion.php" class="nav-link mx-3 text-black">Se connecter</a></li>


        </ul>
      </div>
    </div>
  </nav>

  <section class="hero">
    <div>
      <h1>Decouvrez des recettes malagasy en un endroit.</h1>
      <form class="d-flex justify-content-center ">

        <div class="input-group input-group-lg w-75 w-lg-50">
          <input
            type="text"
            name="chercherRecette"
            id="chercherRecette"
            class="form-control"
            placeholder="🔍 Trouvez des plats qui vous fait envie">

          <button class="btn btn-primary btn-lg" type="submit">
            Rechercher
          </button>
        </div>

      </form>
    </div>

  </section>
  <h5 class="text-black mb-3 text-center mt-3">🔥 Recettes populaires</h5>
<hr class="w-25 mx-auto border-5 opacity-100 ">
  <div class="d-flex justify-content-center  flex-wrap gap-3 mb-4">
<a href="#etapes.php?id_recettePopulaire=<?php  ?>" class="text-decoration-none text-dark">
    <div class="card mx-4" style="width: 280px;">
      <img src="images/sary1.jpeg" class="card-img-top" alt="">
      <div class="card-body p-2 text-center">
        <small>Romazava</small>
      </div>
    </div>
</a>
<a href="#" class="text-decoration-none text-dark">
    <div class="card mx-4" style="width: 280px;">
      <img src="images/sary2.jpeg" class="card-img-top" alt="">
      <div class="card-body p-2 text-center">
        <small>Ravitoto</small>
      </div>
    </div>
</a>
    <a href="#" class="text-decoration-none text-dark">
      <div class="card mx-4" style="width: 280px;">
        <img src="images/sary3.jpeg" class="card-img-top" alt="">
        <div class="card-body p-2 text-center">
          <small>Koba</small>
        </div>
      </div>
</a>
  </div>

  <footer class="bg-dark text-white py-4 text-center">
    <div class="container">
      <div class="icons text-center mb-0 ">
        <a href="#"><i class="bi bi-envelope-fill text-white fs-3 mx-3 "></i></a>
        <a href="#"><i class="bi bi-facebook text-white fs-3 mx-3 "></i></a>
        <a href="#"><i class="bi bi-github text-white fs-3 mx-3"></i></a>
      </div>
    </div>
    <hr class="w-75 mx-auto border-2 border-light">
    <p>COPYRIGHT &copy; 2026. Tous droits réservés. Soaraza</p>

  </footer>
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>