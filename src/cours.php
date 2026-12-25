<?php
// 1. Connexion m3a MySQL
require_once __DIR__ . '/config/database.php';

// 2. Qra w validi $_GET['id'] men l'URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    http_response_code(400);
    exit('ID de cours invalide.');
}
$coursId = (int)$_GET['id'];

// 3. Jib détail dyal l'cours (ligne wa7da -> fetch())
$stmt = $pdo->prepare("
    SELECT
        c.cours_id,
        c.titre,
        c.cours_description,
        c.formateur,
        c.niveau,
        c.langue,
        c.duree_heure,
        c.prix,
        c.note_cours,
        c.date_publication,
        cat.nom AS categorie,
        COUNT(e.enroll_id) AS nb_inscrits
    FROM courses c
    INNER JOIN catégories cat ON c.catégorie_id = cat.catégorie_id
    LEFT JOIN enrollments e ON e.cours_id = c.cours_id
    WHERE c.cours_id = ? AND c.etat = 'publie'
    GROUP BY
        c.cours_id, c.titre, c.cours_description, c.formateur,
        c.niveau, c.langue, c.duree_heure, c.prix,
        c.note_cours, c.date_publication, cat.nom
");
$stmt->execute([$coursId]);
$cours = $stmt->fetch();

// 4. Scénario: cours ma kaynch ola mazal 'brouillon'
if (!$cours) {
    http_response_code(404);
    exit('Cours introuvable.');
}

// 5. Jib les leçons dyal had l'cours (liste -> fetchAll())
$stmtLessons = $pdo->prepare("
    SELECT titre, position, duree_lecon
    FROM lessons
    WHERE cours_id = ?
    ORDER BY position ASC
");
$stmtLessons->execute([$coursId]);
$lessons = $stmtLessons->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/stylesheetCours.css">
    <title><?= htmlspecialchars($cours['titre'], ENT_QUOTES, 'UTF-8') ?> - SkillNest V2</title>

</head>
<body>
    <a class="back" href="index.php">← Retour au catalogue</a>

    <div>
        <span class="badge"><?= htmlspecialchars($cours['categorie'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>
    <h1><?= htmlspecialchars($cours['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars($cours['cours_description'], ENT_QUOTES, 'UTF-8') ?></p>

    <div class="meta">
        <div>Formateur<br><strong><?= htmlspecialchars($cours['formateur'], ENT_QUOTES, 'UTF-8') ?></strong></div>
        <div>Niveau<br><strong><?= htmlspecialchars($cours['niveau'], ENT_QUOTES, 'UTF-8') ?></strong></div>
        <div>Durée<br><strong><?= (float)$cours['duree_heure'] ?> h</strong></div>
        <div>Prix<br><strong><?= $cours['prix'] == 0 ? 'Gratuit' : number_format((float)$cours['prix'], 2) . ' DH' ?></strong></div>
        <div>Inscrits<br><strong><?= (int)$cours['nb_inscrits'] ?></strong></div>
        <div>Note<br><strong><?= $cours['note_cours'] !== null ? (float)$cours['note_cours'] . ' / 5' : 'Nouveau' ?></strong></div>
    </div>

    <h2>Programme du cours (<?= count($lessons) ?> leçons)</h2>
    <?php if (empty($lessons)): ?>
        <p>Aucune leçon disponible pour ce cours pour le moment.</p>
    <?php else: ?>
        <ol class="lessons">
            <?php foreach ($lessons as $lesson): ?>
                <li>
                    <span><?= htmlspecialchars($lesson['titre'], ENT_QUOTES, 'UTF-8') ?></span>
                    <strong><?= (int)$lesson['duree_lecon'] ?> min</strong>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</body>
</html>