<?php

require 'navbar.php';
require_once 'db.php';

// Récupérer les données pour les cartes
$totalEmployesSql = "SELECT COUNT(*) AS total FROM utilisateur";
$totalPresentSql = "SELECT COUNT(*) AS present FROM utilisateur WHERE role_user = 'Gestionnaire'";
$totalAbsentSql = "SELECT COUNT(*) AS absent FROM document";
$totalCatSql = "SELECT COUNT(*) AS cat FROM categorie";

$totalEmployesResult = $conn->query($totalEmployesSql);
$totalPresentResult = $conn->query($totalPresentSql);
$totalAbsentResult = $conn->query($totalAbsentSql);
$total = $conn->query($totalCatSql);

$totalEmployes = $totalEmployesResult->fetch_assoc()['total'];
$totalPresent = $totalPresentResult->fetch_assoc()['present'];
$totalAbsent = $totalAbsentResult->fetch_assoc()['absent'];
$totalCat = $total->fetch_assoc()['cat'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>

/* Cards */
.cards {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
}

.card {
    background-color: #ECF0F1;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    width: 30%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.card h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.card-number {
    font-size: 32px;
    font-weight: bold;
}


    body {
    background-image: url(image/logo1.jpg);
    background-attachment: fixed;
  }
  
    </style>
</head>

<body>
   
    <div class="main-content">
        <br><center><h1>Tableau de bord administrateur</h1></center><br><br>

        <section class="cards">
            <div class="card">
                <h3>Total Utilisateurs</h3>
                <p class="card-number"><?php echo $totalEmployes; ?></p>
            </div>
            <div class="card">
                <h3>Total Gestionnaires</h3>
                <p class="card-number"><?php echo $totalPresent; ?></p>
            </div>
            <div class="card">
                <h3>Total Documents</h3>
                <p class="card-number"><?php echo $totalAbsent; ?></p>
            </div>
            <div class="card">
                <h3>Total Categories</h3>
                <p class="card-number"><?php echo $totalCat; ?></p>
            </div>
        </section>

        <center><h1>Liste des utilisateurs</h1></center>
        <?php
        $sql = "SELECT * FROM utilisateur ORDER BY nom_user ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<section>";
            echo "<table border='1'>";
            echo "<tr><th>Nom</th><th>Prénom</th><th>E-mail</th>";
            if ($_SESSION['role'] === 'Admin') {
                echo "<th>Gestionnaire</th><th>Supprimer</th>";
            }
            echo "</tr>";

            while ($row = $result->fetch_assoc()) {

                echo "<tr>";
                echo "<td>" . $row["nom_user"] . "</td>";
                echo "<td>" . $row["prenom_user"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
             if ($_SESSION['role'] === 'Admin') {
                if($row["role_user"] == "Gestionnaire" && $row["role_user"] != "Admin"){
                    echo "<td>
                        <form action='gestionnaire.php' method='post' onsubmit='confirmDelete(event)'>
                            <input type='hidden' name='id_user' value='" . $row["ID_user"] . "'>
                            <button type='submit'>retirer &#10060;</button>
                        </form>
                      </td>";
                }

                if($row["role_user"] != "Gestionnaire" && $row["role_user"] != "Admin"){
                    echo "<td>
                        <form action='gestionnaire.php' method='get' onsubmit='confirmDelete(event)'>
                            <input type='hidden' name='id_user' value='" . $row["ID_user"] . "'>
                            <button type='submit'>Nommer ✅</button>
                        </form>
                      </td>";
                }

                if($row["role_user"] == "Admin"){
                    echo "<td>Admin ✅</td>";
                    echo "<td>Admin ✅</td>";
                }

                if ($row["role_user"] != "Admin") {
                    echo "<td>
                        <form action='delete.php' method='post' onsubmit='confirmDelete(event)'>
                            <input type='hidden' name='id_user' value='" . $row["ID_user"] . "'>
                            <button type='submit'>&#10060;</button>
                        </form>
                      </td>";
                }
            }
                echo "</tr>";
            }

            echo "</table>";
            echo "<section>";
        } else {
            echo "<center>0 résultats</center>";
        }

        $conn->close();
        ?>

    <script>
        function confirmDelete(event) {
            var confirmation = confirm("Êtes-vous sûr ?");
            if (!confirmation) {
                event.preventDefault();
            }
        }
    </script>
</body>

</html>
