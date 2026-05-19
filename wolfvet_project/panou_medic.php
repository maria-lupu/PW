<?php
session_start();
require_once 'db_config.php';

// 1. Zăvorul: Verificăm dacă e logat și dacă e MEDIC
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: autentificare.php");
    exit();
}

$mesaj = "";

// 2. Logica pentru adăugarea unei consultații noi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['adauga_vizita'])) {
    $id_pacient = $_POST['id_pacient'];
    $serviciu = $_POST['serviciu'];
    $cost = $_POST['cost'];
    $data = date('Y-m-d');
    $nume_medic = $_SESSION['user_name']; // Luăm numele medicului din sesiune

    $sql = "INSERT INTO istoric_medical (id_pacient, data_vizita, serviciu, cost, medic) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn_pdo->prepare($sql);
    if ($stmt->execute([$id_pacient, $data, $serviciu, $cost, $nume_medic])) {
        $mesaj = "✅ Vizită adăugată cu succes pentru pacientul ID: " . $id_pacient;
    }
}

// 3. Luăm toți pacienții și fișierele lor pentru consultare
$pacienti = $conn_pdo->query("SELECT * FROM pacienti")->fetchAll(PDO::FETCH_ASSOC);

// Luăm și ultimele fișiere urcate de clienți (ca medicul să le vadă aici)
$fisiere_recente = $conn_pdo->query("SELECT f.*, u.username FROM fisiere_utilizatori f JOIN utilizatori u ON f.id_utilizator = u.id ORDER BY f.id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>WolfVet - Panou Medic</title>
    <link rel="stylesheet" href="stil1.css">
    <style>
        .sectiune-medic { margin-bottom: 40px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .badge-medic { background: #4CAF50; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8em; }
    </style>
</head>
<body>
    <header>
        <img src="logo.png" alt="Logo WolfVet" class="logo">
        <div class="titlu-site">
            <h1>Cabinet Medical WolfVet</h1>
            <p>Panou de Gestiune | Dr. <?php echo htmlspecialchars($_SESSION['user_name']); ?> <span class="badge-medic">MEDIC</span></p>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Acasă</a></li>
            <li><a href="servicii.php">Servicii</a></li>
            <li><a href="echipa.php">Echipa Noastră</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                
                <?php if ($_SESSION['rol'] === 'admin'): ?>
                    <li><a href="panou_medic.php">Cabinet Medic</a></li>
                
                <?php else: ?>
                    <li><a href="formular.php">Programări</a></li>
                    <li><a href="contact.php">Contact Medic</a></li>
                    <li><a href="widgeturi.php">Contul Meu</a></li>
                <?php endif; ?>

                <li><a href="logout.php" style="color: #ff4d4d; font-weight: bold;">LOGOUT</a></li>

            <?php else: ?>
                <li><a href="autentificare.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="zona-formular">
        
        <section class="sectiune-medic">
            <h2>📂 Documente Recente de la Clienți</h2>
            <p>Mai jos sunt ultimele poze/analize trimise de stăpâni prin pagina de Contact.</p>
            <table class="tabel-stilizat" style="width:100%">
                <thead>
                    <tr style="background: #2d4f3c; color: white;">
                        <th>Client</th>
                        <th>Nume Fișier</th>
                        <th>Acțiune</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fisiere_recente as $f): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($f['username']); ?></td>
                        <td><?php echo htmlspecialchars($f['nume_fisier']); ?></td>
                        <td><a href="<?php echo htmlspecialchars($f['cale_fisier']); ?>" target="_blank" style="color: #4CAF50; font-weight:bold;">[ Vezi Document ]</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="sectiune-medic">
            <h2>🐾 Listă Pacienți & Adăugare Consultație</h2>
            <?php if($mesaj) echo "<p style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;'>$mesaj</p>"; ?>

            <table class="tabel-stilizat" style="width:100%">
                <thead>
                    <tr style="background: #7a8a7d; color: white;">
                        <th>ID</th>
                        <th>Pacient</th>
                        <th>Specie</th>
                        <th>Adaugă Vizită (Serviciu | Preț)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pacienti as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($p['nume_animal']); ?></strong></td>
                        <td><?php echo htmlspecialchars($p['specie']); ?></td>
                        <td>
                            <form method="post" style="display:flex; gap:5px;">
                                <input type="hidden" name="id_pacient" value="<?php echo $p['id']; ?>">
                                <input type="text" name="serviciu" placeholder="Ex: Vaccinare" required style="flex: 2;">
                                <input type="number" name="cost" placeholder="RON" style="flex: 1;" required>
                                <button type="submit" name="adauga_vizita" class="buton-trimite" style="padding:5px 10px;">Salvare</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer class="subsol-pagina">
        <hr>
        <p>WolfVet &copy; 2024 - Sistem de Gestiune Medicală Internă</p>
    </footer>
</body>
</html>