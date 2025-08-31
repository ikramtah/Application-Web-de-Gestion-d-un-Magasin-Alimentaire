<?php 
require_once __DIR__ . '/app/models/Connexion.php';
require_once __DIR__ . '/app/controllers/ProduitController.php';

$controller = new ProduitController(Connexion::Connect());
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'all';
$produits = $controller->getProduitsParCategorie($categorie);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Produits</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f2f6;
            color:rgb(33, 58, 44);
        }

        nav {
            background-color:rgb(45, 63, 46);
            padding: 15px;
        }

        nav ul {
            display: flex;
            flex-wrap: wrap;
            list-style: none;
            justify-content: center;
        }

        nav ul li {
            margin: 5px 10px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color:rgb(41, 58, 58);
        }

        .hero-image {
            width: 100%;
            height: 400px;
            background-image: url('app/uploads/images/image.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .hero-text {
            font-size: 3em;
            font-weight: bold;
            background: rgba(146, 146, 146, 0);
            padding: 20px 40px;
            border-radius: 10px;
        }

        .btn-admin {
            background-color:rgb(49, 65, 55);
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            position: fixed;
            top: 20px;
            right: 20px;
            border-radius: 6px;
            font-weight: bold;
            box-shadow: 0 2px 6px rgb(101, 145, 60);
        }

        .produits-container {
            max-width: 1200px;
            margin: 40px auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card {
            width: 260px;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgb(66, 92, 56);
            transition: transform 0.3s;
            position: relative;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card h3 {
            font-size: 20px;
            margin: 10px;
        }

        .card p {
            font-size: 14px;
            margin: 5px 10px;
        }

        .btn {
            display: inline-block;
            margin: 10px;
            padding: 8px 15px;
            background-color:rgb(46, 92, 46);
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .badge-promo {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color:rgb(255, 25, 0);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
        }

        .old-price {
            text-decoration: line-through;
            color: red;
        }

        .new-price {
            color: green;
            font-weight: bold;
        }

        .connexion-table {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgb(58, 95, 60);
            display: none;
        }

        .connexion-table table {
            width: 100%;
        }

        .connexion-table td {
            padding: 10px;
        }

        .connexion-table input {
            width: 100%;
            padding: 8px;
        }

        .welcome-message {
            margin-bottom: 20px;
            color: #2ecc71;
            font-weight: bold;
            font-size: 18px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .hero-text {
                font-size: 1.8em;
            }

            .card {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<!-- Image d'entrée -->
<div class="hero-image">
    <div class="hero-text">
        Bienvenue sur notre site de produits !
    </div>
</div>

<!-- Bouton Connexion -->
<a href="App/Views/Connexion.php" class="btn-admin">Se connecter en tant qu'Admin/Vendeur</a>

<!-- Navigation -->
<nav>
    <ul>
        <li><a href="?categorie=all">Tous</a></li>
        <li><a href="?categorie=frais">Frais</a></li>
        <li><a href="?categorie=surgelés">Surgelés</a></li>
        <li><a href="?categorie=secs">Secs</a></li>
        <li><a href="?categorie=boissons">Boissons</a></li>
        <li><a href="?categorie=produits laitiers">Produits laitiers</a></li>
        <li><a href="?categorie=viandes">Viandes</a></li>
        <li><a href="?categorie=légumes">légumes</a></li>
        <li><a href="?categorie=fruits">Fruits </a></li>
    </ul>
</nav>

<!-- Section Produits -->
<div class="produits-container">
    <?php foreach ($produits as $produit): ?>
        <div class="card">
            <?php if ($produit['promotion'] > 0): ?>
                <div class="badge-promo"><?php echo htmlspecialchars($produit['promotion']); ?>% OFF</div>
            <?php endif; ?>

            <img src="App/uploads/images/<?php echo htmlspecialchars($produit['image']); ?>" alt="<?php echo htmlspecialchars($produit['designation']); ?>">

            <h3><?php echo htmlspecialchars($produit['designation']); ?></h3>
            <p><strong>Réf :</strong> <?php echo htmlspecialchars($produit['reference']); ?></p>
            <p>
                <strong>Prix :</strong>
                <?php if ($produit['promotion'] > 0): ?>
                    <span class="old-price"><?php echo number_format($produit['prix'], 2); ?> MAD</span>
                    <span class="new-price"><?php echo number_format($produit['prix'] - ($produit['prix'] * $produit['promotion'] / 100), 2); ?> MAD</span>
                <?php else: ?>
                    <?php echo number_format($produit['prix'], 2); ?> MAD
                <?php endif; ?>
            </p>
            <p><strong>Catégorie :</strong> <?php echo htmlspecialchars($produit['categorie']); ?></p>
            <a href="App/Views/Connexion.php?role=client" class="btn">Commander</a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Connexion cachée -->
<div class="connexion-table" id="connexionTable">
    <div class="welcome-message">Bonjour, bienvenue sur notre site !</div>
    <table>
        <tr>
            <td><input type="text" placeholder="Nom d'utilisateur"></td>
            <td><input type="password" placeholder="Mot de passe"></td>
            <td><button class="btn" onclick="connexion()">Se connecter</button></td>
        </tr>
    </table>
</div>

<script>
    function connexion() {
        document.getElementById('connexionTable').style.display = 'block';
    }
</script>

</body>
</html>
