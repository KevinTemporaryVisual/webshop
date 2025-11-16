// app.js

// Diese Funktion wird ausgeführt, sobald die HTML-Seite vollständig geladen ist.
document.addEventListener('DOMContentLoaded', () => {

    // 1. Zuerst aktualisieren wir die Zählanzeige im Header
    updateCartCount();

    // 2. Logik für die Hauptseite (Store)
    const addToCartButtons = document.querySelectorAll('.game-btn');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault(); 
            const card = button.closest('.game-card');
            const game = {
                id: card.querySelector('.game-title').innerText,
                title: card.querySelector('.game-title').innerText,
                price: card.querySelector('.game-current-price').innerText,
                image: card.querySelector('.game-cover img').getAttribute('src')
            };
            addItemToCart(game);
        });
    });

    // 3. Logik für die Warenkorb-Seite (Cart.html)
    const cartContainer = document.getElementById('cart-items-container');
    if (cartContainer) {
        displayCartItems();
    }

    // 4. NEU: Logik für die Bibliotheks-Seite (Library.html)
    const libraryContainer = document.getElementById('library-items-container');
    if (libraryContainer) {
        displayLibraryItems();
    }
});

// ===================================================================
// WARENKORB (CART) FUNKTIONEN
// ===================================================================

/**
 * Ruft den Warenkorb aus dem localStorage des Browsers ab.
 */
function getCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
}

/**
 * Speichert den Warenkorb im localStorage des Browsers.
 */
function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
}

/**
 * Fügt ein Spiel-Objekt zum Warenkorb hinzu.
 */
function addItemToCart(itemToAdd) {
    let cart = getCart();
    const alreadyInCart = cart.some(item => item.id === itemToAdd.id);

    if (alreadyInCart) {
        alert('Dieses Spiel ist bereits in deinem Warenkorb.');
    } else {
        cart.push(itemToAdd);
        saveCart(cart);
        alert(`${itemToAdd.title} wurde zum Warenkorb hinzugefügt!`);
    }
}

/**
 * Aktualisiert die kleine Zahl neben dem "Cart"-Button im Header.
 */
function updateCartCount() {
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        const cart = getCart();
        cartCountElement.innerText = cart.length;
    }
}

/**
 * Zeigt alle Artikel aus dem Warenkorb auf der Cart.html-Seite an.
 */
function displayCartItems() {
    const cart = getCart();
    const container = document.getElementById('cart-items-container');

    if (cart.length === 0) {
        container.innerHTML = '<h3>Dein Warenkorb ist leer.</h3>';
        return;
    }

    container.innerHTML = ''; 

    cart.forEach(item => {
        const itemElement = document.createElement('div');
        itemElement.classList.add('cart-item');
        itemElement.innerHTML = `
            <img src="${item.image}" alt="${item.title}" class="cart-item-img">
            <div class="cart-item-details">
                <h4 class="cart-item-title">${item.title}</h4>
                <span class="cart-item-price">${item.price}</span>
            </div>
            <button class="buy-btn" data-id="${item.id}">Kaufen</button>
            <button class="remove-btn" data-id="${item.id}">Entfernen</button>
        `;
        container.appendChild(itemElement);
    });

    // MODIFIZIERT: Listener für beide Buttons hinzufügen
    addCartButtonListeners();
}

/**
 * MODIFIZIERT: Fügt Klick-Events zu ALLEN Buttons im Warenkorb hinzu.
 */
function addCartButtonListeners() {
    // Für "Entfernen"-Buttons
    const removeButtons = document.querySelectorAll('.remove-btn');
    removeButtons.forEach(button => {
        button.addEventListener('click', () => {
            const idToRemove = button.getAttribute('data-id');
            removeItemFromCart(idToRemove);
        });
    });

    // NEU: Für "Kaufen"-Buttons
    const buyButtons = document.querySelectorAll('.buy-btn');
    buyButtons.forEach(button => {
        button.addEventListener('click', () => {
            const idToBuy = button.getAttribute('data-id');
            buyItem(idToBuy);
        });
    });
}

/**
 * Entfernt einen Artikel aus dem Warenkorb anhand seiner ID.
 */
function removeItemFromCart(id) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== id);
    saveCart(cart);
    displayCartItems(); // Warenkorb-Ansicht neu laden
}

/**
 * NEU: Kauft einen Artikel.
 * (Fügt ihn zur Bibliothek hinzu und entfernt ihn aus dem Warenkorb)
 */
function buyItem(id) {
    let cart = getCart();
    let library = getLibrary();

    // 1. Finde das Spiel im Warenkorb
    const itemToBuy = cart.find(item => item.id === id);
    if (!itemToBuy) return; // Sollte nicht passieren, aber sicher ist sicher

    // 2. Prüfen, ob es schon in der Bibliothek ist
    const alreadyInLibrary = library.some(item => item.id === id);
    if (alreadyInLibrary) {
        alert('Dieses Spiel befindet sich bereits in deiner Bibliothek.');
    } else {
        // 3. Zur Bibliothek hinzufügen
        library.push(itemToBuy);
        saveLibrary(library);
        alert(`${itemToBuy.title} wurde zur Bibliothek hinzugefügt!`);
    }

    // 4. Aus dem Warenkorb entfernen (auch wenn es schon in der Bib war)
    removeItemFromCart(id);
}


// ===================================================================
// BIBLIOTHEK (LIBRARY) FUNKTIONEN (ALLES NEU)
// ===================================================================

/**
 * NEU: Ruft die Bibliothek aus dem localStorage des Browsers ab.
 */
function getLibrary() {
    return JSON.parse(localStorage.getItem('library')) || [];
}

/**
 * NEU: Speichert die Bibliothek im localStorage des Browsers.
 */
function saveLibrary(library) {
    localStorage.setItem('library', JSON.stringify(library));
}

/**
 * NEU: Zeigt alle gekauften Spiele auf der Library.html-Seite an.
 */
function displayLibraryItems() {
    const library = getLibrary();
    const container = document.getElementById('library-items-container');

    if (library.length === 0) {
        container.innerHTML = '<h3>Deine Bibliothek ist leer. Kaufe Spiele im Store!</h3>';
        return;
    }

    container.innerHTML = ''; 

    library.forEach(item => {
        const itemElement = document.createElement('div');
        itemElement.classList.add('library-item');
        itemElement.innerHTML = `
            <img src="${item.image}" alt="${item.title}" class="library-item-img">
            <div class="library-item-details">
                <h4 class="library-item-title">${item.title}</h4>
                <span class="library-item-info">Zuletzt gespielt: Nie</span>
            </div>
            <button class="play-btn">Spielen</button>
        `;
        container.appendChild(itemElement);
    });
}