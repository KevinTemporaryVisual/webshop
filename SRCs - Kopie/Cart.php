<?php
session_start();

// Initialisiere 'cart' und 'library' in der Session, falls sie noch nicht existieren
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['library'])) {
    $_SESSION['library'] = [];
}

// --- LOGIK FÜR WARENKORB-AKTIONEN (KAUFEN & ENTFERNEN) ---
// Prüfen, ob ein Formular gesendet wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['id'])) {
    
    $idToProcess = $_POST['id'];

    // --- LOGIK FÜR ENTFERNEN ---
    if ($_POST['action'] === 'remove') {
        // Filtere das 'cart'-Array: Behalte alle Items, deren ID NICHT der zu löschenden ID entspricht
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($idToProcess) {
            return $item['id'] !== $idToProcess;
        });
        // Array-Schlüssel neu indizieren
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }

    // --- LOGIK FÜR KAUFEN ---
    if ($_POST['action'] === 'buy') {
        // 1. Finde das Spiel im Warenkorb
        $itemToBuy = null;
        foreach ($_SESSION['cart'] as $item) {
            if ($item['id'] === $idToProcess) {
                $itemToBuy = $item;
                break;
            }
        }

        if ($itemToBuy) {
            // 2. Prüfen, ob es schon in der Bibliothek ist
            $alreadyInLibrary = false;
            foreach ($_SESSION['library'] as $libItem) {
                if ($libItem['id'] === $idToProcess) {
                    $alreadyInLibrary = true;
                    break;
                }
            }

            // 3. Zur Bibliothek hinzufügen (wenn noch nicht vorhanden)
            if (!$alreadyInLibrary) {
                $_SESSION['library'][] = $itemToBuy;
            }

            // 4. Aus dem Warenkorb entfernen (identisch zur 'remove'-Logik)
            $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($idToProcess) {
                return $item['id'] !== $idToProcess;
            });
            // Array-Schlüssel neu indizieren
            $_SESSION['cart'] = array_values($_SESSION['cart']); 
        }
    }
    
    // WICHTIG: Weiterleiten, um doppeltes Senden beim Neuladen zu verhindern
    header('Location: Cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Cart.css">
    <title>Fake Steam - Cart</title>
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

    <main class="cart-page-container">
        <h1>Dein Warenkorb</h1>
        
        <div id="cart-items-container">
            
            <?php if (empty($_SESSION['cart'])): ?>
                <h3>Dein Warenkorb ist leer.</h3>
            
            <?php else: ?>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="cart-item-img">
                        
                        <div class="cart-item-details">
                            <h4 class="cart-item-title"><?php echo htmlspecialchars($item['title']); ?></h4>
                            <span class="cart-item-price"><?php echo htmlspecialchars($item['price']); ?></span>
                        </div>

                        <form method="POST" action="Cart.php">
                            <input type="hidden" name="action" value="buy">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['id']); ?>">
                            <button type="submit" class="buy-btn">Kaufen</button>
                        </form>

                        <form method="POST" action="Cart.php" style="margin-left: 10px;">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['id']); ?>">
                            <button type="submit" class="remove-btn">Entfernen</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </main>

</body>
</html>