<?php
require 'db.php';
require 'navbar.php';
    if (isset($_POST['id_user'])) {
        $id_user = $_POST['id_user'];
        $nom_user = $_POST['nom_user'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $prenom = $_POST['prenom'];
        $ancien_password = $_POST['ancien_password'];


        $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE ID_user = ? AND password = ?");
            $stmt->bind_param('ss', $id_user, $ancien_password);
            $stmt->execute();
            $result = $stmt->get_result();
    
                if ($result->num_rows === 1) {
                    $sql = "UPDATE utilisateur SET nom_user = ?, prenom_user = ?, email = ?, password = ? WHERE ID_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nom_user, $prenom, $email, $password, $id_user);

        if ($stmt->execute()) {
            echo "
        <script>
                alert ('Informations mises à jour avec succès.');
                window.location.href='index.php'
            </script>
            ";
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }
        $stmt->close();
    
                }else{
                    echo "
                <script>
                alert ('mot de passe incorect.');
                window.location.href='update_profile.php'
            </script>
            "; 
                }
    }
?>
