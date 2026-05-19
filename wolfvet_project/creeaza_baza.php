<?php
// creeaza_baza.php

try {
    // Definim calea către fișierul SQLite
    $db_file = __DIR__ . "/wolfvet.db";

    // Ștergem baza veche de test (dacă există) pentru a o recrea curată cu datele tale reale
    if (file_exists($db_file)) {
        unlink($db_file);
    }

    $conn_pdo = new PDO("sqlite:" . $db_file);
    $conn_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h3>=== Migrare Date Reale în SQLite pentru WolfVet ===</h3>";

    // 1. Tabelul UTILIZATORI
    $conn_pdo->exec("CREATE TABLE utilizatori (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        parola TEXT NOT NULL,
        rol TEXT NOT NULL
    )");
    
    // Inserăm utilizatorii tăi
    $conn_pdo->exec("INSERT INTO utilizatori (id, username, email, parola, rol) VALUES (1, 'Maria', 'maria@exemplu.ro', '1234', 'client')");
    $conn_pdo->exec("INSERT INTO utilizatori (id, username, email, parola, rol) VALUES (2, 'Dr. Vasile', 'medic@wolfvet.ro', 'parola123', 'admin')");
    echo "✔ Tabelul 'utilizatori' a fost creat și populat (Maria și Dr. Vasile).<br>";


    // 2. Tabelul PACIENTI (Din poza ta cu Rex și Mimi)
    $conn_pdo->exec("CREATE TABLE pacienti (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_stapan INTEGER,
        nume_animal TEXT NOT NULL,
        specie TEXT
    )");
    
    $conn_pdo->exec("INSERT INTO pacienti (id, nume_animal, specie, id_stapan) VALUES (1, 'Rex', 'Câine', 1)");
    $conn_pdo->exec("INSERT INTO pacienti (id, nume_animal, specie, id_stapan) VALUES (2, 'Mimi', 'Pisică', 1)");
    echo "✔ Tabelul 'pacienti' a fost creat și populat (Rex și Mimi).<br>";


    // 3. Tabelul ISTORIC_MEDICAL (Din poza ta cu cele 3 vizite)
    $conn_pdo->exec("CREATE TABLE istoric_medical (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_pacient INTEGER,
        data_vizita TEXT,
        serviciu TEXT,
        cost REAL,
        medic TEXT
    )");
    
    $conn_pdo->exec("INSERT INTO istoric_medical (id, id_pacient, data_vizita, serviciu, cost, medic) VALUES (1, 1, '2024-03-10', 'Vaccinare Polivalentă', 120, 'Dr. Ana Maria')");
    $conn_pdo->exec("INSERT INTO istoric_medical (id, id_pacient, data_vizita, serviciu, cost, medic) VALUES (2, 1, '2024-01-15', 'Deparazitare Externă', 85, 'Dr. Ioan Pop')");
    $conn_pdo->exec("INSERT INTO istoric_medical (id, id_pacient, data_vizita, serviciu, cost, medic) VALUES (3, 1, '2026-05-12', 'Vaccin', 120, 'Dr. Vasile')");
    echo "✔ Tabelul 'istoric_medical' a fost creat și populat (Cele 3 vizite medicale).<br>";


    // 4. Tabelul RECOMANDARI_MEDICE (Din poza ta cu Control și Alimentație)
    $conn_pdo->exec("CREATE TABLE recomandari_medice (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_pacient INTEGER,
        tip_recomandare TEXT,
        urgenta TEXT,
        detalii TEXT
    )");
    
    $conn_pdo->exec("INSERT INTO recomandari_medice (id, id_pacient, tip_recomandare, detalii, urgenta) VALUES (1, 1, 'Control', 'Verificare post-operatorie', 'Ridicată')");
    $conn_pdo->exec("INSERT INTO recomandari_medice (id, id_pacient, tip_recomandare, detalii, urgenta) VALUES (2, 1, 'Alimentație', 'Mâncare de tip Royal Canin Junior', 'Scăzută')");
    echo "✔ Tabelul 'recomandari_medice' a fost creat și populat.<br>";


    // 5. Tabelul FISIERE_UTILIZATORI (Creat gol, pregătit pentru upload-uri)
    $conn_pdo->exec("CREATE TABLE fisiere_utilizatori (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_utilizator INTEGER,
        nume_fisier TEXT,
        cale_fisier TEXT
    )");
    echo "✔ Tabelul 'fisiere_utilizatori' a fost creat.<br>";


    // 6. Tabelul SERVICII_DETALII (Prețurile pe care le-am salvat mai devreme)
    $conn_pdo->exec("CREATE TABLE servicii_detalii (
        slug TEXT PRIMARY KEY, 
        nume TEXT, 
        pret TEXT, 
        durata TEXT
    )");
    
    $date_servicii = [
        ['vaccinare', 'Vaccinare', '120 RON', '15 min'],
        ['deparazitare', 'Deparazitare', '80 RON', '10 min'],
        ['consultatie', 'Consultație Generală', '1500 RON', '30 min'],
        ['ecografie', 'Ecografie', '200 RON', '20 min']
    ];
    $stmt = $conn_pdo->prepare("INSERT INTO servicii_detalii VALUES (?, ?, ?, ?)");
    foreach ($date_servicii as $rand) {
        $stmt->execute($rand);
    }
    echo "✔ Tabelul 'servicii_detalii' a fost creat și populat.<br>";

    echo "<br>🎉 <b>Toate datele au fost introduse in 'wolfvet.db'.</b>";

} catch (PDOException $e) {
    die("<br>❌ Eroare gravă la migrare: " . $e->getMessage());
}
?>