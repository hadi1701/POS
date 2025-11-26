<?php
if (!isset($_SESSION)) session_start();
require_once $_SESSION["dir_root"] . "/api/autoloader.php";

header("Content-Type: application/json");

try {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!is_array($data)) {
        throw new Exception("Body request tidak sesuai JSON");
    }

    $module = $data["module"] ?? "";
    $action = $data["action"] ?? "";

    if ($module === "" || $action === "") {
        throw new Exception("Parameter 'module' dan 'action' tidak tersedia.");
    }

    $className = "CRUD" . ucfirst($module);
    $classFile = $_SESSION["dir_root"] . "/module/crud/{$className}.php";

    if (!file_exists($classFile)) {
        throw new Exception("File class $className tidak ditemukan.");
    }

    require_once $classFile;

    if (!class_exists($className)) {
        throw new Exception("Class $className tidak ditemukan.");
    }
    
    $crud = new $className();
    if (!method_exists($crud, $action)) {
        throw new Exception("Method '$action' tidak ditemukan di class $className");
    }

    $reflection = new ReflectionMethod($crud, $action);
    $params = $reflection->getParameters();
    $args = [];

    foreach ($params as $param) {
        $name = $param->getName();
        if (isset($data[$name])) {
            $args[] = $data[$name];
        } else {
            $args[] = $param->isDefaultValueAvailable()
                ? $param->getDefaultValue() : null;
        }
    }

    $result = $reflection->invokeArgs($crud, $args);
    echo json_encode($result, JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
