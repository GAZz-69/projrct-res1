<?php
// Admin food management page
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Food | Tasty Table</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

<div class="admin-page">

    <!-- Dashboard Header -->
    <header class="admin-header">

        <div>
            <p class="admin-subtitle">TASTY TABLE ADMINISTRATION</p>
            <h1>Food Management</h1>
            <p>Manage your restaurant menu and food availability.</p>
        </div>

        <a href="../index.php" class="back-btn">
            View Customer Menu
        </a>

    </header>


    <main class="admin-container">

        <!-- Food Form -->
        <section class="admin-card">

            <div class="card-heading">
                <h2 id="form-title">Add New Food</h2>
                <p>Enter the details of your food item.</p>
            </div>

            <form id="food-form">

                <!-- Hidden ID for editing -->
                <input type="hidden" name="food_id" id="food_id">

                <div class="form-group">
                    <label for="food_name">Food Name</label>
                    <input
                        type="text"
                        name="food_name"
                        id="food_name"
                        placeholder="Enter food name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea
                        name="description"
                        id="description"
                        placeholder="Enter food description"
                        rows="3"
                    ></textarea>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="price">Price (LKR)</label>
                        <input
                            type="number"
                            name="price"
                            id="price"
                            min="0.01"
                            step="0.01"
                            placeholder="850.00"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select
                            name="category_id"
                            id="category_id"
                            required
                        >
                            <option value="">Select Category</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label for="image">Image URL</label>
                    <input
                        type="text"
                        name="image"
                        id="image"
                        placeholder="Enter image URL"
                    >
                </div>

                <div class="form-actions">

                    <button type="submit" id="submit-btn" class="primary-btn">
                        Add Food
                    </button>

                    <button
                        type="button"
                        id="cancel-btn"
                        class="cancel-btn"
                        hidden
                    >
                        Cancel Edit
                    </button>

                </div>

                <p id="form-message"></p>

            </form>

        </section>


        <!-- Food Table -->
        <section class="admin-card food-table-card">

            <div class="card-heading">
                <h2>Food Items</h2>
                <p>View and manage all restaurant food items.</p>
            </div>

            <div class="table-responsive">

                <table class="food-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Food Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="food-table-body">

                        <tr>
                            <td colspan="6">Loading food items...</td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <p id="table-message"></p>

        </section>

    </main>

</div>


<script src="../js/admin.js"></script>

</body>
</html>
