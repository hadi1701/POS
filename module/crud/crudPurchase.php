<?php
if (!isset($_SESSION)) session_start();
require_once $_SESSION["dir_root"] . '/module/dbconnect.php';

$action = htmlspecialchars(filter_input(INPUT_POST, "action"));
$periodDate = $_POST["periodDate"] ?? null;
date_default_timezone_set(("Asia/Jakarta"));
$purchase_id = filter_input(INPUT_POST, "purchaseId");
// $formData = $_POST['purchaseData'];
// parse_str($formData, $purchaseData);
// $sanitizedData = [];
// foreach ($purchaseData as $key => $value) {
//     $sanitizedData[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');


switch ($action) {
    case "create":
        $result = createData();
        break;
    case "read":
        $result = readData($periodDate);
        break;
    case "detail":
        $result = detailData($purchase_id);
        break;
    case "update":
        $result = updateData();
        break;
    case "delete":
        $result = deleteData();
        break;
};

echo json_encode($result);
die();

function createData(){
    // $sql = "INSERT INTO view_purchase (supplier_name, purchase_date) VALUES (:supplier_name, :purchase_date)";
    // $stmt = db() -> prepare($sql);
    // $stmt ->bindParam(":supplier_name", $sanitizedData["supplier-name"]);
    // $stmt ->bindParam(":purchase_date", $sanitizedData["purchase-date"]);

    // $stmt->execute();
    // $stmt ->closeCursor();
    // return ["response" => 1, "data" => "Data Berhasil Ditambahkan"];
}

function readData($periodDate){
    $sql = "SELECT * FROM view_purchase WHERE purchase_date BETWEEN :startDate AND :endDate ORDER BY purchase_date, purchase_order";
    $stmt = db() -> prepare($sql);
    $stmt->bindParam(":startDate", $periodDate[0]);
    $stmt->bindParam(":endDate", $periodDate[1]);
    $stmt->execute();
    $row = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return ["response" => 1, "data" => $row];
}

function detailData($purchase_id){
    $sql = "SELECT pd.*, product.product_name FROM purchase_detail AS pd LEFT JOIN product ON pd.product_id = product.id WHERE pd.purchase_id = :purchaseId";
    $stmt = db()->prepare($sql);
    $stmt->bindParam(":purchaseId", $purchase_id);
    $stmt->execute();
    $row = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return ["response" => 1, "data" => $row];
}