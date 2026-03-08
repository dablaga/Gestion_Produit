<?php

class VenteModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

//-----------------------------------Fonction technique en rapport avec le CRUD

    public function getAllVente() {
        $sql = ("SELECT S.idS, S.dateVente, S.qte, S.prixVente, P.nomP FROM sortie S INNER JOIN produit P ON S.idP=P.idP ORDER BY idS");
        $manage=$this->pdo->query($sql);
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVenteById($id) {
        $sql = "SELECT * FROM sortie WHERE idS = ?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$id]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function createVente($date, $qte, $idP) {
        $sql = "INSERT INTO sortie (dateVente, qte, idP) VALUES (?, ?, ?)";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$date, $qte, $idP]);
    }

    public function updateVente($id, $date, $qte, $idP) {
        $sql = "UPDATE sortie SET dateVente = ?, qte = ?, idP = ? WHERE idS = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$date, $qte, $idP, $id]);
    }

    public function deleteVente($id) {
        $manage = $this->pdo->prepare("DELETE FROM sortie WHERE idS = ?");
        return $manage->execute([$id]);
    }

    public function getAllProd(){
        $sql="SELECT idP, nomP FROM produit";
        $manage=$this->pdo->query($sql);
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }




//-----------------------------------Fonctions techniques pour l'ajout et la modification

    public function updateNbreRest($id, $qte){
        $sql="UPDATE stock SET nbreRestant=nbreRestant-? WHERE idP=?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$qte,$id]); 
    }

    public function searchTheLastRegistration(){
        $sql="SELECT idS, idP, qte FROM sortie ORDER BY idS DESC LIMIT 1;";
        $manage=$this->pdo->query($sql);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function InfoPourLePrix($id){
        $sql = "SELECT S.qte, P.prix FROM sortie S INNER JOIN produit P ON S.idP=P.idP WHERE idS = ?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$id]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function calculDuPrix($id, $qte, $prix){
        $sql = "UPDATE sortie SET prixVente = ?*? WHERE idS = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$prix, $qte, $id]);
    }

    public function recupStockQte($idP){
        $sql="SELECT nbreRestant FROM stock WHERE idP=?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$idP]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    



//-----------------------------------Fonctions techniques pour la modification
    
    public function updateNbreRestModif($id, $qte, $oldQte){
        $sql="UPDATE stock SET nbreRestant=nbreRestant+(?-?) WHERE idP=?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$oldQte, $qte, $id]); 
    }

}


?>