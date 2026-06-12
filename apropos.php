<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos de nous</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">

    <style>
        body {
           /* background: linear-gradient(135deg, #198754, #20c997);*/
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .about-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 700px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        .title {
            font-weight: bold;
            /*color: #198754;*/
            color: black;
        }

        .icon {
            font-size: 50px;
            /*color: #198754;*/
            color: black;
            margin-bottom: 15px;
        }

        .about-text {
            font-size: 16px;
            color: #555;
            line-height: 1.7;
        }

        .btn-custom {
            margin-top: 20px;
           /* background: #198754;*/
           background: black;
            color: white;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            /*background: #157347;*/
            background: black;
            transform: scale(1.05);
        }
    </style>
</head>

<body class="bg-light">

<div class="about-card">
    
    <div class="icon">
        <i class="bi bi-people-fill"></i>
    </div>

    <h2 class="title mb-3">À propos de nous</h2>

    <p class="about-text">
        Nous sommes des étudiants en informatique, passionnés par la technologie et animés par 
        l’envie de contribuer à un monde meilleur grâce au digital.
        <br><br>
        Amoureux de la richesse et de la beauté de la cuisine malagasy, nous avons conçu ce site 
        afin d’aider le plus grand nombre à découvrir et apprécier les recettes traditionnelles 
        de Madagascar.
        <br><br>
        Notre objectif est simple : partager, inspirer et valoriser notre culture à travers la cuisine.
        <br><br>
        Nous vous souhaitons une excellente visite !
    </p>

    <a href="contact.php" class="btn btn-custom">
        <i class="bi bi-envelope-fill"></i> Nous contacter
    </a>

</div>

</body>
</html>