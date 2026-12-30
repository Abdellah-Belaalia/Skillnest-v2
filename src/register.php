<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

$message = '';
$nom = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($nom === '' || $email === '' || $motDePasse === '') {
        $message = 'Remplissez tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Entrez une adresse e-mail valide.';
    } elseif (strlen($motDePasse) < 8) {
        $message = 'Le mot de passe doit contenir au moins 8 caractères.';
    } else {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (nom, email, password_hash) VALUES (?, ?, ?)');
            $insert->execute([$nom, $email, $hash]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['nom'] = $nom;
            $_SESSION['role_user'] = 'apprenant';
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Créer un compte - SkillNest</title>
    <link rel="stylesheet" href="/css/stylesheetIndex.css">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main class="form-page">
        <h1>Créer un compte</h1>
        <?php if ($message !== ''): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <form method="post">
            <label>Nom<input type="text" name="nom" maxlength="100"
                    value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"></label>
            <label>E-mail<input type="email" name="email" maxlength="150"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"></label>
            <label>Mot de passe<input type="password" name="mot_de_passe" minlength="8"></label>
            <button type="submit">Créer mon compte</button>
        </form>
    </main>
</body>

</html>
