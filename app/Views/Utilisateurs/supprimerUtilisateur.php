<?php
require_once __DIR__ . '/../../Controllers/UtilisateurController.php';

if (!isset($_GET['id'])) {
    echo "ID manquant.";
    exit;
}

$controller = new UtilisateurController();
$id = $_GET['id'];

$resultat = $controller->supprimerUtilisateur($id);

if ($resultat) {
    // On redirige avec un paramètre GET "message"
    header("Location: admin.php?message=utilisateur_supprime");
    exit;
} else {
    header("Location: admin.php?message=erreur_suppression");
    exit;
}
?>
