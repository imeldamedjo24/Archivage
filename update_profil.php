<?php
require 'db.php';
require 'navbar.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['id_user'])) {
        $id_user = $_POST['id_user'];
        $nom_user = $_POST['nom_user'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $prenom = $_POST['prenom'];
?>
        
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Document</title>
            <link rel="stylesheet" href="css/add_categorie.css">
            <script>
            function confirmM(event) {
                var confirmation = confirm("Êtes-vous sûr ?");
                if (!confirmation) {
                    event.preventDefault(); 
                }
            }
            
        </script>
        </head>
        <body>
        <br><br>
    <div class="form-container">
        <form action="confirm_update_profil.php" method="post" onsubmit=confirmM(event)>
            <center><h2>Entrer l'ancien mot de passe pour confirmé votre identite</h2></center><br>
            
            <input type="password" id="ancien_password" name="ancien_password" required>
            <?php
                echo "<input type='hidden' name='id_user' value='" . $id_user . "'>";
                echo "<input type='hidden' name='nom_user' value='" . $nom_user . "'>";
                echo "<input type='hidden' name='prenom' value='" . $prenom . "'>";
                echo "<input type='hidden' name='email' value='" . $email . "'>";
                echo "<input type='hidden' name='password' value='" . $password . "'>";
            ?>

            <button type="submit">valider</button>
        </form>
    </div>
        </body>
        </html>
<?php
    }
} else {
    
    $id_user = $_SESSION['ID_user'];
    $sql = "SELECT * FROM utilisateur WHERE ID_user = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        die("Utilisateur non trouvé");
    }
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Modifier vos informations</title>
        <link rel="stylesheet" href="css/add_categorie.css">
   
   <style>
    body {
    background-image: url(image/img4.jpg);
    background-attachment: fixed;
  }
  </style>
    </head>

    <body>
    <br><br>
    <div class="container">
        <div class="form-container">
        <form action="update_profil.php" method="post">
            <center><h2>Modifier mes informations</h2></center>
            <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($user['ID_user']); ?>">
            <label for="nom_user">Nom :</label>
            <input type="text" id="nom_user" name="nom_user" value="<?php echo htmlspecialchars($user['nom_user']); ?>" required>

            <label for="nom_user">Prenom :</label>
            <input type="text" id="nom_user" name="prenom" value="<?php echo htmlspecialchars($user['prenom_user']); ?>" required>

            <label for="email">E-mail :</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Mettre à jour</button>
        </form>

        
        </div>
                    
    </div>

    </body>
    </html>

    <?php
    $conn->close();
}
?>
