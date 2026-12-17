// Store food retrieved from database
let foodItems = [];

// Store customer cart
let cart = [];

// Inline SVG placeholder used when a food item has no image URL
const FALLBACK_FOOD_IMAGE =
    "data:image/svg+xml;charset=UTF-8," +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">' +
        '<rect width="600" height="400" fill="#e9ecef"/>' +
        '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#6c757d" font-family="Arial, sans-serif" font-size="24">No Image</text>' +
        "</svg>"
    );

/* ==========================================================================
   GET FOOD FROM DATABASE
   Fetches menu items as JSON from Menu/routes/food/get_food.php and renders them.
   ========================================================================== */
async function loadFood() {

    try {

        // Send request to local Menu food route
        const response = await fetch("routes/food/get_food.php");

        // Convert response into JSON
        const data = await response.json();

        // Check for errors
        if (!response.ok || !Array.isArray(data)) {
            throw new Error("Unable to load food");
        }

        // Store database data
        foodItems = data;

        // Display food items
        displayFood(foodItems);

    } catch (error) {

        console.error(error);

        document.getElementById("food-container").textContent =
            "Unable to load menu. Please try again.";

    }
}

/* ==========================================================================
   DISPLAY FOOD ITEMS
   Renders the given array of food objects as .food-card elements.
   ========================================================================== */
function displayFood(items) {

    const container = document.getElementById("food-container");

    // Clear previous cards before rendering the filtered/initial list
    container.innerHTML = "";

    items.forEach(food => {

        // Create food card
        const card = document.createElement("div");

        card.className = "food-card";

        // Create image
        const image = document.createElement("img");

        image.src = food.image || FALLBACK_FOOD_IMAGE;
        image.alt = food.food_name || "Food item";

        // Create food information
        const info = document.createElement("div");

        info.className = "food-info";

        const title = document.createElement("h3");

        title.textContent = food.food_name;

        const description = document.createElement("p");

        description.textContent = food.description || "";

        // Create bottom section
        const bottom = document.createElement("div");

        bottom.className = "food-bottom";

        const price = document.createElement("span");

        price.className = "food-price";

        price.textContent =
            "Rs. " + Number(food.price).toLocaleString("en-LK");

        const button = document.createElement("button");

        button.type = "button";

        button.className = "add-btn";

        button.textContent = "+ Add";

        button.addEventListener("click", () => {

            addToCart(Number(food.food_id));

        });

        // Add elements together
        bottom.append(price, button);

        info.append(title, description, bottom);

        card.append(image, info);

        container.appendChild(card);

    });

}

/* ==========================================================================
   FILTER FOOD BY CATEGORY
   Updates the active category button and re-renders matching food cards.
   ========================================================================== */
function filterFood(category, button) {

    // Reset active highlight on all category pills, then highlight the clicked one
    document.querySelectorAll(".category-btn").forEach(btn => {

        btn.classList.remove("active");

    });

    button.classList.add("active");

    if (category === "All") {

        displayFood(foodItems);

    } else {

        const filtered = foodItems.filter(food =>
            food.category_name === category
        );

        displayFood(filtered);

    }

}

/* ==========================================================================
   ADD FOOD TO CART
   Increments quantity if already in cart, or pushes a new entry with qty 1.
   ========================================================================== */
function addToCart(foodId) {

    const targetId = Number(foodId);

    const food = foodItems.find(item =>
        Number(item.food_id) === targetId
    );

    if (!food) return;

    const existing = cart.find(item =>
        Number(item.food_id) === targetId
    );

    if (existing) {

        existing.quantity++;

    } else {

        // Copy food fields with normalized numeric id/price so foodItems stays untouched
        cart.push({
            ...food,
            food_id: Number(food.food_id),
            price: Number(food.price),
            quantity: 1
        });

    }

    updateCart();

}

/* ==========================================================================
   DISPLAY CART ITEMS
   Renders the cart drawer list (#cart-items) or an empty-cart message.
   ========================================================================== */
function displayCart() {

    const cartContainer = document.getElementById("cart-items");

    cartContainer.innerHTML = "";

    if (cart.length === 0) {

        const emptyMsg = document.createElement("p");
        emptyMsg.className = "empty-cart";
        emptyMsg.textContent = "Your cart is empty.";
        cartContainer.appendChild(emptyMsg);
        return;

    }

    cart.forEach(item => {

        const row = document.createElement("div");
        row.className = "cart-item";

        const details = document.createElement("div");

        const title = document.createElement("h4");
        title.textContent = item.food_name || item.name || "";

        const price = document.createElement("p");
        price.textContent =
            "Rs. " + (Number(item.price) * item.quantity).toLocaleString("en-LK");

        details.append(title, price);

        const controls = document.createElement("div");
        controls.className = "quantity-controls";

        const minusBtn = document.createElement("button");
        minusBtn.type = "button";
        minusBtn.textContent = "-";
        minusBtn.addEventListener("click", () => {
            changeQuantity(item.food_id, -1);
        });

        const qty = document.createElement("span");
        qty.textContent = String(item.quantity);

        const plusBtn = document.createElement("button");
        plusBtn.type = "button";
        plusBtn.textContent = "+";
        plusBtn.addEventListener("click", () => {
            changeQuantity(item.food_id, 1);
        });

        controls.append(minusBtn, qty, plusBtn);
        row.append(details, controls);
        cartContainer.appendChild(row);

    });

}

/* ==========================================================================
   CHANGE FOOD QUANTITY
   Adjusts an item's quantity by `amount` and removes it if quantity <= 0.
   ========================================================================== */
function changeQuantity(foodId, amount) {

    const targetId = Number(foodId);

    const item = cart.find(entry =>
        Number(entry.food_id) === targetId
    );

    if (!item) return;

    item.quantity += amount;

    // Remove item from cart once quantity reaches zero or below
    if (item.quantity <= 0) {

        cart = cart.filter(entry =>
            Number(entry.food_id) !== targetId
        );

    }

    updateCart();

}

/* ==========================================================================
   UPDATE CART TOTAL AND COUNTER
   Re-renders cart rows and syncs #cart-total and #cart-count in the DOM.
   ========================================================================== */
function updateCart() {

    displayCart();

    const total = cart.reduce((sum, item) => {

        return sum + (Number(item.price) * item.quantity);

    }, 0);

    const count = cart.reduce((sum, item) => {

        return sum + item.quantity;

    }, 0);

    const totalEl = document.getElementById("cart-total");
    if (totalEl) {
        totalEl.textContent =
            "Rs. " + total.toLocaleString("en-LK", {
                minimumFractionDigits: 2
            });
    }

    const countEl = document.getElementById("cart-count");
    if (countEl) {
        countEl.textContent = count;
    }

}

/* ==========================================================================
   OPEN AND CLOSE CART DRAWER
   Toggles the .show class styled in cartstyle.css on the panel and overlay.
   ========================================================================== */
function toggleCart() {

    document.getElementById("cart-panel")
        .classList.toggle("show");

    document.getElementById("cart-overlay")
        .classList.toggle("show");

}

/* ==========================================================================
   CHECKOUT ACTION
   Guards against empty cart checkout until order submission route is added.
   ========================================================================== */
const checkoutBtn = document.querySelector(".checkout-btn");
if (checkoutBtn) {
    checkoutBtn.addEventListener("click", () => {
        if (cart.length === 0) {
            alert("Your cart is empty.");
            return;
        }
        alert("Order total: " + document.getElementById("cart-total").textContent);
    });
}

/* ==========================================================================
   INITIALIZE MENU ON LOAD
   ========================================================================== */
loadFood();
updateCart();
