<?php
class stockModel{
    private $pdo;

    public function __construct($pdo){
        $this->pdo=$pdo;
    }

    public function getAllStock(){
        $sql="SELECT St.idSt, P.nomP, St.nbreRestant  FROM stock St INNER JOIN produit P ON P.idP=St.idP ORDER BY idSt";
        $manage=$this->pdo->query($sql);
        return $manage->fetchAll(PDO::FETCH_ASSOC);
    }
    
       public function totalProduits(){
        $sql="SELECT COUNT(*) as total FROM produit";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function totalEntrees(){
        $sql="SELECT SUM(qte) as total FROM entree";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function totalVentes(){
        $sql="SELECT SUM(qte) as total FROM sortie";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function totalStock(){
        $sql="SELECT SUM(nbreRestant) as total FROM stock";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function valeurStock(){
        $sql="
        SELECT SUM(stock.nbreRestant * produit.prix) as total
        FROM stock
        INNER JOIN produit ON stock.idP = produit.idP
        ";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }


    public function ventesParMois(){

    $sql = "
    SELECT 
        MONTH(dateVente) as mois,
        SUM(qte) as total
    FROM sortie
    GROUP BY MONTH(dateVente)
    ORDER BY mois
    ";

    return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
   } 




}




?>