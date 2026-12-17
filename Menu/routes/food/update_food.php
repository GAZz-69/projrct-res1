<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../../function/food_functions.php";

try {

    // Only allow POST requests
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        throw new Exception("Invalid request method");
    }

    // Get submitted values
    $id = $_POST["food_id"] ?? "";
    $name = trim($_POST["food_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";
    $category = $_POST["category_id"] ?? "";
    $image = trim($_POST["image"] ?? "");

    // Validate food ID
    if (filter_var($id, FILTER_VALIDATE_INT) === false || $id <= 0) {
        throw new Exception("Invalid food ID");
    }

    // Validate food name
    if ($name === "") {
        throw new Exception("Food name is required");
    }

    // Validate price
    if (!is_numeric($price) || $price <= 0) {
        throw new Exception("Enter a valid price");
    }

    // Validate category
    if (filter_var($category, FILTER_VALIDATE_INT) === false || $category <= 0) {
        throw new Exception("Select a valid category");
    }

    // Create Food object
    $food = new Food();

    // Update food item
    $food->updateFood(
        (int)$id,
        $name,
        $description,
        $price,
        (int)$category,
        $image
    );

    echo json_encode([
        "success" => true,
        "message" => "Food item updated successfully!"
    ]);

} catch (Exception $e) {

    if (http_response_code() < 400) {
        http_response_code(400);
    }

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>
