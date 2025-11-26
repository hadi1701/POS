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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="container mt-5 d-flex justify-content-center">
        <div class="card p-4 shadow" 
        style="
        max-width: 500px;
        width: 100%"
        >
        <h2 class="my-3">Add Purchase</h2>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon2">Supplier</span>
                    <input type="text" class="form-control" placeholder="Supplier Name" aria-label="Supplier Name" aria-describedby="basic-addon2">
                    
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon3">Purchase Order</span>
                    <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">Amount</span>
                    <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
                    <span class="input-group-text">.00</span>
                </div>
                
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">Date</span>
                    <input type="date" class="form-control" id="date" name="date" aria-describedby="basic-addon1">
                </div>

                <button class="btn btn-primary w-100">Add Purchase</button>
            
        </div>        
    </div>
    
    <!-- modalWindow -->
    <div class="modal fade" id="modalWindow" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Purchase</h4>
                </div>
                <div class="modal-body">
                    <form id="formPurchase">
                            <input hidden name="purchase-id" id="purchase-id">
                            <div class="input-group">

                                <div class="input-group">
                                    <div class="input-group-prepend col-2 rounded-0">
                                        <div class="input-group-text">Date</div>
                                    </div>
                                    
                                    <input class="form-control" type="text" name="purchase-date" id="purchase-date">
                                </div>
                                <div class="input-group">
                                    <div class="input-group-prepend col-2 rounded-0">
                                        <div class="input-group-text">Supplier</div>
                                    </div>
                                    
                                    <input class="form-control" type="text" name="supplier-name" id="supplier-name">
                                </div>
                                <div class="input-group-prepend col-2 rounded-0">
                                    <div class="input-group-text">Purchase Order</div>
                                </div>
                                <select name="purchase-order" id="purchase-order" class="w-25">
                                    <option value="">Purchase Order</option>
                                        <?php
                                        $stmt = db()->prepare("SELECT * FROM view_purchase ORDER BY purchase_order");
                                        $stmt->execute();
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='" . $row['id'] . "'>" . $row['purchase_order'] . "</option>";
                                        }
                                        $stmt->closeCursor();
                                        ?>
                                </select> <br>
                            </div>

                            <div class="input-group">
                                <div class="input-group-prepend col-2 rounded-0">
                                        <div class="input-group-text">Amount</div>
                                </div>

                                <input class="form-control" type="text" name="total-purchase" id="total-purchase">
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
</body>
</html>