<?php 
require_once __DIR__ . '/../classes/DAO/ContactDao.php';

class ViewContactController {

    public function index(){
        $dao=new ContactDao();
        if($_SERVER['REQUEST_METHOD'] === 'GET'){
            $id=$_GET['id'];
            $user=$dao->getById($id);
            include __DIR__ . '/../views/view_contact.php';
        }

    }

}




?>