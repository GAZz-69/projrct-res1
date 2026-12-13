<?php

require_once __DIR__ . "/f_db_conn.php";

class Food {

    private $conn;

    // Constructor: connect to the database
    public function __construct() {

        $db = new Database();

        $this->conn = $db->connect();
    }

    // 1. Get only available food items (Customer menu)
    public function getFood() {

        $sql = "SELECT
                    food_items.food_id,
                    food_items.food_name,
                    food_items.description,
                    food_items.price,
                    food_items.image,
                    categories.category_name

                FROM food_items

                INNER JOIN categories
                ON food_items.category_id = categories.category_id

                WHERE food_items.availability = 1";

        $result = $this->conn->query($sql);

        if ($result === false) {
            throw new Exception("Failed to query food items");
        }

        return $result;
    }


    // 2. Get ALL food items (Admin dashboard)
    public function getAllFood() {

        $sql = "SELECT
                    food_items.food_id,
                    food_items.food_name,
                    food_items.description,
                    food_items.price,
                    food_items.image,
                    food_items.availability,
                    food_items.category_id,
                    categories.category_name

                FROM food_items

                INNER JOIN categories
                ON food_items.category_id = categories.category_id

                ORDER BY food_items.food_id DESC";

        $result = $this->conn->query($sql);

        if ($result === false) {
            throw new Exception("Failed to retrieve food items");
        }

        return $result;
    }


    // 3. Add a new food item
    public function addFood($name, $description, $price, $category, $image) {

        $sql = "INSERT INTO food_items
                (food_name, description, price, category_id, image)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Failed to prepare food insert");
        }

        $stmt->bind_param(
            "ssdis",
            $name,
            $description,
            $price,
            $category,
            $image
        );

        if (!$stmt->execute()) {
            throw new Exception("Failed to add food item");
        }

        return true;
    }


    // 4. Update an existing food item
    public function updateFood($id, $name, $description, $price, $category, $image) {

        $sql = "UPDATE food_items

                SET food_name = ?,
                    description = ?,
                    price = ?,
                    category_id = ?,
                    image = ?

                WHERE food_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Failed to prepare food update");
        }

        $stmt->bind_param(
            "ssdisi",
            $name,
            $description,
            $price,
            $category,
            $image,
            $id
        );

        if (!$stmt->execute()) {
            throw new Exception("Failed to update food item");
        }

        return true;
    }


    // 5. Remove food (Soft delete)
    public function deleteFood($id) {

        $sql = "UPDATE food_items
                SET availability = 0
                WHERE food_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Failed to prepare food removal");
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            throw new Exception("Failed to remove food item");
        }

        return true;
    }

}
?>
