<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/DAO/ContactDao.php';
require_once __DIR__ . '/classes/models/ContactModel.php';


$page = $_GET['page'] ?? 'home'; // home par défaut si rien n’est précisé

switch ($page) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'add':
        require_once __DIR__ . '/controllers/AddContactController.php';
        $controller = new AddContactController();
        $controller->index();
        break;

    case 'view':
        require_once __DIR__ . '/controllers/ViewContactController.php';
        $controller = new ViewContactController();
        $controller->index();
        break;

    case 'edit':
        require_once __DIR__ . '/controllers/EditContactController.php';
        $controller = new EditContactController();
        $controller->index();
        break;

    case 'delete':
        require_once __DIR__ . '/controllers/DeleteContactController.php';
        $controller = new DeleteContactController();
        $controller->index();
        break;

    default:
        echo "Page inconnue : " . htmlspecialchars($page);
}
