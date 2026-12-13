<?php

class Database {

    private $server = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "food_ordering";

    // Create database connection
    public function connect() {

        $conn = new mysqli(
            $this->server,
            $this->username,
            $this->password,
            $this->database
        );

        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Database connection failed");
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }
}
