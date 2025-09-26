<?php


include 'Controller/ContaController.php';

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch($url){
    case '/':
        ContaController::index();
    break;
    
    case '/conta/form':
        ContaController::form();
    break;

    case '/conta/form/save':
        ContaController::save();
    break;

    //case '/conta/delete':
    //    ContaController::delete();
    //break;

    default:
        echo '<h1>Erro 404</h1>';
    break;
}

?>