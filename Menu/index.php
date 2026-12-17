<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Table | Menu</title>
    <link rel="stylesheet" href="css/cartstyle.css">
</head>

<body>

    <!-- Standalone Restaurant Navbar -->
    <header class="navbar">
        <a href="#" class="logo">Tasty<span>Table</span></a>

        <nav class="nav-links">
            <a href="#">Home</a>
            <a href="#menu">Menu</a>
            <a href="#contact">Contact</a>
        </nav>

        <button type="button" class="cart-btn" onclick="toggleCart()">
            🛒 Cart <span id="cart-count">0</span>
        </button>
    </header>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">

            <p class="subtitle">FRESH FOOD · GREAT MOMENTS</p>

            <h1>Good food.<br>Great moments.</h1>

            <p>
                Discover delicious meals made with fresh ingredients.
                Your next favourite meal is just a click away.
            </p>

            <a href="#menu" class="hero-btn">Explore Menu →</a>

        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=900" alt="Delicious burger">
        </div>

    </section>

    <!-- Menu Section -->
    <main id="menu" class="menu-section">

        <div class="section-heading">
            <div>
                <p class="subtitle">EXPLORE OUR FOOD</p>
                <h2>Our Menu</h2>
                <p>Find something delicious for every craving.</p>
            </div>
        </div>

        <!-- Categories -->
        <div class="categories">

            <button type="button" class="category-btn active" onclick="filterFood('All', this)">
                All
            </button>

            <button type="button" class="category-btn" onclick="filterFood('Burgers', this)">
                🍔 Burgers
            </button>

            <button type="button" class="category-btn" onclick="filterFood('Pizza', this)">
                🍕 Pizza
            </button>

            <button type="button" class="category-btn" onclick="filterFood('Drinks', this)">
                🥤 Drinks
            </button>

            <button type="button" class="category-btn" onclick="filterFood('Desserts', this)">
                🍰 Desserts
            </button>

        </div>

        <!-- Food Cards -->
        <div id="food-container" class="food-grid">
            <!-- JavaScript loads food cards here -->
        </div>

    </main>

    <!-- Shopping Cart -->
    <div id="cart-overlay" class="cart-overlay" onclick="toggleCart()"></div>

    <aside id="cart-panel" class="cart-panel">

        <div class="cart-header">

            <h2>Your Cart 🛒</h2>

            <button type="button" onclick="toggleCart()" class="close-btn" aria-label="Close cart">
                ✕
            </button>

        </div>

        <div id="cart-items" class="cart-items">
            <p class="empty-cart">Your cart is empty.</p>
        </div>

        <div class="cart-footer">

            <div class="cart-total">
                <span>Total</span>
                <strong id="cart-total">Rs. 0.00</strong>
            </div>

            <button type="button" class="checkout-btn">
                Proceed to Checkout →
            </button>

        </div>

    </aside>

    <!-- Standalone Restaurant Footer -->
    <footer id="contact">
        <h3>Tasty Table</h3>
        <p>Freshly prepared meals delivered straight to your table.</p>
        <p>© 2026 Tasty Table. All Rights Reserved.</p>
    </footer>

    <script src="js/menu.js"></script>

</body>

</html>
