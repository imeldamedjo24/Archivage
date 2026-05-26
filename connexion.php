<?php
    session_start();
    require 'db.php';
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['email'], $_POST['password'])) {
    
            $email = $_POST['email'];
            $password = $_POST['password'];
    
            $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ? AND password = ?");
            $stmt->bind_param('ss', $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();
    
                if ($result->num_rows === 1) {
                    $utilisateur = $result->fetch_assoc();
                    
                    $_SESSION['ID_user'] = $utilisateur['ID_user'];
                    $_SESSION['role'] = $utilisateur['role_user'];
                    $_SESSION['nom'] = $utilisateur['nom_user'];
               
                    echo "
                        <script>
                        window.location.href='index.php';
                        </script>
                    ";
                } else {
                    echo "
                        <script>
                        alert('Email ou mot de passe incorrect.');
                        window.location.href='connexion.php';
                        </script>
                    ";
                    }
    
            $stmt->close();
        }
    }
    $conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connection</title>
    <link rel="stylesheet" href="css/connexion.css">
    <style>
    body {
    background-image: url(image/img2.jpg);
    background-attachment: fixed;
  }
  </style>
</head>

 <body>
    
      <div class="container">
        <h2>Se connecter</h2>
        <form action="" method="post">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
    
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" required>
    
          <button type="submit">Connecter</button>
        </form><br>
        <p>vous n'avez pas de compte ? <a href="inscription.php">S'inscrire</a></p>
      </div>

</body>
</html>