<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "sakafo");

$messageSuccess = "";
$messageError = "";

if (!$conn) {
    die("Erreur connexion DB");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST["nom"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $message = trim($_POST["message"] ?? '');

    // Validation
    if (empty($nom) || empty($email) || empty($message)) {
        $messageError = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $messageError = "Email invalide.";
    } else {

        // Requête sécurisée
        $stmt = mysqli_prepare($conn, "INSERT INTO messagesUser (nom, email, messages) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nom, $email, $message);

        if (mysqli_stmt_execute($stmt)) {
            $messageSuccess = "Message envoyé avec succès !";
        } else {
            $messageError = "Erreur lors de l'envoi.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">

    <style>
        body {
            /*background: linear-gradient(135deg, #0d6efd, #0dcaf0);*/
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .contact-info {
            /*background: #f8f9fa;*/
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);

        }

        .btn-custom {
           /* background: #0d6efd;*/
           background-color: black;

            color: white;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-custom:hover {
           /* background: #0b5ed7;*/
           background-color: black;
            transform: scale(1.05);
        }

        .title {
            font-weight: bold;
            /*color: #0d6efd;*/
            color: black;
        }
    </style>
</head>

<body>


<div class="container">
    <div class="row justify-content-center">

        <!-- FORMULAIRE -->
        <div class="col-md-5 contact-card me-3">
                <?php if ($messageSuccess): ?>
    <div class="alert alert-success text-center">
        <?= $messageSuccess ?>
    </div>
<?php endif; ?>

<?php if ($messageError): ?>
    <div class="alert alert-danger text-center">
        <?= $messageError ?>
    </div>
<?php endif; ?>
            <h4 class="text-center mb-4 title">
                <i class="bi bi-envelope-fill"></i> Écrivez-nous
            </h4>

            <form method="post">
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control" placeholder="Votre nom">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Votre email">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="5" class="form-control" placeholder="Votre message..."></textarea>
                </div>

                <button type="submit" class="btn btn-custom w-100">
                    <i class="bi bi-send-fill"></i> Envoyer
                </button>
            </form>
        </div>

        <!-- INFOS CONTACT -->
        <div class="col-md-4 contact-info">
            <h4 class="mb-4 title text-center">
                <i class="bi bi-telephone-fill"></i> Contact
            </h4>

            <p><i class="bi bi-phone"></i> 038 61 188 54 / 033 99 348 36</p>
            <p><a href="mailto:smanagnazy@gmail.com"><i class="bi bi-envelope"></i> smanagnazy@gmail.com</a></p>
            <p><a href="https:/www.facebook.com/suaraz.dreamer" target="_blank"><i class="bi bi-facebook"></i> Suar Az</a></p>
            <div class="my-5 py-3">
                <img src="images/contacter.jpeg" alt="" style="width: 338px;">
            </div>
        </div>

    </div>
</div>

</body>
</html>