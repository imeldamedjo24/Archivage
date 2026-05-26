<?php
    require 'db.php';
    
    if(isset ($_POST['id'])){
        $id = $_POST['id'];
    
        $stmt = $conn->prepare("DELETE FROM document WHERE ID_doc = ?");
        
        if ($stmt) {
            $stmt->bind_param('i', $id);
    
            if ($stmt->execute()) {
                echo "
                        <script>
                        alert('Supprimer avec succès');
                        window.location.href='index.php';
                        </script>
                    ";
            } else {
                echo "Erreur lors de la suppression du problème : " . $stmt->error;
            }
    
            $stmt->close();
        } else {
            echo "Erreur lors de la préparation de la requête : " . $conn->error;
        }
    } 



    if(isset ($_POST['id_user'])){
        $id_user = $_POST['id_user'];
    
        $stmt = $conn->prepare("DELETE FROM utilisateur WHERE ID_user = ?");
        
        if ($stmt) {
            $stmt->bind_param('i', $id_user);
    
            if ($stmt->execute()) {
                echo "
                        <script>
                        alert('Supprimer avec succès');
                        window.location.href='dashboard.php';
                        </script>
                    ";
            } else {
                echo "Erreur lors de la suppression du problème : " . $stmt->error;
            }
    
            $stmt->close();
        } else {
            echo "Erreur lors de la préparation de la requête : " . $conn->error;
        }
    } 