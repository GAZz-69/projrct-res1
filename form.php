<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restourent</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/cartstyle.css">
    <?php include 'lib/common/body.php'; ?>

</head>

<body>
    <?php include 'lib/common/navbar.php'; ?>
    <div class="cart-page">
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

            <button type="button" class="cart-btn" onclick="toggleCart()">
                🛒 Cart <span id="cart-count">0</span>
            </button>

        </div>


        <!-- Categories -->
        <div class="categories">

            <button class="category-btn active" onclick="filterFood('All', this)">
                All
            </button>

            <button class="category-btn" onclick="filterFood('Burgers', this)">
                🍔 Burgers
            </button>

            <button class="category-btn" onclick="filterFood('Pizza', this)">
                🍕 Pizza
            </button>

            <button class="category-btn" onclick="filterFood('Drinks', this)">
                🥤 Drinks
            </button>

            <button class="category-btn" onclick="filterFood('Desserts', this)">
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

            <button onclick="toggleCart()" class="close-btn">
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

            <button class="checkout-btn">
                Proceed to Checkout →
            </button>

        </div>

    </aside>
    </div>
    <script src="js/menu.js"></script>
    <?php include 'lib/common/footer.php'; ?>
    

</body>


</html>