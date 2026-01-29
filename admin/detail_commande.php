<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail_commande</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <table>
       <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Prix</th>
       </tr>

    <?php foreach ($article as $a): ?>
    <tr>
        <td><?= $a['titre'] ?></td>
        <td><?= $a['quantite'] ?></td>
        <td><?= $a['prix'] ?> fcf</td>
    </tr>
    <?php endforeach; ?>
    </table>

    <form method="post" action="status_commande.php">
        <input type="hidden" name="id" value="<?= $commande['id'] ?>">
        <select name="status">
           <option value="en cours de traitement">En attente</option>
           <option value="réglé">Payée</option>
           <option value="expédiée">Livrée</option>
           <option value="annulée">Annulée</option>
        </select>
        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>

<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login_admin.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: commande.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT commande.*, users.email FROM commande JOIN users ON users.id = commande.user_id WHERE commande.id = ?");
$stmt->execute([$id]);
$commande = $stmt->fetch();

$articleStmt = $pdo->prepare("SELECT commande_article.*, produit.name FROM commande_article JOIN produit ON produit.id = commande_article.produit_id WHERE commande_article.commande_id = ?");
$articleStmt->execute([$id]);
$article = $articleStmt->fetchAll();
?>
<h2>Commande #<?= $commande['id'] ?></h2>
<p>Client : <?= htmlspecialchars($commande['email']) ?></p>
<p>Status : <?= $commande['status'] ?></p>

