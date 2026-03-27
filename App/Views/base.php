<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Plateforme Formations' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/cart.css">
    <link rel="stylesheet" href="assets/css/button.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
<style>
    
</style>
</head>
<body>

<header class="site-header">
    <a href="index.php?controller=home&action=index" class="site-logo">
        <div class="site-logo-mark">CF</div>
        <div class="site-logo-text">
            CEFII Market
            <span>Plateforme formations</span>
        </div>
    </a>

    <div class="nav-spacer"></div>

    <button class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>

    <nav>
        <ul class="site-nav" id="siteNav">
            <li><a href="index.php?controller=home&action=index">Accueil</a></li>
            <li><a href="index.php?controller=home&action=products">Les formations</a></li>
            <li><a href="index.php?controller=home&action=about">À propos</a></li>
            <li><a href="index.php?controller=home&action=contact">Contact</a></li>
            <li><div class="nav-divider"></div></li>
            <?php if (!empty($_SESSION['user_id'])) : ?>
    <li>
        <span class="nav-user-name">
            Bonjour, <strong><?= htmlspecialchars($_SESSION['user_nom']) ?></strong>
        </span>
    </li>
    <?php if ($_SESSION['user_role'] === 'admin') : ?>
        <li><a href="index.php?controller=admin&action=dashboard" class="btn-nav-dashboard">⚙ Dashboard</a></li>
    <?php endif; ?>
    <li><a href="index.php?controller=auth&action=logout" class="btn-nav-logout">Déconnexion</a></li>
<?php else : ?>
    <li><a href="index.php?controller=auth&action=login" class="btn-nav-outline">Connexion</a></li>
    <li><a href="index.php?controller=auth&action=register" class="btn-nav-solid">S'inscrire</a></li>
<?php endif; ?>
            <li><a href="index.php?controller=home&action=products" class="btn-nav-admin">⚙ Gestion produits</a></li>
        </ul>
    </nav>
</header>

<main>
    <?= $content ?>
</main>

<footer class="site-footer">
    <p>© <?= date('Y') ?> CEFII Market — Plateforme Formations</p>
    <nav class="footer-links">
        <a href="index.php?controller=home&action=about">À propos</a>
        <a href="index.php?controller=home&action=contact">Contact</a>
    </nav>
</footer>

<script>
    const toggle = document.getElementById('navToggle');
    const nav    = document.getElementById('siteNav');
    toggle.addEventListener('click', () => {
        nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', nav.classList.contains('open'));
    });

    document.querySelectorAll('.site-nav a').forEach(a => {
        if (a.href === window.location.href) a.classList.add('active');
    });
</script>

</body>
</html>