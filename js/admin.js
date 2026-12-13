const FOOD_API = "../lib/routes/food/";

// Load all food items
async function loadAdminFood() {

    try {

        const response = await fetch(FOOD_API + "get_all_food.php");

        const foods = await response.json();

        if (!response.ok || !Array.isArray(foods)) {
            throw new Error("Failed to load food items");
        }

        displayAdminFood(foods);

    } catch (error) {

        console.error(error);

        document.getElementById("table-message").textContent =
            "Unable to load food items.";

    }
}


// Display food items inside the table
function displayAdminFood(foods) {

    const tableBody = document.getElementById("food-table-body");

    tableBody.replaceChildren();

    if (foods.length === 0) {

        const row = document.createElement("tr");
        const cell = document.createElement("td");

        cell.colSpan = 6;
        cell.textContent = "No food items found.";

        row.appendChild(cell);
        tableBody.appendChild(row);

        return;
    }

    foods.forEach(food => {

        const row = document.createElement("tr");

        const id = document.createElement("td");
        id.textContent = food.food_id;

        const name = document.createElement("td");
        name.textContent = food.food_name;

        const category = document.createElement("td");
        category.textContent = food.category_name;

        const price = document.createElement("td");
        price.textContent = "LKR " + Number(food.price).toFixed(2);

        const status = document.createElement("td");

        const statusBadge = document.createElement("span");

        if (Number(food.availability) === 1) {

            statusBadge.textContent = "Available";
            statusBadge.className = "available";

        } else {

            statusBadge.textContent = "Unavailable";
            statusBadge.className = "unavailable";

        }

        status.appendChild(statusBadge);

        const actions = document.createElement("td");

        // Edit button
        const editButton = document.createElement("button");

        editButton.textContent = "Edit";
        editButton.className = "edit-btn";

        editButton.addEventListener("click", () => {
            editFood(food);
        });

        // Remove button
        const deleteButton = document.createElement("button");

        deleteButton.textContent = "Remove";
        deleteButton.className = "delete-btn";

        deleteButton.disabled = Number(food.availability) === 0;

        deleteButton.addEventListener("click", () => {
            deleteFood(food.food_id);
        });

        actions.append(editButton, deleteButton);

        row.append(id, name, category, price, status, actions);

        tableBody.appendChild(row);

    });

}


function editFood(food) {

    // Fill the form with existing food details
    document.getElementById("food_id").value = food.food_id;
    document.getElementById("food_name").value = food.food_name;
    document.getElementById("description").value = food.description;
    document.getElementById("price").value = food.price;
    document.getElementById("category_id").value = food.category_id;
    document.getElementById("image").value = food.image || "";

    // Change form heading
    document.getElementById("form-title").textContent = "Edit Food";

    // Change button text
    document.getElementById("submit-btn").textContent = "Update Food";

    // Show cancel button
    document.getElementById("cancel-btn").hidden = false;

    // Clear previous message
    document.getElementById("form-message").textContent = "";

    // Scroll to the form
    document.getElementById("food-form").scrollIntoView({
        behavior: "smooth",
        block: "center"
    });
}


async function deleteFood(foodId) {

    // Ask for confirmation
    const confirmDelete = confirm(
        "Are you sure you want to remove this food item?"
    );

    // Stop if the admin cancels
    if (!confirmDelete) {
        return;
    }

    // Prepare form data
    const formData = new FormData();

    formData.append("food_id", foodId);

    try {

        // Send request to PHP
        const response = await fetch(
            FOOD_API + "delete_food.php",
            {
                method: "POST",
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Failed to remove food");
        }

        // Show success message
        document.getElementById("table-message").textContent =
            result.message;

        // Refresh food table
        await loadAdminFood();

    } catch (error) {

        console.error(error);

        document.getElementById("table-message").textContent =
            error.message;
    }
}




// Load categories into dropdown
async function loadCategories() {

    try {

        const response = await fetch(FOOD_API + "get_categories.php");

        const categories = await response.json();

        if (!response.ok || !Array.isArray(categories)) {
            throw new Error("Failed to load categories");
        }

        const select = document.getElementById("category_id");

        categories.forEach(category => {

            const option = document.createElement("option");

            option.value = category.category_id;
            option.textContent = category.category_name;

            select.appendChild(option);

        });

    } catch (error) {

        console.error(error);

        document.getElementById("form-message").textContent =
            "Unable to load categories.";

    }

}


// Handle food form submission

document.getElementById("food-form").addEventListener("submit", async function(event) {

    event.preventDefault();

    const form = this;
    const formData = new FormData(form);

    // Check whether we are adding or updating
    const foodId = document.getElementById("food_id").value;

    const url = foodId
        ? FOOD_API + "update_food.php"
        : FOOD_API + "add_food.php";

    try {

        const response = await fetch(url, {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Operation failed");
        }

        document.getElementById("form-message").textContent =
            result.message;

        // Reset form after success
        resetFoodForm();

        // Refresh food table
        await loadAdminFood();

    } catch (error) {

        console.error(error);

        document.getElementById("form-message").textContent =
            error.message;
    }

});


function resetFoodForm() {

    document.getElementById("food-form").reset();

    // Clear hidden food ID
    document.getElementById("food_id").value = "";

    // Restore original heading and button
    document.getElementById("form-title").textContent = "Add New Food";
    document.getElementById("submit-btn").textContent = "Add Food";

    // Hide cancel button
    document.getElementById("cancel-btn").hidden = true;
}

// Cancel Edit button
document.getElementById("cancel-btn").addEventListener("click", function() {

    // Reset form to Add Food mode
    resetFoodForm();

    // Clear previous message
    document.getElementById("form-message").textContent = "";

});



// Start dashboard
async function initializeAdmin() {

    await loadCategories();

    await loadAdminFood();

}

initializeAdmin();
