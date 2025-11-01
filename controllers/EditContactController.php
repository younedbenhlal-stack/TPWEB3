<?php
require_once __DIR__ . '/../classes/models/ContactModel.php';
require_once __DIR__ . '/../classes/DAO/ContactDao.php';

class EditContactController {

   

    public function index(){
        $dao = new ContactDao();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
           $idDuContactaModifier = $_GET['id'] ?? null;
            if (!$idDuContactaModifier) {
                die('ID du contact manquant.');
            }
            include __DIR__ . '/../views/edit_contact.php';
            return; 
        }
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'] ?? null; 
            $nom=$_POST['nom'];
            $prenom=$_POST['prenom'];
            $email=$_POST['email'];
            $telephone=$_POST['telephone'];
            
             if (!$id) {
                die('ID manquant pour la mise à jour.');
            }

            $contact=new ContactModel($nom,$prenom,$email,$telephone,$id);
            $dao->update($contact);
            header('Location: index.php?page=home');
            exit;
        }
    }

}



?>