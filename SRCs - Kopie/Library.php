<?php
session_start();

// Initialisiere 'cart' und 'library' in der Session, falls sie noch nicht existieren
// Dies ist wichtig für Konsistenz, falls ein Nutzer die Seite hier startet
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['library'])) {
    $_SESSION['library'] = [];
}

// Auf dieser Seite gibt es keine POST-Logik, da sie nur Daten anzeigt.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Library.css">
    <title>Fake Steam - Library</title>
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

    <main class="library-container">
        <h1>Deine Bibliothek</h1>
        
        <div id="library-items-container">

            <?php if (empty($_SESSION['library'])): ?>
                <h3>Deine Bibliothek ist leer. Kaufe Spiele im Store!</h3>
            
            <?php else: ?>
                <?php foreach ($_SESSION['library'] as $item): ?>
                    <div class="library-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="library-item-img">
                        <div class="library-item-details">
                            <h4 class="library-item-title"><?php echo htmlspecialchars($item['title']); ?></h4>
                            <span class="library-item-info">Zuletzt gespielt: Nie</span>
                        </div>
                        <button class="play-btn">Spielen</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
        </div>

    </main>

</body>
</html>