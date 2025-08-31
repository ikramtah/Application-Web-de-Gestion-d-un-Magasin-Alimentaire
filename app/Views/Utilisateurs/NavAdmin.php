<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="navbar.css">
    <title>Barre de Navigation</title>
    <style>
        /* navbar.css */
/* Navbar */
nav {
            background-color: #4CAF50;
            padding: 10px;
            color: white;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 0 15px;
        }

        nav a:hover {
            background-color:rgb(20, 222, 26);
            border-radius: 5px;
        }

        nav form {
            display: inline-block;
            float: right;
        }

        .container {
            padding: 20px;
        }

        h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }

        h3 {
            font-size: 22px;
            margin-bottom: 20px;
        }
/* Styles de la barre de navigation */


    </style>
</head>
<body>

<nav>
        <a href="admin.php">Gestion des utilisateurs</a>
        <a href="operations.php">Superviser les opérations</a>
        <a href="statistiques.php">Statistiques et rapports</a>
  <form action="../../Controllers/deconnexion.php" method="post">
  <a href="/prog/magasin/index.php">
    <button type="button">Se Déconnecter</button>
</a>

  </form>
</nav>
</body>
</html>
