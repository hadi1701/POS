<?php
if (!isset($_SESSION)) session_start();

spl_autoload_register(function ($class) {
    $baseDir = $_SESSION["dir_root"] . "/module/crud/";
    $file = $baseDir . $class . ".php";

    if (file_exists($file)) {
        require_once $file;
    }
});


// 1. auto sales#
// 2. print out invoice
// 3. cetak atau print itu di modal window
// 4. pekan depan make barcode untuk baca produk