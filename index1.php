<?php
//require 'includes/auth.php';
require 'db.php';

$filter = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT d.*, c.nom_cat AS categorie FROM document d JOIN categorie c ON d.categorie_id = c.ID_cat WHERE 1=1";
if ($filter) $query .= " AND d.type_doc = '" . $conn->real_escape_string($filter) . "'";
if ($search) $query .= " AND d.nom_doc LIKE '%" . $conn->real_escape_string($search) . "%'";
$query .= " ORDER BY d.date_ajout DESC";

$documents = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Documents</title>
</head>
<body>
    <a href="ajout_document.php">ajouter</a>
    <h2>Liste des documents</h2>
    <form method="GET">
        <input type="text" name="search" placeholder="Recherche par titre" value="<?= htmlspecialchars($search) ?>">
        <select name="type">
            <option value="">Tous</option>
            <option value="physique" <?= $filter === 'physique' ? 'selected' : '' ?>>Physique</option>
            <option value="numerique" <?= $filter === 'numerique' ? 'selected' : '' ?>>Numérique</option>
        </select>
        <button type="submit">Filtrer</button>
    </form>
    <table border="1" cellpadding="5">
        <tr><th>Titre</th><th>Type</th><th>Catégorie</th><th>Fichier</th><th>Ajouté le</th></tr>
        <?php while ($doc = $documents->fetch_assoc()): ?>
            <tr>
                <td><?= $doc['nom_doc'] ?></td>
                <td><?= $doc['type_doc'] ?></td>
                <td><?= $doc['categorie'] ?></td>
                <td>
                    <?php if ($doc['type_doc'] === 'numerique'): ?>
                        <a href="uploads/<?= $doc['lien_acces'] ?>" target="_blank">Télécharger</a>
                    <?php else: ?>
                        <?= $doc['emplacement'] ?>
                    <?php endif; ?>
                </td>
                <td><?= $doc['date_ajout'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
