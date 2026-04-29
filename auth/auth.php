<?php

if(!isset($_SESSION['user'])){
    header("Location: /Login/login.php");
    exit;
}
?>