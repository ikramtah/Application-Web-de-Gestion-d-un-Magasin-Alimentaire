<?php 
require_once '../../Controllers/CommandeController.php';

$commandeController = new CommandeController;
$idCommande = isset($_GET['id']) ? intval($_GET['id']) : 0;
$commande = $commandeController->afficherDetailCommande($idCommande);

// Vérification si la commande existe
if (!$commande) {
    die("Commande introuvable.");
}

// Décodage sécurisé de la liste des produits
$listProduitsJson = $commande->getListProduits();
$produits = json_decode($listProduitsJson, true);

// Vérification de la validité du JSON
if (!is_array($produits)) {
    $produits = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de la commande</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f8f8f8;
        }

        h1 {
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 0 10px #ccc;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .total {
            font-weight: bold;
            color: #e91e63;
        }
    </style>
</head>
<body>

    <h1>Détails de la commande n°<?= htmlspecialchars($idCommande) ?></h1>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $montantTotal = 0; ?>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?= htmlspecialchars($produit['designation']) ?></td>
                    <td><?= number_format($produit['prix'], 2) ?> DH</td>
                    <td><?= $produit['quantite'] ?></td>
                    <td><?= number_format($produit['prix'] * $produit['quantite'], 2) ?> DH</td>
                </tr>
                <?php $montantTotal += $produit['prix'] * $produit['quantite']; ?>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" class="total">Montant Total</td>
                <td class="total"><?= number_format($montantTotal, 2) ?> DH</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
