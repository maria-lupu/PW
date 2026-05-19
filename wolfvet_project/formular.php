<?php 
session_start(); 
require_once 'db_config.php'; 

//   Pregătim variabilele pentru precompletare
$nume_precompletat = "";
$email_precompletat = "";

// 3. Verificarea Rolului
if ($_SESSION['rol'] !== 'client') {
    echo "Pagina asta e doar pentru clienți. Medicii au alt panou.";
    exit();
}

// Dacă utilizatorul este logat, luăm datele lui din baza de date
if (isset($_SESSION['user_id'])) {
    $id_user = $_SESSION['user_id'];
    $stmt = $conn_pdo->prepare("SELECT username, email FROM utilizatori WHERE id = ?");
    $stmt->execute([$id_user]);
    $user_data = $stmt->fetch();

    if ($user_data) {
        $nume_precompletat = $user_data['username'];
        $email_precompletat = $user_data['email'];
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WolfVet - Programări Cabinet</title>
    <link rel="stylesheet" href="stil1.css">
</head>
<body>

    <header>
        <img src="logo.png" alt="Logo WolfVet" class="logo">
        <div class="titlu-site">
            <h1>Clinica Veterinară "WolfVet"</h1>
            <p>Formular de Programare Online</p>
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
        <section class="panou-formular">
            <h2 class="titlu-pagina">Sănătatea animalului tău e prioritatea noastră</h2>
            
            <form action="#" method="post" id="form-programare" class="form-stilizat">
                <fieldset>
                    <legend>Date Proprietar și Pacient</legend>

                    <div class="grup-input">
                        <label for="nume">Nume Prenume:</label>
                        <input type="text" id="nume" name="nume" size="30" maxlength="50" required 
                               value="<?php echo htmlspecialchars($nume_precompletat); ?>" 
                               placeholder="Ex: Ion Popescu">
                    </div>

                    <div class="grup-input">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" size="30" 
                               value="<?php echo htmlspecialchars($email_precompletat); ?>" 
                               <?php echo !empty($email_precompletat) ? 'readonly' : ''; ?>>
                    </div>

                    <div class="grup-input">
                        <label for="specie">Specie Animal (Alege una sau mai multe):</label>
                        <select id="specie" name="specie" size="4" multiple class="select-stilizat">
                            <option value="caine" selected>Câine</option>
                            <option value="pisica">Pisică</option>
                            <option value="pasare">Pasăre</option>
                            <option value="reptila">Reptilă</option>
                        </select>
                    </div>

                    <div class="grup-input">
                        <label for="varsta">Vârstă aproximativă (ani):</label>
                        <input type="number" id="varsta" name="varsta" min="0" max="30" step="1" value="1">
                    </div>

                    <div class="grup-radio-check">
                        <p>Gen animal:</p>
                        <input type="radio" id="mascul" name="gen" value="M" checked> 
                        <label for="mascul">Mascul</label>
                        <input type="radio" id="femela" name="gen" value="F"> 
                        <label for="femela">Femelă</label>
                    </div>

                    <div class="grup-input">
                        <label for="select-serviciu">Serviciu dorit:</label>
                        <select id="select-serviciu" name="serviciu" class="select-stilizat">
                            <option value="">-- Alege un serviciu --</option>
                            <?php
                            // --- MODIFICARE AICI: Schimbat din $db_sqlite în $conn_pdo ---
                            $interogare = $conn_pdo->query("SELECT * FROM servicii_detalii");
                            while($s = $interogare->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$s['slug']}' data-pret='{$s['pret']}' data-durata='{$s['durata']}'>{$s['nume']}</option>";
                            }
                            ?>
                        </select>
                        <p id="detalii-serviciu" style="margin-top: 5px; font-weight: bold; color: #4a5d4a;"></p>
                    </div>

                    <div class="grup-input">
                        <label for="simptome">Descrierea simptomelor întâlnite:</label>
                        <textarea id="simptome" name="simptome" rows="5" cols="40" placeholder="Scrieți aici observațiile..."></textarea>
                    </div>

                    <div class="grup-input">
                        <label for="data">Data dorită:</label>
                        <input type="date" id="data" name="data" value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <input type="hidden" name="id_formular" value="12345">

                    <div class="zona-acord">
                        <input type="checkbox" id="acord" name="t" required> 
                        <label for="acord">Sunt de acord cu prelucrarea datelor cu caracter personal.</label>
                    </div>

                    <div class="butoane-form">
                        <button type="submit" id="buton-trimite" class="buton-trimite">Trimite Programarea</button>
                        <button type="reset" class="buton-reset">Resetează</button>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer class="subsol-pagina">
        <hr>
        <p>WolfVet &copy; 2024 - Servicii medicale de încredere.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="date.js"></script>
    <script src="validare.js"></script>

</body>
</html>