
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin login</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h2>Connexion Administrateur</h2>

<form method="POST" action="login_admin.php">
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email" required><br><br>
    <label for="password">Mot de passe</label><br>
    <input type="password" name="password" id="password" required><br><br>
    <button type="submit" id="connexion">Connexion</button>

    <?php
    session_start();
    require '../config/db.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email_default = "admin@gmail.com";
        $password_default = "admin";
        $email = $_POST['email'];
        $password = $_POST['password'];

        $query = $pdo->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
        $query->execute([$email]);
        $user = $query->fetch();

        if (empty($_POST['email']) || empty($_POST['password'])) {
           echo "Email ou mot de passe vide";
        } else {
            if (($email == $email_default) && ($password == $password_default)) {
               $_SESSION['user_id'] = $user['id'];
               $_SESSION['role'] = 'admin';
               header("Location: ../admin/dashboard.php");
            } else {
              echo "Identifiants incorrects";
            }
        }
    }
?>
</form>

</body>
</html>

