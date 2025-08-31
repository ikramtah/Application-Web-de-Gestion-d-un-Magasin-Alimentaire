<?php
session_start();
require_once '../../Controllers/CommandeController.php';


// Vérifie si le vendeur est connecté
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendeur') {
    header("Location: ../../index.php");
    exit;
}

$vendeurId = $_SESSION['user']['id'];
$rapport = [];
$periode = '';
$commandeController = new CommandeController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $periode = $_POST['periode'];
    $today = date('Y-m-d');

    switch ($periode) {
        case 'jour':
            $debut = $today;
            $fin = $today;
            break;
        case 'semaine':
            $debut = date('Y-m-d', strtotime('monday this week'));
            $fin = date('Y-m-d', strtotime('sunday this week'));
            break;
        case 'mois':
            $debut = date('Y-m-01');
            $fin = date('Y-m-t');
            break;
        default:
            $debut = $fin = $today;
    }

    $rapport = $commandeController->getVentesParPeriode($vendeurId, $debut, $fin);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport des Ventes</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f9f9f9; }
        h2 { color: #333; }
        form { margin-bottom: 20px; }
        select, button { padding: 8px; margin-right: 10px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background-color: #3498db; color: white; }
    </style>
</head>
<body>

<?php include 'NavVendeur.php'; ?>

<h2>Rapport des ventes</h2>

<form method="post">
    <label for="periode">Choisir la période :</label>
    <select name="periode" id="periode">
        <option value="jour" <?= $periode === 'jour' ? 'selected' : '' ?>>Aujourd'hui</option>
        <option value="semaine" <?= $periode === 'semaine' ? 'selected' : '' ?>>Cette semaine</option>
        <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>>Ce mois</option>
    </select>
    <button type="submit">Afficher</button>
</form>

<?php if (!empty($rapport)): ?>
    <table>
        <tr>
            <th>ID Commande</th>
            <th>Date</th>
            <th>Montant (€)</th>
        </tr>
        <?php foreach ($rapport as $vente): ?>
            <tr>
                <td><?= $vente['id_commande']; ?></td>
                <td><?= $vente['date']; ?></td>
                <td><?= number_format($vente['montant'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <p>Aucune vente pour cette période.</p>
<?php endif; ?>

</body>
</html>
