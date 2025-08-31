<?php
session_start();
require_once __DIR__ . '/../../Controllers/ProduitController.php';

// Vérifier si l'utilisateur est connecté et est un vendeur
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendeur') {
    header("Location: index.php");
    exit;
}

$controller = new ProduitController(Connexion::Connect());
$produits = $controller->getAllProduits(); // Récupère tous les produits
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Vendeur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Style général */
        body {
            font-family: 'Arial', sans-serif;
            background-color:rgb(190, 214, 145);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        /* Navbar */
        nav {
            background-color:rgb(158, 205, 255);
            padding: 15px 10px;
            color: white;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 0 15px;
            font-size: 18px;
        }

        nav a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }

        /* Container principal */
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
        }

        h3 {
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px;
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color:rgb(31, 59, 37);
            color: white;
        }

        .alert-danger {
            background-color:rgb(99, 177, 27);
            color: white;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color:rgb(66, 102, 67);
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color:rgb(122, 192, 137);
        }

        /* Style des boutons */
        .btn-danger {
            background-color:rgb(59, 94, 35);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-danger:hover {
            background-color:rgb(170, 180, 125);
        }

        /* Mise en évidence des alertes */
        .alert-danger {
            background-color:rgb(147, 196, 82) !important;
            color: white;
        }

        /* Responsive */
        @media screen and (max-width: 768px) {
            .container {
                padding: 10px;
            }

            nav a {
                font-size: 16px;
                margin: 0 8px;
            }

            table th, table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<?php include 'NavVendeur.php'; ?>

<!-- Message de succès ou d'erreur -->
<?php
if (isset($_GET['message'])) {
    if ($_GET['message'] === 'produit_supprime') {
        echo "<div class='alert alert-success' role='alert'>Produit supprimé avec succès!</div>";
    } elseif ($_GET['message'] === 'erreur_suppression') {
        echo "<div class='alert alert-danger' role='alert'>Erreur lors de la suppression du produit.</div>";
    }
}
?>

<!-- Section Produits -->
<div class="container">
    <h2>Liste des Produits</h2>
    <h3><a href="../Produits/ajouteProduit.php" class="btn-danger">Ajouter un nouveau produit</a></h3>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Référence</th>
                <th>Désignation</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Promotion</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            foreach ($produits as $produit):
                // Vérification de la quantité et de la date de promotion
                $alerte = false;
                $currentDate = new DateTime();  // Date actuelle
                $date_peremption = new DateTime($produit['date_peremption']); // Date de la promotion

                // Vérifier si la quantité est inférieure à 10
                if ($produit['quantite'] < 10) {
                    $alerte = true;
                }

                // Vérifier si la promotion expire dans 5 jours
                $interval = $currentDate->diff($date_peremption);
                if ($interval->days <= 5) {
                    $alerte = true;
                }

                // Application de la classe de couleur rouge si alerte
                $rowClass = $alerte ? 'alert-danger' : ''; // Si alerte, ligne rouge
            ?>
                <tr class="<?php echo $rowClass; ?>">
                    <td><?php echo $produit['id']; ?></td>
                    <td><?php echo $produit['reference']; ?></td>
                    <td><?php echo $produit['designation']; ?></td>
                    <td><?php echo $produit['prix']; ?> MAD</td>
                    <td><?php echo $produit['quantite']; ?></td>
                    <td><?php echo $produit['categorie']; ?></td>
                    <td>
                        <?php 
                            // Affichage de la promotion
                            if ($produit['promotion'] > 0) {
                                echo 'Promotion: ' . $produit['promotion'] . '%';
                            } else {
                                echo 'Aucune promotion';
                            }
                        ?>
                    </td>
                    <td>
                        <a href="../../Views/Produits/modifierProduit.php?id=<?php echo $produit['id']; ?>" class="btn-danger">Modifier</a>
                        <a href="../../Views/Produits/supprimerProduits.php?id=<?php echo $produit['id']; ?>" class="btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
