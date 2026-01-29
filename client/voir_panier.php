<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="client.css">
</head>
<body>
    <h2>Votre panier</h2>

    <?php if (empty($panier)): ?>
    <p>Panier vide</p>
    <?php else: ?>
    <table>
       <tr>
         <th>Produit</th>
         <th>Quantité</th>
         <th>Prix</th>
         <th>Action</th>
        </tr>

        <?php foreach ($panier as $id => $article): ?>
        <tr>
           <td><?= htmlspecialchars(string: $article['titre']) ?></td>
           <td><?= $article['quantite'] ?></td>
           <td><?= $article['prix'] ?> fcf</td>
           <td>
             <a href="retirer_produit.php?id=<?= $id ?>">Retirer</a>
           </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Total : <?= $total ?> fcf</h3>

    <a href="commander.php">Valider la commande</a>
    <?php endif; ?>
</body>
</html>

<?php
session_start();

$panier = $_SESSION['panier'] ?? [];
$total = 0;

foreach ($panier as $article) {
    $total += $article['prix'] * $article['quantite'];
}
?>

