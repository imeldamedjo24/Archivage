<?php
require 'auth.php';

echo '<nav class="navbar">
        <div class="logo"><a href="index.php"><img src="image/logo2.JPG" alt="logo" height="60px" width="130px"></a></div>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="ajout_document.php">Nouvelle archive</a></li>';

if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Gestionnaire') {
    echo '<li><a href="ajout_categorie.php">Ajouter une catégorie</a></li>';
    echo '<li><a href="dashboard.php">Tableau de bord</a></li>';
}

    echo '<li><a href="update_profil.php">compte👤</a></li>
          <li><a href="deconnexion.php" onclick="confirmM(event)">Déconnexion</a></li>
        </ul>
    </nav>

    <script>
        function confirmM(event) {
            var confirmation = confirm("Êtes-vous sûr ?");
            if (!confirmation) {
                event.preventDefault(); 
            }
        }
    </script>
';
?>
