<?php

namespace App\Models;

use App\Core\DbConnect;

class UserModel extends DbConnect
{
    /**
     * Trouve un utilisateur par email
     */
    public function findByEmail(string $email): mixed
    {
        return $this->fetch(
            "SELECT * FROM users WHERE email = :email LIMIT 1",
            [':email' => $email]
        );
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function create(string $nom, string $prenom, string $email, string $password, string $role = 'user'): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        return $this->execute(
            "INSERT INTO users (nom, prenom, email, password, role)
             VALUES (:nom, :prenom, :email, :password, :role)",
            [
                ':nom'      => $nom,
                ':prenom'   => $prenom,
                ':email'    => $email,
                ':password' => $hash,
                ':role'     => $role,
            ]
        );
    }

    /**
     * Vérifie si un email est déjà utilisé
     */
    public function emailExists(string $email): bool
    {
        $result = $this->fetch(
            "SELECT id FROM users WHERE email = :email LIMIT 1",
            [':email' => $email]
        );
        return (bool) $result;
    }
}