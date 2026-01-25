<?php
/**
 * Configuration de la base de données
 */
$host = 'localhost';
$dbname = 'u949272985_portfolio';
$username = 'u949272985_Corentin';
$password = 'Ch786rs!';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Erreur de connexion BDD : ' . $e->getMessage());
    die('Erreur de connexion à la base de données');
}
?>