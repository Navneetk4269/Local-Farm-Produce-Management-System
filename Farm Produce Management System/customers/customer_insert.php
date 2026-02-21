<?php
include __DIR__ . "/../includes/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

$customer_id    = mysqli_real_escape_string($conn, $_POST['customer_id']);
$customer_name  = mysqli_real_escape_string($conn, $_POST['customer_name']);
$email          = mysqli_real_escape_string($conn, $_POST['email']);
$contact_no     = mysqli_real_escape_string($conn, $_POST['contact_no']);
$address        = mysqli_real_escape_string($conn, $_POST['address']);
$GST_no         = mysqli_real_escape_string($conn, $_POST['GST_no']);
$business_type  = mysqli_real_escape_string($conn, $_POST['business_type']);

$payment_date   = !empty($_POST['payment_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['payment_date']) . "'" : "NULL";
$payment_amount = is_numeric($_POST['payment_amount']) ? $_POST['payment_amount'] : "NULL";
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

$sql = "
INSERT INTO customers (
    customer_id, 
    GST_no, 
    customer_name, 
    email, 
    contact_no, 
    business_type, 
    address,
    payment_date,
    payment_amount,
    payment_method
)
VALUES (
    '$customer_id',
    '$GST_no',
    '$customer_name',
    '$email',
    '$contact_no',
    '$business_type',
    '$address',
    $payment_date,
    $payment_amount,
    '$payment_method'
)
";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?added=1");
    exit;
} else {
    echo "Insert failed: " . mysqli_error($conn);
}
