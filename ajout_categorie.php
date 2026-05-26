<?php
require 'navbar.php';
require 'db.php';

$id_user = $_SESSION['ID_user'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nom_categorie'])) {

$stmt = $conn->prepare("INSERT INTO categorie (nom_cat, utilisateur_id) VALUES (?, ?)");
$stmt->bind_param("si", $nom_categorie, $id_user);

$nom_categorie = $_POST['nom_categorie'];

if ($stmt->execute()) {
    echo "
    <script>
        alert ('votre categorie a bien été enregistrer');
        window.location.href='ajout_categorie.php'
    </script>
    ";
} else {
    echo "Erreur : " . $stmt->error;
}


$stmt->close();
    }
}
//$conn->close();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau probleme</title>
    <link rel="stylesheet" href="css/add_categorie.css">

    <style>
    body {
    background-image: url(image/img1.jpg);
    background-attachment: fixed;
  }
  </style>
</head>

<body>
<br><br>
    <div class="form-container">
        <form action="" method="post">
            <center><h2>Nouvelle catégorie</h2></center>

            <label for="name">nom de la catégorie</label>
            <input type="text" id="nom_categorie" name="nom_categorie" required>

            <button type="submit">Enregistrer</button>
        </form>
    </div>



    <div>
    </br></br>
    <center><h2>Liste des Catégories</h2></center>
    
    <?php
    $sql = "SELECT * FROM categorie";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<section>";
        echo "<table border='1'>";
        echo "<tr><th>Nom de la Catégorie</th><th>Modifier</th></tr>"; 

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["nom_cat"] . "</td>";
            echo "<td>
                  <form action='update_categorie.php' method='GET'>
                      <input type='hidden' name='id' value='" . $row["ID_cat"] . "'>
                      <button type='submit'>Modifier</button>
                  </form>
                </td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</section>";
    } else {
        echo "0 résultats";
    }

    ?>
    </div>
</body>
</html>

