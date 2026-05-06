<?php
include 'showdata.php';
include 'connection.php';
$type = $_GET['report'];
$file_name = ".xls";

$mapping_filenames = [
    'supplier' => 'Supplier Report',
    'product' => 'Product Report'
];
$file_name = $mapping_filenames[$type] . '.xls';
header("Content-Disposition: attachment; filename=\"$file_name\"");
header("content-type: application/vnd.ms-excel");

if(isset($_SESSION['username'])){
$username = $_SESSION['username']; // user name from login page
}
else
{
    $username = 'guest';
}

if ($type === "product") {
    
    $product_data = $_SESSION['products'];

    $is_header = true;
    foreach ($product_data as $product) {
        // unset($product['stock']); to remove any column in excel.
        $product['created_by'] = $username;
        if ($is_header) {
            echo implode("\t", array_keys($product)) . "\n";
            $is_header = false;
        }
        // Escape each value properly for Excel/TSV/CSV

        array_walk($product, function (&$str) {
            $str = preg_replace("/\t/", "\\t", $str);
            $str = preg_replace("/\r?\n/", "\\n", $str);
            if (strstr($str, '"')) {
                $str = '"' . str_replace('"', '""', $str) . '"';
            }
        });
        echo implode("\t", $product) . "\n";
    }
}
if ($type === "supplier") {
    $supplier_data = $_SESSION['supplier'];
    $is_header = true;
    foreach ($supplier_data as $supplier) {
        $supplier['created_by'] = $username;
        if ($is_header) {
            echo implode("\t", array_keys($supplier)) . "\n";
            $is_header = false;
        }
        // Escape each value properly for Excel/TSV/CSV
        array_walk($supplier, function (&$str) {
            $str = preg_replace("/\t/", "\\t", $str);
            $str = preg_replace("/\r?\n/", "\\n", $str);
            if (strstr($str, '"')) {
                $str = '"' . str_replace('"', '""', $str) . '"';
            }
        });
        echo implode("\t", $supplier) . "\n";
    }
}
