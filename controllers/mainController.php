<?php
require_once("models/User.php");


session_start();
$db = Connection::connect();

if(isset($_GET['url'])){
    require_once('controllers/' . $_GET['url'] . 'Controller.php');
}elseif(isset($_SESSION['user']) && $_SESSION['user']){
    require_once('controllers/themeController.php');
}else{
    require_once('controllers/loginController.php');
}