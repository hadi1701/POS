<?php
if (!isset($_SESSION)) session_start();
require_once $_SESSION["dir_root"] . '/module/dbconnect.php';

$action = htmlspecialchars(filter_input(INPUT_POST, "action"));
// $category = htmlspecialchars(filter_input(INPUT_POST, "category"));
$category = filter_input(INPUT_POST, "category", FILTER_SANITIZE_NUMBER_INT);

$formData = $_POST['productData'];
parse_str($formData, $productData);
$sanitizedData = [];
foreach ($productData as $key => $value) {
    $sanitizedData[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

switch ($action) {
    case "create":
        $result = createData($sanitizedData);
        break;
    case "read":
        $result = readData($category);
        break;
    case "update":
        $result = updateData($sanitizedData);
        break;
    case "delete":
        $result = deleteData();
        break;
};

echo json_encode($result);
die();

function createData($sanitizedData)
{
    $sql = "INSERT INTO product (product_name, category_id, uom_id) VALUES (:product_name, :category_id, :uom_id)";
    $stmt = db() -> prepare($sql);
    $stmt ->bindParam(":product_name", $sanitizedData["product-name"]);
    $stmt ->bindParam(":category_id", $sanitizedData["product-category"]);
    $stmt ->bindParam(":uom_id",$sanitizedData["product-uom"]);

    $stmt->execute();
    $stmt ->closeCursor();
    return ["response" => 1, "data" => "Data Berhasil Ditambahkan"];
}

function readData($categoryId)
{
    $sql = "SELECT product.*, category.category_name FROM pos.product LEFT JOIN category on product.category_id = category.id WHERE product.category_id = :categoryId ORDER BY category_name;";
    $stmt = db()->prepare($sql);
    $stmt ->bindParam(":categoryId", $categoryId);
    $stmt->execute();
    $row = $stmt ->fetchAll(PDO::FETCH_ASSOC);
    $stmt ->closeCursor();
    return ["response" => 1, "data" => $row];
}

function updateData($sanitizedData) {
    $sql = "UPDATE product SET product_name = :product_name, category_id = :category_id, uom_id = :uom_id WHERE id= :id;";
    $stmt = db() -> prepare($sql);
    $stmt ->bindParam(":product_name", $sanitizedData["product-name"]);
    $stmt ->bindParam(":category_id", $sanitizedData["product-category"]);
    $stmt ->bindParam(":uom_id",$sanitizedData["product-uom"]);
    $stmt ->bindParam(":id", $sanitizedData["product-id"]);
    $stmt->execute();
    $stmt ->closeCursor();
    return ["response" => 1, "data" => null];
}

function deleteData(){
    
}