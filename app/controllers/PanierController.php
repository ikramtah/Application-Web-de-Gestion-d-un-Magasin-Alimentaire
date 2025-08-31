<?php

class PanierController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Ajouter un produit au panier
    public function ajouterAuPanier($id) {
        // Vérifier si le produit est déjà dans le panier
        if (isset($_SESSION['panier'][$id])) {
            // Si oui, augmenter la quantité
            $_SESSION['panier'][$id]['quantite']++;
        } else {
            // Si non, ajouter le produit au panier avec quantité 1
            $produit = $this->getProduitById($id); // Vous devez définir cette méthode pour récupérer le produit depuis la base de données
            $_SESSION['panier'][$id] = [
                'id' => $id,
                'designation' => $produit['designation'],
                'prix' => $produit['prix'],
                'quantite' => 1,
                'image' => $produit['image']
            ];
        }
    }

    // Modifier la quantité d'un produit dans le panier
    public function modifierQuantite($id, $op) {
        if (isset($_SESSION['panier'][$id])) {
            // Si l'opération est +
            if ($op === '+') {
                $_SESSION['panier'][$id]['quantite']++;
            }
            // Si l'opération est -
            elseif ($op === '-' && $_SESSION['panier'][$id]['quantite'] > 1) {
                $_SESSION['panier'][$id]['quantite']--;
            }
        }
    }

    // Suppression d'un produit du panier
    public function supprimerDuPanier($id) {
        unset($_SESSION['panier'][$id]);
    }

    // Vider le panier
    public function viderPanier() {
        unset($_SESSION['panier']);
    }

    // Méthode pour récupérer un produit depuis la base de données (exemple)
    private function getProduitById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM produits WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
