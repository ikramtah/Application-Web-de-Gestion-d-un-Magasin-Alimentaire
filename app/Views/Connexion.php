<?php
$afficherInscription = false;
if (isset($_GET['role']) && $_GET['role'] === 'client') {
    $afficherInscription = true;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background-image: url('https://images.unsplash.com/photo-1612305424474-403a79cc4383?q=80&w=1631&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
      background-size: cover;
      background-position: center;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(3px);
    }

    .card {
      background-color: rgba(168, 241, 107, 0.95);
      border-radius: 16px;
      padding: 40px 30px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 8px 32px rgba(20, 121, 11, 0.56);
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color:rgb(42, 95, 18);
      font-size: 26px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #555;
      font-weight: 600;
    }

    input[type="email"], input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: border 0.3s ease;
    }

    input:focus {
      border-color:rgb(45, 82, 50);
      outline: none;
    }

    button[type="submit"] {
      background-color:rgb(15, 49, 14);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      width: 100%;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color:rgb(104, 99, 55);
    }

    .btn {
      display: block;
      text-align: center;
      margin-top: 15px;
      background-color:rgb(46, 71, 26);
      color: white;
      padding: 12px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color:rgb(46, 88, 33);
    }

    .error-message {
      color: #e11d48;
      text-align: center;
      font-weight: 600;
      margin-top: 20px;
    }

    @media (max-width: 500px) {
      .card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Connexion</h2>
    <form method="POST" action="../Controllers/AuthController.php">
      <label for="email">Email :</label>
      <input type="email" id="email" name="email" required />

      <label for="mot_de_passe">Mot de passe :</label>
      <input type="password" id="mot_de_passe" name="mot_de_passe" required />

      <button type="submit" name="login">Se connecter</button>

      <?php if ($afficherInscription): ?>
        <a href="Inscription.php" class="btn">Créer un compte</a>
      <?php endif; ?>
    </form>

    <?php if (isset($_GET['erreur']) && $_GET['erreur'] == 1): ?>
      <p class="error-message">Email ou mot de passe incorrect.</p>
    <?php endif; ?>
  </div>
</body>
</html>
