<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../../function/food_functions.php";

try {

    // Create Food object
    $food = new Food();

    // Get food items
    $result = $food->getFood();

    // Create an array
    $foodList = [];

    // Convert database results into an array with numeric id and price
    while ($row = $result->fetch_assoc()) {
        $row["food_id"] = (int) $row["food_id"];
        $row["price"] = (float) $row["price"];
        $foodList[] = $row;
    }

    // Return JSON data
    echo json_encode($foodList);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to retrieve food items"
    ]);

}
