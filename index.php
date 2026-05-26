<?php
require 'db.php';
require 'navbar.php';


$filter = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';

$query = "SELECT d.*, c.nom_cat AS categorie FROM document d 
          JOIN categorie c ON d.categorie_id = c.ID_cat WHERE 1=1";
if ($filter) $query .= " AND d.type_doc = '" . $conn->real_escape_string($filter) . "'";
if ($search) $query .= " AND d.nom_doc LIKE '%" . $conn->real_escape_string($search) . "%'";
if ($date) $query .= " AND DATE(d.date_ajout) = '" . $conn->real_escape_string($date) . "'";
$query .= " ORDER BY d.date_ajout DESC";

$documents = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Documents archivés</title>
    <link rel="stylesheet" href="css/style.css">
      <style>
    body {
    background-image: url(image/img1.jpg);
    background-attachment: fixed;
  }
  </style>
</head>
<body>

    <div class="container">
        <h2>Liste des documents</h2>
        <form method="GET" id="filterForm">
            <input type="text" name="search" id="searchInput" placeholder="Recherche par titre" value="<?= htmlspecialchars($search) ?>">
            <select name="type" onchange="document.getElementById('filterForm').submit()">
                <option value="">Tous</option>
                <option value="physique" <?= $filter === 'physique' ? 'selected' : '' ?>>Physique</option>
                <option value="numerique" <?= $filter === 'numerique' ? 'selected' : '' ?>>Numérique</option>
            </select>
            <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" onchange="document.getElementById('filterForm').submit()">
        </form>

        <table>
            <thead>
                <tr><th>Titre</th><th>Type</th><th>Catégorie</th><th>Fichier</th><th>Ajouté le</th><?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Gestionnaire'){?><th>Supprimé</th><?php } ?></tr>
            </thead>
            <tbody id="docTable">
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
                        <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Gestionnaire'){
                            echo "<td>
                            <form action='delete.php' method='post'>
                                <input type='hidden' name='id' value='" . $doc["ID_doc"] . "'>
                                <button type='submit' onclick='confirmM(event)'>&#10060;</button>
                            </form>
                          </td>";
                        }?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script src="script.js"></script>
</body>
</html>
