<?php
require_once __DIR__ . '/../config/db.php';

function obtenirTotsElsJocs($pdo) {
    $sql = "SELECT v.*, d.nom AS nom_desenvolupador 
            FROM videojocs v 
            LEFT JOIN desenvolupadors d ON v.desenvolupador_id = d.id";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function obtenirJocPerId($pdo, $id) {
    $sql = "SELECT * FROM videojocs WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function insertarJoc($pdo, $titol, $genere, $preu, $data, $dev_id) {
    $sql = "INSERT INTO videojocs (titol, genere, preu, data_llancament, desenvolupador_id) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$titol, $genere, $preu, $data, $dev_id]);
}

function actualitzarJoc($pdo, $id, $titol, $genere, $preu, $data, $dev_id) {
    $sql = "UPDATE videojocs 
            SET titol = ?, genere = ?, preu = ?, data_llancament = ?, desenvolupador_id = ? 
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$titol, $genere, $preu, $data, $dev_id, $id]);
}

function esborrarJoc($pdo, $id) {
    $sql = "DELETE FROM videojocs WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>