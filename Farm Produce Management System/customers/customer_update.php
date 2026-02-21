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
UPDATE customers SET
    GST_no = '$GST_no',
    customer_name = '$customer_name',
    email = '$email',
    contact_no = '$contact_no',
    business_type = '$business_type',
    address = '$address',
    payment_date = $payment_date,
    payment_amount = $payment_amount,
    payment_method = '$payment_method'
WHERE customer_id = '$customer_id'
";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?updated=1");
    exit;
}
else {
    echo "Update failed: " . mysqli_error($conn);
}
