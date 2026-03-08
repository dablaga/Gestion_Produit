<?php
require_once "../model/categorieModel.php";
require_once "../Config/database.php";

$catModel=new categorieModel($pdo);

$action=$_GET['action'] ?? 'indexCat';

switch($action){
    case 'indexCat':
        $cats=$catModel->getAllCat();
        require "../views/Listes/categorieList.php";
        break;
    case 'addcat':
        $nom=htmlspecialchars($_POST["nomCat"]);
        $catModel->createCategorie($nom);
        header("Location:../controllers/categorieController.php?action=indexCat");
        exit();
        break;
    case 'editCat':
        $id=intval($_GET["id"]);
        $cat=$catModel->getCatById($id);
        require "../views/editForms/editCat.php";
        exit();
        break;
    case 'updateCat':
        $id=intval($_POST['id']);
        $nom=htmlspecialchars($_POST["nomCat"]);
        $catModel->updateCategorie($id,$nom);
        header("Location:../controllers/categorieController.php?action=indexCat");
        exit();
        break;
    case 'deleteCat':
        $id=intval($_GET['id']);
        $catModel->deleteCategorie($id);
        header("Location:../controllers/categorieController.php?action=indexCat");
        exit();
        break;
    case 'createCat':
        require "../views/Forms/categorieForm.php";
        break;
    case 'retour':
        header("Location:../views/Indexes/index.php");
        exit();
        break;
}

?>