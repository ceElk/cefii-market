<?php

namespace App\Core;

use PDO;
use PDOException;

abstract class DbConnect
{
    protected $connection;
    protected $request;

    private static $instance = null;

    const SERVER = 'localhost';
    const USER = 'root';
    const PASSWORD = 'root';
    const BASE = 'cefiimarket';

    public function __construct()
    {
        try {
            $this->connection = new PDO(
                'mysql:host=' . self::SERVER . ';dbname=' . self::BASE . ';charset=utf8',
                self::USER,
                self::PASSWORD
            );

            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            die('Erreur DB : ' . $e->getMessage());
        }
    }

    /**
     * Singleton : retourne une instance de connexion
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new class extends DbConnect {};
        }

        return self::$instance->connection;
    }

    /**
     * Exécute une requête avec gestion d'erreur
     */
    protected function executeTryCatch(string $sql, array $bindings = []): bool
    {
        try {
            $this->request = $this->connection->prepare($sql);
            
            foreach ($bindings as $key => $value) {
                $this->request->bindValue($key, $value);
            }
            
            return $this->request->execute();
            
        } catch (PDOException $e) {
            error_log("Erreur SQL : " . $e->getMessage());
            return false;
        }
    }

    protected function fetchAll(string $sql, array $bindings = []): array
    {
        if ($this->executeTryCatch($sql, $bindings)) {
            return $this->request->fetchAll();
        }
        return [];
    }

    protected function fetch(string $sql, array $bindings = [])
    {
        if ($this->executeTryCatch($sql, $bindings)) {
            return $this->request->fetch();
        }
        return null;
    }

    protected function fetchOne(string $sql, array $bindings = [])
    {
        return $this->fetch($sql, $bindings);
    }

    protected function execute(string $sql, array $bindings = []): bool
    {
        return $this->executeTryCatch($sql, $bindings);
    }

    protected function executeInsert(string $sql, array $bindings = []): ?int
    {
        if ($this->executeTryCatch($sql, $bindings)) {
            return (int)$this->lastInsertId();
        }
        return null;
    }

    protected function lastInsertId(): string
    {
        return $this->connection->lastInsertId();
    }

    protected function rowCount(): int
    {
        return $this->request ? $this->request->rowCount() : 0;
    }
}