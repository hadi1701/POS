<?php
if(!isset($_SESSION)){
    session_start();
}

$site_root = $_SESSION["site_root"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase</title>
    <script>
        const base_URL = "<?= $site_root ?>";
    </script> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
        <div class="row mt-4">
             <div class="input-group-prepend col-1 rounded-0">
                <div class="input-group-text">Period</div>
            </div>
            <input class="form-control" type="text" name="purchase_period" id="purchase_period">
        </div>
        
        <div class="row">
            <div class="col-4 mt-4">
                <div class="flex-frow-1">
                    <div id="purchase-header"></div>
                    <div class="mt-auto mb-4">
                        <a href="<?= $site_root ?>/module/crud/formPurchase.php" class="btn btn-primary me-2" id="btn-addPurchase">New</a>
                        <!-- <button class="btn btn-primary me-2" id="btn-addPurchase" >New</button> -->
                        <button class="btn btn-warning me-2" id="btn-editPurchase" data-bs-toggle="modal" data-bs-target="#modalWindow">Edit</button>
                        <button class="btn btn-danger me-2" id="btn-deletePurchase" data-bs-toggle="modal" data-bs-target="#modalWindow">Delete</button>
                    </div>
                </div>
            </div>
            <div class="col-8 mt-4">
                <div id="purchase-detail"></div>
            </div>
        </div>
    </div>
    

    <div class="modal fade" id="modalWindow" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Purchase</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formPurchase">
                    <input hidden name="purchase-id" id="purchase-id">
                    <div class="input-group">
                        <div class="input-group">
                            <div class="input-group-prepend col-2 rounded-0">
                                <div class="input-group-text">Supplier Name</div>   
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-group-prepend col-2 rounded-0">
                                <div class="input-group-text">Purchase Order</div>   
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <div class="input-group-prepend col-2 rounded-0">
                                <div class="input-group-text">Amount</div>   
                            </div>
                        </div>
                        <div class="input-group">
                            <div class="input-group-prepend col-2 rounded-0">
                                <div class="input-group-text">Date</div>   
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btn-submit">Save changes</button>
            </div>
            </div>
        </div>
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script src="<?= $site_root ?>/module/js/setPurchase.js"></script>
    
</body>
</html>