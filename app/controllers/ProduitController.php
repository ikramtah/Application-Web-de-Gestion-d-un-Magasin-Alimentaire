<?php
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../Models/Connexion.php';


class ProduitController {
    private $pdo;

    public function __construct() {
        $this->pdo=Connexion::Connect();
    }
    public function ajouterProduit($reference, $designation, $prix, $quantite, $categorie, $datePeremption, $promotion, $imagePath) {
        // Exemple de logique pour ajouter un produit dans la base de données
        $query = "INSERT INTO produits (reference, designation, prix, quantite, categorie, date_peremption, promotion, image) 
                  VALUES (:reference, :designation, :prix, :quantite, :categorie, :datePeremption, :promotion, :image)";
    
        // Préparer la requête avec PDO
        $stmt = $this->pdo->prepare($query);
    
        // Lier les paramètres avec bindValue() ou bindParam()
        $stmt->bindValue(':reference', $reference, PDO::PARAM_STR);
        $stmt->bindValue(':designation', $designation, PDO::PARAM_STR);
        $stmt->bindValue(':prix', $prix, PDO::PARAM_STR); // Utilisez PDO::PARAM_STR pour un nombre à virgule flottante
        $stmt->bindValue(':quantite', $quantite, PDO::PARAM_INT);
        $stmt->bindValue(':categorie', $categorie, PDO::PARAM_STR);
        $stmt->bindValue(':datePeremption', $datePeremption, PDO::PARAM_STR);
        $stmt->bindValue(':promotion', $promotion, PDO::PARAM_STR);
        $stmt->bindValue(':image', $imagePath, PDO::PARAM_STR);
    
        // Exécuter la requête
        if ($stmt->execute()) {
            return true; // Le produit a été ajouté avec succès
        }
        return false; // Erreur lors de l'ajout
    }
    public function ajouterProduitAvecImage($file, $reference, $designation, $prix, $quantite, $categorie, $datePeremption, $promotion) {
        // Gérer l'upload de l'image
        $imagePath = $this->uploadImage($file); // Fonction pour gérer l'upload
        
        // Vérifier si l'upload a réussi
        if (!$imagePath) {
            return false; // Retourner false si l'upload échoue
        }
        
        // Appeler la méthode pour ajouter le produit avec le chemin de l'image
        return $this->ajouterProduit($reference, $designation, $prix, $quantite, $categorie, $datePeremption, $promotion, $imagePath);
    }
    
    // Fonction pour gérer l'upload de l'image
    private function uploadImage($file) {
        // Vérifier si un fichier a été téléchargé
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
    
        // Définir le chemin de sauvegarde dans le dossier assets
        $uploadDir = __DIR__ . '/../Assets/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Créer le dossier si nécessaire
        }
    
        // Générer un nom unique pour l'image
        $imageName = uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $imagePath = $uploadDir . $imageName;
    
        // Déplacer l'image vers le dossier assets
        if (move_uploaded_file($file['tmp_name'], $imagePath)) {
            return 'Assets/' . $imageName; // Retourner le chemin relatif de l'image
        }
    
        return false; // En cas d'échec
    }
    
    
    


    // Récupérer un produit par ID
    public function getProduit($id) {
        $sql = "SELECT * FROM produits WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Récupérer tous les produits
    public function getAllProduits() {
        $sql = "SELECT * FROM produits";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


 
    public function modifierProduitAvecImage($file, $id, $reference, $designation, $prix, $quantite, $categorie, $datePeremption, $promotion) {
        // Gérer l'upload de l'image si un fichier est envoyé
        if ($file['error'] === 0) {
            $imagePath = $this->uploadImage($file); // Gérer l'upload de l'image
        } else {
            // Si aucune image n'est téléchargée, conserver l'image existante
            $imagePath = null; 
        }
    
        $sql = "UPDATE produits SET reference = :reference, designation = :designation, prix = :prix, quantite = :quantite, categorie = :categorie, date_peremption = :date_peremption, promotion = :promotion" . ($imagePath ? ", image = :image" : "") . " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
    
        $stmt->bindParam(':reference', $reference);
        $stmt->bindParam(':designation', $designation);
        $stmt->bindParam(':prix', $prix);
        $stmt->bindParam(':quantite', $quantite);
        $stmt->bindParam(':categorie', $categorie);
        $stmt->bindParam(':date_peremption', $datePeremption);
        $stmt->bindParam(':promotion', $promotion);
        if ($imagePath) {
            $stmt->bindParam(':image', $imagePath);
        }
        $stmt->bindParam(':id', $id);
    
        return $stmt->execute();
    }
    

    // Supprimer un produit
    public function supprimerProduit($id) {
        $sql = "DELETE FROM produits WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Récupérer les produits par catégorie
public function getProduitsParCategorie($categorie = null) {
    if ($categorie === null || strtolower($categorie) === 'all') {
        return $this->getAllProduits();
    }

    $sql = "SELECT * FROM produits WHERE categorie = :categorie";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindParam(':categorie', $categorie);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
?>
