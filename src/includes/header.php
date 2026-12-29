<?php
require_once __DIR__ . '/session.php';
$isAdminDirectory = strpos(str_replace('\\', '/', $_SERVER['SCRIPT_NAME']), '/admin/') !== false;
$appPrefix = $isAdminDirectory ? '../' : '';
?>
<header class="site-header">
    <a href="<?= $appPrefix ?>index.php"><strong>SkillNest</strong></a>
    <nav>
        <a href="<?= $appPrefix ?>index.php">Catalogue</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role_user'] === 'admin'): ?>
                <a href="<?= $appPrefix ?>admin/">Administration</a>
            <?php else: ?>
                <a href="<?= $appPrefix ?>mes-cours.php">Mes cours</a>
            <?php endif; ?>
            <span><?= htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            <form action="<?= $appPrefix ?>logout.php" method="post" class="inline-form"><button type="submit">Deconnexion</button></form>
        <?php else: ?>
            <a href="<?= $appPrefix ?>login.php">Connexion</a>
            <a href="<?= $appPrefix ?>register.php">Creer un compte</a>
        <?php endif; ?>
    </nav>
</header>
