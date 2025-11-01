<?php
require_once __DIR__ . '/../classes/models/ContactModel.php';
require_once __DIR__ . '/../classes/DAO/ContactDao.php';
class DeleteContactController {

    public function index(){
        $dao=new ContactDao();
        if($_SERVER['REQUEST_METHOD'] === 'GET'){
            $id=$_GET['id'];
            $user=$dao->delete($id);
            include __DIR__ . '/../views/delete_contact.php';
        }
    }











}



?>