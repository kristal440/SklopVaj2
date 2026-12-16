<?php
session_start();
require_once 'includes/funkcije.php';
require_once 'includes/glava.php';
?>
<?php if (isset($_SESSION['uporabnik'])): ?>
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
<?php else: ?>
    <form method="post" action="prijava.php">

        <div class="mb-3">
            <label for="uporabnisko_ime" class="form-label">Uporabniško ime</label>
            <input type="text" class="form-control" id="uporabnisko_ime" name="uporabnisko_ime">
        </div>
        <div class="mb-3">
            <label for="geslo" class="form-label">Geslo</label>
            <input type="password" class="form-control" id="geslo" name="geslo">
        </div>
        <button type="submit" class="btn btn-primary">Vpiši se</button>
    </form>
<?php if (isset($_SESSION['napaka'])): ?>
    <div class="alert alert-danger mt-3">
        <?= htmlspecialchars($_SESSION['napaka']) ?>
    </div>
    <?php unset($_SESSION['napaka']); ?>

        <?php /*
        <?= ... ?> je enako kot <?php echo ... ?>
        unset() naredi da gre ta napis stran ko refreshaš
        */ ?>
<?php endif; ?>

<?php endif; ?>
<?php require_once 'includes/noga.php'; ?>