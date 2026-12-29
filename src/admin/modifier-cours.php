<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role_user'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$coursId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$coursId) {
    http_response_code(400);
    exit('ID de cours invalide.');
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE cours_id = ?');
$stmt->execute([$coursId]);
$course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    exit('Cours introuvable.');
}

$categories = $pdo->query('SELECT catégorie_id, nom FROM catégories ORDER BY nom')->fetchAll();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['cours_description'] ?? '');
    $formateur = trim($_POST['formateur'] ?? '');
    $niveau = $_POST['niveau'] ?? '';
    $langue = $_POST['langue'] ?? '';
    $duree = filter_var($_POST['duree_heure'] ?? '', FILTER_VALIDATE_FLOAT);
    $prix = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
    $categorieId = filter_var($_POST['categorie_id'] ?? '', FILTER_VALIDATE_INT);
    $etat = $_POST['etat'] ?? 'brouillon';

    if ($titre === '' || $description === '' || $formateur === '') {
        $message = 'Remplissez le titre, la description et le formateur.';
    } elseif ($duree === false || $duree <= 0 || $prix === false || $prix < 0 || !$categorieId) {
        $message = 'Vérifiez la durée, le prix et la catégorie.';
    } elseif (!in_array($niveau, ['débutant', 'intermédiaire', 'avancé'], true) || !in_array($langue, ['fr', 'ar', 'en'], true) || !in_array($etat, ['brouillon', 'publie'], true)) {
        $message = 'Choisissez des valeurs valides.';
    } else {
        $check = $pdo->prepare('SELECT catégorie_id FROM catégories WHERE catégorie_id = ?');
        $check->execute([$categorieId]);
        if (!$check->fetch()) {
            $message = 'Cette catégorie n’existe pas.';
        } else {
            $date = null;
            if ($etat === 'publie') {
                $date = $course['date_publication'] ?: date('Y-m-d');
            }
            $update = $pdo->prepare('UPDATE courses SET titre = ?, cours_description = ?, formateur = ?, niveau = ?, langue = ?, duree_heure = ?, prix = ?, catégorie_id = ?, etat = ?, date_publication = ? WHERE cours_id = ?');
            $update->execute([$titre, $description, $formateur, $niveau, $langue, $duree, $prix, $categorieId, $etat, $date, $coursId]);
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
    <title>Modifier un cours</title>
    <link rel="stylesheet" href="../css/stylesheetIndex.css">
</head>

<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <h1>Modifier le cours</h1>
    <?php if ($message !== ''): ?>
        <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post" class="course-form">
        <label>Titre<input name="titre"
                value="<?= htmlspecialchars($_POST['titre'] ?? $course['titre'], ENT_QUOTES, 'UTF-8') ?>"
                required></label>
        <label>Description<textarea name="cours_description"
                required><?= htmlspecialchars($_POST['cours_description'] ?? $course['cours_description'], ENT_QUOTES, 'UTF-8') ?></textarea></label>
        <label>Formateur<input name="formateur"
                value="<?= htmlspecialchars($_POST['formateur'] ?? $course['formateur'], ENT_QUOTES, 'UTF-8') ?>"
                required></label>
        <label>Niveau<select name="niveau">
                <?php foreach (['débutant', 'intermédiaire', 'avancé'] as $niveau): ?>
                    <option value="<?= htmlspecialchars($niveau, ENT_QUOTES, 'UTF-8') ?>" <?= ($_POST['niveau'] ?? $course['niveau']) === $niveau ? 'selected' : '' ?>>
                        <?= htmlspecialchars($niveau, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>Langue<select name="langue">
                <?php foreach (['fr', 'ar', 'en'] as $langue): ?>
                    <option value="<?= $langue ?>" <?= ($_POST['langue'] ?? $course['langue']) === $langue ? 'selected' : '' ?>><?= $langue ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>Durée en heures<input type="number" name="duree_heure" min="0.01" step="0.01"
                value="<?= htmlspecialchars($_POST['duree_heure'] ?? $course['duree_heure'], ENT_QUOTES, 'UTF-8') ?>"
                required></label>
        <label>Prix en DH<input type="number" name="prix" min="0" step="0.01"
                value="<?= htmlspecialchars($_POST['prix'] ?? $course['prix'], ENT_QUOTES, 'UTF-8') ?>"
                required></label>
        <label>Catégorie<select name="categorie_id">
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['catégorie_id'] ?>" <?= (int) ($_POST['categorie_id'] ?? $course['catégorie_id']) === (int) $category['catégorie_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>État<select name="etat">
                <option value="brouillon" <?= ($_POST['etat'] ?? $course['etat']) === 'brouillon' ? 'selected' : '' ?>>
                    Brouillon</option>
                <option value="publie" <?= ($_POST['etat'] ?? $course['etat']) === 'publie' ? 'selected' : '' ?>>Publié
                </option>
            </select></label>
        <button type="submit">Enregistrer</button>
    </form>
    <p><a href="index.php">Retour à l'administration</a></p>
</body>

</html>
