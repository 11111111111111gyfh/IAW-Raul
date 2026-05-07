<?php
require_once '../config/db.php';
require_once '../model/videojoc_db.php';
require_once '../model/desenvolupador_db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$joc = null;

if ($id) {
    $joc = obtenirJocPerId($pdo, $id);
}

$devs = obtenirTotsElsDevs($pdo);

include 'header.php';
?>

<h2><?= $id ? "Editar: " . htmlspecialchars($joc['titol']) : "Afegir un nou videojoc" ?></h2>

<form action="../actions/desar_joc.php" method="POST">
    <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
    <?php endif; ?>

    <label for="titol">Títol del Videojoc:</label><br>
    <input type="text" name="titol" id="titol" value="<?= $joc ? htmlspecialchars($joc['titol']) : '' ?>" required placeholder="Ex: Elden Ring"><br><br>

    <label for="genere">Gènere:</label><br>
    <input type="text" name="genere" id="genere" value="<?= $joc ? htmlspecialchars($joc['genere']) : '' ?>" placeholder="Ex: RPG, Acció..."><br><br>

    <label for="preu">Preu (€):</label><br>
    <input type="number" step="0.01" name="preu" id="preu" value="<?= $joc ? $joc['preu'] : '' ?>"><br><br>

    <label for="data_llancament">Data de Llançament:</label><br>
    <input type="date" name="data_llancament" id="data_llancament" value="<?= $joc ? $joc['data_llancament'] : '' ?>"><br><br>

    <label for="desenvolupador_id">Desenvolupador:</label><br>
    <select name="desenvolupador_id" id="desenvolupador_id" required>
        <option value="">-- Selecciona un desenvolupador --</option>
        <?php foreach ($devs as $dev): ?>
            <option value="<?= $dev['id'] ?>" <?= ($joc && $joc['desenvolupador_id'] == $dev['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($dev['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit" class="btn-save"><?= $id ? "Guardar Canvis" : "Crear Videojoc" ?></button>
    <a href="llista.php">Cancel·lar</a>
</form>

<?php include 'footer.php'; ?>