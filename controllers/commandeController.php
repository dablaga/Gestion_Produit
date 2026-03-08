<?php
require_once "../model/CommandeModel.php";
require_once "../Config/database.php";

$commModel=new CommandeModel($pdo);

$action=$_GET['action'] ?? 'indexComm';

switch ($action) {
    case 'indexComm':
        $commandes=$commModel->getAllComm();
        require "../views/Listes/commandeList.php";
        break;
    case 'addComm':
        $date=htmlspecialchars($_POST['date']);
        $qte=intval($_POST['qte']);
        $idP=intval($_POST['idP']);
        $commModel->createComm($date, $qte, $idP);

        $commInfo=$commModel->searchTheLastRegistration();
        $idE=intval($commInfo['idE']);
        $prixInfo= $commModel->InfoPourLePrix($idE);
        $idP=intval($commInfo['idP']);
        $qte=intval($commInfo['qte']);
        $prix=intval($prixInfo['prix']);
        $commModel->calculDuPrix($idE, $qte, $prix);
        $commModel->updateNbreRest($idP, $qte);
        header("Location:../controllers/commandeController.php?action=indexComm");
        exit();
        break;
    case 'create':
        $produits=$commModel->getAllProd();
        require "../views/Forms/commandeForm.php";
        break;
    case 'editComm':
        $id=intval($_GET['id']);
        $commande=$commModel->getCommById($id);
        $produits=$commModel->getAllProd();
        require "../views/editForms/editCommande.php";
        break;
    case 'updateComm':
        $id=intval($_POST['id']);
        $date=htmlspecialchars($_POST['date']);
        $qte=intval($_POST['qte']);
        $idP=intval($_POST['idP']);

        $prixInfo= $commModel->InfoPourLePrix($id);
        $prix=intval($prixInfo['prix']);
        $commModel->calculDuPrix($id, $qte, $prix);

        $commande=$commModel->getCommById($id);
        $oldQte=intval($commande['qte']);
        $commModel->updateNbreRestModif($idP, $qte, $oldQte);

        $commModel->updateComm($id, $date, $qte, $idP);
        header("Location:../controllers/commandeController.php");
        exit();
        break;
    case 'deleteComm':
        $id=intval($_GET['id']);
        $commModel->deleteComm($id);
        header("Location:../controllers/commandeController.php?action=indexComm");
        exit();
        break;
    case 'retour':
        header("Location:../views/Indexes/index.php");
        exit();
        break;
}




?>