<?php
require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];

    if (!empty($nom)) {
        insertarDev($pdo, $nom);
    }

    header("Location: ../views/llista_devs.php");
    exit();
}
?>