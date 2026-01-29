<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>commande</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <table border="1" cellpadding="10" >
    <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    <?php if (!empty($commande)): ?>
    <?php foreach ($commande as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= $c['total'] ?> fcfa</td>
        <td><?= $c['status'] ?></td>
        <td><?= $c['create_at'] ?></td>
        <td>
            <a href="detail_commande.php?id=<?= $c['id'] ?>">Voir</a>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
</table>
</body>
</html>

<?php
require 'auth_admin.php';
require '../config/db.php';
$stmt = $pdo->query("SELECT commande.*, users.email FROM commande JOIN users ON users.id = commande.user_id ORDER BY commande.create_at DESC");
$stmt->execute();
$commande = $stmt->fetchAll();

?>
