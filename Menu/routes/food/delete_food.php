<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../../function/food_functions.php";

try {

    // Only allow POST requests
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        throw new Exception("Invalid request method");
    }

    // Get food ID
    $id = $_POST["food_id"] ?? "";

    // Validate food ID
    if (filter_var($id, FILTER_VALIDATE_INT) === false || $id <= 0) {
        throw new Exception("Invalid food ID");
    }

    // Create Food object
    $food = new Food();

    // Remove food item (soft delete)
    $food->deleteFood((int)$id);

    echo json_encode([
        "success" => true,
        "message" => "Food item removed successfully!"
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
