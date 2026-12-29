<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role_user'] !== 'admin') {
    header('Location: ../login.php');
    exit;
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
            $date = $etat === 'publie' ? date('Y-m-d') : null;
            $stmt = $pdo->prepare('INSERT INTO courses (titre, cours_description, formateur, niveau, langue, duree_heure, prix, etat, date_publication, catégorie_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$titre, $description, $formateur, $niveau, $langue, $duree, $prix, $etat, $date, $categorieId]);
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
    <title>Ajouter un cours</title>
    <link rel="stylesheet" href="../css/stylesheetIndex.css">
</head>

<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <h1>Ajouter un cours</h1>
    <?php if ($message !== ''): ?>
        <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post" class="course-form">
        <label>Titre<input name="titre" required></label>
        <label>Description<textarea name="cours_description" required></textarea></label>
        <label>Formateur<input name="formateur" required></label>
        <label>Niveau<select name="niveau">
                <option value="débutant">Débutant</option>
                <option value="intermédiaire">Intermédiaire</option>
                <option value="avancé">Avancé</option>
            </select></label>
        <label>Langue<select name="langue">
                <option value="fr">Français</option>
                <option value="ar">Arabe</option>
                <option value="en">Anglais</option>
            </select></label>
        <label>Durée en heures<input type="number" name="duree_heure" min="0.01" step="0.01" required></label>
        <label>Prix en DH<input type="number" name="prix" min="0" step="0.01" value="0" required></label>
        <label>Catégorie<select name="categorie_id"><?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['catégorie_id'] ?>">
                        <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
            </select></label>
        <label>État<select name="etat">
                <option value="brouillon">Brouillon</option>
                <option value="publie">Publié</option>
            </select></label>
        <button type="submit">Enregistrer</button>
    </form>
    <p><a href="index.php">Retour à l'administration</a></p>
</body>

</html>
