<?php
require_once __DIR__ . '/../classes/DAO/ContactDao.php';

class HomeController{

    public function index(){
        $dao = new ContactDao();
        $contacts = $dao->getAll();
        include __DIR__ . '/../views/home.php';
    }
    





}




?>