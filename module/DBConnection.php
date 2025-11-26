<?php

class DBConnection 
{
    private $host = "localhost";
    private $dbname = "pos";
    private $username = "ppkpipos";
    private $password = "ppkpipos";
    private $conn;

    public function __construct() //crud akan otomatis ketika pertama kali dijalankan
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die(json_encode(["error" => "Koneksi Database Gagal: " . $e->getMessage()]));
        }
    }

    public function getConnection()
    {
        return $this->conn;
    } 
}
