<?php
session_start();

require_once __DIR__ . '/../../Models/Connexion.php';
require_once __DIR__ . '/../../Controllers/ProduitController.php';

$controller = new ProduitController(Connexion::Connect());
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'all';
$produits = $controller->getProduitsParCategorie($categorie);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Produits</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .message {
            padding: 10px 20px;
            margin: 20px 0;
            background-color:rgb(52, 78, 63);
            color: white;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }

        body {
            font-family: Arial;
            background-color:rgb(147, 192, 96);
            margin: 0;
            padding: 0;
        }

        /* Barre de navigation */
        nav {
            background-color:rgb(53, 99, 47);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            margin-right: 15px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* Icônes à droite */
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
        }

        .nav-icons i {
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        /* Menu déroulant utilisateur */
        .user-menu {
            position: absolute;
            top: 35px;
            right: 0;
            background-color: white;
            color:hsl(120, 30.50%, 32.70%);
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(77, 143, 72, 0.19);
            display: none;
            flex-direction: column;
            min-width: 150px;
            z-index: 1000;
        }

        .user-menu a {
            padding: 10px;
            text-decoration: none;
            color:rgb(101, 119, 99);
            border-bottom: 1px solid #ccc;
        }

        .user-menu a:hover {
            background-color:rgba(169, 230, 187, 0.69);
        }

        /* Cartes produits */
        .produits-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
        }

        .card {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 10px;
            margin: 10px;
            width: 250px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(62, 190, 126, 0.21);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card .btn {
            background-color:rgb(129, 179, 83);
            color: white;
            padding: 8px 12px;
            display: inline-block;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .card h3 {
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .card p {
            margin: 5px 0;
        }
        .old-price {
        text-decoration: line-through;
        color: red;
        margin-right: 8px;
    }

    .new-price {
        color: green;
        font-weight: bold;
    }
    .badge-promo {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color:rgb(236, 88, 88);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
    }
    .produits-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .card {
        width: 250px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 0 10px #ccc;
        padding: 15px;
        position: relative;
        text-align: center;
    }

    .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 6px;
    }

    .btn {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 15px;
        background-color:rgba(61, 155, 49, 0.56);
        color: white;
        border-radius: 5px;
        text-decoration: none;
    }
    </style>
</head>
<body>

<!-- Barre de navigation -->
<nav>
    <!-- Liens des catégories -->
    <ul>
        <li><a href="?categorie=all">Tous</a></li>
        <li><a href="?categorie=frais">Frais</a></li>
        <li><a href="?categorie=surgelés">Surgelés</a></li>
        <li><a href="?categorie=secs">Secs</a></li>
        <li><a href="?categorie=boissons">Boissons</a></li>
        <li><a href="?categorie=produits laitiers">Produits laitiers</a></li>
        <li><a href="?categorie=viandes">Viandes</a></li>
        <li><a href="?categorie=légumes">Légumes</a></li>
        <li><a href="?categorie=fruits">Fruits</a></li>
    </ul>

    <!-- Icônes utilisateur et panier -->
    <div class="nav-icons">
        <a href="panier.php" title="Panier">
            <i class="fas fa-shopping-cart"></i>
        </a>

        <a href="../MesCommandes.php" title="Historique des commandes">
            <i class="fas fa-history"></i>
        </a>

        <div class="user-dropdown">
            <i class="fas fa-user-circle" onclick="toggleMenu()"></i> <!-- Ajout du clic ici -->
            <div class="user-menu">
                <a href="EditerProfile.php">Editer Profile</a>
                <a href="C:\wamp64\www\prog\magasin\index.php">Déconnexion</a>
            </div>
        </div>
    </div>
</nav>

<?php if (isset($_GET['message'])): ?>
    <div class="message">
        <?php
        // Récupérer le message
        $message = htmlspecialchars($_GET['message']);
        
        // Afficher le message
        if ($message === 'ajoute_au_panier') {
            echo "Le produit a été ajouté au panier avec succès !";
        }
        // Ajouter d'autres conditions si tu veux d'autres messages.
        ?>
    </div>
<?php endif; ?>

<!-- Section des Produits -->
<!-- Section des Produits -->
<div class="produits-container">
    <?php foreach ($produits as $produit): ?>
        <div class="card">
            <?php if ($produit['promotion'] > 0): ?>
                <div class="badge-promo"><?php echo htmlspecialchars($produit['promotion']); ?>% OFF</div>
            <?php endif; ?>

            <img src="/prog/magasin/App/uploads/images/<?php echo htmlspecialchars($produit['image']); ?>" alt="<?php echo htmlspecialchars($produit['designation']); ?>">
            <h3><?php echo htmlspecialchars($produit['designation']); ?></h3>
            <p><strong>Réf :</strong> <?php echo htmlspecialchars($produit['reference']); ?></p>

            <p><strong>Prix :</strong>
                <?php if ($produit['promotion'] > 0): ?>
                    <span class="old-price">
                        <?php echo number_format($produit['prix'], 2); ?> MAD
                    </span>
                    <span class="new-price">
                        <?php
                        $prix_promo = $produit['prix'] - ($produit['prix'] * $produit['promotion'] / 100);
                        echo number_format($prix_promo, 2);
                        ?> MAD
                    </span>
                <?php else: ?>
                    <?php echo number_format($produit['prix'], 2); ?> MAD
                <?php endif; ?>
            </p>

            <p><strong>Catégorie :</strong> <?php echo htmlspecialchars($produit['categorie']); ?></p>
            <!-- <p><strong>Date péremption :</strong> <?php echo htmlspecialchars($produit['date_peremption']); ?></p> -->
            <p><strong>Promo :</strong> <?php echo htmlspecialchars($produit['promotion']); ?>%</p>
            <a href="/prog/magasin/App/Controllers/PanierAction.php?action=ajouter&id=<?php echo $produit['id']; ?>" class="btn">Ajouter au panier</a>
        </div>
    <?php endforeach; ?>
</div>

<!-- JavaScript pour afficher/masquer le menu utilisateur -->
<script>
    function toggleMenu() {
        var menu = document.querySelector('.user-menu');
        menu.style.display = (menu.style.display === 'block') ? 'none' : 'block'; // Alterne l'affichage du menu
    }

    // Si l'utilisateur clique en dehors du menu, on ferme le menu
    window.onclick = function(event) {
        var menu = document.querySelector('.user-menu');
        var icon = document.querySelector('.fa-user-circle');
        
        // Vérifie si l'utilisateur a cliqué en dehors de l'icône ou du menu
        if (!icon.contains(event.target) && !menu.contains(event.target)) {
            menu.style.display = 'none'; // Ferme le menu
        }
    };
</script>

</body>
</html>
