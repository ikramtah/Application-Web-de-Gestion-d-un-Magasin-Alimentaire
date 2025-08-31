<?php
session_start();
require_once __DIR__ . '/../../Controllers/ProduitController.php';
require_once __DIR__ . '/../../Models/Connexion.php';

// Vérifier si l'utilisateur est un vendeur
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendeur') {
    header('Location: ../../index.php');
    exit;
}

// Vérifier si l'ID du produit est passé dans l'URL
if (!isset($_GET['id'])) {
    header('Location: ../../Views/Utilisateurs/vendeur.php?message=ID_manquant');
    exit;
}

$controller = new ProduitController(Connexion::Connect());
$id = $_GET['id'];

// Récupérer les informations du produit
$produit = $controller->getProduit($id);

if (!$produit) {
    header('Location: ../../Views/Utilisateurs/vendeur.php?message=Produit_non_trouve');
    exit;
}

// Si le formulaire est soumis pour modifier le produit
if (isset($_POST['modifier'])) {
    $reference = $_POST['reference'];
    $designation = $_POST['designation'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie = $_POST['categorie'];
    $date_peremption = $_POST['date_peremption'];
    $promotion = $_POST['promotion'];

    // Appeler la méthode du contrôleur pour modifier le produit, y compris l'image (si une nouvelle image est téléchargée)
    $resultat = $controller->modifierProduitAvecImage($_FILES['image'], $id, $reference, $designation, $prix, $quantite, $categorie, $date_peremption, $promotion);

    if ($resultat) {
        header('Location: ../../Views/Utilisateurs/vendeur.php?message=produit_modifie');
        exit;
    } else {
        $erreur = "Erreur lors de la modification du produit.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <style>
        /* Style similaire à celui de la page Ajouter Produit */
        form {
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        input[type="text"], input[type="number"], select, input[type="date"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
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
        .error {
            text-align: center;
            color: red;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Modifier le produit</h2>

        <?php if (isset($erreur)) : ?>
            <p class="error"><?php echo $erreur; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Référence :</label>
            <input type="text" name="reference" value="<?php echo $produit['reference']; ?>" required><br>

            <label>Désignation :</label>
            <input type="text" name="designation" value="<?php echo $produit['designation']; ?>" required><br>

            <label>Prix (€) :</label>
            <input type="number" name="prix" value="<?php echo $produit['prix']; ?>" step="0.01" required><br>

            <label>Quantité :</label>
            <input type="number" name="quantite" value="<?php echo $produit['quantite']; ?>" required><br>

            <label>Catégorie :</label>
            <select name="categorie" required>
                <option value="frais" <?php echo ($produit['categorie'] === 'frais') ? 'selected' : ''; ?>>Frais</option>
                <option value="surgelés" <?php echo ($produit['categorie'] === 'surgelés') ? 'selected' : ''; ?>>Surgelés</option>
                <option value="secs" <?php echo ($produit['categorie'] === 'secs') ? 'selected' : ''; ?>>Secs</option>
                <option value="boissons" <?php echo ($produit['categorie'] === 'boissons') ? 'selected' : ''; ?>>Boissons</option>
                <option value="épicerie" <?php echo ($produit['categorie'] === 'épicerie') ? 'selected' : ''; ?>>Épicerie</option>
                <option value="produits laitiers" <?php echo ($produit['categorie'] === 'produits laitiers') ? 'selected' : ''; ?>>Produits laitiers</option>
                <option value="viandes" <?php echo ($produit['categorie'] === 'viandes') ? 'selected' : ''; ?>>Viandes</option>
                <option value="fruits et légumes" <?php echo ($produit['categorie'] === 'fruits et légumes') ? 'selected' : ''; ?>>Fruits et Légumes</option>
            </select><br>

            <label>Date de péremption :</label>
            <input type="date" name="date_peremption" value="<?php echo $produit['date_peremption']; ?>"><br>

            <label>Promotion (%) :</label>
            <input type="number" name="promotion" value="<?php echo $produit['promotion']; ?>" min="0" max="100"><br>

            <label>Image (téléchargement) :</label>
            <input type="file" name="image"><br>

            <button type="submit" name="modifier">Modifier</button>
        </form>
    </div>
</body>
</html>
