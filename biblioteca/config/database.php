<?php
// conexion.php

class Database
{
    private $host = "127.0.0.1"; 
    private $port = "3306"; 
    private $db_name = "bdbiblioteca"; 
    private $username = "root"; 
    private $password = ""; 

    public function conectar() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("SET NAMES utf8");

        } catch(PDOException $e) {
            echo "Error conexión: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>