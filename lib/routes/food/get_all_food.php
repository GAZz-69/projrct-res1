<?php

header("Content-Type: application/json");

// Include the Food class
require_once __DIR__ . "/../../function/food_functions.php";

try {

    // Create Food object
    $food = new Food();

    // Retrieve all food items
    $result = $food->getAllFood();

    // Create an empty array
    $foodItems = [];

    // Convert database results into an array
    while ($row = $result->fetch_assoc()) {

        $foodItems[] = $row;
    }

    // Return JSON response
    echo json_encode($foodItems);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>
