<?php
session_start();

// Standard-Initialisierung für Cart und Library
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['library'])) {
    $_SESSION['library'] = [];
}

// Initialisierung für den Login-Status
if (!isset($_SESSION['loggedin'])) {
    $_SESSION['loggedin'] = false;
}

$login_error = ""; // Variable für Fehlermeldungen

// --- LOGIK FÜR LOGIN & LOGOUT ---

// 1. LOGOUT-LOGIK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'logout') {
    $_SESSION['loggedin'] = false;
    unset($_SESSION['username']);
    // Wir leiten zur selben Seite weiter, um den "Ausgeloggt"-Status zu zeigen
    header('Location: Profile.php');
    exit;
}

// 2. LOGIN-LOGIK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- FAKE AUTHENTICATION ---
    // In einer echten App würdest du hier eine Datenbank abfragen.
    // Für dieses Beispiel verwenden wir hartcodierte Werte.
    if ($username === 'admin' && $password === '1234') {
        // Login erfolgreich
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        // Zur Profilseite weiterleiten, um den "Eingeloggt"-Status zu zeigen
        header('Location: Profile.php');
        exit;
    } else {
        // Login fehlgeschlagen
        $login_error = "Ungültiger Benutzername oder Passwort.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Profile.css">
    <title>Fake Steam - Profile</title>

    <style>
        .profile-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            color: #edf0f1;
            font-family: "Montserrat", sans-serif;
        }
        .profile-container h1 {
            font-size: 2.5rem;
            font-family: "Montserrat", sans-serif;
            margin-bottom: 30px;
            border-bottom: 2px solid #0088a9;
            padding-bottom: 10px;
        }

        /* Stile für das Login-Formular & die Willkommens-Box */
        .login-form, .welcome-message {
            background: rgba(33, 33, 38, 1);
            border-radius: 10px;
            padding: 30px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
        }
        .login-form h2, .welcome-message h2 {
            margin-bottom: 20px;
            text-align: center;
            font-family: "Montserrat", sans-serif;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            background: #24252A;
            border: 1px solid #444;
            border-radius: 5px;
            color: #edf0f1;
            font-family: "Montserrat", sans-serif;
            font-size: 16px;
        }

        /* Login-Button (basiert auf .buy-btn) */
        .login-btn {
            background: #07aa5b;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background .3s;
            width: 100%;
        }
        .login-btn:hover {
            background: #078d4c;
        }

        /* Logout-Button (basiert auf .remove-btn) */
        .logout-btn {
            background: #a90329;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .3s;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background: #960326;
        }

        /* Fehlermeldung */
        .login-error {
            color: #e64545; /* Helleres Rot für besseren Kontrast */
            font-weight: 600;
            margin-top: 15px;
            text-align: center;
        }
        
        .welcome-message p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <ul class="nav_links">
            <li><a href="Home.php">Store</a></li>
            <li><a href="Library.php">Library</a></li>
            <li><a href="Profile.php">Profile</a></li>
            </ul>
        </nav>
        <a class="cta" href="Cart.php"><button class="Cart_Button">Cart <span id="cart-count"><?php echo count($_SESSION['cart']); ?></span></button></a>
    </header>

    <main class="profile-container">
        <h1>Profil</h1>

        <?php if ($_SESSION['loggedin'] === true): ?>
            
            <div class="welcome-message">
                <h2>Willkommen zurück, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p>Hier könntest du deine Profildetails, Errungenschaften oder Kontoeinstellungen sehen.</p>
                
                <form method="POST" action="Profile.php">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="logout-btn">Ausloggen</button>
                </form>
            </div>

        <?php else: ?>

            <div class="login-form">
                <h2>Login</h2>
                <p style="text-align: center; color: #a3a3a3; margin-bottom: 20px;">(Demo: Nutze <strong>admin</strong> / <strong>1234</strong>)</p>
                
                <form method="POST" action="Profile.php">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-group">
                        <label for="username">Benutzername</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Passwort</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <button type="submit" class="login-btn">Einloggen</button>
                    
                    <?php if (!empty($login_error)): ?>
                        <p class="login-error"><?php echo $login_error; ?></p>
                    <?php endif; ?>
                </form>
            </div>
            
        <?php endif; ?>

    </main>
    
    </body>
</html>