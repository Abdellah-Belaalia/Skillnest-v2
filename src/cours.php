<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

$coursId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$coursId) {
    http_response_code(400);
    exit('ID de cours invalide.');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role_user'] !== 'apprenant') {
        header('Location: login.php');
        exit;
    }

    $published = $pdo->prepare("SELECT cours_id FROM courses WHERE cours_id = ? AND etat = 'publie'");
    $published->execute([$coursId]);
    if (!$published->fetch()) {
        http_response_code(404);
        exit('Cours introuvable.');
    }

    $check = $pdo->prepare('SELECT enroll_id FROM enrollments WHERE user_id = ? AND cours_id = ?');
    $check->execute([$_SESSION['user_id'], $coursId]);
    if ($check->fetch()) {
        $_SESSION['message'] = 'Vous êtes déjà inscrit à ce cours.';
    } else {
        $insert = $pdo->prepare('INSERT INTO enrollments (user_id, cours_id) VALUES (?, ?)');
        $insert->execute([$_SESSION['user_id'], $coursId]);
        $_SESSION['message'] = 'Votre inscription est enregistrée.';
    }
    header('Location: cours.php?id=' . $coursId);
    exit;
}

$stmt = $pdo->prepare("SELECT c.*, cat.nom AS categorie
    FROM courses c
    INNER JOIN catégories cat ON cat.catégorie_id = c.catégorie_id
    WHERE c.cours_id = ? AND c.etat = 'publie'");
$stmt->execute([$coursId]);
$cours = $stmt->fetch();
if (!$cours) {
    http_response_code(404);
    exit('Cours introuvable.');
}

$stmt = $pdo->prepare('SELECT titre, position, duree_lecon FROM lessons WHERE cours_id = ? ORDER BY position');
$stmt->execute([$coursId]);
$lessons = $stmt->fetchAll();

$isEnrolled = false;
if (isset($_SESSION['user_id'])) {
    $check = $pdo->prepare('SELECT enroll_id FROM enrollments WHERE user_id = ? AND cours_id = ?');
    $check->execute([$_SESSION['user_id'], $coursId]);
    $isEnrolled = (bool) $check->fetch();
}
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($cours['titre'], ENT_QUOTES, 'UTF-8') ?> - SkillNest</title>
    <link rel="stylesheet" href="/css/stylesheetCours.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <a class="back" href="/index.php">← Retour au catalogue</a>
    <p><span class="badge"><?= htmlspecialchars($cours['categorie'], ENT_QUOTES, 'UTF-8') ?></span></p>
    <h1><?= htmlspecialchars($cours['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= nl2br(htmlspecialchars($cours['cours_description'], ENT_QUOTES, 'UTF-8')) ?></p>
    <p>Formateur : <strong><?= htmlspecialchars($cours['formateur'], ENT_QUOTES, 'UTF-8') ?></strong></p>
    <p>Niveau : <?= htmlspecialchars($cours['niveau'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Durée : <?= (float) $cours['duree_heure'] ?> h</p>
    <p>Prix : <?= (float) $cours['prix'] === 0.0 ? 'Gratuit' : number_format((float) $cours['prix'], 2) . ' DH' ?></p>

    <?php if ($message !== ''): ?><p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <?php if ($isEnrolled): ?>
        <p>Vous êtes inscrit. <a href="/mes-cours.php">Voir mes cours</a></p>
    <?php elseif (!isset($_SESSION['user_id'])): ?>
        <p><a href="/login.php">Connectez-vous</a> pour vous inscrire à ce cours.</p>
    <?php elseif ($_SESSION['role_user'] === 'apprenant'): ?>
        <form method="post"><button type="submit">S'inscrire à ce cours</button></form>
    <?php endif; ?>

    <h2>Leçons</h2>
    <?php if (empty($lessons)): ?>
        <p>Aucune leçon pour le moment.</p>
    <?php else: ?>
        <ol class="lessons">
            <?php foreach ($lessons as $lesson): ?>
                <li><?= htmlspecialchars($lesson['titre'], ENT_QUOTES, 'UTF-8') ?> — <?= (int) $lesson['duree_lecon'] ?> min</li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</body>
</html>
