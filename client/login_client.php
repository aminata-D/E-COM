<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>client login</title>
    <link rel="stylesheet" href="client.css">
</head>
<body>
    <h2>Connexion client</h2>

    <form method="POST">
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>
        <label>Mot de passe</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Connexion</button>
      
    <?php
    session_start();
    require '../config/db.php';
    $erreur = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $query = $pdo->prepare("SELECT * FROM users WHERE email=? AND role='client'");
        $query->execute([$email]);
        $user = $query->fetch();

        if (empty($_POST['email']) || empty($_POST['password'])) {
           $erreur = "Email ou mot de passe vide";
        } else {
            if ($user && password_verify($password, $user['password'])) {
               $_SESSION['user_id'] = $user['id'];
               $_SESSION['role'] = 'client';
               $_SESSION['user_nom'] = $user['nom'];
               header("Location: ../e-com/secondh/boutique.php");
            } else {
              $erreur = "Identifiants incorrects";
            }
        }
    }
?>
    </form>
</body>
</html>
<?php if ($erreur): ?>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>


