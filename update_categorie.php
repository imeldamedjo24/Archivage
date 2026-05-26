<?php
require 'db.php';
require 'navbar.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        
        $sql = "UPDATE categorie SET nom_cat = ? WHERE ID_cat = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $id);

        if ($stmt->execute()) {
            echo "
            <script>
                alert ('Informations mises à jour avec succès.');
                window.location.href='ajout_categorie.php';
            </script>
            ";
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }
    }
} else {

    if (!isset($_GET['id'])) {
        die("ID categorie manquant");
    }

    $id = $_GET['id'];

    
    $sql = "SELECT * FROM categorie WHERE ID_cat = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $categories = $result->fetch_assoc();

    if (!$categories) {
        die("categorie non trouvé");
    }
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Modifier les categories</title>
        <link rel="stylesheet" href="css/add_categorie.css">
    </head>
    <body>
    <br><br>
    <div class="container">
        <div class="form-container">
        <form action="update_categorie.php" method="post">
            <center><h2>Modifier une Categorie</h2></center>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($categories['ID_cat']); ?>">

            <label for="name">nom de la categorie :</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($categories['nom_cat']); ?>" required>
            

            <button type="submit">Mettre à jour</button>
        </form>
        </div>
    </div>
    </body>
    </html>

    <?php
}
?>
