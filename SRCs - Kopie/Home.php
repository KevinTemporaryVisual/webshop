<?php
session_start();

// Initialisiere 'cart' und 'library' in der Session, falls sie noch nicht existieren
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['library'])) {
    $_SESSION['library'] = [];
}

// --- LOGIK ZUM HINZUFÜGEN ZUM WARENKORB ---
// Prüfen, ob ein Formular mit der Aktion 'add' gesendet wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    
    // Spieldaten aus dem Formular sammeln
    $game = [
        'id' => $_POST['id'],
        'title' => $_POST['title'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    ];

    // Prüfen, ob das Spiel schon im Warenkorb ist
    $alreadyInCart = false;
    foreach ($_SESSION['cart'] as $item) {
        if ($item['id'] === $game['id']) {
            $alreadyInCart = true;
            break;
        }
    }

    // Nur hinzufügen, wenn es noch nicht im Warenkorb ist
    if (!$alreadyInCart) {
        $_SESSION['cart'][] = $game;
    }
    
    // WICHTIG: Weiterleiten, um doppeltes Senden beim Neuladen zu verhindern
    header('Location: Home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Home.css">
        <title>Fake Steam - Store</title>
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

        <main class="game-card-container">
            
            <div class="game-card">
                <div class="game-badge">HOT SALE</div> 
                
                <div class="game-cover">
                    <img src="IMGs/GTA6_Artwork.jpg" alt="GTA6 Artwork">
                </div>

                <div class="game-details">
                    <h2 class="game-title">GTA6</h2>
                    
                    <div class="game-features">
                        <span class="game-feat">PS5</span>
                        <span class="game-feat">XBOX</span>
                        <span class="game-feat">Multiplayer</span>
                    </div>
                    
                    <div class="game-buy-section">
                        <div class="game-price">
                            <span class="game-current-price">Pre-Order</span>
                        </div>
                        
                        <form method="POST" action="Home.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="gta6">
                            <input type="hidden" name="title" value="GTA6">
                            <input type="hidden" name="price" value="Pre-Order">
                            <input type="hidden" name="image" value="IMGs/GTA6_Artwork.jpg">
                            <button type="submit" class="game-btn">
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                    
                    <div class="game-meta">
                        <div class="game-rating">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <div class="game-stock">Not Stock</div>
                    </div>
                </div>
            </div>

            <div class="game-card">
                <div class="game-badge">HOT SALE</div> 
                
                <div class="game-cover">
                    <img src="IMGs/Fortnite_Artwork.jpg" alt="Fortnite Artwork">
                </div>

                <div class="game-details">
                    <h2 class="game-title">Fortnite</h2>
                    
                    <div class="game-features">
                        <span class="game-feat">PC</span>
                        <span class="game-feat">PS5</span>
                        <span class="game-feat">XBOX</span>
                        <span class="game-feat">Multiplayer</span>
                    </div>
                    
                    <div class="game-buy-section">
                        <div class="game-price">
                            <span class="game-current-price">Free</span>
                        </div>
                        
                        <form method="POST" action="Home.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="fortnite">
                            <input type="hidden" name="title" value="Fortnite">
                            <input type="hidden" name="price" value="Free">
                            <input type="hidden" name="image" value="IMGs/Fortnite_Artwork.jpg">
                            <button type="submit" class="game-btn">
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                    
                    <div class="game-meta">
                        <div class="game-rating">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <div class="game-stock">Stock</div>
                    </div>
                </div>
            </div>

            <div class="game-card">
                <div class="game-badge">HOT SALE</div> 
                
                <div class="game-cover">
                    <img src="IMGs/DyingLightTheBeast_Artwork.jpg" alt="Dying Light Artwork">
                </div>

                <div class="game-details">
                    <h2 class="game-title">Dying Light - The Beast</h2>
                    
                    <div class="game-features">
                        <span class="game-feat">PC</span>
                        <span class="game-feat">PS5</span>
                        <span class="game-feat">XBOX</span>
                        <span class="game-feat">Multiplayer</span>
                    </div>
                    
                    <div class="game-buy-section">
                        <div class="game-price">
                            <span class="game-current-price">Free</span>
                        </div>
                        
                        <form method="POST" action="Home.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="dyinglight_beast">
                            <input type="hidden" name="title" value="Dying Light - The Beast">
                            <input type="hidden" name="price" value="Free">
                            <input type="hidden" name="image" value="IMGs/DyingLightTheBeast_Artwork.jpg">
                            <button type="submit" class="game-btn">
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                    
                    <div class="game-meta">
                        <div class="game-rating">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <div class="game-stock">Stock</div>
                    </div>
                </div>
            </div>

            <div class="game-card">
                <div class="game-badge">HOT SALE</div> 
                
                <div class="game-cover">
                    <img src="IMGs/CSGO2_Artwork.jpg" alt="CSGO2 Artwork">
                </div>

                <div class="game-details">
                    <h2 class="game-title">Counterstrike 2</h2>
                    
                    <div class="game-features">
                        <span class="game-feat">PC</span>
                        <span class="game-feat">PS5</span>
                        <span class="game-feat">XBOX</span>
                        <span class="game-feat">Multiplayer</span>
                    </div>
                    
                    <div class="game-buy-section">
                        <div class="game-price">
                            <span class="game-current-price">Free</span>
                        </div>
                        
                        <form method="POST" action="Home.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="cs2">
                            <input type="hidden" name="title" value="Counterstrike 2">
                            <input type="hidden" name="price" value="Free">
                            <input type="hidden" name="image" value="IMGs/CSGO2_Artwork.jpg">
                            <button type="submit" class="game-btn">
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                    
                    <div class="game-meta">
                        <div class="game-rating">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <div class="game-stock">Stock</div>
                    </div>
                </div>
            </div>

            <div class="game-card">
                <div class="game-badge">HOT SALE</div> 
                
                <div class="game-cover">
                    <img src="IMGs/Minecraft_Artwork.jpg" alt="Minecraft Artwork">
                </div>

                <div class="game-details">
                    <h2 class="game-title">Minecraft</h2>
                    
                    <div class="game-features">
                        <span class="game-feat">PC</span>
                        <span class="game-feat">PS5</span>
                        <span class="game-feat">XBOX</span>
                        <span class="game-feat">Multiplayer</span>
                    </div>
                    
                    <div class="game-buy-section">
                        <div class="game-price">
                            <span class="game-current-price">Free</span>
                        </div>
                        
                        <form method="POST" action="Home.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="minecraft">
                            <input type="hidden" name="title" value="Minecraft">
                            <input type="hidden" name="price" value="Free">
                            <input type="hidden" name="image" value="IMGs/Minecraft_Artwork.jpg">
                            <button type="submit" class="game-btn">
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                    
                    <div class="game-meta">
                        <div class="game-rating">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFD700" stroke="#FFD700" stroke-width="0.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <div class="game-stock">Stock</div>
                    </div>
                </div>
            </div>

        </main>
        
        </body>
</html>