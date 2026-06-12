<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - Sakafogasy</title>

<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">

<style>
body {
   /* background: linear-gradient(135deg, #ff6a00, #ee0979);*/
    min-height: 100vh;
}

.login-card {
    max-width: 400px;
    width: 100%;
    border-radius: 20px;
    background: white;
    padding: 30px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}

.input-group-text {
    background: transparent;
}

.form-control {
    border-radius: 10px;
}

.btn-primary {
    border-radius: 10px;
    font-weight: bold;
}

.btn-primary:hover {
    background-color: #d90429;
    border-color: #d90429;
}
</style>

</head>

<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">

    <form action="traitement2.php" method="post" class="login-card">

        <h3 class="text-center mb-4 fw-bold">🍽️ Sakafogasy</h3>
        <p class="text-center text-muted mb-4">Connectez-vous à votre compte</p>

        <!-- NOM -->
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="nom" class="form-control" placeholder="Votre nom" required>
            </div>
        </div>

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
            </div>
        </div>


        <!-- BTN -->
        <button class="btn btn-primary w-100 py-2">
            Se connecter
        </button>
        <div class="d-flex mt-3 justify-content-center">
<a href="inscription.php" class="text-center text-decoration-none">Vous n'avez pas encore de compte ?</a></>

        </div>
    </form>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>