<?php
if(!isset($_SESSION)) session_start();
$site_root = $_SESSION["site_root"];
require_once $_SESSION["dir_root"] . '/module/dbconnect.php';

$productList = db()->query("SELECT * FROM product")->fetchAll(PDO::FETCH_ASSOC);
$uomList = db()->query("SELECT * FROM uom")->fetchAll(PDO::FETCH_ASSOC);
$customerList = db()->query("SELECT * FROM customer")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales</title>
    <script>
        const base_URL = "<?= $site_root ?>";
        const productData = <?= json_encode($productList) ?>;
        const uomData = <?= json_encode($uomList) ?>;
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .grid {
            display: grid;
            grid-template-columns: 200px 200px 100px 100px 200px 50px;
        }
    </style>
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

    <div class="container-fluid">
        <div class="card shadow p-4 m-4">
            <form id="salesForm" method="post" enctype="multipart/form-data">
                <fieldset id="header">
                    <div class="row">
                        <div class="col-1">Tanggal</div>
                        <div class="col-1"><input type="text" name="sales-date" id="sales-date"></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-1">Pilih Pelanggan</div>
                        <div class="col-2">
                            <select name="customer" id="customer" class="form-select">
                                <option value="">Pilih Pelanggan</option>
                                    <?php foreach ($customerList as $cust): ?>
                                        <option value="<?= $cust["id"] ?>">
                                            <?= $cust["customer_name"] ?>
                                        </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <fieldset id="detail">
                    <div class="grid mt-4">
                        <div class="col">Produk</div>
                        <div class="col text-end pe-4">Harga</div>
                        <div class="col text-end pe-4">Jumlah</div>
                        <div class="col">UOM</div>
                        <div class="col text-end pe-4">Total</div>
                    </div>
                </fieldset>

                <div class="summary mt-4">
                    <div class="row mb-2">
                        <div class="col-4 text-end">Total Penjualan</div>
                        <div class="col-1 text-end"><span id="sales-total"></span></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-end">Diskon %</div>
                        <div class="col-1 text-end"><input type="number" name="discount-percent" id="discount-percent"></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-end">Diskon Rp</div>
                        <div class="col-1 text-end"><span id="discount-value"></span></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-end">Pajak 10%</div>
                        <div class="col-1 text-end"><span id="tax-value"></span></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-end">Penjualan</div>
                        <div class="col-1 text-end"><span id="grand-total"></span></div>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-danger" id="btn-print">Cetak</button>
                    <button id="btn-save" class="btn btn-primary">Simpan</button>
                    <button id="btn-cancel" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= $site_root ?>/module/js/setSales.js"></script>
</body>
</html>