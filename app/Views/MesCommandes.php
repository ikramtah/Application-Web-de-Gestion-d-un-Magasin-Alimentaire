<?php
session_start();
require_once __DIR__ . '/../Controllers/CommandeController.php';
require_once __DIR__ . '/../models/Commande.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: ../../login.php?message=Tu dois être connecté.");
    exit;
}

$controller = new CommandeController();
$commandes = $controller->getCommandesByClient($_SESSION['user']['id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f7f7f7; }
        h2 { text-align: center; }
        table { width: 90%; margin: auto; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #2ecc71; color: white; }
        .etat { font-weight: bold; }
    </style>
</head>
<body>

<h2>Mes Commandes</h2>

<?php if (empty($commandes)): ?>
    <p style="text-align:center;">Tu n'as passé aucune commande pour le moment.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Montant</th>
            <th>État</th>
            <th>Détails</th>
        </tr>
        <?php foreach ($commandes as $cmd): ?>
            <tr>
                <td><?php echo htmlspecialchars($cmd['date']); ?></td>
                <td><?php echo htmlspecialchars($cmd['type']); ?></td>
                <td><?php echo number_format($cmd['montant'], 2); ?> MAD</td>
                <td class="etat"><?php echo htmlspecialchars($cmd['etat']); ?></td>
                <td>
                    <a href="Utilisateurs/DetailsCommande.php?id=<?php echo $cmd['id']; ?>">Voir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
