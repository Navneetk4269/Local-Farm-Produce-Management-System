<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['produce_id'])) {
    header("Location: list.php");
    exit;
}

$produce_id = mysqli_real_escape_string($conn, $_GET['produce_id']);

$sql = "DELETE FROM produce WHERE produce_id = '$produce_id'";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?deleted=1");
    exit();
} else {
    echo "Delete failed: " . mysqli_error($conn);
}
