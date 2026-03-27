<?php /* Views/home/products.php */ ?>

<section class="products-page">

    <div class="products-header">
        <div>
            <h1 class="products-title">Les formations</h1>
            <p class="products-subtitle">Consultez, ajoutez ou modifiez les formations disponibles.</p>
        </div>
        <div class="products-actions">
        <button id="loadProducts" class="btn-load-hero">
    <span class="btn-load-hero-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
    </span>
    <span class="btn-load-hero-text">
        <span class="btn-load-hero-label">Consulter les formations</span>
        <span class="btn-load-hero-sub">Catalogue CEFII Market</span>
    </span>
    <span class="btn-load-hero-arrow">→</span>
</button>
            <a href="index.php?controller=product&action=create" class="btn-add">
                + Ajouter une formation
            </a>
        </div>
    </div>
    <img 
    src="/coursPhp2025/POO/cefii-market/public/assets/images/image2.png" 
    alt="Formations CEFII" 
    class="products-hero-img"
    style="max-width: 1000px; margin-bottom: 2rem;"
>
    <!-- Feedback messages -->
    <div id="feedback" class="feedback hidden"></div>

    <!-- Grille produits -->
    <div id="products" class="products-grid"></div>

</section>

<!-- Template carte produit (cloné en JS) -->
<template id="card-tpl">
    <article class="product-card">
        <div class="card-img-wrap">
            <img class="card-img" src="" alt="">
        </div>
        <div class="card-body">
            <h3 class="card-title"></h3>
            <p class="card-desc"></p>
            <div class="card-footer">
                <span class="card-price"></span>
                <div class="card-btns">
                <button class="btn-add-cart">🛒 Panier</button>
                    <button class="btn-edit">✏ Modifier</button>
                    <button class="btn-delete">🗑 Supprimer</button>
                </div>
            </div>
        </div>
    </article>
</template>

<script src="/coursPhp2025/POO/cefii-market/public/assets/js/api.js"></script>
<script>
    loadProducts();
</script>