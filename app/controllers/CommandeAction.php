<?php
session_start();

// Inclure les fichiers nécessaires
require_once '../Models/Commande.php';
require_once '../Controllers/CommandeController.php'; // Correct path to the controller

// Vérifie si l'utilisateur est connecté et si son rôle est 'client'
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: ../login.php?message=Tu dois être connecté pour passer une commande.");
    exit;
}

// Vérifie si le panier est vide
$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];

if (empty($panier)) {
    header("Location: /prog/magasin/App/Views/panier.php?message=Ton panier est vide !");
    exit;
}

// Récupère les informations de l'utilisateur et la commande
$id_client = $_SESSION['user']['id'];
$type = isset($_POST['type']) ? $_POST['type'] : 'Adomicile'; // Par défaut 'Adomicile'
$etat = 'EnAttente'; // L'état initial de la commande
$date = date('Y-m-d');
$montant = 0;

// Calcule le montant total de la commande
foreach ($panier as $item) {
    $montant += $item['prix'] * $item['quantite'];
}

// Encode les produits du panier en JSON
$listProduits = json_encode($panier);

// Crée l’objet Commande
$commande = new Commande($id_client, $type, $etat, $date, $montant, $listProduits);

// Instancier le contrôleur et ajouter la commande
$controller = new CommandeController();
$success = $controller->ajouterCommande($commande);

// Vérifie si la commande a été ajoutée avec succès
if ($success) {
    // Vide le panier après la commande
    unset($_SESSION['panier']);
    header("Location: /prog/magasin/App/Views/panier.php?message=Commande passée avec succès !");
} else {
    header("Location: /prog/magasin/App/Views/panier.php?message=Erreur lors de l'enregistrement de la commande.");
}

exit;
