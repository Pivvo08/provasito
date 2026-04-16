<?php
session_start();
// Se l'utente non ha fatto il login, lo rimandiamo alla home per sicurezza
if (!isset($_SESSION['nome_utente'])) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Area Personale</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-box {
            animation: fadeIn 1.2s ease-out;
        }
        .nome-utente {
            color: #e73c7e;
            font-size: 3.5rem; /* Nome molto grande */
            font-weight: 700;
            display: block;
            margin: 10px 0;
            text-transform: capitalize;
            text-shadow: 2px 5px 15px rgba(231, 60, 126, 0.2);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .logout-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #ff7675;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .logout-link:hover {
            background: #d63031;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <div class="container welcome-box">
        <p style="font-size: 18px; color: #2ecc71; font-weight: 600;">✨ Accesso Riuscito!</p>
        <h1 style="font-size: 2rem; color: #333;">Benvenuto,</h1>
        
        <span class="nome-utente"><?php echo $_SESSION['nome_utente']; ?></span>
        
        <hr>
        <p>Questa è la tua area riservata personalizzata.</p>
        
        <a href="logout.php" class="logout-link">Esci dall'Account</a>
    </div>

</body>
</html>