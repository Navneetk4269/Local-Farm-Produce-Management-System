<?php
include __DIR__ . "/../includes/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

$produce_id  = mysqli_real_escape_string($conn, $_POST['produce_id']);
$retailer_id = mysqli_real_escape_string($conn, $_POST['retailer_id']);

// check if supply already exists
$check = mysqli_query($conn, "
    SELECT * FROM supplies 
    WHERE produce_id = '$produce_id' 
      AND retailer_id = '$retailer_id'
");

if (mysqli_num_rows($check) > 0) {
    die("❌ This supply record already exists.");
}

$sql = "
INSERT INTO supplies (produce_id, retailer_id)
VALUES ('$produce_id', '$retailer_id')
";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?added=1");
    exit;
} else {
    echo "Insert failed: " . mysqli_error($conn);
}
