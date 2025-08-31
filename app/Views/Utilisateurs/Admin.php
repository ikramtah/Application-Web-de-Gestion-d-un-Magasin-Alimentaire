<?php 
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👨‍💼 Tableau de bord Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #f1f5f9, #e2e8f0);
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #1e293b;
            padding: 12px 20px;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: flex-start;
            gap: 20px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #334155;
            padding: 8px 12px;
            border-radius: 6px;
        }

        h2 {
            text-align: center;
            margin: 30px 0 10px;
            font-size: 30px;
            color: #0f172a;
        }

        h3 {
            font-size: 24px;
            color: #1e293b;
            margin: 30px 0 10px;
            border-left: 5px solidrgb(81, 143, 30);
            padding-left: 10px;
        }

        h4 {
            margin-left: 3%;
            margin-top: 20px;
            font-size: 18px;
        }

        h4 a {
            color:rgb(20, 110, 32);
            text-decoration: none;
        }

        h4 a:hover {
            text-decoration: underline;
        }

        section {
            margin: 20px auto;
            max-width: 95%;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background-color:rgb(71, 131, 32);
            color: white;
            font-weight: 600;
        }

        td {
            background-color: #f8fafc;
            color:rgb(33, 116, 33);
        }

        tr:hover {
            background-color: #e0f2fe;
        }

        a {
            color:rgb(56, 87, 16);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        p {
            text-align: center;
            font-size: 18px;
            margin-top: 20px;
        }

        p.green {
            color: #16a34a;
        }

        p.red {
            color: #dc2626;
        }
    </style>
</head>
<body>

<?php include 'NavAdmin.php'; ?>

<h2>💡 Bienvenue dans le tableau de bord de l'administrateur</h2>

<h4>➕ <a href="ajouterUtilisateur.php">Ajouter un nouvel utilisateur</a></h4>

<section id="gestion-utilisateurs">
    <h3>👨‍💼 Gestion des utilisateurs</h3>
    
    <?php
    require_once __DIR__ . '/../../Controllers/UtilisateurController.php';
    $controller = new UtilisateurController();
    $utilisateurs = $controller->listerUtilisateurs();
    ?>

    <table>
        <thead>
            <tr>
                <th>🆔 ID</th>
                <th>🧑 Nom</th>
                <th>📧 Email</th>
                <th>🔐 Rôle</th>
                <th>🏙️ Ville</th>
                <th>📍 Adresse</th>
                <th>⚙️ Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $user): ?>
            <?php if ($user['role'] === 'admin') continue; ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['nom']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['role']; ?></td>
                    <td><?php echo $user['ville']; ?></td>
                    <td><?php echo $user['adresse']; ?></td>
                    <td>
                        ✏️ <a href="modifierUtilisateur.php?id=<?php echo $user['id']; ?>">Modifier</a> |
                        ❌ <a href="supprimerUtilisateur.php?id=<?php echo $user['id']; ?>">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php
    if (isset($_GET['message'])) {
        if ($_GET['message'] === 'utilisateur_supprime') {
            echo "<p class='green'>✅ Utilisateur supprimé avec succès.</p>";
        } elseif ($_GET['message'] === 'erreur_suppression') {
            echo "<p class='red'>❌ Une erreur est survenue lors de la suppression.</p>";
        }
    }
    ?>
</section>
</body>
</html>
