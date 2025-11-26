<?php
const DB_HOST = "localhost";    // DB Server IP Addres
const DB_NAME = "pos";          // Database / Schema Name
const DB_USER = "ppkpipos";     // Database User
const DB_PASS = "ppkpipos";     // Database Password

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}