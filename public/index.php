<?php
if (isset($_SESSION)) {
    session_destroy();
    session_regenerate_id(true);
}
session_start();
require_once "bootstrap.php";
require_once $_SESSION["dir_root"] . "/module/dbconnect.php";
$site_root = $_SESSION["site_root"];

$stmt = db()->prepare("SELECT * FROM product");
$stmt->execute();
$row = $stmt->fetchAll(db()::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <!-- BRAND -->
            <a class="navbar-brand" href="index.php">POINT OF SALES</a>

            <!-- TOGGLER (HAMBURGER) UNTUK MOBILE -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarPOS" aria-controls="navbarPOS" aria-expanded="false" 
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navbarPOS">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-white" href="product.php">Product</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="purchase.php">Purchase</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="sales.php">Sales</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#">Inventory</a></li>
                </ul>
            </div>
            <a href="login.php" class="btn btn-primary">Login</a>
        </div>
    </nav>

    <div class="card-group">
        <?php foreach ($row as $key) : ?>
            <div class="col-12 col-sm-4 col-md-2 my-3">
                <div class="card h-100 mx-2">
                    <div class="row justify-content-center">
                        <div class="d-flex aligns-item-center" style="height: 300px; max-height: 300px;">
                            <img class="card-img object-fit-content img-fluid" style="max-height: 100%" src="<?= $site_root ?>/img/<?= $key["product_foto"] ?>">
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?= $key["product_name"] ?></p>
                    </div>
                </div>
            </div>
            
        <?php endforeach; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
        crossorigin="anonymous"></script>
</body>
</html>
