<?php
require_once "config.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (hash_equals(ADMIN_USER, $user) && hash_equals(ADMIN_PASSWORD, $pass)) {
        session_regenerate_id(true); $_SESSION['admin'] = true;
        header("Location: admin.php"); exit;
    }
    $error = "Identifiants incorrects.";
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Connexion administrateur</title><link rel="stylesheet" href="style.css"></head><body class="login-body">
<div class="login-card"><a class="brand" href="index.php">LES DÉLICES <span>DE NAÉ</span></a><span class="eyebrow">ACCÈS RÉSERVÉ</span><h1>Administration</h1><p>Connecte-toi pour gérer les paiements et les tickets.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label>Identifiant<input name="username" required autocomplete="username"></label><label>Mot de passe<input type="password" name="password" required autocomplete="current-password"></label><button class="button full" type="submit">Se connecter</button></form><a class="back-link" href="index.php">← Retour au site</a></div></body></html>