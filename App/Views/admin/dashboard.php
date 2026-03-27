<?php /* Views/admin/dashboard.php */ ?>

<section class="dashboard-page">

    <div class="dashboard-hero">
        <div class="dashboard-hero-bg"></div>
        <div class="dashboard-hero-content">
            <div class="dashboard-hero-text">
                <span class="dashboard-eyebrow">Espace administrateur</span>
                <h1 class="dashboard-title">Bonjour, <em><?= htmlspecialchars($_SESSION['user_nom']) ?></em> 👋</h1>
                <p class="dashboard-subtitle">Gérez vos formations et suivez l'activité de la plateforme.</p>
            </div>
            <a href="index.php?controller=auth&action=logout" class="btn-logout">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                Déconnexion
            </a>
        </div>
    </div>

    <div class="dash-body">

        <div class="dash-stats-grid">
            <div class="dash-stat-card dash-stat-formations">
                <div class="dash-stat-card-inner">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Formations</span>
                        <span class="dash-stat-badge">total</span>
                    </div>
                    <span class="dash-stat-value"><?= $totalProduits ?></span>
                    <div class="dash-stat-bar"><div class="dash-stat-bar-fill" style="width:<?= min(100, $totalProduits * 10) ?>%"></div></div>
                </div>
            </div>

            <div class="dash-stat-card dash-stat-users">
                <div class="dash-stat-card-inner">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Utilisateurs</span>
                        <span class="dash-stat-badge">total</span>
                    </div>
                    <span class="dash-stat-value">—</span>
                    <div class="dash-stat-bar"><div class="dash-stat-bar-fill" style="width:0%"></div></div>
                </div>
            </div>

            <div class="dash-stat-card dash-stat-role">
                <div class="dash-stat-card-inner">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Votre rôle</span>
                        <span class="dash-stat-badge dash-stat-badge-gold">actif</span>
                    </div>
                    <span class="dash-stat-value dash-stat-value-sm">Administrateur</span>
                </div>
            </div>
        </div>

        <div class="dashboard-section">
            <h2 class="dash-section-title">
                <span class="dash-section-title-line"></span>
                Actions rapides
            </h2>
            <div class="dash-quick-actions">
                <a href="index.php?controller=home&action=index" class="dash-quick-card">
                    <div class="dash-quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v9a1 1 0 001 1h4v-5h4v5h4a1 1 0 001-1v-9"/></svg>
                    </div>
                    <span class="dash-quick-label">Accueil</span>
                    <span class="dash-quick-arrow">→</span>
                </a>

                <a href="index.php?controller=home&action=products" class="dash-quick-card dash-quick-card-accent">
                    <div class="dash-quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <span class="dash-quick-label">Voir les formations</span>
                    <span class="dash-quick-arrow">→</span>
                </a>

                <a href="index.php?controller=product&action=create" class="dash-quick-card dash-quick-card-dark">
                    <div class="dash-quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="dash-quick-label">Ajouter une formation</span>
                    <span class="dash-quick-arrow">→</span>
                </a>
            </div>
        </div>

    </div>

</section>