<?php
// db_config.php

// Pornim sesiunea doar dacă nu este deja pornită în altă parte
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Deschidem fișierul SQLite "wolfvet.db" din același folder
    $conn_pdo = new PDO("sqlite:" . __DIR__ . "/wolfvet.db");
    
    // Activăm erorile explicite ca să urle PHP-ul dacă greșim vreo interogare SQL
    $conn_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Dacă pică ceva, ne oprim și vedem exact ce s-a întâmplat
    die("Eroare la conectarea bazei SQLite: " . $e->getMessage());
}
?>