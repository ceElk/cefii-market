<?php /* Views/product/edit.php */ 
var_dump($product->image);
var_dump(BASE_URL);
?>
<section class="form-page">

    <div class="form-card">

        <div class="form-card-header">
            <a href="index.php?controller=home&action=products" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Retour
            </a>
            <div class="form-card-title">
                <span class="form-card-icon">✏️</span>
                <div>
                    <h2>Modifier la formation</h2>
                    <p>Mettez à jour les informations du produit.</p>
                </div>
            </div>
        </div>

        <!-- ✅ enctype ajouté pour l'upload -->
        <form method="POST" action="index.php?controller=ApiProduct&action=update" 
              class="form-body" enctype="multipart/form-data" novalidate>

            <input type="hidden" name="id" value="<?= htmlspecialchars($product->id) ?>">

            <!-- ✅ Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom de la formation</label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($product->nom, ENT_QUOTES) ?>"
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
                              required><?= htmlspecialchars($product->description) ?></textarea>
                </div>
            </div>

            <div class="form-row two-cols">
                <div class="form-group">
                    <label for="prix">Prix (€)</label>
                    <div class="input-prefix">
                        <span>€</span>
                        <input type="number" id="prix" name="prix"
                               value="<?= htmlspecialchars($product->prix) ?>"
                               min="0" step="0.01"
                               placeholder="0.00"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="duree">Durée (heures)</label>
                    <div class="input-suffix">
                        <input type="number" id="duree" name="duree"
                               value="<?= htmlspecialchars($product->duree) ?>"
                               min="1"
                               placeholder="20"
                               required>
                        <span>h</span>
                    </div>
                </div>
            </div>

            <!-- ✅ input file + aperçu de l'image actuelle -->
           <!-- ✅ input file + aperçu de l'image actuelle -->
<div class="form-row">
    <div class="form-group">
        <label for="image">Image de la formation</label>

        <!-- ← REMPLACE L'ANCIEN BLOC PAR ÇA -->
        <?php if (!empty($product->image)): ?>
            <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($product->image) ?>"
                 alt="Image actuelle"
                 style="max-width:150px; margin-bottom:.5rem; border-radius:8px;">
            <p style="font-size:.85rem; color:#888;">Image actuelle : <?= htmlspecialchars($product->image) ?></p>
        <?php endif; ?>

        <div class="input-prefix">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 21"/></svg>
            <input type="file" id="image" name="image"
                   accept=".jpg,.jpeg,.png,.gif,.webp">
        </div>
        <small style="color:#888;">Laisser vide pour conserver l'image actuelle</small>

    </div>
</div>

            <div class="form-footer">
                <a href="index.php?controller=home&action=products" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Enregistrer les modifications
                </button>
            </div>

        </form>

    </div>

</section>