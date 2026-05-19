<?php
// 1. Pornim Sesiunea
session_start();

// --- START CERINTA 5 (PEAR) ---
require_once 'Text/CAPTCHA.php'; 

$captcha_options = array(
    'width'  => 180,
    'height' => 60,
    'output' => 'png',
    'imageOptions' => array(
        'font_size' => 20,
        'font_path' => './fonts/', 
        'font_file' => 'arial.ttf'
    )
);

// Inițializăm obiectul CAPTCHA (PEAR Factory)
$captcha = Text_CAPTCHA::factory('Image');
$captcha->init($captcha_options);
// --- END CERINTA 5 (PEAR) ---

// 2. Chemăm „panoul de control” al bazei de date
require_once 'db_config.php'; 

$mesaj_eroare = "";

// 3. Verificăm dacă s-a apăsat pe butonul de Autentificare
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_introdus = $_POST['user_email'];
    $parola_introdusa = $_POST['user_pass'];
    $captcha_introdus = $_POST['user_captcha']; 

   if (!isset($_SESSION['captcha_phrase']) || $captcha_introdus !== $_SESSION['captcha_phrase']) {
        $mesaj_eroare = "Codul de verificare este greșit!";
    } else {
        // --- MODIFICARE CONEXIUNE: Mutat pe PDO ($conn_pdo) ---
        $sql = "SELECT id, username, email, parola, rol FROM utilizatori WHERE email = ?";
        $stmt = $conn_pdo->prepare($sql);
        $stmt->execute([$email_introdus]);
        $utilizator = $stmt->fetch(PDO::FETCH_ASSOC);
        // --- SFÂRȘIT MODIFICARE ---

        // Verificăm dacă am găsit email-ul și dacă parola e cea din tabel 
        if ($utilizator && $utilizator['parola'] == $parola_introdusa) {
            
            $_SESSION['user_id'] = $utilizator['id'];
            $_SESSION['user_name'] = $utilizator['username'];
            $_SESSION['rol'] = $utilizator['rol'];

            if (isset($_POST['remember'])) {
                setcookie("utilizator_wolfvet", $utilizator['username'], time() + (86400 * 30), "/");
            }

            if ($_SESSION['rol'] === 'admin') {
                header("Location: panou_medic.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $mesaj_eroare = "Email sau parolă incorectă! Mai încearcă o dată.";
        }
    }
}

// GENERARE COD NOU PENTRU AFISARE (se execută la fiecare refresh/submit)
$captcha_phrase = $captcha->getPhrase();
$_SESSION['captcha_phrase'] = $captcha_phrase; // Salvăm codul pentru verificarea de la următorul submit
$captcha_img_binary = $captcha->getCAPTCHA(); // Generăm imaginea binară
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WolfVet - Autentificare</title>
    <link rel="stylesheet" href="stil1.css">
</head>
<body>

    <header>
        <img src="logo.png" alt="Logo WolfVet" class="logo">
        <div class="titlu-site">
            <h1>Clinica Veterinară "WolfVet"</h1>
            <p>Acces Cont Client</p>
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
            <h2 class="titlu-pagina">Intră în contul tău WolfVet</h2>

            <?php if ($mesaj_eroare != ""): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    <?php echo $mesaj_eroare; ?>
                </div>
            <?php endif; ?>
            
            <form action="autentificare.php" method="post" class="form-stilizat">
                <fieldset>
                    <legend>Identificare Utilizator</legend>

                    <div class="grup-input">
                        <label for="login-email">Email:</label>
                        <input type="email" id="login-email" name="user_email" required placeholder="adresa@exemplu.ro">
                    </div>

                    <div class="grup-input">
                        <label for="login-pass">Parolă:</label>
                        <input type="password" id="login-pass" name="user_pass" required>
                    </div>

                    <div class="grup-input" style="background: #f1f1f1; padding: 10px; border-radius: 5px; margin-top: 10px; text-align: center;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Verificare Anti-Robot:</label>
                        <?php 
                            echo '<img src="data:image/png;base64,' . base64_encode($captcha_img_binary) . '" style="border: 1px solid #7a8a7d; margin-bottom: 10px;">';
                        ?>
                        <input type="text" name="user_captcha" required placeholder="Introdu codul de mai sus" style="display: block; width: 80%; margin: 0 auto;">
                    </div>

                    <div class="zona-acord" style="margin-top: 15px;">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ține-mă minte pe acest dispozitiv</label>
                    </div>

                    <div class="butoane-form">
                        <button type="submit" class="buton-trimite">Autentificare</button>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer class="subsol-pagina">
        <hr>
        <p>WolfVet &copy; 2024 - Siguranța contului tău este prioritatea noastră.</p>
    </footer>

</body>
</html>