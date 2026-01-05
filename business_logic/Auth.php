<?php
require_once '../controller/AuthController.php';

$auth = new AuthController();

if (isset($_POST['login'])) {
    echo 'love';
    $auth->login();
    exit;
}

if (isset($_POST["register"])) {
    $auth->register();
    exit;
}

if (isset($_POST['theme'])) {
    $auth->theme();
    exit;
}

if (isset($_POST['note'])) {
    if(empty($_POST['idNote'])){
        $auth->addNote();
    }else{
       $auth->updateNote();
    }
    // exit;
}

if (isset($_POST['deleteNote'])) {
    $auth->deleteNote();
    exit;
}

if (isset($_POST['cancelTheme'])) {
    $auth->cancelTheme();
    exit;
}

if (isset($_POST['closeNote'])) {
    $auth->closeNote();
    exit;
}

if (isset($_POST['accepter'])) {
    $auth->accepterUser();
    exit;
}

if (isset($_POST['bloquer'])) {
    $auth->bloquerUser();
    exit;
}


?>