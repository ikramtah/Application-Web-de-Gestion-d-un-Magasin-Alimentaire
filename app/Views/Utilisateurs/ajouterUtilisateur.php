<?php
require_once __DIR__ . '/../../Controllers/UtilisateurController.php';

$controller = new UtilisateurController();

if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $role = $_POST['role'];
    $ville = $_POST['ville'];
    $adresse = $_POST['adresse'];

    // Tu peux ajouter ici un hash si tu veux sécuriser les mots de passe
    // $mot_de_passe = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $resultat = $controller->ajouterUtilisateur($nom, $email, $mot_de_passe, $role, $ville, $adresse);

    if ($resultat) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Erreur lors de l'ajout de l'utilisateur.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <style>
        /* Style de base pour le formulaire */
form {
    width: 50%;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Titre du formulaire */
h2 {
    text-align: center;
    font-size: 28px;
    color: #333;
    margin-bottom: 20px;
}

/* Étiquettes des champs de formulaire */
label {
    font-size: 16px;
    color: #333;
    margin-bottom: 8px;
    display: block;
}

/* Champs de saisie */
input[type="text"], input[type="email"], select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

input[type="text"]:focus, input[type="email"]:focus, select:focus {
    border-color: #4CAF50;
    outline: none;
}

/* Bouton de soumission */
button[type="submit"] {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    margin-top: 10px;
}

button[type="submit"]:hover {
    background-color: #45a049;
}

/* Messages d'erreur ou de succès */
.error, .success {
    text-align: center;
    font-size: 16px;
    margin-top: 10px;
}

.success {
    color: green;
}

.error {
    color: red;
}

    </style>
</head>
<body>

    <h2>Ajouter un nouvel utilisateur</h2>

    <form method="post">
        <label>Nom :</label>
        <input type="text" name="nom" required><br>

        <label>Email :</label>
        <input type="email" name="email" required><br>

        <label>Mot de passe :</label>
        <input type="text" name="mot_de_passe" required><br>

        <label>Rôle :</label>
        <select name="role" required>
            <option value="client">Client</option>
            <option value="vendeur">Vendeur</option>
        </select><br>

        <label>Ville :</label>
        <input type="text" name="ville"><br>

        <label>Adresse :</label>
        <input type="text" name="adresse"><br>

        <button type="submit" name="ajouter">Ajouter</button>
    </form>

</body>
</html>
