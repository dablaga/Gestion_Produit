<?php
require_once "../model/venteModel.php";
require_once "../Config/database.php";

$venteModel=new venteModel($pdo);
$action=$_GET['action'] ?? 'indexVente';

switch ($action) {
    case 'indexVente':
        $ventes=$venteModel->getAllVente();
        require "../views/Listes/venteList.php";
        break;
    

    case 'addVente':
        $date=htmlspecialchars($_POST['date']);
        $qte=intval($_POST['qte']);
        $idP=intval($_POST['idP']);

        $stock=$venteModel->recupStockQte($idP);
        $qteSt=intval($stock['nbreRestant']);
        if($qteSt<$qte){
            $message="La quantite que vous essayez de vendre est superieur a celle que vous possedez dans le stock...";
            require "../views/Forms/venteForm.php";
        }
        elseif($qteSt>$qte){
            $venteModel->createVente($date, $qte, $idP);

        $commInfo=$venteModel->searchTheLastRegistration();
        $idS=intval($commInfo['idS']);
        $idP=intval($commInfo['idP']);
        $qte=intval($commInfo['qte']);

        $prixInfo=$venteModel->InfoPourLePrix($idS);
        $prix=intval($prixInfo['prix']);
        $venteModel->calculDuPrix($idS,$qte,$prix);
        
        $venteModel->updateNbreRest($idP, $qte);
        header("Location:../controllers/venteController.php?action=indexVente");
        exit();
        }   
        break;


    case 'create':
        $produits=$venteModel->getAllProd();
        require "../views/Forms/venteForm.php";
        break;


    case 'editVente':
        $id=intval($_GET['id']);
        $vente=$venteModel->getVenteById($id);
        $produits=$venteModel->getAllProd();
        require "../views/editForms/editVente.php";
        break;


    case 'updateVente':
        $id=intval($_POST['id']);
        $date=htmlspecialchars($_POST['date']);
        $qte=intval($_POST['qte']);
        $idP=intval($_POST['idP']);

        $stock=$venteModel->recupStockQte($idP);
        $qteSt=intval($stock['nbreRestant']);
        if($qteSt<$qte){
            $ventes=$venteModel->getAllVente();
            $message="La quantite que vous essayez de vendre est superieur a celle que vous possedez dans le stock...";
            require "../views/Listes/venteList.php";
        }
        elseif($qteSt>$qte){
            $prixInfo=$venteModel->InfoPourLePrix($id);
        $prix=intval($prixInfo['prix']);
        $venteModel->calculDuPrix($id,$qte,$prix);

        $vente=$venteModel->getVenteById($id);
        $oldQte=intval($vente['qte']);
        $venteModel->updateNbreRestModif($idP, $qte, $oldQte);

        $venteModel->updateVente($id, $date, $qte, $idP);
        header("Location:../controllers/venteController.php?action=indexVente");
        exit();
        }
        break;


    case 'deleteVente':
        $id=intval($_GET['id']);
        $venteModel->deleteVente($id);
        header("Location:../controllers/venteController.php?action=indexVente");
        exit();
        break;

        
    case 'retour':
        header("Location:../views/Indexes/index.php");
        exit();
        break;
}




?>
