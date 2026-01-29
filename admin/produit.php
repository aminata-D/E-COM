<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <h2>Liste des produits</h2>

    <a href="../admin/ajout_p.php">Ajouter un produit</a>

    <table border="1" cellpadding="10">
       <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Titre</th>
        <th>Prix</th>
        <th>d'escripion</th>
        <th>Action</th>
       </tr>

       <?php if (!empty($produits)): ?>
           <?php foreach ($produits as $p): ?>
             <tr>
              <td><?= $p['id']; ?></td>
              <td>
               <img src="../uploads<?= htmlspecialchars($p['image']); ?>" width="100">
              </td>
              <td><?= htmlspecialchars($p['titre']); ?></td>
              <td><?= $p['prix']; ?> FCFA</td>
              <td><?= htmlspecialchars($p['description']); ?></td>
              <td>
               <a href="modifier_produit.php?id=<?= $p['id']; ?>">Modifier</a>
               |
               <a href="delete_produit.php?id=<?= $p['id']; ?>"onclick="return confirm('Supprimer ce produit ?')">
                 Supprimer
               </a>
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

$stmt = $pdo->prepare("SELECT * FROM produit ");
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

