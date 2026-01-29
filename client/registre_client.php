<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="client.css">
</head>
<body>
    <h2>Inscription Client</h2>
    <form method="POST">
       <label for="nom">Nom</label><br>
       <input type="text" name="nom" id="nom" required><br><br>
       <label for="email">Email</label><br>
       <input type="email" name="email" id="email" required><br><br>
       <label for="password">Mot de passe</label><br>
       <input type="password" name="password" id="password" required><br><br>
       <button type="submit" id="creer_c">Créer mon compte</button>
       <a href="login_client.php">dejà un compte</a>
    </form>
</body>
</html>

<?php
session_start();
require '../config/db.php';
$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($nom) || empty($email) || empty($password)) {
        $erreur = "Tous les champs sont obligatoires.";
    } 
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        }
            // Hash du mot de passe
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, 'client')");
            $stmt->execute([$nom, $email, $hash]);

            // Connexion automatique
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['role'] = 'client';
            
            header("Location: ../e-com/secondh/boutique.php");
            exit;
}
?>
<?php if ($erreur): ?>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>