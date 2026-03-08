<?php
class CommandeModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }


//-----------------------------------Fonction technique en rapport avec le CRUD

    public function getAllComm() {
        $sql = "SELECT E.idE, E.dateEntree, E.qte, E.prixAchat, P.nomP FROM entree E INNER JOIN produit P ON E.idP=P.idP ORDER BY idE";
        $manage=$this->pdo->query($sql);
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCommById($id) {
        $sql = "SELECT * FROM entree WHERE idE = ?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$id]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function createComm($date, $qte, $idP) {
        $sql = "INSERT INTO entree (dateEntree, qte, idP) VALUES (?, ?, ?)";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$date, $qte, $idP]);  
    }

    public function updateComm($id, $dateEntree, $qte, $idP) {
        $sql = "UPDATE entree SET dateEntree = ?, qte = ?, idP = ? WHERE idE = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$dateEntree, $qte, $idP, $id]);
    }

    public function deleteComm($id) {
        $sql = "DELETE FROM entree WHERE idE = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$id]);
    }

    public function getAllProd(){
        $sql = "SELECT idP, nomP FROM produit";
        $manage=$this->pdo->query($sql);
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }

//-----------------------------------Fonction technique pour l'ajout et la modification

    public function updateNbreRest($id, $qte){
        $sql="UPDATE stock SET nbreRestant=nbreRestant+? WHERE idP=?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$qte,$id]); 
    }

    public function searchTheLastRegistration(){
        $sql="SELECT idE, idP, qte FROM entree ORDER BY idE DESC LIMIT 1;";
        $manage=$this->pdo->query($sql);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function InfoPourLePrix($id){
        $sql="SELECT E.qte, P.prix FROM entree E INNER JOIN produit P ON E.idP=P.idP WHERE idE=?";
        $manage=$this->pdo->prepare($sql);
        $manage->execute([$id]);
        return $manage->fetch(PDO::FETCH_ASSOC);
    }

    public function calculDuPrix($id, $qte, $prix){
        $sql = "UPDATE entree SET prixAchat = ?*? WHERE idE = ?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$prix,$qte,$id]);
    }



//-----------------------------------Fonction technique pour la modification

    public function updateNbreRestModif($id, $qte, $oldQte){
        $sql="UPDATE stock SET nbreRestant=nbreRestant+(?-?) WHERE idP=?";
        $manage=$this->pdo->prepare($sql);
        return $manage->execute([$qte, $oldQte, $id]); 
    }





}





?>