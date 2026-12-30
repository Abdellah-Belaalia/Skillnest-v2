<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

$message = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare('SELECT user_id, nom, email, password_hash, role_user FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($motDePasse, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role_user'] = $user['role_user'];
        header('Location: index.php');
        exit;
    }

    $message = 'E-mail ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - SkillNest</title>
    <link rel="stylesheet" href="/css/stylesheetIndex.css">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main class="form-page">
        <h1>Connexion</h1>
        <?php if ($message !== ''): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <form method="post">
            <label>E-mail<input type="text" name="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"></label>
            <label>Mot de passe<input type="password" name="mot_de_passe"></label>
            <button type="submit">Se connecter</button>
        </form>
    </main>
</body>

</html>
