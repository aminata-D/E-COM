<?php

use const Dom\NOT_FOUND_ERR;
require 'auth_admin.php';
require '../config/db.php';


// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $prix = trim($_POST['prix']);
    $description = trim($_POST['description']);

    
    $erreur = "";
    // Vérifier si un fichier a été envoyé
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        //  Extensions autorisées
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'pdf'];

        // Récupérer l’extension
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        // Vérifier l’extension
        if (!in_array($extension, $extensionsAutorisees)) {
            $erreur ="Extension non autorisée.";
        }

        //Types MIME autorisés
        $mimeAutorises = ['image/jpeg', 'image/png', 'application/pdf'];

        if (!in_array($_FILES['image']['type'], $mimeAutorises)) {
            $erreur = "Type de fichier non autorisé.";
        }

         //Taille maximale (ex: 2 Mo)
        $tailleMax = 2 * 1024 * 1024;
        if ($_FILES['image']['size'] > $tailleMax) {
            $erreur = "Fichier trop volumineux.";
        }

        //Nettoyer le nom du fichier
        $nom = preg_replace('/[^a-zA-Z0-9.-]/', '', $_FILES['image']['name']);

        // Dossier de destination
        $dossier = 'uploads/';

        // Déplacer le fichier
        if (!is_dir($dossier)) mdkdir($dossier) ;
        $image_name = time() . "_" . $_FILES['image']['name'];
        $image_path = $dossier . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'],$image_path);
                   

    } else {
       echo "Aucun fichier envoyé.";
    }
    //insert db
    $sql = "INSERT INTO produit(titre, prix, description, image) VALUE('$titre', '$prix', '$description', '$image_path')";
    mysqli_query($connexion, $sql);
    header("Location:produit.php");


    // Vérifier si l'ID existe
    if (!isset($_GET['id'])) {
       $erreur = "ID produit manquant.";
    }

    $id = $_GET['id'];

    // Récupération du produit
    $stmt = $pdo->prepare("SELECT * FROM produit WHERE id = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();

    if (!$produit) {
       die("Produit introuvable.");
    }

    // Upload image si nouvelle
    $image_name = $produit['image'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    }

    // Mise à jour
    $modifier = $pdo->prepare("UPDATE produit SET titre=?, prix=?, description=?, image=? WHERE id=?");
    $modifier->execute([$titre, $prix, $description, $image_name, $id]);

    header("Location: produit.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="admin.css"></head>    
<body>

<h2>Modifier le produit</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Titre</label><br>
    <input type="text" name="titre" value="<?= $produit['titre'] ?? null ?>" required><br><br>

    <label>Prix</label><br>
    <input type="number" name="prix" value="<?= $produit['prix'] ?? null ?>" required><br><br>

    <label>Description</label><br>
    <textarea name="description"><?= $produit['description'] ?? null ?></textarea><br><br>

    <label>Image actuelle</label><br>
    <img src="../uploads/<?= $produit['image'] ?? null ?>" width="100"><br><br>

    <label>Nouvelle image (optionnel)</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit">Modifier</button>
</form>

</body>
</html>