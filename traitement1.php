<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "sakafo");

if (!$conn) {
    die("Erreur connexion DB");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"] ?? '';
    $email = $_POST["email"] ?? '';
    $mdp = $_POST["password"] ?? '';

    // hash password
    $mdp = password_hash($mdp, PASSWORD_DEFAULT);

    // 🔥 1. vérifier si email existe déjà
    $check = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "❌ Email déjà utilisé";
    } else {

        // 🔥 2. insertion
        $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");

        if (!$stmt) {
            die("Erreur prepare : " . $conn->error);
        }

        $stmt->bind_param("sss", $nom, $email, $mdp);

        if ($stmt->execute()) {
            echo "✅ Utilisateur ajouté avec succès 👍";
            header('Location: home.php');
        } else {
            echo "Erreur : " . $stmt->error;
        }

        $stmt->close();
    }

    $check->close();
}
?>