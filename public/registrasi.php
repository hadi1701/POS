<?php

// require_once '\public\module\dbconnect.php';
$site_root = ["site_root"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script>
        const base_URL = "<?= $site_root ?>";
    </script> 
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

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
            <h2 align="center">Registrasi</h2>
            <form id="formRegistrasi">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Return Password</label>
                    <input type="password" name="password2" id="password2" class="form-control">
                </div>

                <div class="d-flex justify-content-center mb-2">
                    <button type="submit" class="btn btn-primary" id="btn-daftar">Daftar</button>
                </div>
                <div>
                    <p align="center">Silakan Klik untuk <a href="login.php">Login</a></p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $site_root ?>/module/js/setRegistrasi.js"></script>

</body>
</html>