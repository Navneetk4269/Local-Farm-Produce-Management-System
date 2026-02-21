<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['customer_id'])) {
    header("Location: list.php");
    exit;
}

$customer_id = mysqli_real_escape_string($conn, $_GET['customer_id']);

$sql = "DELETE FROM customers WHERE customer_id = '$customer_id'";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?deleted=1");
    exit;
} else {
    echo "Delete failed: " . mysqli_error($conn);
}
