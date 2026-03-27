<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Core\CSRFTokenManager;
use App\Core\ImageUploader; // ← ajouté

class ProductController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->requireAdmin();
    }

    private function requireAdmin(): void
    {
        if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }

    public function edit($id): void
    {
        $model   = new ProductModel();
        $product = $model->getOne($id);
        $token   = CSRFTokenManager::generateCSRFToken(); // ← ajouté pour edit aussi

        $title = "Modifier un produit";

        ob_start();
        require __DIR__ . '/../Views/product/edit.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }

    public function create(): void
    {
        $title = "Ajouter un produit";
        $token = CSRFTokenManager::generateCSRFToken();

        ob_start();
        require __DIR__ . '/../Views/product/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }

    public function store(): void
    {
        // ✅ Vérification CSRF
        if (!CSRFTokenManager::validateCSRFToken($_POST['csrf_token'] ?? '')) {// soit il y a un token soit pas(vide)
            die("Erreur CSRF : requête invalide.");
        }

        // ✅ Upload image via classe partagée
        $image = ImageUploader::upload();

        $model = new ProductModel();
        $model->create(
            $_POST['nom'],
            $_POST['description'],
            $_POST['prix'],
            $_POST['duree'],
            $_POST['id_categorie'],
            $image
        );

        header("Location: index.php?controller=home&action=products");
        exit;
    }

    // ✅ uploadImage() supprimée — remplacée par ImageUploader::upload()
}