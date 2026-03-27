<?php

namespace App\Controllers;

use App\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Page d'accueil
     */
    public function index(): void
    {
        $title = "Accueil - Plateforme Formations";
    
        ob_start();
        require __DIR__ . '/../Views/home/home.php'; // ← vue dédiée à l'accueil
        $content = ob_get_clean();
    
        require __DIR__ . '/../Views/base.php';
    }


    public function products()
{
    $title = "Gestion produits";

    ob_start();
    require __DIR__ . '/../Views/home/products.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/base.php';
}

    /**
     * Redirection vers la connexion
     */
    public function connexion(): void
    {
        $this->redirect('auth', 'login');
    }

    /**
     * Redirection vers l'inscription
     */
    public function inscription(): void
    {
        $this->redirect('auth', 'register');
    }

    /**
     * Page À propos
     */
    public function about(): void
    {
        $this->render('home/about', [
            'title' => 'À propos',
            'page' => 'about'
        ]);
    }

    /**
     * Page Contact
     */
    public function contact(): void
    {
        $this->render('home/contact', [
            'title' => 'Contact',
            'page' => 'contact'
        ]);
    }


}
