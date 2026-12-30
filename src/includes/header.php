<?php
require_once __DIR__ . '/session.php';
?>
<header class="site-header">
    <a href="/index.php"><strong>SkillNest</strong></a>
    <nav>
        <a href="/index.php">Catalogue</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role_user'] === 'admin'): ?>
                <a href="/admin/">Administration</a>
            <?php else: ?>
                <a href="/mes-cours.php">Mes cours</a>
            <?php endif; ?>
            <span><?= htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            <form action="/logout.php" method="post" class="inline-form"><button type="submit">Deconnexion</button></form>
        <?php else: ?>
            <a href="/login.php">Connexion</a>
            <a href="/register.php">Creer un compte</a>
        <?php endif; ?>
    </nav>
</header>
