<?php

class Product
{
    private $id;
    private $nom;
    private $description;
    private $prix;
    private $id_categorie;

    public function __construct($id, $nom, $description, $prix, $id_categorie)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->prix = $prix;
        $this->id_categorie = $id_categorie;
    }

    // GETTERS

    public function getId()
    {
        return $this->id;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getPrix()
    {
        return $this->prix;
    }

    public function getIdCategorie()
    {
        return $this->id_categorie;
    }

    // SETTERS

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }

    public function setPrix($prix)
    {
        $this->prix = $prix;
    }

    public function setIdCategorie($id_categorie)
    {
        $this->id_categorie = $id_categorie;
    }
}