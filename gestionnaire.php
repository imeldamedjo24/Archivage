<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['id_user'])) {
        $ID_user = $_POST['id_user'];
        $user = "user";
        
        $sql = "UPDATE utilisateur SET role_user = ? WHERE ID_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $user, $ID_user);

        if ($stmt->execute()) {
            echo "
            <script>
                alert ('Informations mises à jour avec succès.');
                window.location.href='dashboard.php'
            </script>
            ";
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    if (isset($_GET['id_user'])) {
        $ID_user = $_GET['id_user'];
        $user = "Gestionnaire";
        
        $sql = "UPDATE utilisateur SET role_user = ? WHERE ID_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $user, $ID_user);

        if ($stmt->execute()) {
            echo "
            <script>
                alert ('Informations mises à jour avec succès.');
                window.location.href='dashboard.php'
            </script>
            ";
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }
    }
}