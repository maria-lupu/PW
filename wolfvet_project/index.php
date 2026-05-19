<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>WolfVet - Acasă</title>
    <link rel="stylesheet" href="stil1.css">
</head>
<body>

    <header>
        <img src="logo.png" alt="Logo WolfVet" class="logo">
        <div class="titlu-site">
            <h1>Clinica Veterinară "WolfVet"</h1>
            <p>Îngrijire profesională pentru prietenii tăi</p>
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
        <div class="container-carusel">
            <div id="slide-carusel" class="slide">
                <a id="link-carusel" href="#">
                    <div id="text-carusel" class="text-slide"></div>
                </a>
            </div>
            <button class="prev" onclick="schimbaSlide(-1)">&#10094;</button>
            <button class="next" onclick="schimbaSlide(1)">&#10095;</button>

            <div class="puncte-carusel">
                <span class="punct"></span>
                <span class="punct"></span>
                <span class="punct"></span>
                <span class="punct"></span>
            </div>
        </div>

        <table>
            <thead>
                <tr><th colspan="2">ORAR CONSULTAȚII</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>Luni - Vineri</td>
                    <td style="text-align: right;">09:00 - 19:00</td>
                </tr>
                <tr>
                    <td>Sâmbătă</td>
                    <td style="text-align: right;">10:00 - 14:00</td>
                </tr>
            </tbody>
        </table>

        <table>
            <thead>
                <tr><th colspan="2">LISTĂ TARIFE</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>Consultație Generală</td>
                    <td style="text-align: right;">120 RON</td>
                </tr>
                <tr>
                    <td>Vaccinare Anuală</td>
                    <td style="text-align: right;">150 RON</td>
                </tr>
                <tr>
                    <td>Toaletaj Medical</td>
                    <td style="text-align: right;">60 RON</td>
                </tr>
            </tbody>
        </table>
    </main>

    <footer>
        <hr>
        <p>WolfVet &copy; 2024 - Toate drepturile rezervate.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="date.js"></script>
    <script src="validare.js"></script>

</body>
</html>