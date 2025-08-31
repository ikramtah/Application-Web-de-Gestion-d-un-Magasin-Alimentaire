<?php
session_start();
require_once __DIR__ . '/../../Controllers/ProduitController.php';
require_once __DIR__ . '/../../Models/Connexion.php';

// Vérifier si l'utilisateur est un vendeur
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendeur') {
    header('Location: ../../index.php');
    exit;
}

$controller = new ProduitController(Connexion::Connect());

if (isset($_POST['ajouter'])) {
    $reference = $_POST['reference'];
    $designation = $_POST['designation'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie = $_POST['categorie'];
    $date_peremption = $_POST['date_peremption'];
    $promotion = $_POST['promotion'];

    // Appeler la méthode du contrôleur pour ajouter le produit, y compris l'image
    $resultat = $controller->ajouterProduitAvecImage($_FILES['image'], $reference, $designation, $prix, $quantite, $categorie, $date_peremption, $promotion);

    if ($resultat) {
        header('Location: ../../Views/Utilisateurs/vendeur.php?message=produit_ajoute');
        exit;
    } else {
        $erreur = "Erreur lors de l'ajout du produit.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Produit</title>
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
    <div class="container">
        <h2>Ajouter un nouveau produit</h2>

        <?php if (isset($erreur)) : ?>
            <p style="color: red;"><?php echo $erreur; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Référence :</label>
            <input type="text" name="reference" required><br>

            <label>Désignation :</label>
            <input type="text" name="designation" required><br>

            <label>Prix (€) :</label>
            <input type="number" name="prix" step="0.01" required><br>

            <label>Quantité :</label>
            <input type="number" name="quantite" required><br>

            <label>Catégorie :</label>
            <select name="categorie" required>
                <option value="frais">Frais</option>
                <option value="surgelés">Surgelés</option>
                <option value="secs">Secs</option>
                <option value="boissons">Boissons</option>
                <option value="épicerie">Épicerie</option>
                <option value="produits laitiers">Produits laitiers</option>
                <option value="viandes">Viandes</option>
                <option value="fruits et légumes">Fruits et Légumes</option>
            </select><br>

            <label>Date de péremption :</label>
            <input type="date" name="date_peremption"><br>

            <label>Promotion (%) :</label>
            <input type="number" name="promotion" min="0" max="100"><br>

            <label>Image (téléchargement) :</label>
            <input type="file" name="image" required><br>

            <button type="submit" name="ajouter">Ajouter</button>
        </form>
    </div>
</body>
</html>
