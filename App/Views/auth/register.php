<?php /* Views/auth/register.php */ ?>

<section class="form-page">
    <div class="form-card">

        <div class="form-card-header">
            <a href="index.php?controller=auth&action=login" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Déjà un compte ? Se connecter
            </a>
            <div class="form-card-title">
                <span class="form-card-icon">✨</span>
                <div>
                    <h2>Créer un compte</h2>
                    <p>Rejoignez la plateforme CEFII Market.</p>
                </div>
            </div>
        </div>

        <?php if (!empty($error)) : ?>
            <div class="feedback error" style="margin: 1.25rem 2rem 0;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?controller=auth&action=doRegister" class="form-body" novalidate>

            <div class="form-row two-cols">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                           placeholder="Dupont"
                           required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom"
                           value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                           placeholder="Marie"
                           required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="votre@email.fr"
                           required>
                </div>
            </div>

            <div class="form-row two-cols">
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password"
                           placeholder="8 caractères min."
                           required>
                </div>
                <div class="form-group">
                    <label for="confirm">Confirmer</label>
                    <input type="password" id="confirm" name="confirm"
                           placeholder="••••••••"
                           required>
                </div>
            </div>

            <div class="form-footer">
                <a href="index.php?controller=home&action=index" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Créer mon compte
                </button>
            </div>

        </form>

    </div>
</section>