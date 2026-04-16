<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benvenuto - Home</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* ECCO LE TUE CHICCHE: RIPRISTINATE E PROTETTE */
        .btn-home {
            display: block;
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
            text-align: center;
            border: none;
            color: white !important; /* Forza il colore bianco del testo */
        }

        /* Bottone ACCEDI - Azzurro */
        .btn-accesso {
            background-color: #0984e3 !important;
            box-shadow: 0 4px 15px rgba(9, 132, 227, 0.4);
        }
        .btn-accesso:hover {
            background-color: #74b9ff !important;
            transform: translateY(-3px);
        }

        /* Bottone REGISTRATI - Rosa */
        .btn-registrati {
            background-color: #e84393 !important;
            box-shadow: 0 4px 15px rgba(232, 67, 147, 0.4);
        }
        .btn-registrati:hover {
            background-color: #fd79a8 !important;
            transform: translateY(-3px);
        }

        .container-home {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

    <div class="container container-home">
        <h1>Benvenuto</h1>
        <p>Scegli cosa vuoi fare oggi</p>
        
        <hr>

        <a href="accesso.php" class="btn-home btn-accesso">Accedi al Profilo</a>
        <a href="login.php" class="btn-home btn-registrati">Crea Nuovo Account</a>
        
        <p style="font-size: 12px; margin-top: 20px; color: rgba(255,255,255,0.6);">
            Progetto Web Creativo 2026
        </p>
    </div>

</body>
</html>