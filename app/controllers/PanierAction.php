<?php
session_start();

// Inclure les fichiers nécessaires
require_once __DIR__ . '/../Controllers/PanierController.php'; // Chemin relatif vers le contrôleur
require_once __DIR__ . '/../Models/Connexion.php'; // Chemin relatif vers le modèle de connexion

// Instancier la connexion et le contrôleur
$pdo = Connexion::Connect();
$panierController = new PanierController($pdo);

// Logique de traitement des actions (ajout, suppression, modification du panier)
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Ajouter un produit au panier
    if ($action === 'ajouter' && isset($_GET['id'])) {
        $panierController->ajouterAuPanier($_GET['id']);
        header("Location: /prog/magasin/App/Views/Utilisateurs/Panier.php"); // Redirige vers la page Panier
        exit;
    }
    // Supprimer un produit du panier
    elseif ($action === 'supprimer' && isset($_GET['id'])) {
        $panierController->supprimerDuPanier($_GET['id']);
        header("Location: /prog/magasin/App/Views/Utilisateurs/Panier.php"); // Redirige vers la page Panier
        exit;
    }
    // Vider le panier
    elseif ($action === 'vider') {
        $panierController->viderPanier();
        header("Location: /prog/magasin/App/Views/Utilisateurs/Panier.php"); // Redirige vers la page Panier
        exit;
    }
    // Modifier la quantité d'un produit dans le panier
    elseif ($action === 'modifier' && isset($_GET['id']) && isset($_GET['op'])) {
        $op = $_GET['op'];
        $id = $_GET['id'];

        if ($op === '+') {
            // Ajouter un produit ou augmenter la quantité de ce produit
            $panierController->modifierQuantite($id, '+');
        } elseif ($op === '-') {
            // Réduire la quantité d'un produit
            $panierController->modifierQuantite($id, '-');
        }
        header("Location: /prog/magasin/App/Views/Utilisateurs/Panier.php"); // Redirige vers la page Panier
        exit;
    } else {
        // Paramètres invalides
        header("Location: /prog/magasin/App/Views/Utilisateurs/Client.php?message=parametres_invalides");
        exit;
    }
} else {
    // Action manquante
    header("Location: /prog/magasin/App/Views/Utilisateurs/Client.php?message=action_manquante");
    exit;
}
?>
