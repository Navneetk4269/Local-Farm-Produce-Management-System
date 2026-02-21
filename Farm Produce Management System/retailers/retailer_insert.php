<?php
include __DIR__ . "/../includes/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

$GST_no        = mysqli_real_escape_string($conn, $_POST['GST_no']);
$retailer_name = mysqli_real_escape_string($conn, $_POST['retailer_name']);
$contact_no    = mysqli_real_escape_string($conn, $_POST['contact_no']);
$email         = mysqli_real_escape_string($conn, $_POST['email']);
$address       = mysqli_real_escape_string($conn, $_POST['address']);
$FSSAI_no      = mysqli_real_escape_string($conn, $_POST['FSSAI_no']);

$sql = "
INSERT INTO retailer (GST_no, retailer_name, contact_no, email, address, FSSAI_no)
VALUES ('$GST_no', '$retailer_name', '$contact_no', '$email', '$address', '$FSSAI_no')
";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?added=1");
    exit;
}
else {
    echo "Insert failed: " . mysqli_error($conn);
}
