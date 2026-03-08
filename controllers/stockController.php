<?php
require_once "../Config/database.php";
require_once "../model/stockModel.php";

$stModel=new stockModel($pdo);

$action=$_GET['action'] ?? 'indexSt';

switch ($action) {
    case 'indexSt':
        $stocks=$stModel->getAllStock();
        $totalProduits = $stModel->totalProduits();
        $totalEntrees = $stModel->totalEntrees();
        $totalVentes = $stModel->totalVentes();
        $totalStock = $stModel->totalStock();
        $valeurStock = $stModel->valeurStock();

        $ventesParMois = $stModel->ventesParMois();
        $mois = [];
        $ventes = [];
        foreach($ventesParMois as $v){
            $mois[] = $v['mois'];
            $ventes[] = $v['total'];
        }

        require "../views/Listes/stockListe.php";
        break;
    case 'retour':
        header("Location:../views/Indexes/index.php");
        break;

}






?>