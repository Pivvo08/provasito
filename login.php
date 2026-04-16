<?php
include 'db_config.php';
$messaggio = ""; 
$classe_input = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = mysqli_real_escape_string($conn, $_POST['user_name']); 
    $u = mysqli_real_escape_string($conn, $_POST['new_user']);  
    $p1 = $_POST['new_pass'];       
    $p2 = $_POST['confirm_pass'];   

    // 1. CONTROLLO SE LA SECONDA PASSWORD È VUOTA
    if (empty($p2)) {
        $messaggio = "<p class='text-danger'>⚠️ Manca la conferma della password!</p>";
        $classe_input = "input-error"; 
    } 
    // 2. CONTROLLO SE LE PASSWORD SONO DIVERSE
    elseif ($p1 !== $p2) {
        $messaggio = "<p class='text-danger'>⚠️ Le password non corrispondono!</p>";
        $classe_input = "input-error"; 
    } 
    // 3. SE TUTTO È OK, PROCEDO
    else {
        $p_final = md5($p1); 

        try {
            $sql = "INSERT INTO utenti (nome, username, password) VALUES ('$n', '$u', '$p_final')";
            
            if (mysqli_query($conn, $sql)) {
                $messaggio = "<p class='text-success'>✨ Registrazione completata! Arrivo...</p>";
                $classe_input = ""; 
                header("refresh:2;url=accesso.php"); 
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $messaggio = "<p class='text-danger'>⚠️ Questa email è già registrata!</p>";
                $classe_input = "input-error"; 
            } else {
                $messaggio = "<p class='text-danger'>❌ Errore tecnico nel database.</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Crea Account</h2>
        <p>Inserisci i tuoi dati</p>

        <form method="POST" action="login.php" novalidate>
            <input type="text" name="user_name" placeholder="Il tuo Nome" 
                   class="<?php echo $classe_input; ?>" required>

            <input type="text" name="new_user" placeholder="La tua Email" 
                   class="<?php echo $classe_input; ?>" required>
            
            <input type="password" name="new_pass" placeholder="Scegli Password" 
                   class="<?php echo $classe_input; ?>" required>

            <input type="password" name="confirm_pass" placeholder="Conferma Password" 
                   class="<?php echo $classe_input; ?>">
            
            <?php echo $messaggio; ?>

            <button type="submit">Registrati Ora</button>
        </form>

        <hr>
        <a href="accesso.php">Hai già un account? Accedi</a>
        <br>
        <a href="home.php" style="color: #777; font-size: 11px; margin-top: 10px; display: inline-block;">
            ← Torna alla Home
        </a>
    </div>

</body>
</html>