<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'includes/funkcije.php';
echo '<pre>';
print_r(najdiAdministratorja(2));
echo '</pre>';