<?php
class Utilisateur {
    private $id;
    private $nom;
    private $email;
    private $motDePasse;
    private $role; // 'admin' ou 'client' ou 'vendeur'
    private $ville;
    private $adresse;

    // Constructeur
    public function __construct($nom, $email, $motDePasse, $role, $ville, $adresse, $id = null) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
        $this->ville = $ville;
        $this->adresse = $adresse;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getMotDePasse() {
        return $this->motDePasse;
    }

    public function getRole() {
        return $this->role;
    }

    public function getVille() {
        return $this->ville;
    }

    public function getAdresse() {
        return $this->adresse;
    }

    // Setters
    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setMotDePasse($motDePasse) {
        $this->motDePasse = $motDePasse;
    }

    public function setRole($role) {
        if (in_array($role, ['admin', 'client','vendeur'])) {
            $this->role = $role;
        } else {
            throw new Exception("Rôle invalide !");
        }
    }

    public function setVille($ville) {
        $this->ville = $ville;
    }

    public function setAdresse($adresse) {
        $this->adresse = $adresse;
    }
}
