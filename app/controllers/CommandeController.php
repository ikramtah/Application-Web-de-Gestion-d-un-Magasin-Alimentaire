<?php
require_once __DIR__ . '/../Models/Commande.php';
require_once __DIR__ . '/../Models/Connexion.php';

class CommandeController {
    private $db;

    public function __construct() {
        $this->db = Connexion::Connect();
    }

    // Ajouter une commande
    public function ajouterCommande(Commande $commande) {
        $sql = "INSERT INTO commande (id_client, type, etat, date, montant, listProduits)
                VALUES (:id_client, :type, :etat, :date, :montant, :listProduits)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id_client', $commande->getIdClient(), PDO::PARAM_INT);
        $stmt->bindValue(':type', $commande->getType(), PDO::PARAM_STR);
        $stmt->bindValue(':etat', $commande->getEtat(), PDO::PARAM_STR);
        $stmt->bindValue(':date', $commande->getDate(), PDO::PARAM_STR);
        $stmt->bindValue(':montant', $commande->getMontant(), PDO::PARAM_STR);
        $stmt->bindValue(':listProduits', json_encode($commande->getListProduits()), PDO::PARAM_STR);

        return $stmt->execute();
    }

    // Obtenir les commandes d'un client
    public function getCommandesByClient($idClient) {
        $stmt = $this->db->prepare("SELECT * FROM commande WHERE id_client = ? ORDER BY date DESC");
        $stmt->execute([$idClient]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Afficher les détails d'une commande
    public function afficherDetailCommande($id) {
        $stmt = $this->db->prepare("SELECT * FROM commande WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Commande(
                $row['id_client'],
                $row['type'],
                $row['etat'],
                $row['date'],
                $row['montant'],
                json_decode($row['listProduits'], true),
                $row['id']
            );
        }

        return null;
    }

    // Obtenir les commandes d’un client avec informations
    public function commandesParClient() {
        $sql = "SELECT u.id AS client_id, u.nom, u.email, u.ville, u.adresse, 
                       c.id AS id_commande, c.date, c.montant, c.etat
                FROM utilisateurs u
                LEFT JOIN commande c ON u.id = c.id_client
                WHERE u.role = 'client'
                ORDER BY u.nom, c.date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $clients = [];
        foreach ($resultats as $row) {
            $idClient = $row['client_id'];
            if (!isset($clients[$idClient])) {
                $clients[$idClient] = [
                    'nom' => $row['nom'],
                    'email' => $row['email'],
                    'ville' => $row['ville'],
                    'adresse' => $row['adresse'],
                    'commandes' => []
                ];
            }

            if (!empty($row['id_commande'])) {
                $clients[$idClient]['commandes'][] = [
                    'id_commande' => $row['id_commande'],
                    'date' => $row['date'],
                    'montant' => $row['montant'],
                    'etat' => $row['etat']
                ];
            }
        }

        return $clients;
    }

    // Obtenir les ventes d’un vendeur sur une période donnée
    public function getVentesParPeriode($vendeurId, $debut, $fin) {
        $sql = "SELECT * FROM commande WHERE etat = 'Traité' AND date BETWEEN :debut AND :fin";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':debut', $debut);
        $stmt->bindParam(':fin', $fin);
        $stmt->execute();

        $commandesFiltrees = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $produits = json_decode($row['listProduits'], true);

            if (!empty($produits)) {
                foreach ($produits as $p) {
                    if (isset($p['vendeur_id']) && $p['vendeur_id'] == $vendeurId) {
                        $commande = new Commande(
                            $row['id_client'],
                            $row['type'],
                            $row['etat'],
                            $row['date'],
                            $row['montant'],
                            $produits,
                            $row['id']
                        );
                        $commandesFiltrees[] = $commande;
                        break;
                    }
                }
            }
        }

        return $commandesFiltrees;
    }
}
?>
