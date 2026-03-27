<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /* ══════════════════════════════════════
       LOGIN
    ══════════════════════════════════════ */

    public function login(): void
    {
        $error = null;

        $title = "Connexion";

        ob_start();
        require __DIR__ . '/../Views/auth/login.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }

    public function doLogin(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $error    = null;
    
        if (empty($email) || empty($password)) {
            $error = "Veuillez remplir tous les champs.";
        } else {
            $user = $this->model->findByEmail($email);
    
            if (!$user || !password_verify($password, $user->password)) {
                $error = "Email ou mot de passe incorrect.";
            } else {
                session_regenerate_id(true); // ← protection Session Fixation
                /*donc just avant initialisation de la session */    
                $_SESSION['user_id']   = $user->id;
                $_SESSION['user_nom']  = $user->nom;
                $_SESSION['user_role'] = $user->role;
    
                header("Location: index.php?controller=home&action=index");
                exit;
            }
        }
    
        $title = "Connexion";
    
        ob_start();
        require __DIR__ . '/../Views/auth/login.php';
        $content = ob_get_clean();
    
        require __DIR__ . '/../Views/base.php';
    }

    /* ══════════════════════════════════════
       REGISTER
    ══════════════════════════════════════ */

    public function register(): void
    {
        $error = null;

        $title = "Inscription";

        ob_start();
        require __DIR__ . '/../Views/auth/register.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }

    public function doRegister(): void
    {
        $nom      = trim($_POST['nom']      ?? '');
        $prenom   = trim($_POST['prenom']   ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');
        $error    = null;

        if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirm)) {
            $error = "Veuillez remplir tous les champs.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Adresse email invalide.";

        } elseif (strlen($password) < 8) {
            $error = "Le mot de passe doit contenir au moins 8 caractères.";

        } elseif ($password !== $confirm) {
            $error = "Les mots de passe ne correspondent pas.";

        } elseif ($this->model->emailExists($email)) {
            $error = "Cet email est déjà utilisé.";

        } else {
            $this->model->create($nom, $prenom, $email, $password);

            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        $title = "Inscription";

        ob_start();
        require __DIR__ . '/../Views/auth/register.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/base.php';
    }

    /* ══════════════════════════════════════
       LOGOUT
    ══════════════════════════════════════ */

    public function logout(): void
    {
        session_destroy();
        header("Location: index.php?controller=home&action=index");
        exit;
    }
}