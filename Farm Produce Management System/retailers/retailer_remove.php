<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['GST_no'])) {
    header("Location: list.php");
    exit;
}

$GST_no = mysqli_real_escape_string($conn, $_GET['GST_no']);

$sql = "DELETE FROM retailer WHERE GST_no = '$GST_no'";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?deleted=1");
    exit;
} else {
    echo "Delete failed: " . mysqli_error($conn);
}
