<?php
if (session_status() === PHP_SESSION_NONE) { //seja se začžene, če še ni
    session_start();
}

if (!isset($_SESSION['uporabnik'])){
    header('Location: index.php');
    exit;
}