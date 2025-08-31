<!DOCTYPE html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des opérations</title>
    <link rel="stylesheet" href="/prog/magasin/public/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #d1fae5, #a7f3d0);
            padding: 30px;
            margin: 0;
        }

        h1 {
            text-align: center;
            color: #064e3b;
            font-size: 28px;
            margin-bottom: 40px;
            text-shadow: 1px 1px #10b98130;
        }

        .commande {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #d1fae5;
            margin-bottom: 20px;
            border-left: 5px solid #10b981;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
        }

        .commande h3 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #065f46;
        }

        .commande p {
            margin: 5px 0;
            color: #334155;
        }

        .produit {
            margin-left: 30px;
            display: flex;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #d1d5db;
        }

        .produit:last-child {
            border-bottom: none;
        }

        .produit img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 15px;
            border: 2px solid #a7f3d0;
        }

        .produit span {
            color: #065f46;
            font-size: 16px;
        }

        p.no-commandes {
            text-align: center;
            color: #065f46;
            background-color: #ecfdf5;
            padding: 15px;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <h1>📜 Historique de vos commandes</h1>

    <?php if (isset($commandes) && !empty($commandes)) : ?>
        <?php foreach ($commandes as $commande) : ?>
            <div class="commande">
                <h3>🧾 Commande #<?= htmlspecialchars($commande->getId()) ?> - <?= htmlspecialchars($commande->getDate()) ?></h3>
                <p><strong>📦 État :</strong> <?= htmlspecialchars($commande->getEtat()) ?></p>
                <p><strong>💰 Montant total :</strong> <?= number_format($commande->getMontant(), 2) ?> €</p>
                <p><strong>🛒 Produits :</strong></p>
                <?php foreach ($commande->getListProduits() as $produit) : ?>
                    <div class="produit">
                        <img src="/prog/magasin/public/images/<?= htmlspecialchars($produit->getImage()) ?>" alt="<?= htmlspecialchars($produit->getDesignation()) ?>">
                        <span>
                            <?= htmlspecialchars($produit->getDesignation()) ?> —
                            <?= number_format($produit->getPrix(), 2) ?> € —
                            Qte: <?= htmlspecialchars($produit->getQuantite()) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p class="no-commandes">Aucune commande trouvée.</p>
    <?php endif; ?>

</body>
</html>
