<?php
require_once __DIR__ . '/../../Controllers/UtilisateurController.php';

$controller = new UtilisateurController();

// Si un ID est passé en GET, on récupère l'utilisateur à modifier
if (!isset($_GET['id'])) {
    echo "ID de l'utilisateur manquant.";
    exit;
}

$id = $_GET['id'];
$utilisateur = $controller->getUtilisateurById($id);

if (!$utilisateur) {
    echo "Utilisateur introuvable.";
    exit;
}

// Si le formulaire est soumis
if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe']; // facultatif si tu ne veux pas le changer
    $role = $_POST['role'];
    $ville = $_POST['ville'];
    $adresse = $_POST['adresse'];


    $resultat = $controller->modifierUtilisateur($id, $nom, $email, $mot_de_passe, $role, $ville, $adresse);

    if ($resultat) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur</title>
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

    <h2>Modifier l'utilisateur</h2>

    <form method="post">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($utilisateur['nom']); ?>" required><br>

        <label>Email :</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($utilisateur['email']); ?>" required><br>


        <label>Rôle :</label>
        <select name="role" required>
            <option value="client" <?php if ($utilisateur['role'] == 'client') echo 'selected'; ?>>Client</option>
            <option value="vendeur" <?php if ($utilisateur['role'] == 'vendeur') echo 'selected'; ?>>Vendeur</option>
        </select><br>

        <label>Ville :</label>
        <input type="text" name="ville" value="<?php echo htmlspecialchars($utilisateur['ville']); ?>"><br>

        <label>Adresse :</label>
        <input type="text" name="adresse" value="<?php echo htmlspecialchars($utilisateur['adresse']); ?>"><br>

        <button type="submit" name="modifier">Modifier</button>
    </form>

</body>
</html>
