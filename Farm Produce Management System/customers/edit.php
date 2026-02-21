<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['customer_id'])) {
    die("Customer ID missing.");
}

$customer_id = mysqli_real_escape_string($conn, $_GET['customer_id']);

$sql = "SELECT * FROM customers WHERE customer_id = '$customer_id'";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) === 0) {
    die("Customer not found.");
}

$customer = mysqli_fetch_assoc($res);

// retailer dropdown
$retailers = mysqli_query($conn, "SELECT GST_no, retailer_name FROM retailer ORDER BY retailer_name");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Edit Customer</title>
<link rel="stylesheet" href="../css/style.css"/>
</head>

<body>
<div class="app">

<!-- Sidebar -->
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

<h2>Edit Customer</h2>

<form action="customer_update.php" method="post">

<div class="form-grid">

  <div class="field">
    <label>Customer ID (read only)</label>
    <input type="text" name="customer_id" value="<?= $customer['customer_id'] ?>" readonly>
  </div>

  <div class="field">
    <label>Customer Name</label>
    <input type="text" name="customer_name" value="<?= $customer['customer_name'] ?>" required>
  </div>

  <div class="field">
    <label>Contact No</label>
    <input type="text" name="contact_no" value="<?= $customer['contact_no'] ?>">
  </div>

  <div class="field">
    <label>Email</label>
    <input type="email" name="email" value="<?= $customer['email'] ?>">
  </div>

  <div class="field">
    <label>Address</label>
    <input type="text" name="address" value="<?= $customer['address'] ?>">
  </div>

  <div class="field">
    <label>Retailer (GST)</label>
    <select name="GST_no" required>
      <option value="">Select Retailer</option>
      <?php while ($r = mysqli_fetch_assoc($retailers)) {
          $selected = ($r['GST_no'] == $customer['GST_no']) ? "selected" : "";
          echo "<option value='{$r['GST_no']}' $selected>{$r['GST_no']} – {$r['retailer_name']}</option>";
      } ?>
    </select>
  </div>

  <div class="field">
    <label>Business Type</label>
    <select name="business_type" required>
      <?php
      $types = ["Individual","Restaurant","Supermarket","Wholesaler","Hotel","Other"];
      foreach ($types as $t) {
          $sel = ($t == $customer['business_type']) ? "selected" : "";
          echo "<option value='$t' $sel>$t</option>";
      }
      ?>
    </select>
  </div>

  <div class="field">
    <label>Payment Date</label>
    <input type="date" name="payment_date" value="<?= $customer['payment_date'] ?>">
  </div>

  <div class="field">
    <label>Payment Amount (₹)</label>
    <input type="number" step="0.01" name="payment_amount" value="<?= $customer['payment_amount'] ?>">
  </div>

  <div class="field">
    <label>Payment Method</label>
    <select name="payment_method">
      <?php
      $methods = ["Cash","UPI","Card","Bank Transfer"];
      foreach ($methods as $m) {
          $sel = ($m == $customer['payment_method']) ? "selected" : "";
          echo "<option value='$m' $sel>$m</option>";
      }
      ?>
    </select>
  </div>

</div>

<div class="form-actions">
  <button class="btn" type="submit">Update Customer</button>
  <a class="btn ghost" href="list.php">Cancel</a>
</div>

</form>

</div>
</main>

</div>
</body>
</html>
