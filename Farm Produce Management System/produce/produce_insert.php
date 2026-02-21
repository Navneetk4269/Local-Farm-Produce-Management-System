<?php
include __DIR__ . "/../includes/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

// sanitize inputs
$produce_id   = mysqli_real_escape_string($conn, trim($_POST['produce_id']));
$produce_name = mysqli_real_escape_string($conn, trim($_POST['produce_name']));
$farmer_id    = mysqli_real_escape_string($conn, trim($_POST['farmer_id']));
$harvest_date = !empty($_POST['harvest_date']) ? mysqli_real_escape_string($conn, $_POST['harvest_date']) : NULL;
$expiry_date  = !empty($_POST['expiry_date']) ? mysqli_real_escape_string($conn, $_POST['expiry_date']) : NULL;
$quantity     = is_numeric($_POST['quantity']) ? (int)$_POST['quantity'] : NULL;
$price        = is_numeric($_POST['price']) ? (float)$_POST['price'] : NULL;

// Build insert query (NULL for empty dates/nums)
$sql = "INSERT INTO produce (produce_id, farmer_id, produce_name, harvest_date, expiry_date, quantity, price)
        VALUES (
          '{$produce_id}',
          " . ($farmer_id !== "" ? "'{$farmer_id}'" : "NULL") . ",
          '{$produce_name}',
          " . ($harvest_date ? "'{$harvest_date}'" : "NULL") . ",
          " . ($expiry_date ? "'{$expiry_date}'" : "NULL") . ",
          " . ($quantity !== NULL ? $quantity : "NULL") . ",
          " . ($price !== NULL ? $price : "NULL") . "
        )";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?added=1");
    exit();
} else {
    echo "Insert failed: " . mysqli_error($conn);
}
