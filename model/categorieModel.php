<?php
class categorieModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllCat() {
        $manage = $this->pdo->query("SELECT * FROM categorie ORDER BY idC");
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCatById($id) {
        $sql ="SELECT * FROM categorie WHERE idC = ?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$id]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function createCategorie($nom) {
        $sql ="INSERT INTO categorie (nomC) VALUES (?)";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$nom]);
    }

    public function updateCategorie($id, $nom) {
        $sql ="UPDATE categorie SET nomC = ? WHERE idC = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$nom, $id]);
    }

    public function deleteCategorie($id) {
        $sql = "DELETE FROM categorie WHERE idC = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$id]);
    }
}


?>