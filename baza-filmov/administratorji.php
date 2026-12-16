<?php
require_once 'includes/zascita.php';
require_once 'includes/funkcije.php';

$administratorji = preberiAdministratorje();

require_once 'includes/glava.php';
?>
    <div class="row my-3">
        <div class="col-12">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Uporabniško ime</th>
                        <th>Geslo</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($administratorji as $admin): ?>
                    <tr>
                        <td><?= $admin['id'] ?></td>
                        <td><?= htmlspecialchars($admin['username']) ?></td>
                        <td><?= str_repeat('*', strlen($admin['password'])) ?></td>
                        <td class="text-end">
                            <?php if ($admin['username'] === $_SESSION['uporabnik']): ?>
                                <a href="uredi_administratorja.php?id=<?= $admin['id'] ?>" class="btn btn-primary btn-sm">Uredi</a>
                            <?php else: ?>
                                <a href="izbrisi.php?id=<?= $admin['id'] ?>" class="btn btn-danger btn-sm">Izbriši</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php require_once 'includes/noga.php'; ?>