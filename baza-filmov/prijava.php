<?php
session_start();
require_once 'includes/funkcije.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){ //če ni post metoda te vrže nazaj na index.php
    header('Location: index.php');
    exit;
}

$uporabnisko_ime = trim($_POST['uporabnisko_ime'] ?? ''); // če ne vrne nič da prazen niz
$geslo = $_POST['geslo'] ?? '';

foreach (preberiAdministratorje() as $administrator) { //za vsak admin iz adminov v datoteki
    if ($uporabnisko_ime === $administrator['username'] && $geslo === $administrator['password']){
        $_SESSION['uporabnik'] = $uporabnisko_ime;
        header('Location: index.php');
        exit;
    }
}

$_SESSION['napaka'] = 'Napačno uporabniško ime ali geslo';
header('Location: index.php');
exit;