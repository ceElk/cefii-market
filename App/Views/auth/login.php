<?php /* Views/auth/login.php */ ?>

<section class="form-page">
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-card-title">
                <span class="form-card-icon">🔐</span>
                <div>
                    <h2>Connexion</h2>
                    <p>Accédez à votre espace formations.</p>
                </div>
            </div>
        </div>

        <?php if (!empty($error)) : ?>
            <div class="feedback error" style="margin: 1.25rem 2rem 0;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?controller=auth&action=doLogin" class="form-body" novalidate>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="votre@email.fr"
                           required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••"
                           required>
                </div>
            </div>

            <div class="form-footer">
                <a href="index.php?controller=auth&action=register" class="btn-cancel">
                    Créer un compte
                </a>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/></svg>
                    Se connecter
                </button>
            </div>

        </form>

    </div>
</section>