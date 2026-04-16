<?php
session_start(); // Avvia la sessione per ricordare l'utente
include 'db_config.php';
$messaggio = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = mysqli_real_escape_string($conn, $_POST['user']);
    $p = md5($_POST['pass']);

    // Cerchiamo l'utente nel database
    $sql = "SELECT * FROM utenti WHERE username='$u' AND password='$p'";
    $risultato = mysqli_query($conn, $sql);

    if (mysqli_num_rows($risultato) > 0) {
        $utente = mysqli_fetch_assoc($risultato);
        
        // Salviamo il nome dell'utente nella sessione
        $_SESSION['nome_utente'] = $utente['nome']; 
        
        // Reindirizziamo alla nuova pagina di benvenuto
        header("Location: dashboard.php");
        exit();
    } else {
        $messaggio = "<p class='text-danger'>❌ Email o Password errate!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Accesso - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Bentornato!</h2>
        <p>Accedi al tuo profilo</p>

        <form method="POST" action="accesso.php">
            <input type="text" name="user" placeholder="Email" required>
            <input type="password" name="pass" placeholder="Password" required>
            
            <?php echo $messaggio; ?>

            <button type="submit">Entra</button>
        </form>
        <hr>
        <a href="login.php">Non hai un account? Registrati</a>
        <br>
        <a href="home.php" style="color: #777; font-size: 11px; margin-top: 10px; display: inline-block;">← Torna alla Home</a>
    </div>
</body>
</html>