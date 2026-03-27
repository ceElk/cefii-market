<?php

namespace App\Controllers;

use App\Models\ProductModel;

class AdminController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->requireAdmin();
    }

    /**
     * Vérifie que l'utilisateur est connecté et admin
     */
    private function requireAdmin(): void
    {
        if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }

    /**
     * Dashboard admin
     */
    public function dashboard(): void
    {
        $productModel = new ProductModel();
        $products     = $productModel->getAll();
        $totalProduits = count($products);

        $title = "Dashboard Admin";

        ob_start();
        require __DIR__ . '/../Views/admin/dashboard.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }
}