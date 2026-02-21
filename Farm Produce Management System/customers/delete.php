<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['customer_id'])) {
    die("Customer ID missing.");
}

$customer_id = mysqli_real_escape_string($conn, $_GET['customer_id']);

$sql = "
SELECT c.*, r.retailer_name
FROM customers c
LEFT JOIN retailer r ON c.GST_no = r.GST_no
WHERE c.customer_id = '$customer_id'
";

$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) === 0) {
    die("Customer not found.");
}
$customer = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title>Delete Customer</title>
<link rel="stylesheet" href="../css/style.css"/>
</head>
<body>

<div class="app">

<div class="sidebar">
  <div class="brand"><div class="logo">FM</div><div><h1>FarmManage</h1></div></div>
  <nav class="menu">
    <a href="../index.html">🏠 Dashboard</a>
    <a href="../farmers/list.php">👨‍🌾 Farmers</a>
    <a href="../produce/list.php">🥬 Produce</a>
    <a href="../retailers/list.php">🏪 Retailers</a>
    <a href="../customers/list.php">🧑‍🤝‍🧑 Customers</a>
    <a href="../Supplies/list.php">🚚 Supplies</a>
  </nav>
</div>

<main class="main">
<div class="card">

<h2>Delete Customer</h2>
<p>Are you sure you want to delete this customer?</p>

<div style="padding:12px;background:white;border-radius:8px;border:1px solid var(--border);">
  <strong>Customer ID:</strong> <?= $customer['customer_id'] ?><br>
  <strong>Name:</strong> <?= $customer['customer_name'] ?><br>
  <strong>Retailer:</strong> <?= $customer['retailer_name'] ?><br>
  <strong>Payment Amount:</strong> ₹<?= $customer['payment_amount'] ?><br>
  <strong>Payment Method:</strong> <?= $customer['payment_method'] ?><br>
</div>

<form action="customer_remove.php" method="get" style="margin-top:12px;">
  <input type="hidden" name="customer_id" value="<?= $customer['customer_id'] ?>">
  <button class="btn danger" type="submit">Yes, Delete Customer</button>
  <a class="btn ghost" href="list.php">Cancel</a>
</form>

</div>
</main>

</div>

</body>
</html>
