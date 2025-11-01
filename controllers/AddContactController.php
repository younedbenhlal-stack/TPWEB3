<?php
require_once __DIR__ . '/../classes/models/ContactModel.php';
require_once __DIR__ . '/../classes/DAO/ContactDao.php';

class AddContactController{

    public function index(){
         if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            include __DIR__ . '/../views/add_contact.php';
            return; 
        }
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nom=$_POST['nom'];
            $prenom=$_POST['prenom'];
            $email=$_POST['email'];
            $telephone=$_POST['telephone'];
            $contact = new ContactModel($nom,$prenom,$email,$telephone);
            $dao = new ContactDao();
            $dao->create($contact);
            header('Location: index.php?page=home');
            exit;
        }
       
    }

       

}


?>