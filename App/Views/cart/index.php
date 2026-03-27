<?php /* Views/cart/index.php */ ?>

<section class="cart-page">

    <div class="cart-header">
        <div>
            <h1 class="cart-title">Mon panier</h1>
            <p class="cart-subtitle"><?= count($cartItems) ?> formation<?= count($cartItems) > 1 ? 's' : '' ?> sélectionnée<?= count($cartItems) > 1 ? 's' : '' ?></p>
        </div>
        <?php if (!empty($cartItems)) : ?>
            <a href="index.php?controller=cart&action=clear" class="btn-cart-clear"
               onclick="return confirm('Vider le panier ?')">
                🗑 Vider le panier
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($cartItems)) : ?>
        <div class="cart-empty">
            <div class="cart-empty-icon">🛒</div>
            <h2>Votre panier est vide</h2>
            <p>Parcourez nos formations et ajoutez-en une !</p>
            <a href="index.php?controller=home&action=index" class="btn-submit">
                Voir les formations
            </a>
        </div>

    <?php else : ?>

        <div class="cart-layout">

            <!-- Liste des articles -->
            <div class="cart-items">
                <?php foreach ($cartItems as $item) : ?>
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <img src="/coursPhp2025/POO/cefii-market/public/assets/images/<?= htmlspecialchars($item['product']->image) ?>"
                                 alt="<?= htmlspecialchars($item['product']->nom) ?>">
                        </div>
                        <div class="cart-item-body">
                            <h3 class="cart-item-title"><?= htmlspecialchars($item['product']->nom) ?></h3>
                            <p class="cart-item-desc"><?= htmlspecialchars($item['product']->description) ?></p>
                            <div class="cart-item-meta">
                                <span class="cart-item-price"><?= number_format($item['product']->prix, 2) ?> €</span>
                                <span class="cart-item-qty">× <?= $item['qty'] ?></span>
                                <span class="cart-item-subtotal"><?= number_format($item['subtotal'], 2) ?> €</span>
                            </div>
                        </div>
                        <a href="index.php?controller=cart&action=remove&id=<?= $item['product']->id ?>"
                           class="cart-item-remove" title="Supprimer">✕</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Récap commande -->
            <div class="cart-summary">
                <div class="cart-summary-inner">
                    <h2 class="cart-summary-title">Récapitulatif</h2>

                    <div class="cart-summary-lines">
                        <?php foreach ($cartItems as $item) : ?>
                            <div class="cart-summary-line">
                                <span><?= htmlspecialchars($item['product']->nom) ?></span>
                                <span><?= number_format($item['subtotal'], 2) ?> €</span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-summary-total">
                        <span>Total</span>
                        <span><?= number_format($total, 2) ?> €</span>
                    </div>

                    <a href="index.php?controller=cart&action=checkout" class="btn-submit btn-checkout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Valider la commande
                    </a>

                    <a href="index.php?controller=home&action=index" class="btn-cancel" style="display:block;text-align:center;margin-top:.75rem;">
                        ← Continuer mes achats
                    </a>
                </div>
            </div>

        </div>

    <?php endif; ?>

</section>