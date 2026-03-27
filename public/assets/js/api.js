console.log("JS chargé ✓");
/*CE FICHIER EST  ce que l'utilisateur télécharge et qui s'exécute dans son navigateur. Il s'occupe de :

Afficher les cartes produits dans la page HTML
Écouter les clics sur les boutons
Faire les requêtes fetch vers ton serveur*/

const API =
  "http://localhost:8888/coursPhp2025/POO/cefii-market/public/index.php?controller=ApiProduct&action=";

const IMG_BASE = "/coursPhp2025/POO/cefii-market/public/assets/images/";

/* ── Helpers UI ──────────────────────────────── */
function showFeedback(msg, type = "success") {
  const el = document.getElementById("feedback");
  el.textContent = msg;
  el.className = `feedback ${type}`;
  setTimeout(() => (el.className = "feedback hidden"), 3500);
}

function showSkeletons(n = 4) {
  const grid = document.getElementById("products");
  grid.innerHTML = Array(n)
    .fill(
      `
    <div class="product-card">
      <div class="card-img-wrap skeleton"></div>
      <div class="card-body" style="gap:.75rem">
        <div class="skeleton" style="height:1.1rem;width:70%;border-radius:4px"></div>
        <div class="skeleton" style="height:.8rem;width:100%;border-radius:4px"></div>
        <div class="skeleton" style="height:.8rem;width:85%;border-radius:4px"></div>
      </div>
    </div>
  `
    )
    .join("");
}

/* ── LIRE LES PRODUITS ───────────────────────── */
function loadProducts() {
  showSkeletons();
  /*C'est le point de connexion entre ton PHP et ton JS.*/
  fetch(API + "index")
    .then((res) => res.json())
    .then((data) => {
      const grid = document.getElementById("products");
      const tpl = document.getElementById("card-tpl");
      grid.innerHTML = "";

      if (!data.length) {
        grid.innerHTML = `
          <div class="empty-state">
            <p>Aucune formation disponible.</p>
          </div>`;
        return;
      }

      data.forEach((product) => {
        const card = tpl.content.cloneNode(true);

        card.querySelector(".card-img").src = IMG_BASE + product.image;
        card.querySelector(".card-img").alt = product.nom;

        card.querySelector(".card-title").textContent = product.nom;
        card.querySelector(".card-desc").textContent = product.description;
        card.querySelector(".card-price").textContent = product.prix + " €";

        card.querySelector(".btn-edit").addEventListener("click", () => {
          window.location.href = `index.php?controller=product&action=edit&id=${product.id}`;
        });

        card.querySelector(".btn-delete").addEventListener("click", () => {
          deleteProduct(product.id);
        });

        card.querySelector(".btn-add-cart").addEventListener("click", () => {
          window.location.href = `index.php?controller=cart&action=add&id=${product.id}`;
        });

        grid.appendChild(card);
      });
    })
    .catch(() => showFeedback("Erreur lors du chargement.", "error"));
}

/* ── AJOUTER PRODUIT ─────────────────────────── */
function addProduct() {
  fetch(API + "add", {
    method: "POST",
    body: JSON.stringify({
      nom: "Formation JS",
      description: "Apprendre JavaScript",
      prix: 399,
      duree: 20,
      id_categorie: 1,
      image: "js.jpg",
    }),
  })
    .then((res) => res.json())
    .then((data) => {
      console.log("Produit ajouté", data);
      showFeedback("Produit ajouté avec succès !");
      loadProducts();
    })
    .catch(() => showFeedback("Erreur lors de l'ajout.", "error"));
}

/* ── MODIFIER PRODUIT ────────────────────────── */
function updateProduct(id) {
  fetch(API + "update", {
    method: "POST",
    body: JSON.stringify({
      id,
      nom: "Produit modifié",
      description: "Description modifiée",
      prix: 500,
      duree: 30,
      id_categorie: 1,
      image: "php.jpg",
    }),
  })
    .then((res) => res.json())
    .then((data) => {
      console.log("Produit modifié", data);
      showFeedback("Produit modifié !");
      loadProducts();
    })
    .catch(() => showFeedback("Erreur lors de la modification.", "error"));
}

/* ── SUPPRIMER PRODUIT ───────────────────────── */
function deleteProduct(id) {
  if (!confirm("Supprimer cette formation ?")) return;

  fetch(API + "delete&id=" + id)
    .then((res) => res.json())
    .then((data) => {
      console.log("Produit supprimé", data);
      showFeedback("Formation supprimée.");
      loadProducts();
    })
    .catch(() => showFeedback("Erreur lors de la suppression.", "error"));
}

/* ── INITIALISATION AU CHARGEMENT ────────────── */
document.addEventListener("DOMContentLoaded", function () {
  // Bouton "Consulter les formations" — optionnel, recharge manuellement
  const loadBtn = document.getElementById("loadProducts");
  if (loadBtn) {
    loadBtn.addEventListener("click", loadProducts);
  }

  // Bouton "Ajouter produit" — si présent sur la page
  const addBtn = document.getElementById("addProduct");
  if (addBtn) {
    addBtn.addEventListener("click", addProduct);
  }

  // Chargement automatique des produits dès l'arrivée sur la page
  loadProducts();
});
