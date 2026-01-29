<?php
require 'auth_admin.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur BD: " . $e->getMessage());
}



$erreur = "";
if (!isset($_GET['id'])) {
    $erreur = "ID produit manquant.";
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM produit WHERE id = ?");
$stmt->execute([$id]);

header("Location: produit.php");
exit;
?>
