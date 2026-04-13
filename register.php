<?php
require 'auth.php';
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $errors = [];
    if (strlen($pass) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    if (!preg_match('/[A-Z]/', $pass)) {
        $errors[] = "Le mot de passe doit contenir au moins une majuscule.";
    }
    if (!preg_match('/[a-z]/', $pass)) {
        $errors[] = "Le mot de passe doit contenir au moins une minuscule.";
    }
    if (!preg_match('/[0-9]/', $pass)) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre.";
    }

    if ($errors) {
        $error = implode('<br>', $errors);
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Inscription</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page">
<div class="auth-card">
    <h1>Créer un compte</h1>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST">
        <input type="text"     name="name"     placeholder="Votre nom"       required>
        <input type="email"    name="email"    placeholder="Votre email"     required>
        <input type="password" name="password" placeholder="Mot de passe"   required>
        <button type="submit">S'inscrire</button>
    </form>
    <p>Deja inscrit ? <a href="login.php">Se connecter</a></p>
</div>
</body>
</html>