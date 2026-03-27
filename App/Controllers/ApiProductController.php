<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Core\ImageUploader; // ← ajouté

class ApiProductController
{
    private function setHeaders(string $method = 'GET'): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Access-Control-Allow-Methods: ' . $method);
    }

    public function index(): void
    {
        $this->setHeaders('GET');
        $products = (new ProductModel())->getAll();
        echo json_encode($products);
    }

    public function add(): void
    {
        $model = new ProductModel();
        $model->create(
            $_POST['nom'],
            $_POST['description'],
            $_POST['prix'],
            $_POST['duree'],
            $_POST['id_categorie'],
            $_POST['image']
        );
        header("Location: index.php?controller=home&action=products");
        exit;
    }

    public function update(): void
    {
        $model = new ProductModel();

        $id          = $_POST['id']           ?? null;
        $nom         = $_POST['nom']          ?? '';
        $description = $_POST['description']  ?? '';
        $prix        = $_POST['prix']         ?? 0;
        $duree       = $_POST['duree']        ?? 0;
        $categorie   = $_POST['id_categorie'] ?? 1;

        // ✅ Upload via classe partagée ou garde l'ancienne image
        if (!empty($_FILES['image']['name'])) {
            $image = ImageUploader::upload();
        } else {
            $produitActuel = $model->getOne($id);
            $image = $produitActuel->image;
        }

        $model->update(
            $id,
            $nom,
            $description,
            $prix,
            $duree,
            $categorie,
            $image
        );

        header("Location: index.php?controller=home&action=products");
        exit;
    }

    public function delete($id): void
    {
        $this->setHeaders('GET');

        if (!$id) {
            echo json_encode(["success" => false, "error" => "ID manquant"]);
            exit;
        }

        (new ProductModel())->delete($id);
        echo json_encode(["success" => true]);
    }

    // ✅ uploadImage() supprimée — remplacée par ImageUploader::upload()
}