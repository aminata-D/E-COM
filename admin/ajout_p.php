<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
   <form method="POST" enctype="multipart/form-data">
    <input type="text" name="titre" placeholder="Titre" required><br>
    <input type="number" step="0.01" name="prix" placeholder="Prix" required><br>
    <textarea type="text" name="description" placeholder="Description" required></textarea><br>
    <input type="file" name="image" accept="image/*" required><br>
    <button type="submit">Ajouter</button>
   </form> 
</body>
</html>

<?php
session_start();
require '../config/db.php';
require 'auth_admin.php'; // protège la page (admin only)

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['titre']) ||
        empty($_POST['prix']) ||
        empty($_POST['description']) ||
        empty($_FILES['image']['name'])
    ) {
        $erreur = "Tous les champs sont obligatoires";
    } else {

        $titre = trim($_POST['titre']);
        $prix = floatval($_POST['prix']);
        $description = trim($_POST['description']);

        // 🔐 Sécurité upload image
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            $erreur = "Format d’image non autorisé";
        } else {

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('prod_') . '.' . $ext;
            $dossier = '../uploads' . $image_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $dossier)) {

                $stmt = $pdo->prepare(
                    "INSERT INTO produit (titre, prix, description, image)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$titre, $prix, $description, $image_name]);

                header('Location: produit.php');
                exit;
            } else {
                $erreur = "Erreur lors de l’upload";
            }
        }
    }
}
?>


<?php if ($erreur): ?>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>