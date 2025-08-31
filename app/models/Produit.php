<?php
class Produit {
    private $id;
    private $reference;
    private $designation;
    private $prix;
    private $quantite;
    private $categorie;
    private $datePeremption;
    private $promotion;
    private $image;
    
    // Constructeur
    public function __construct($reference, $designation, $prix, $quantite, $categorie, $datePeremption, $promotion, $image, $id = null) {
        $this->id = $id;
        $this->reference = $reference;
        $this->designation = $designation;
        $this->prix = $prix;
        $this->quantite = $quantite;
        $this->categorie = $categorie;
        $this->datePeremption = $datePeremption;
        $this->promotion = $promotion;
        $this->image = $image;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getReference() {
        return $this->reference;
    }

    public function getDesignation() {
        return $this->designation;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function getQuantite() {
        return $this->quantite;
    }

    public function getCategorie() {
        return $this->categorie;
    }

    public function getDatePeremption() {
        return $this->datePeremption;
    }

    public function getPromotion() {
        return $this->promotion;
    }

    public function getImage() {
        return $this->image;
    }

    // Setters
    public function setReference($reference) {
        $this->reference = $reference;
    }

    public function setDesignation($designation) {
        $this->designation = $designation;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
    }

    public function setQuantite($quantite) {
        $this->quantite = $quantite;
    }

    public function setCategorie($categorie) {
        $this->categorie = $categorie;
    }

    public function setDatePeremption($datePeremption) {
        $this->datePeremption = $datePeremption;
    }

    public function setPromotion($promotion) {
        $this->promotion = $promotion;
    }

    public function setImage($image) {
        $this->image = $image;
    }
}
?>
