<?php
require_once __DIR__ . '/../Models/Connexion.php';

class UtilisateurController {

    // 🔍 Lire tous les utilisateurs
    public function listerUtilisateurs() {
        $db = Connexion::Connect();
        $stmt = $db->query("SELECT * FROM utilisateurs");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔍 Lire un utilisateur par ID
    public function getUtilisateurById($id) {
        $db = Connexion::Connect();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ➕ Ajouter un nouvel utilisateur
    public function ajouterUtilisateur($nom, $email, $mot_de_passe, $role, $ville, $adresse) {
        $db = Connexion::Connect();
        $stmt = $db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role, ville, adresse) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$nom, $email, $mot_de_passe, $role, $ville, $adresse]);
    }

    // ✏️ Modifier un utilisateur existant
    public function modifierUtilisateur($id, $nom, $email, $mot_de_passe, $role, $ville, $adresse) {
        $db = Connexion::Connect();
        $stmt = $db->prepare("UPDATE utilisateurs SET nom = ?, email = ?, mot_de_passe = ?, role = ?, ville = ?, adresse = ? WHERE id = ?");
        return $stmt->execute([$nom, $email, $mot_de_passe, $role, $ville, $adresse, $id]);
    }
    
    // ❌ Supprimer un utilisateur
    public function supprimerUtilisateur($id) {
        $db = Connexion::Connect();
        $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id = ?");
        return $stmt->execute([$id]);
    }
}