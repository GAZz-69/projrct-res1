<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../../function/f_db_conn.php";

try {

    $db = new Database();
    $conn = $db->connect();

    $sql = "SELECT category_id, category_name
            FROM categories
            ORDER BY category_name";

    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Failed to retrieve categories");
    }

    $categories = [];

    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }

    echo json_encode($categories);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>
