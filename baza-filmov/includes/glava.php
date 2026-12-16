<?php
// glava za stran, da jo ne rabim prepisat
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Baza filmov</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-12 bg-primary text-white p-3 d-flex align-items-center">
            <a href="index.php" class="text-white text-decoration-none fs-4">Baza filmov</a>

            <?php if (isset($_SESSION['uporabnik'])): ?>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span><?= htmlspecialchars($_SESSION['uporabnik']) ?></span>

                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Več
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="administratorji.php">Urejanje administratorjev</a></li>
                            <li><a class="dropdown-item" href="izpis.php">Izpis</a></li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>