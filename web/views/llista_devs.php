<?php 
require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

$devs = obtenirTotsElsDevs($pdo);

include 'header.php'; 
?>

<h2>Llistat de Desenvolupadors</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($devs as $dev): ?>
        <tr>
            <td><?= $dev['id'] ?></td>
            <td><?= htmlspecialchars($dev['nom']) ?></td>
            <td>
                <a href="../actions/esborrar_dev.php?id=<?= $dev['id'] ?>" 
                   onclick="return confirm('Segur que vols esborrar aquest desenvolupador? Això podria esborrar els seus jocs.')" 
                   class="btn-delete">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>