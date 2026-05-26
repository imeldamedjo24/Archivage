<?php
session_start();
if (!isset($_SESSION['ID_user'], $_SESSION['role'], $_SESSION['nom'])) {

    header("Location: connexion.php");
    exit();
}
?>
