<?php
// 1. Managementul Sesiunii
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Lăcatul: Acces permis doar dacă este autentificat
if (!isset($_SESSION['user_id'])) {
    header("Location: autentificare.php");
    exit();
}

// 3. Verificarea Rolului
if ($_SESSION['rol'] !== 'client') {
    echo "Pagina asta e doar pentru clienți. Medicii au alt panou.";
    exit();
}

require_once 'db_config.php';
$id_stapan = $_SESSION['user_id'];

// --- Ștergere Fișier (Cerința 6) ---
if (isset($_GET['sterge_fisier'])) {
    $id_fisier = $_GET['sterge_fisier'];
    
    // Verificăm dacă fișierul aparține într-adevăr acestui utilizator (securitate)
    $stmt_verificare = $conn_pdo->prepare("SELECT cale_fisier FROM fisiere_utilizatori WHERE id = ? AND id_utilizator = ?");
    $stmt_verificare->execute([$id_fisier, $id_stapan]);
    $fisier = $stmt_verificare->fetch();

    if ($fisier) {
        // Ștergem fișierul fizic de pe disc
        if (file_exists($fisier['cale_fisier'])) {
            unlink($fisier['cale_fisier']);
        }
        // Ștergem înregistrarea din baza de date
        $stmt_del = $conn_pdo->prepare("DELETE FROM fisiere_utilizatori WHERE id = ?");
        $stmt_del->execute([$id_fisier]);
    }
    // Refresh pagină ca să dispară fișierul din listă
    header("Location: widgeturi.php");
    exit();
}

