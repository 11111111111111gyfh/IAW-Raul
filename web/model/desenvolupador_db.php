<?php
require_once __DIR__ . '/../config/db.php';

function obtenirTotsElsDevs($pdo) {
    $sql = "SELECT * FROM desenvolupadors";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function insertarDev($pdo, $nom) {
    $sql = "INSERT INTO desenvolupadors (nom) VALUES (?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nom]);
}

function esborrarDev($pdo, $id) {
    $sql = "DELETE FROM desenvolupadors WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>