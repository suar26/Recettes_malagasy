<?php
$conn = mysqli_connect("localhost", "root", "", "sakafo");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $mdp = $_POST["password"];
echo $mdp;
    // 1. Chercher l'utilisateur par email
    $stmt = $conn->prepare("SELECT id, nom, email, mot_de_passe FROM utilisateurs WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    // 2. Vérifier si l'utilisateur existe
    if ($row = $result->fetch_assoc()) {

        // 3. Vérifier le mot de passe
        if (password_verify($mdp, $row["mot_de_passe"])) {
            echo "Connexion réussie 👍 Bienvenue " . $row["nom"];
        } else {
            echo "Mot de passe incorrect ❌";
        }

    } else {
        echo "Email introuvable ❌";
    }
header('Location: home.php');
    $stmt->close();
}
?>