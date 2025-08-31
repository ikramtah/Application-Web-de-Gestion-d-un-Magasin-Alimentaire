<?php

class Commande {
    private $id;
    private $id_client;
    private $type;
    private $etat;
    private $date;
    private $montant;
    private $listProduits;

    // Constructeur
    public function __construct($id_client, $type, $etat, $date, $montant, $listProduits, $id = null) {
        $this->id = $id;
        $this->id_client = $id_client;
        $this->type = $type;
        $this->etat = $etat;
        $this->date = $date;
        $this->montant = $montant;
        $this->listProduits = $listProduits;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getIdClient() {
        return $this->id_client;
    }

    public function getType() {
        return $this->type;
    }

    public function getEtat() {
        return $this->etat;
    }

    public function getDate() {
        return $this->date;
    }

    public function getMontant() {
        return $this->montant;
    }

    public function getListProduits() {
        return $this->listProduits;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }

    public function setIdClient($id_client) {
        $this->id_client = $id_client;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function setEtat($etat) {
        $this->etat = $etat;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function setMontant($montant) {
        $this->montant = $montant;
    }

    public function setListProduits($listProduits) {
        $this->listProduits = $listProduits;
    }

    // Méthode pour calculer le montant total de la commande
    public function calculerMontant() {
        $montantTotal = 0;
        foreach ($this->listProduits as $produit) {
            $montantTotal += $produit['prix'] * $produit['quantite'];
        }
        return $montantTotal;
    }

    // Méthode pour ajouter un produit à la commande
    public function ajouterProduit($produit) {
        $this->listProduits[] = $produit;
    }

    // Méthode pour supprimer un produit de la commande
    public function supprimerProduit($idProduit) {
        foreach ($this->listProduits as $key => $produit) {
            if ($produit['id'] == $idProduit) {
                unset($this->listProduits[$key]);
                break;
            }
        }
    }

    // Méthode pour mettre à jour l'état de la commande
    public function mettreAJourEtat($nouvelEtat) {
        $this->etat = $nouvelEtat;
    }

    // Méthode pour afficher les détails de la commande
    public function afficherDetailsCommande() {
        echo "ID Commande: " . $this->id . "<br>";
        echo "Client ID: " . $this->id_client . "<br>";
        echo "Type de commande: " . $this->type . "<br>";
        echo "État de la commande: " . $this->etat . "<br>";
        echo "Date de commande: " . $this->date . "<br>";
        echo "Montant total: " . $this->montant . "€<br>";
        echo "Produits:<br>";

        foreach ($this->listProduits as $produit) {
            echo "Produit: " . $produit['designation'] . " - Quantité: " . $produit['quantite'] . " - Prix: " . $produit['prix'] . "€<br>";
        }
    }
}
?>
