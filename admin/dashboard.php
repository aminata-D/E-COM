<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Bienvenue dans le Panneau d'Administrateur</h1>

    <ul>
       <li><a href="../admin/produit.php">Gérer les produits</a></li>
       <li><a href="commande.php">Voir les commandes</a></li>
       <li><a href="logout_admin.php">Déconnexion</a></li>
    </ul>
</body>
</html>

<?php
session_start();
require 'auth_admin.php';
if(isset($_SESSION['user_id'])){
    header("Location:../admin/login_admin.php");
}
?>

