<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WolfVet - Echipa Noastră</title>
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
        <h2 class="titlu-centrat">Echipa Noastră</h2>
        
        <div class="zona-specialisti">
            <div class="medic-rand">
                <img src="doctor2.png" alt="Dr. Ana Maria">
                <div class="medic-info">
                    <h3>Dr. Ana Maria</h3>
                    <p><em>Medic Coordonator</em></p>
                    <p>Specializare: Medicină Internă și Ecografie</p>
                    <p>📞 Contact: 0722.XXX.001</p>
                </div>
            </div>

            <div class="medic-rand">
                <img src="doctor1.png" alt="Dr. Elena Vasilescu">
                <div class="medic-info">
                    <h3>Dr. Elena Vasilescu</h3>
                    <p><em>Chirurg Principal</em></p>
                    <p>Specializare: Chirurgie și Anestezie</p>
                    <p>📞 Contact: 0722.XXX.002</p>
                </div>
            </div>

            <div class="medic-rand">
                <img src="doctor3.png" alt="Dr. Matei Sebastian">
                <div class="medic-info">
                    <h3>Dr. Matei Sebastian</h3>
                    <p><em>Medic Veterinar</em></p>
                    <p>Specializare: Stomatologie și Dermatologie</p>
                    <p>📞 Contact: 0722.XXX.003</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <hr>
        <p>WolfVet &copy; 2024 - Toate drepturile rezervate.</p>
    </footer>

</body>
</html>