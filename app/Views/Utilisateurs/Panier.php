<?php
session_start();
$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color: #e84a5f;
        }

        .message {
            color: #ff6347;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #e84a5f;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        tr:hover td {
            background-color: #f1f1f1;
        }

        img {
            width: 50px;
            height: auto;
            border-radius: 8px;
        }

        a {
            color: #e84a5f;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #f9a825;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            color: #2e7d32;
        }

        .btn-action {
            margin-top: 20px;
            text-align: center;
        }

        .btn-action a {
            margin: 0 10px;
            padding: 12px 20px;
            background-color: #e84a5f;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn-action a:hover {
            background-color: #f9a825;
        }

        .empty-cart {
            text-align: center;
            font-size: 18px;
            color: #ff7043;
        }

        .emoji {
            font-size: 30px;
        }
    </style>
</head>

<body>

    <h2>Mon Panier 🛒</h2>

    <?php if (isset($_GET['message'])): ?>
        <div class="message"><?php echo htmlspecialchars($_GET['message']); ?></div>
    <?php endif; ?>

    <?php if (!empty($panier)): ?>
        <table>
            <tr>
                <th>Image</th>
                <th>Désignation</th>
                <th>Prix (MAD)</th>
                <th>Quantité</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php
            $totalGeneral = 0;
            foreach ($panier as $id => $item):
                $totalLigne = $item['prix'] * $item['quantite'];
                $totalGeneral += $totalLigne;
            ?>
                <tr>
                    <!-- Modification ici pour afficher l'image depuis le dossier uploads -->
                    <td><img src="/prog/magasin/App/uploads/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['designation']); ?>"></td>
                    <td><?php echo htmlspecialchars($item['designation']); ?></td>
                    <td><?php echo number_format($item['prix'], 2); ?> MAD</td>
                    <td>
                        <!-- Lien pour modifier la quantité : ajouter ou enlever -->
                        <a href="/prog/magasin/App/controllers/PanierAction.php?action=modifier&op=-&id=<?php echo $id; ?>">➖</a>
                        <?php echo $item['quantite']; ?>
                        <a href="/prog/magasin/App/controllers/PanierAction.php?action=modifier&op=+&id=<?php echo $id; ?>">➕</a>
                    </td>
                    <td><?php echo number_format($totalLigne, 2); ?> €</td>
                    <td><a href="/prog/magasin/App/controllers/PanierAction.php?action=supprimer&id=<?php echo $id; ?>">🗑️ Supprimer</a></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" class="total">Total général</td>
                <td class="total"><?php echo number_format($totalGeneral, 2); ?> €</td>
                <td></td>
            </tr>
        </table>
        <div class="btn-action">
            <a href="/prog/magasin/App/controllers/PanierAction.php?action=vider">Vider le panier</a>
            <a href="/prog/magasin/App/Views/Utilisateurs/Client.php">Continuer la commande</a>
            <a href="ValiderCommande.php">Passer la commande</a>
        </div>
    <?php else: ?>
        <p class="empty-cart">Ton panier est vide 😢</p>
    <?php endif; ?>

</body>

</html>
