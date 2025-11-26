<?php
if(!isset($_SESSION)){
    session_start();
}

require_once $_SESSION["dir_root"] . '/module/dbconnect.php';
$site_root = $_SESSION["site_root"];

$stmt = db()->prepare('SELECT * FROM category');
$stmt -> execute();
$rowCategory = $stmt->fetchAll(db()::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCT</title>
    <script>
        const base_URL = "<?= $site_root ?>";
    </script> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        tr.hoverable:hover td {
            background-color: greenyellow !important;
            cursor: pointer;
        }
        tr.selected td {
            background-color: blueviolet !important;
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
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <div class="col-4">
                <table class="table" id="table-category">
                    <thead>
                        <th>Category</th>
                    </thead>
                    <tbody>
                        <?php foreach ($rowCategory as $key) : ?>
                            <tr class="hoverable" data-id="<?= $key['id']?>" data-category="<?= $key['category_name']?>">
                                <td><?= $key["category_name"]?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="col-8">
                <div class="row">
                    <select name="category" id="category" class="w-25">
                        <option value="">Select Category</option>
                        <?php
                        $stmt = db()->prepare("SELECT * FROM category ORDER BY category_name");
                        $stmt->execute();
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $row['id'] . "'>" . $row['category_name'] . "</option>";
                        }
                        $stmt->closeCursor();
                        ?>
                    </select>

                    <table class="table table-responsive" id="table-product">
                        <thead>
                            <th>PRODUCT</th>
                            <th>UOM</th>
                        </thead>
                        <tbody>
                            <?php
                                $categoryId = 0;
                                $seqNo = 0;
                                $firstRow = true;
                                $sql = "SELECT product.*, category.category_name, uom.uom_name FROM pos.product LEFT JOIN category on product.category_id = category.id LEFT JOIN uom on product.uom_id = uom.id ORDER BY category_name;";
                                $stmt = db()->prepare($sql);
                                $stmt->execute();
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    if ($categoryId !== $row["category_id"]) {
                                        echo "<tr><td class='" . ($firstRow ? "" : "pt-4") . "'>Category: " . $row["category_name"] . "</td></tr>";
                                        $categoryId = $row["category_id"]; 
                                        $firstRow = false;
                                        $seqNo = 0;
                                    }
                                    $seqNo++;
                                    echo "<tr class='hoverable' data-id='" . $row['id'] . "' data-name='" . $row['product_name'] . "' data-uom='" . $row['uom_id'] . "' data-category='" . $row['category_id'] . "'>";
                                    echo "<td>" . $seqNo . " " . $row["product_name"] . "</td>";
                                    echo "<td>" . $row["uom_name"] . "</td>";
                                    echo "<td><img src='"  . $site_root . "/img/" . $row["product_foto"] . "' style= 'width: 100px; max-height: 100%;' class='object-fit-content-img-fluid'></td>";
                                    echo "</tr>";
                                }
                                $stmt->closeCursor();
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col d-flex justify-content-center gap-3">
                        <button class="btn btn-primary" id="btn-addProduct" data-bs-toggle="modal" data-bs-target="#modalWindow">New Product</button>
                        <button class="btn btn-warning" id="btn-editProduct" data-bs-toggle="modal" data-bs-target="#modalWindow">Edit Product</button>
                        <button class="btn btn-danger" id="btn-deleteProduct" data-bs-toggle="modal" data-bs-target="#modalWindow">Delete Product</button>
                    </div>
                </div>
                <div class="row">
                    <div id="tbl-product"></div>            
                </div>    
            </div>
        </div>
    </div>

    <!-- Modal Window -->
     <div class="modal fade" id="modalWindow" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>PRODUCT</h4>
                </div>
                <div class="modal-body">
                    <form id="formProduct">
                            <input hidden name="product-id" id="product-id">
                            <div class="input-group">
                                <div class="input-group-prepend col-2 rounded-0">
                                    <div class="input-group-text">Category</div>
                                </div>
                                <select name="product-category" id="product-category" class="w-25">
                                    <option value="">Category</option>
                                        <?php
                                        $stmt = db()->prepare("SELECT * FROM category ORDER BY category_name");
                                        $stmt->execute();
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='" . $row['id'] . "'>" . $row['category_name'] . "</option>";
                                        }
                                        $stmt->closeCursor();
                                        ?>
                                </select> <br>
                            </div>
                        
                            <div class="input-group">
                                <div class="input-group-prepend col-2 rounded-0">
                                    <div class="input-group-text">Product</div>
                                </div>
                                
                                <input class="form-control" type="text" name="product-name" id="product-name">
                            </div>

                            <div class="input-group">
                                <div class="input-group-prepend col-2 rounded-0">
                                        <div class="input-group-text">UOM</div>
                                </div>
                                <select name="product-uom" id="product-uom">
                                        <option value="">UOM</option>
                                        <?php
                                        $stmt = db()->prepare("SELECT * FROM uom ORDER BY uom_name");
                                        $stmt->execute();
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['uom_name']) . "</option>";
                                        }
                                        $stmt->closeCursor();
                                        ?>
                                </select>
                            </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-submit">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
     </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="<?= $site_root ?>/module/js/setProduct.js"></script>
</body>
</html>