try {
    // Luăm lista cu TOATE animalele acestui stăpân
    $stmt_animale = $conn_pdo->prepare("SELECT * FROM pacienti WHERE id_stapan = :id");
    $stmt_animale->execute(['id' => $id_stapan]);
    $lista_animale = $stmt_animale->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Eroare la baza de date: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WolfVet - Panou Control</title>
    <link rel="stylesheet" href="stil1.css">
    <style>
        .separator-animal {
            border-bottom: 3px dashed #7a8a7d;
            margin: 50px 0;
            opacity: 0.3;
        }
        .sectiune-documente {
            margin: 40px auto;
            max-width: 900px;
            padding: 20px;
            background: #fdfdfd;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <header>
        <img src="logo.png" alt="Logo WolfVet" class="logo">
        <div class="titlu-site">
            <h1>Clinica Veterinară "WolfVet"</h1>
            <p>Panou de Monitorizare Pacienți</p>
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

    <main>
        <?php if (empty($lista_animale)): ?>
            <h2 class="titlu-centrat">Nu aveți animale înregistrate în sistem.</h2>
        <?php else: ?>
            
            <?php foreach ($lista_animale as $animal): 
                $id_animal = $animal['id'];
                $nume_animal = htmlspecialchars($animal['nume_animal']);

                // Pentru fiecare animal, tragem recomandările lui
                $stmt_rec = $conn_pdo->prepare("SELECT * FROM recomandari_medice WHERE id_pacient = ?");
                $stmt_rec->execute([$id_animal]);
                $recomandari = $stmt_rec->fetchAll(PDO::FETCH_ASSOC);

                // Pentru fiecare animal, tragem istoricul lui
                $stmt_ist = $conn_pdo->prepare("SELECT * FROM istoric_medical WHERE id_pacient = ? ORDER BY data_vizita DESC");
                $stmt_ist->execute([$id_animal]);
                $istoric = $stmt_ist->fetchAll(PDO::FETCH_ASSOC);
            ?>

                <div class="zona-dashboard" style="margin-bottom: 80px;">
                    <h2 class="titlu-centrat">Dashboard Pacient: "<?php echo $nume_animal; ?>"</h2>
                    
                    <div class="info-pacient">
                        <?php if (!empty($istoric)): ?>
                            <div class="stat-item"><strong>Status Sănătate:</strong> <span>95%</span></div>
                            <div class="stat-item"><strong>Ultima procedură:</strong> <span><?php echo htmlspecialchars($istoric[0]['serviciu']); ?></span></div>
                            <div class="stat-item"><strong>Medic curant:</strong> <span><?php echo htmlspecialchars($istoric[0]['medic']); ?></span></div>
                            <div class="stat-item"><strong>Ultima Vizită:</strong> <span><?php echo htmlspecialchars($istoric[0]['data_vizita']); ?></span></div>
                        <?php else: ?>
                            <p>Nu există vizite recente pentru <?php echo $nume_animal; ?>.</p>
                        <?php endif; ?>
                    </div>

                    <h3 class="titlu-centrat">Recomandările Medicului pentru <?php echo $nume_animal; ?></h3>
                    
                    <table class="tabel-stilizat" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                        <thead>
                            <tr style="background-color: #7a8a7d; color: white;">
                                <th>Tip Recomandare</th>
                                <th>Detalii</th>
                                <th>Urgență</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recomandari)): ?>
                                <tr><td colspan="3" style="text-align:center;">Nicio recomandare găsită.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recomandari as $r): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($r['tip_recomandare']); ?></td>
                                    <td><?php echo htmlspecialchars($r['detalii']); ?></td>
                                    <td style="font-weight: bold;"><?php echo htmlspecialchars($r['urgenta']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <h3 class="titlu-centrat">Istoric Medical - <?php echo $nume_animal; ?></h3>

                    <div style="overflow-x: auto;"> 
                        <table id="tabel-istoric-vertical">
                            <tbody>
                                <?php if (empty($istoric)): ?>
                                    <tr><td style="text-align:center;">Nu s-au găsit vizite medicale.</td></tr>
                                <?php else: ?>
                                    <tr>
                                        <th style="background-color: #7a8a7d; color: white;">Data Vizitei</th>
                                        <?php foreach ($istoric as $v): ?>
                                            <td><?php echo htmlspecialchars($v['data_vizita']); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #7a8a7d; color: white;">Serviciu</th>
                                        <?php foreach ($istoric as $v): ?>
                                            <td><?php echo htmlspecialchars($v['serviciu']); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #7a8a7d; color: white;">Cost (RON)</th>
                                        <?php foreach ($istoric as $v): ?>
                                            <td><?php echo htmlspecialchars($v['cost']); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #7a8a7d; color: white;">Medic</th>
                                        <?php foreach ($istoric as $v): ?>
                                            <td><?php echo htmlspecialchars($v['medic']); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="separator-animal"></div>
            <?php endforeach; ?>

        <?php endif; ?>

        <section class="calculator-varsta">
            <h2 class="titlu-centrat">Calculator: Câți ani are "omenește" prietenul tău?</h2>
            <div class="card-calculator">
                <div class="grup-input">
                    <label for="specie-animal">Alege Specia:</label>
                    <select id="specie-animal" class="select-stilizat">
                        <option value="caine">Câine</option>
                        <option value="pisica">Pisică</option>
                    </select>
                </div>

                <div class="grup-input" id="zona-talie">
                    <label for="talie-animal">Talia (doar pentru câini):</label>
                    <select id="talie-animal" class="select-stilizat">
                        <option value="mica">Mică (sub 10kg)</option>
                        <option value="medie">Medie (10-25kg)</option>
                        <option value="mare">Mare (peste 25kg)</option>
                    </select>
                </div>

                <div class="grup-input">
                    <label for="varsta-reala">Vârsta actuală (ani):</label>
                    <input type="number" id="varsta-reala" min="1" max="25" value="1">
                </div>

                <button onclick="calculeazaVarstaOmeneasca()" class="btn-magic">Calculează</button>
                
                <div id="rezultat-varsta" class="rezultat-ascuns"></div>
            </div>
        </section>

        <section class="sectiune-documente">
            <h2 class="titlu-centrat">📁 Documentele mele medicale</h2>
            <p style="text-align: center; color: #666;">Aici găsiți toate fișierele și pozele pe care le-ați trimis medicului prin formularul de contact.</p>
            
            <table class="tabel-stilizat" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="background-color: #2d4f3c; color: white;">
                        <th style="padding: 12px;">Nume Fișier</th>
                        <th style="padding: 12px;">Vizualizare</th>
                        <th style="padding: 12px;">Acțiune</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt_f = $conn_pdo->prepare("SELECT * FROM fisiere_utilizatori WHERE id_utilizator = ?");
                    $stmt_f->execute([$id_stapan]);
                    $fisiere = $stmt_f->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($fisiere)): ?>
                        <tr><td colspan="3" style="text-align:center; padding: 20px;">Nu ați încărcat niciun document încă.</td></tr>
                    <?php else: 
                        foreach ($fisiere as $f): ?>
                        <tr style="text-align: center; border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;"><?php echo htmlspecialchars($f['nume_fisier']); ?></td>
                            <td style="padding: 10px;">
                                <a href="<?php echo htmlspecialchars($f['cale_fisier']); ?>" target="_blank" style="color: #7a8a7d; text-decoration: none; font-weight: bold;">[ Deschide ]</a>
                            </td>
                            <td style="padding: 10px;">
                                <a href="widgeturi.php?sterge_fisier=<?php echo $f['id']; ?>" 
                                   onclick="return confirm('Sigur vrei să ștergi acest document?')" 
                                   style="color: #ff4d4d; text-decoration: none; font-weight: bold;">[ Șterge ]</a>
                            </td>
                        </tr>
                    <?php endforeach; 
                    endif; ?>
                </tbody>
            </table>
        </section>

    </main>

    <footer class="subsol-pagina">
        <hr>
        <p>WolfVet &copy; 2024 - Toate drepturile rezervate.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="date.js"></script>
    <script src="validare.js"></script>

</body>
</html>