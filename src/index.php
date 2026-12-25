<?php
// src/index.php
require_once __DIR__ . '/config/database.php';

$sql = "
    SELECT
        c.cours_id,
        c.titre,
        c.niveau,
        c.prix,
        cat.nom AS categorie,
        COUNT(e.enroll_id) AS nb_inscrits
    FROM courses c
    INNER JOIN catégories cat ON c.catégorie_id = cat.catégorie_id
    LEFT JOIN enrollments e ON e.cours_id = c.cours_id
    WHERE c.etat = 'publie'
    GROUP BY c.cours_id
";

$stmt = $pdo->query($sql);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/stylesheetIndex.css">
    <title>SkillNest V2 - Catalogue</title>
</head>

<body>
    <h1>Catalogue SkillNest V2 (<?= count($courses) ?> cours publiés)</h1>
    <?php if (empty($courses)): ?>
        <p>Aucun cours publié pour le moment.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($courses as $cours): ?>
                <article class="card">
                    <span class="badge"><?= htmlspecialchars($cours['categorie'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3><?= htmlspecialchars($cours['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p>Niveau : <strong><?= htmlspecialchars($cours['niveau'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <p>Prix :
                        <strong><?= $cours['prix'] == 0 ? 'Gratuit' : number_format((float) $cours['prix'], 2) . ' DH' ?></strong>
                    </p>
                    <p>Inscrits : <strong><?= (int) $cours['nb_inscrits'] ?></strong></p>
                    <a class="btn" href="cours.php?id=<?= (int)$cours['cours_id'] ?>">Voir le cours →</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>

</html>