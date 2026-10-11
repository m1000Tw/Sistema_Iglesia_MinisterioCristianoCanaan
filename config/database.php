<?php

class Database
{
    private string $host = 'localhost';
    private string $dbname = 'iglesia_db';
    private string $username = 'root';
    private string $password = '';

    public function conectar(): PDO
    {
        try {
            $conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conexion->exec("SET time_zone = '-06:00'");
            return $conexion;

        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }
}