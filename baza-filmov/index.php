<?php
session_start();
require_once 'includes/funkcije.php';
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Baza filmov</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-12 bg-primary text-white p-3">
            <a href="index.php" class="text-white text-decoration-none fs-4">Baza filmov</a>
        </div>
    </div>
    <div class="row m-2">
        <div class="col-md-6">
            <div class="input-group m-1">
                <input type="text" id="textŽanr" class="form-control">
                <button id="dodajŽanr" class="btn btn-primary">Dodaj</button>
                <button id="brišiŽanr" class="btn btn-danger">Briši</button>
            </div>
            <ul id="Žanri"  class="list-group m-1">
                <li class="active list-group-item">
                    Drama
                </li>
                <li class="list-group-item">
                    Triler
                </li>
                <li class="list-group-item">
                    Grozljivka
                </li>
            </ul>
        </div>
        <div class="col-md-6">
            <div class="input-group m-1">
                <input type="text" id="textVnos" class="form-control">
                <button id="dodajVnos" class="btn btn-primary">Dodaj</button>
            </div>
            <br>
            <table id="vnosi" class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Film</th>
                    <th>Žanr</th>
                    <th>Datum vnosa</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>The Blair Witch Project</td>
                    <td>Grozljivka</td>
                    <td>11/3/2023, 7:26:12 PM</td>
                </tr>
                </tbody>
            </table>
            <div class="input-group">
                <button id="brišiVnos" class="btn btn-danger">Briši</button>
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-12 bg-dark text-white p-3">
            Avtor: Žiga Krašovec
        </div>
    </div>
</div>
</body>
</html>