<?php
session_start();
$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];

if (empty($panier)) {
    header('Location: panier.php');
    exit();
}

$totalGeneral = 0;
foreach ($panier as $item) {
    $totalGeneral += $item['prix'] * $item['quantite'];
}

$date = date('Y-m-d H:i:s'); // Date actuelle
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Valider ma Commande</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        .form-container {
            width: 50%;
            margin: auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            font-size: 16px;
            color: white;
            background-color: #3498db;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .btn:hover {
            background-color: #2980b9;
            transform: translateY(-3px);
        }

        .total {
            font-weight: bold;
            color: #2d3436;
        }
    </style>
</head>
<body>

<h2>Valider ma Commande</h2>

<div class="form-container">
    <form action="../Controllers/CommandeAction.php" method="POST">
        <label for="type">Type de commande</label>
        <select name="type" id="type" required>
            <option value="Adomicile">À domicile</option>
            <option value="Magasin">Magasin</option>
        </select>

        <label for="date">Date de commande</label>
        <input type="datetime-local" name="date" id="date" required>

        <input type="hidden" name="total" value="<?php echo $totalGeneral; ?>">

        <h3>Total à payer: <?php echo number_format($totalGeneral, 2); ?> MAD</h3>

        <a href=/prog/magasin/App/Controllers/CommandeAction.php>Confirmer ma commande</a>
        
</div>

</body>
</html>
