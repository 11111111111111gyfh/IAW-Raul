<?php
require_once '../config/db.php';
include 'header.php';
?>

<h2>Afegir un nou desenvolupador</h2>

<form action="../actions/desar_dev.php" method="POST">
    <label for="nom">Nom del Desenvolupador:</label><br>
    <input type="text" name="nom" id="nom" required placeholder="Ex: Nintendo, Ubisoft..."><br><br>

    <button type="submit" class="btn-save">Crear Desenvolupador</button>
    <a href="llista_devs.php">Cancel·lar</a>
</form>

<?php include 'footer.php'; ?>