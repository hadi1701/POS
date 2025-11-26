<?php
if (!isset($_SESSION)) session_start();
require_once $_SESSION["dir_root"] . '/module/dbconnect.php';

$action = $_POST['action'] ?? '';

if ($action === "register") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo json_encode(["response" => 0, "data" => "Field Kosong"]);
        exit;
    }

    $stmt = db()->prepare("INSERT INTO daftar_nama (username, password) VALUES (:username, :password)");
    $success = $stmt->execute([
        ":username" => $username,
        ":password" => password_hash($password, PASSWORD_DEFAULT)
    ]);

    if ($success) {
        echo json_encode(["response" => 1, "data" => "Registrasi Berhasil"]);
    } else {
        echo json_encode(["response" => 0, "data" => "Registrasi Gagal Disimpan di Database"]);
    }
}
