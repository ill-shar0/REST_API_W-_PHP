<?php

class Database {
    private $host = "localhost";
    private $db_name = "youtube";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password, $options);
        } catch (PDOException $exception) {
            error_log("[Database] Error en la conexión: " . $exception->getMessage());
            // In development you may want to see the error; for production, don't echo DB details.
            echo "Error en la conexión. Revisa los logs.";
        }

        return $this->conn;
    }
}
