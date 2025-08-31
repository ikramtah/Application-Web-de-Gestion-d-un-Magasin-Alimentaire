<?php
require_once __DIR__ . '/../../Controllers/ProduitController.php';

if (!isset($_GET['id'])) {
    echo "ID manquant.";
    exit;
}

$controller = new ProduitController();
$id = $_GET['id'];

$resultat = $controller->supprimerProduit($id);

if ($resultat) {
    // On redirige avec un paramètre GET "message"
    header("Location: ../Utilisateurs/Vendeur.php?message=utilisateur_supprime");
    exit;
} else {
    header("Location: ../Utilisateurs/Vendeur.php?message=erreur_suppression");
    exit;
}
?>