<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role_user'] !== 'apprenant') {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.cours_id, c.titre, e.date_inscription, e.progression
    FROM enrollments e
    INNER JOIN courses c ON c.cours_id = e.cours_id
    WHERE e.user_id = ?
    ORDER BY e.date_inscription DESC");
$stmt->execute([$_SESSION['user_id']]);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Mes cours - SkillNest</title><link rel="stylesheet" href="/css/stylesheetIndex.css"></head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <h1>Mes cours</h1>
    <?php if (empty($courses)): ?>
        <p>Vous n'êtes inscrit à aucun cours. <a href="/index.php">Voir le catalogue</a></p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($courses as $course): ?>
                <article class="card">
                    <h2><?= htmlspecialchars($course['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p>Date d'inscription : <?= htmlspecialchars($course['date_inscription'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Progression : <?= (int) $course['progression'] ?> %</p>
                    <a class="btn" href="/cours.php?id=<?= (int) $course['cours_id'] ?>">Ouvrir le cours</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
