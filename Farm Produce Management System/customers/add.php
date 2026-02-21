<?php
include __DIR__ . "/../includes/db_connect.php";

// get retailers for dropdown
$retailers = mysqli_query($conn, "SELECT GST_no, retailer_name FROM retailer ORDER BY retailer_name");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Add Customer</title>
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

<!-- Main -->
<main class="main">
<div class="card">

<h2>Add Customer</h2>

<form action="customer_insert.php" method="post">

<div class="form-grid">

  <div class="field">
    <label>Customer ID (PK)</label>
    <input type="text" name="customer_id" required>
  </div>

  <div class="field">
    <label>Customer Name</label>
    <input type="text" name="customer_name" required>
  </div>

  <div class="field">
    <label>Contact No</label>
    <input type="text" name="contact_no">
  </div>

  <div class="field">
    <label>Email</label>
    <input type="email" name="email">
  </div>

  <div class="field">
    <label>Address</label>
    <input type="text" name="address">
  </div>

  <div class="field">
    <label>Retailer (GST No)</label>
    <select name="GST_no" required>
      <option value="">Select Retailer</option>
      <?php while ($r = mysqli_fetch_assoc($retailers)) { ?>
        <option value="<?= $r['GST_no'] ?>">
          <?= $r['GST_no'] ?> – <?= $r['retailer_name'] ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="field">
    <label>Business Type</label>
    <select name="business_type" required>
      <option value="">Select Type</option>
      <option value="Individual">Individual</option>
      <option value="Restaurant">Restaurant</option>
      <option value="Supermarket">Supermarket</option>
      <option value="Wholesaler">Wholesaler</option>
      <option value="Hotel">Hotel</option>
      <option value="Other">Other</option>
    </select>
  </div>

  <div class="field">
    <label>Payment Date</label>
    <input type="date" name="payment_date">
  </div>

  <div class="field">
    <label>Payment Amount (₹)</label>
    <input type="number" step="0.01" name="payment_amount">
  </div>

  <div class="field">
    <label>Payment Method</label>
    <select name="payment_method">
      <option value="">Select Method</option>
      <option value="Cash">Cash</option>
      <option value="UPI">UPI</option>
      <option value="Card">Card</option>
      <option value="Bank Transfer">Bank Transfer</option>
    </select>
  </div>

</div>

<div class="form-actions">
  <button class="btn" type="submit">Add Customer</button>
  <a class="btn ghost" href="list.php">Cancel</a>
</div>

</form>

</div>
</main>

</div>
</body>
</html>
