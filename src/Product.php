<?php

class Product {
    private $conn;
    private $table_name = "productos";

    public $id;
    public $nombre;
    public $descripcion;
    public $precio;
    public $lastError;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear un nuevo producto
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nombre=:nombre, descripcion=:descripcion, precio=:precio";
        $stmt = $this->conn->prepare($query);

        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = htmlspecialchars(strip_tags($this->precio));

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":precio", $this->precio);

        if ($stmt->execute()) {
            return true;
        }
        $this->lastError = $stmt->errorInfo();
        error_log("[Product::create] " . print_r($this->lastError, true));
        return false;
    }

    // Obtener un nuevo producto
    public function read() {
        $query = "SELECT id, nombre, descripcion, precio FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Actualizar un producto existente
    public function update() {
        // Build dynamic SET clause depending on which fields are provided
        $fields = [];
        $params = [];

        $this->id = htmlspecialchars(strip_tags($this->id));

        if (!is_null($this->nombre)) {
            $this->nombre = htmlspecialchars(strip_tags($this->nombre));
            $fields[] = "nombre = :nombre";
            $params[':nombre'] = $this->nombre;
        }

        if (!is_null($this->descripcion)) {
            $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
            $fields[] = "descripcion = :descripcion";
            $params[':descripcion'] = $this->descripcion;
        }

        if (!is_null($this->precio)) {
            $this->precio = htmlspecialchars(strip_tags($this->precio));
            $fields[] = "precio = :precio";
            $params[':precio'] = $this->precio;
        }

        if (empty($fields)) {
            // Nothing to update
            return false;
        }

        $query = "UPDATE " . $this->table_name . " SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        foreach ($params as $pname => $pvalue) {
            $stmt->bindValue($pname, $pvalue);
        }

        $stmt->bindValue(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Eliminar un producto
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
