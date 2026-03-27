<?php

namespace App\Controllers;

use App\Models\ProductModel;

class CartController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Initialise le panier si vide
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /* ══════════════════════════════════════
       VOIR LE PANIER
    ══════════════════════════════════════ */
    public function index(): void
    {
        $model    = new ProductModel();
        $cartItems = [];
        $total    = 0;

        foreach ($_SESSION['cart'] as $id => $qty) {
            $product = $model->getOne($id);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'qty'     => $qty,
                    'subtotal'=> $product->prix * $qty,
                ];
                $total += $product->prix * $qty;
            }
        }

        $title = "Mon panier";

        ob_start();
        require __DIR__ . '/../Views/cart/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }

    /* ══════════════════════════════════════
       AJOUTER AU PANIER
    ══════════════════════════════════════ */
    public function add(): void
    {
        $id  = (int) ($_GET['id'] ?? 0);
        $qty = (int) ($_GET['qty'] ?? 1);

        if ($id > 0) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] += $qty;
            } else {
                $_SESSION['cart'][$id] = $qty;
            }
        }

        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /* ══════════════════════════════════════
       SUPPRIMER DU PANIER
    ══════════════════════════════════════ */
    public function remove(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /* ══════════════════════════════════════
       VIDER LE PANIER
    ══════════════════════════════════════ */
    public function clear(): void
    {
        $_SESSION['cart'] = [];
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /* ══════════════════════════════════════
       VALIDER LA COMMANDE
    ══════════════════════════════════════ */
    public function checkout(): void
    {
        if (empty($_SESSION['cart'])) {
            header("Location: index.php?controller=cart&action=index");
            exit;
        }

        // Vide le panier après validation
        $_SESSION['cart'] = [];
        $_SESSION['order_success'] = true;

        header("Location: index.php?controller=cart&action=success");
        exit;
    }

    /* ══════════════════════════════════════
       PAGE CONFIRMATION
    ══════════════════════════════════════ */
    public function success(): void
    {
        $title = "Commande confirmée";

        ob_start();
        require __DIR__ . '/../Views/cart/success.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }
}