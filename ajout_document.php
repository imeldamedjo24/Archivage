<?php
require 'db.php';
require 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $type = $_POST['type'];
    $emplacement = trim($_POST['emplacement']);
    $categorie_id = $_POST['categorie_id'];
    $fichier = '';

    if ($type === 'numerique') {
        if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== 0) {
            echo "<script>alert('Veuillez sélectionner un fichier pour un document numérique.'); history.back();</script>";
            exit;
        }
        $filename = basename($_FILES['fichier']['name']);
        $destination = 'uploads/' . $filename;
        if (move_uploaded_file($_FILES['fichier']['tmp_name'], $destination)) {
            $fichier = $filename;
        }
    }

    if ($type === 'physique' && empty($emplacement)) {
        echo "<script>alert('Veuillez indiquer l’emplacement pour un document physique.'); history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO document (nom_doc, type_doc, emplacement, lien_acces, categorie_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $titre, $type, $emplacement, $fichier, $categorie_id);
    if ($stmt->execute()) {
        echo "
            <script>
                alert('Document ajouté avec succès.');
                window.location.href='index.php';
            </script>
        ";
    }
}

// Récupérer les catégories
$categories = $conn->query("SELECT * FROM categorie");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un document</title>
    <link rel="stylesheet" href="css/add.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-image: url(image/img6.jpg);
            background-attachment: fixed;
        }
    </style>
</head>
<body>
<div>
    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
        <center><h2>Ajouter un document</h2></center>

        <input type="text" name="titre" placeholder="Nom du document..." required><br>

        <label>Type du document:</label>
        <select name="type" id="docType" onchange="toggleUpload(this.value)" required>
            <option value="physique">Physique</option>
            <option value="numerique">Numérique</option>
        </select><br>

        <div id="emplacementField">
            <input type="text" name="emplacement" id="emplacement" placeholder="Emplacement du document Physique..."><br>
        </div><br>

        <div id="uploadField" style="display:none;">
            <label>Sélectionner le fichier Numérique:</label>
            <input type="file" name="fichier" id="fichier"><br>
        </div><br>

        <label>Catégorie:</label>
        <select name="categorie_id" required>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['ID_cat'] ?>"><?= $cat['nom_cat'] ?></option>
            <?php endwhile; ?>
        </select><br>

        <button type="submit">Enregistrer</button>
    </form>
</div>

<script>
    function toggleUpload(type) {
        document.getElementById('uploadField').style.display = type === 'numerique' ? 'block' : 'none';
        document.getElementById('emplacementField').style.display = type === 'physique' ? 'block' : 'none';
    }

    function validateForm() {
        const type = document.getElementById('docType').value;
        const fichier = document.getElementById('fichier');
        const emplacement = document.getElementById('emplacement');

        if (type === 'numerique' && (!fichier.value || fichier.files.length === 0)) {
            alert("Veuillez sélectionner un fichier pour un document numérique.");
            return false;
        }

        if (type === 'physique' && emplacement.value.trim() === '') {
            alert("Veuillez indiquer l’emplacement pour un document physique.");
            return false;
        }

        return true;
    }

    // Exécuter au chargement si un type est déjà sélectionné
    window.onload = function () {
        toggleUpload(document.getElementById('docType').value);
    };
</script>
</body>
</html>
