<?php

class Connexion
{
    private $host = "localhost";
    private $db = "bibliotech";
    private $username = "root";
    private $password = "1234";

    protected function connectDB()
    {
        try {
            $pdo = new PDO("mysql:host=$this->host;dbname=$this->db;charset=utf8mb4", $this->username,$this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            die("Database connection failed .");

        }
    }


}
