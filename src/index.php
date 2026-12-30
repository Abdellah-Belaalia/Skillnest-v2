<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';
$categorieId = filter_var($_GET['categorie'] ?? '', FILTER_VALIDATE_INT);
if (!$categorieId || $categorieId < 0) {
    $categorieId = 0;
}
$categories = $pdo->query('SELECT catégorie_id, nom FROM catégories ORDER BY nom')->fetchAll();

$sql = "SELECT c.cours_id, c.titre, c.niveau, c.prix, cat.nom AS categorie,
        COUNT(e.enroll_id) AS nb_inscrits
        FROM courses c
        INNER JOIN catégories cat ON cat.catégorie_id = c.catégorie_id
        LEFT JOIN enrollments e ON e.cours_id = c.cours_id
        WHERE c.etat = 'publie' AND (? = 0 OR c.catégorie_id = ?)
        GROUP BY c.cours_id, c.titre, c.niveau, c.prix, cat.nom
        ORDER BY c.titre";
$stmt = $pdo->prepare($sql);
$stmt->execute([$categorieId, $categorieId]);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SkillNest - Catalogue</title>
    <link rel="stylesheet" href="/css/stylesheetIndex.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <h1>Catalogue des cours</h1>
    <form method="get">
        <label for="categorie">Filtrer par catégorie :</label>
        <select name="categorie" id="categorie">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['catégorie_id'] ?>" <?= $categorieId === (int) $category['catégorie_id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrer</button>
    </form>
    <?php if (empty($courses)): ?>
        <p>Aucun cours publié.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($courses as $course): ?>
                <article class="card">
                    <span class="badge"><?= htmlspecialchars($course['categorie'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h2><?= htmlspecialchars($course['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p>Niveau : <?= htmlspecialchars($course['niveau'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Prix : <?= (float) $course['prix'] === 0.0 ? 'Gratuit' : number_format((float) $course['prix'], 2) . ' DH' ?></p>
                    <p>Inscrits : <?= (int) $course['nb_inscrits'] ?></p>
                    <a class="btn" href="/cours.php?id=<?= (int) $course['cours_id'] ?>">Voir le cours</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
