<?php
require_once "../model/produitModel.php";
require_once "../Config/database.php";

$modelProd= new produitModel($pdo);

$action=$_GET['action'] ?? 'indexProd';

switch($action){
    case 'indexProd':
        $produits=$modelProd->getAllProduits();
        require "../views/Listes/listeProduit.php";
        break;
    case 'addProd':
        $nom=htmlspecialchars($_POST['nom']);
        $prix=intval($_POST['prix']);
        $categorieID=intval($_POST['idC']);
        $modelProd->createProduit($nom, $prix, $categorieID);
        $idP=$modelProd->searchTheLastRegistration();
        $id=intval($idP['idP']);
        $modelProd->createStock($id);
        header("Location:../controllers/produitController.php?action=indexProd");
        exit();
        break;
    case 'editProd':
        $id=intval($_GET['id']);
        $categories = $modelProd->getAllCat();
        $produit=$modelProd->getProduitById($id);
        require "../views/editForms/editProd.php";
        break;
    case 'updateProd':
        $id=intval($_POST['id']);
        $nom=htmlspecialchars($_POST['nom']);
        $prix=intval($_POST['prix']);
        $categorieID=intval($_POST['idC']);
        $modelProd->updateProduit($id, $nom, $prix, $categorieID);
        header("Location:../controllers/produitController.php?action=indexProd");
        exit();
        break;
    case 'deleteProd':
        $id=intval($_GET['id']);
        $modelProd->deleteProduit($id);
        header("Location:../controllers/produitController.php?action=indexProd");
        exit();
        break;
    case 'create':
        $categories = $modelProd->getAllCat();
        require "../views/Forms/produitForm.php";
        break;
    case 'retour':
        header("Location:../views/Indexes/index.php");
        exit();
        break;
}

