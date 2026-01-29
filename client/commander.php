<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login_client.php");
    exit;
}

$panier = $_SESSION['panier'] ?? [];

if (empty($panier)) {
    header("Location: voir_panier.php");
    exit;
}

$total = 0;
foreach ($panier as $article) {
    $total += $article['prix'] * $article['quantite'];
}

// Créer la commande
$stmt = $pdo->prepare("INSERT INTO commande (user_id, total) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], $total]);
$commandeId = $pdo->lastInsertId();

// Insérer les produits
$articleStmt = $pdo->prepare("INSERT INTO commande_article (commande_id, produit_id, quantite, prix) VALUES (?, ?, ?, ?)");

foreach ($panier as $id => $article) {
    $articleStmt->execute([$commandeId, $id, $article['quantite'], $item['prix']]);
}

// Vider le panier
unset($_SESSION['panier']);

header("Location: confirmer.php?id=" . $commandeId);
exit;
?>