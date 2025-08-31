<?php 
session_start();
require_once __DIR__ . '/../../Controllers/CommandeController.php';
require_once __DIR__ . '/../../Controllers/UtilisateurController.php';
// Vérifie si l'utilisateur est un administrateur
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php?message=Accès refusé.');
    exit;
}

$commandeController = new CommandeController();
$utilisateurController = new UtilisateurController();

// Récupère toutes les commandes (pour admin)
$commandes = $commandeController->commandesParClient();

// Statistiques générales
$nombreCommandes = 0;
$totalMontant = 0;
$clientsUniques = 0;

foreach ($commandes as $client) {
    if (!empty($client['commandes'])) {
        $clientsUniques++;
        foreach ($client['commandes'] as $cmd) {
            $nombreCommandes++;
            $totalMontant += $cmd['montant'];
        }
    }
}

$moyenne = $nombreCommandes > 0 ? $totalMontant / $nombreCommandes : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right,rgb(195, 247, 153),rgb(202, 235, 150));
            padding: 30px;
            margin: 0;
        }

        h1 {
            color:rgb(49, 112, 37);
            text-align: center;
            font-size: 28px;
            margin-bottom: 40px;
            text-shadow: 1px 1pxrgba(145, 197, 110, 0.7);
        }

        .stats {
            background:rgb(180, 196, 150);
            padding: 25px;
            border-radius: 10px;
            width: 60%;
            margin: auto;
            box-shadow: 0 4px 10px rgb(96, 134, 25);
            text-align: center;
        }

        .stat {
            margin-bottom: 20px;
            font-size: 20px;
            color:rgb(31, 63, 16);
        }

        .stat strong {
            color:rgb(86, 124, 14);
            font-size: 22px;
        }

        .stat ul {
            list-style: none;
            padding-left: 0;
        }

        .stat li {
            margin: 10px 0;
        }

        .stat a {
            text-decoration: none;
            color:rgb(66, 122, 53);
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .stat a:hover {
            color:rgb(174, 207, 52);
        }
    </style>
</head>
<body>

    <div class="stats">
        <h1>📊 Statistiques Générales</h1>
        <div class="stat">🧾 Nombre total de commandes : <strong><?= $nombreCommandes ?></strong></div>
        <div class="stat">👥 Nombre de clients ayant commandé : <strong><?= $clientsUniques ?></strong></div>
        <div class="stat">💰 Montant total des ventes : <strong><?= number_format($totalMontant, 2) ?> DH</strong></div>
        <div class="stat">📈 Montant moyen par commande : <strong><?= number_format($moyenne, 2) ?> DH</strong></div>
    </div>

    <div class="stat">
        <h3>Rapports</h3>
        <ul>
            <li><a href="/prog/magasin/public/rapports/ventes_jour.pdf" target="_blank">Rapport de ventes du jour (PDF)</a></li>
            <li><a href="/prog/magasin/public/rapports/ventes_semaine.pdf" target="_blank">Rapport de ventes de la semaine (PDF)</a></li>
            <li><a href="/prog/magasin/public/rapports/ventes_mois.pdf" target="_blank">Rapport de ventes du mois (PDF)</a></li>
        </ul>
    </div>

</body>
</html>
