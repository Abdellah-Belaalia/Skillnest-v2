<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role_user'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$courses = $pdo->query("SELECT cours_id, titre, etat FROM courses ORDER BY titre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Administration - SkillNest</title><link rel="stylesheet" href="/css/stylesheetIndex.css"></head>
<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <h1>Administration des cours</h1>
    <p><a class="btn" href="/admin/ajouter-cours.php">Ajouter un cours</a></p>
    <?php foreach ($courses as $course): ?>
        <article class="card">
            <h2><?= htmlspecialchars($course['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p>État : <?= htmlspecialchars($course['etat'], ENT_QUOTES, 'UTF-8') ?></p>
            <a href="/admin/modifier-cours.php?id=<?= (int) $course['cours_id'] ?>">Modifier le cours</a>
        </article>
    <?php endforeach; ?>
</body>
</html>
