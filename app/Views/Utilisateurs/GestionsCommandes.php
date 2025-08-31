<?php
require_once '../../Controllers/CommandeController.php';
$commandeController = new CommandeController();
$clients = $commandeController->commandesParClient();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients et leurs Commandes</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f4f4f4; }
        h2, h3 { color:rgb(38, 70, 37); }
        .client-block { background: white; padding: 15px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 0 5px #ccc; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color:rgb(56, 124, 36); color: white; }

        nav {
            background-color:rgb(33, 68, 19);
            padding: 10px;
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-primary {
            background-color: #007BFF;
            border: none;
            padding: 5px 10px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary:hover {
            background-color:rgb(95, 105, 38);
        }
    </style>
</head>
<body>

<!-- Barre de navigation -->
<?php include 'NavVendeur.php'; ?>

<h2>Liste des Clients et leurs Commandes</h2>

<?php foreach ($clients as $client): ?>
    <div class="client-block">
        <h3><?php echo htmlspecialchars($client['nom']); ?></h3>

        <p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
        <p><strong>Ville:</strong> <?php echo htmlspecialchars($client['ville']); ?></p>
        <p><strong>Adresse:</strong> <?php echo htmlspecialchars($client['adresse']); ?></p>

        <?php if (count($client['commandes']) > 0): ?>
            <table>
                <tr>
                    <th>ID Commande</th>
                    <th>Date</th>
                    <th>Montant (€)</th>
                    <th>État</th>
                    <th>Détails</th>
                    <th>Traiter</th>
                </tr>
                <?php foreach ($client['commandes'] as $commande): ?>
                    <tr>
                        <td><?php echo $commande['id_commande']; ?></td>
                        <td><?php echo $commande['date']; ?></td>
                        <td><?php echo number_format($commande['montant'], 2); ?></td>
                        <td><?php echo $commande['etat']; ?></td>
                        <td>
                            <a href="DetailsCommande.php?id=<?php echo $commande['id_commande']; ?>">Voir</a>
                        </td>
                        <td>
                            <?php if ($commande['etat'] === 'EnAttend'): ?>
                                <form action="../../Controllers/TraiterCommande.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="id_commande" value="<?php echo $commande['id_commande']; ?>">
                                    <button type="submit" class="btn-primary">Traiter</button>
                                </form>
                            <?php else: ?>
                                <span style="color: green;">Commande déjà traitée</span>
                            <?php endif; ?>
                            </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p><em>Aucune commande pour ce client.</em></p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

</body>
</html>
