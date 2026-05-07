<?php 
require_once '../config/db.php';
require_once '../model/videojoc_db.php';

$videojocs = obtenirTotsElsJocs($pdo);

include 'header.php'; 
?>

<h2>Catàleg complet de videojocs</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Títol</th>
            <th>Gènere</th>
            <th>Preu</th>
            <th>Llançament</th>
            <th>Desenvolupador</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($videojocs as $joc): ?>
        <tr>
            <td><?= $joc['id'] ?></td>
            <td><?= htmlspecialchars($joc['titol']) ?></td>
            <td><?= htmlspecialchars($joc['genere']) ?></td>
            <td><?= number_format($joc['preu'], 2) ?>€</td>
            <td><?= date("d/m/Y", strtotime($joc['data_llancament'])) ?></td>
            <td><?= htmlspecialchars($joc['nom_desenvolupador'] ?? 'Sense dev') ?></td>
            <td>
                <a href="formulari_joc.php?id=<?= $joc['id'] ?>" class="btn-edit">Editar</a>
                <a href="../actions/esborrar_joc.php?id=<?= $joc['id'] ?>" 
                   onclick="return confirm('Segur que vols esborrar aquest joc?')" 
                   class="btn-delete">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>