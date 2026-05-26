<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nom'], $_POST['email'], $_POST['password'], $_POST['prenom'])) {
        
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $prenom = $_POST['prenom'];
        
        $stmt = $conn->prepare("SELECT ID_user FROM utilisateur WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            echo "
            <script>
                alert('L\'email est déjà utilisé. Veuillez choisir un autre email.');
                window.location.href='inscription.php'
            </script>
            ";
        } else {
            $stmt = $conn->prepare("INSERT INTO utilisateur (nom_user, prenom_user, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nom, $prenom, $email, $password);
            
            if ($stmt->execute()) {
                echo "
                <script>
                    alert('Données enregistrées avec succès');
                    window.location.href='connexion.php'
                </script>
                ";
            } else {
                echo "Erreur : " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription</title>
  <link rel="stylesheet" href="css/inscription.css">
  <style>
    body {
    background-image: url(image/img2.jpg);
    background-attachment: fixed;
  }
  </style>
</head>

<body>

  <div class="container">
    <h2>Créer un compte</h2>
    <form action="" method="post">
      <label for="nom">Nom</label>
      <input type="text" id="nom" name="nom" required>

      <label for="prenom">Prénom</label>
      <input type="text" id="prenom" name="prenom" required>

      <label for="email">Email</label>
      <input type="email" placeholder="example@email.com" id="email" name="email" required>

      <label for="password">Mot de passe</label>
      <input type="password" placeholder="create a password" id="password" name="password" required>

      <label for="confirm_password">Confirmer le mot de passe</label>
      <input type="password" id="confirm_password" name="confirm_password" required>
      <span id="password-error" style="color: red; font-size: 14px;"></span>

      <button type="submit">S'inscrire</button>
    
    </form><br>
    <p>vous avez un compte ? <a href="connexion.php">Se connecter</a></p><br>
 </div>
  
  <script>
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('confirm_password');
  const errorSpan = document.getElementById('password-error');
  const submitButton = document.querySelector('button[type="submit"]');

  function validatePasswords() {
    if (password.value !== confirmPassword.value) {
      errorSpan.textContent = 'Les mots de passe ne correspondent pas.';
      submitButton.disabled = true;
    } else {
      errorSpan.textContent = '';
      submitButton.disabled = false;
    }
  }

  password.addEventListener('input', validatePasswords);
  confirmPassword.addEventListener('input', validatePasswords);
</script>

</body>
</html>