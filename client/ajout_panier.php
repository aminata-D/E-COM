<?php
session_start();
require_once "config/db.php";

if (!isset($_GET['id'])) {
    header("Location: boutique.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM produit WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    header("Location: boutique.php");
    exit;
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (!isset($_SESSION['panier'][$id])) {
    $_SESSION['panier'][$id] = [
        'titre' => $produit['titre'],
        'prix' => $produit['prix'],
        'quantite' => 1,
        'image' => $produit['image']
    ];
} else {
    $_SESSION['panier'][$id]['quantite']++;
}

header("Location: voir_panier.php");
exit;