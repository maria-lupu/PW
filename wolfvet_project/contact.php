<?php 
// 1. Pornim sesiunea în siguranță dacă nu e pornită deja
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

// 2. Chemăm configurarea bazei de date SQLite
require_once 'db_config.php'; 

$director_upload = "incarcari/";
if (!is_dir($director_upload)) { mkdir($director_upload, 0777, true); }

$mesaj_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['fisier_medical'])) {
    $nume_fisier = basename($_FILES["fisier_medical"]["name"]);
    $cale_finala = $director_upload . time() . "_" . $nume_fisier;

    if (move_uploaded_file($_FILES["fisier_medical"]["tmp_name"], $cale_finala)) {
        $id_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
        
        $stmt = $conn_pdo->prepare("INSERT INTO fisiere_utilizatori (id_utilizator, nume_fisier, cale_fisier) VALUES (?, ?, ?)");
        $stmt->execute([$id_user, $nume_fisier, $cale_finala]);
        $mesaj_status = "Fișierul a fost trimis cu succes către medic!";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WolfVet - Contact & Chat</title>
    <link rel="stylesheet" href="stil1.css">
</head>
<body>

    <header>
        <img src="logo.png" alt="Logo WolfVet" class="logo">
        <div class="titlu-site">
            <h1>Clinica Veterinară "WolfVet"</h1>
            <p>Consultanță Medicală Online</p>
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
            <h2 class="titlu-pagina">Trimite un mesaj medicului de gardă</h2>
            
            <?php if ($mesaj_status != ""): ?>
                <p style="text-align: center; color: var(--verde-wolf); font-weight: bold;"><?php echo $mesaj_status; ?></p>
            <?php endif; ?>

            <form action="contact.php" method="post" id="form-contact" class="form-stilizat" enctype="multipart/form-data">
                <fieldset>
                    <legend>Detalii Urgență și Comunicare</legend>

                    <div class="grup-input">
                        <label for="tel-contact">Număr Telefon:</label>
                        <input type="text" id="tel-contact" name="tel_contact" placeholder="07xx xxx xxx">
                    </div>

                    <div class="grup-input">
                        <label for="nivel-durere">Nivel de disconfort animal (1-10):</label>
                        <input type="range" id="nivel-durere" name="durere" min="1" max="10" value="5">
                    </div>

                    <div class="grup-input">
                        <label for="ora-observatie">Ora la care a apărut problema:</label>
                        <input type="time" id="ora-observatie" name="ora_problema">
                    </div>

                    <div class="grup-input">
                        <label>Nivel Urgență Calculat:</label>
                        <div id="afisare-urgenta" style="font-weight: bold; padding: 5px; border-radius: 5px; display: inline-block;">
                            Selectați ora...
                        </div>
                        <input type="hidden" id="input-urgenta-invizibil" name="nivel_urgenta_calculat">
                    </div>

                    <div class="grup-input">
                        <label for="poza-buba">Încarcă o poză cu zona afectată:</label>
                        <input type="file" id="poza-buba" name="fisier_medical">
                    </div>

                    <div class="grup-input">
                        <label for="culoare-semnal">Culoarea iritației/petei observate:</label>
                        <input type="color" id="culoare-semnal" name="culoare_iritatie" value="#e63946">
                    </div>

                    <div class="grup-input">
                        <label for="select-specie">Specie Pacient:</label>
                        <select id="select-specie" name="specie_contact" class="select-stilizat">
                            <option value="">-- Alege Specia --</option>
                            <option value="caine">Câine</option>
                            <option value="pisica">Pisică</option>
                            <option value="pasare">Pasăre</option>
                            <option value="reptila">Reptilă</option>
                        </select>
                    </div>

                    <div class="grup-input">
                        <label for="rasa-animal">Rasa animalului:</label>
                        <input list="rase-sugerate" id="rasa-animal" name="rasa" placeholder="Alegeți specia întâi...">
                        <datalist id="rase-sugerate"></datalist>
                    </div>

                    <div class="grup-input">
                        <label for="mesaj-chat">Mesajul dumneavoastră:</label>
                        <textarea id="mesaj-chat" name="mesaj" rows="4" placeholder="Descrieți ce s-a întâmplat..."></textarea>
                    </div>

                    <div class="butoane-form">
                        <button type="button" class="buton-reset" onclick="alert('Verificăm disponibilitatea medicului...')">Status Medic</button>
                        <button type="submit" class="buton-trimite">Trimite Chat</button>
                    </div>
                </fieldset>
            </form>

        </section>
    </main>

    <footer class="subsol-pagina">
        <hr>
        <p>WolfVet &copy; 2024 - Răspundem în maximum 30 de minute.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="date.js"></script>
    <script src="validare.js"></script>
</body>
</html>