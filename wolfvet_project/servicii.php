<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WolfVet - Servicii și Specializări</title>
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
        <h2 class="titlu-servicii">Servicii și Specializări</h2>
        
        <div class="container-servicii">
            <ul id="lista-servicii-colapsabila" class="lista-principala">
                </ul>
        </div>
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