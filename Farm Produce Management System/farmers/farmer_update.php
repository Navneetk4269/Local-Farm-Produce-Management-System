<?php
include "../includes/db_connect.php";

$farmer_id      = $_POST['farmer_id'];
$farmer_name    = $_POST['farmer_name'];
$contact_no     = $_POST['contact_no'];
$email          = $_POST['email'];
$address        = $_POST['address'];
$farm_location  = $_POST['farm_location'];

$sql = "UPDATE farmer SET
        farmer_name='$farmer_name',
        contact_no='$contact_no',
        email='$email',
        address='$address',
        farm_location='$farm_location'
        WHERE farmer_id='$farmer_id'";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?updated=1");
    exit();
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>
