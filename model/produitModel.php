<?php


class ProduitModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllProduits() {
        $manage = $this->pdo->query("SELECT produit.idP, produit.nomP, produit.prix, categorie.nomC FROM produit JOIN categorie ON produit.idC = categorie.idC ORDER BY idP");
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProduitById($id) {
        $sql ="SELECT * FROM produit WHERE idP = ?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$id]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function createProduit($nom, $prix, $idC) {
        $sql = "INSERT INTO produit (nomP, prix, idC) VALUES (?, ?, ?)";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$nom, $prix, $idC]);
    }

    public function createStock($id) {  
        $sql = "INSERT INTO stock (idP) VALUES (?);";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$id]);
    }
    public function searchTheLastRegistration(){
        $sql="SELECT idP FROM produit ORDER BY idP DESC LIMIT 1;";
        $manage=$this->pdo->query($sql);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProduit($id, $nom, $prix, $idCat) {
        $sql = "UPDATE produit SET nomP = ?, prix = ?, idC = ? WHERE idP = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$nom, $prix, $idCat, $id]);
    }

    public function deleteProduit($id) {
        $sql = "DELETE FROM produit WHERE idP = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$id]);
    }
    public function getAllCat(){
        $sql="SELECT * FROM categorie";
        $manage= $this->pdo->query($sql);
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }
}


?>