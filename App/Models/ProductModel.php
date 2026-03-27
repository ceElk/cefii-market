<?php

namespace App\Models;

use App\Core\DbConnect;

class ProductModel extends DbConnect
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM products";

        return $this->fetchAll($sql);
    }

    public function getOne($id)
    {
        $sql = "SELECT * FROM products WHERE id = :id";

        return $this->fetch($sql, [
            ':id' => $id
        ]);
    }

    public function create($nom, $description, $prix, $duree, $categorie, $image)
    {
        $sql = "INSERT INTO products (nom, description, prix, duree, id_categorie, image)
                VALUES (:nom, :description, :prix, :duree, :categorie, :image)";

        return $this->execute($sql, [
            ':nom' => $nom,
            ':description' => $description,
            ':prix' => $prix,
            ':duree' => $duree,
            ':categorie' => $categorie,
            ':image' => $image
        ]);
    }

    public function update($id, $nom, $description, $prix, $duree, $categorie, $image)
    {
        $sql = "UPDATE products 
                SET nom=:nom,
                    description=:description,
                    prix=:prix,
                    duree=:duree,
                    id_categorie=:categorie,
                    image=:image
                WHERE id=:id";

        return $this->execute($sql, [
            ':id' => $id,
            ':nom' => $nom,
            ':description' => $description,
            ':prix' => $prix,
            ':duree' => $duree,
            ':categorie' => $categorie,
            ':image' => $image
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id=:id";

        return $this->execute($sql, [
            ':id' => $id
        ]);
    }

}