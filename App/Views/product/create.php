<?php /* Views/product/create.php */ 

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
}

echo session_id();// voir si la session est bien créée

/*✅ Donc maintenant ton système protège contre :

- CSRF

- rejeu de formulaire

- token trop ancien*/

var_dump($_SESSION['csrf_token']);// voit si un tocken est généré
?>

<?php /* Views/product/create.php */ ?>

<section class="form-page">

    <div class="form-card">

        <div class="form-card-header">
            <a href="index.php?controller=home&action=products" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Retour
            </a>
            <div class="form-card-title">
                <span class="form-card-icon">🎓</span>
                <div>
                    <h2>Ajouter une formation</h2>
                    <p>Renseignez les informations du nouveau produit.</p>
                </div>
            </div>
        </div>

        <!-- ✅ enctype ajouté pour l'upload -->
        <form method="POST" action="index.php?controller=product&action=store" 
              class="form-body" enctype="multipart/form-data" novalidate>

            <!-- ✅ Token CSRF via le contrôleur -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
            <input type="hidden" name="id_categorie" value="1">

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom de la formation</label>
                    <input type="text" id="nom" name="nom"
                           placeholder="Ex : Formation PHP avancé"
                           required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"
                              rows="4"
                              placeholder="Décrivez le contenu et les objectifs de la formation…"
                              required></textarea>
                </div>
            </div>

            <div class="form-row two-cols">
                <div class="form-group">
                    <label for="prix">Prix (€)</label>
                    <div class="input-prefix">
                        <span>€</span>
                        <input type="number" id="prix" name="prix"
                               min="0" step="0.01"
                               placeholder="0.00"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="duree">Durée (heures)</label>
                    <div class="input-suffix">
                        <input type="number" id="duree" name="duree"
                               min="1"
                               placeholder="20"
                               required>
                        <span>h</span>
                    </div>
                </div>
            </div>

            <!-- ✅ input file à la place de input text -->
            <div class="form-row">
                <div class="form-group">
                    <label for="image">Image de la formation</label>
                    <div class="input-prefix">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 21"/></svg>
                        <input type="file" id="image" name="image" 
                               accept=".jpg,.jpeg,.png,.gif,.webp">
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <a href="index.php?controller=home&action=products" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Ajouter la formation
                </button>
            </div>

        </form>

    </div>

</section>