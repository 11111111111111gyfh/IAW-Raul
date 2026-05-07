<?php
$host    = '127.0.0.1'; // IP local estándar
$db      = 'botiga';
$user    = 'root';
$pass    = '';          // En XAMPP suele estar vacío
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Esto te dirá exactamente por qué falla la conexión
    die('Error de connexió: ' . $e->getMessage());
}
?>