<?php
session_start();
require_once __DIR__ . '/../Models/Connexion.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $db = Connexion::Connect();
    $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ? ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

   if ($user && $mot_de_passe === $user['mot_de_passe']) {
        $_SESSION['user'] = $user;

        // Redirection selon le rôle
        switch ($user['role']) {
            case 'client':
                header("Location: ../../App/Views/Utilisateurs/Client.php");
                break;
            case 'vendeur':
                header("Location: ../../App/Views/Utilisateurs/Vendeur.php");
                break;
            case 'admin':
                header("Location: ../../App/Views/Utilisateurs/Admin.php");
                break;
            default:
                echo "Rôle inconnu.";
        }
    } else {
        // Redirection avec message d'erreur
        header("Location: index.php?erreur=1");
        exit;
    }
    
}
