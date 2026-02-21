<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['GST_no'])) {
    die("GST Number missing.");
}

$GST_no = mysqli_real_escape_string($conn, $_GET['GST_no']);

$sql = "SELECT * FROM retailer WHERE GST_no = '$GST_no'";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) === 0) {
    die("Retailer not found.");
}

$row = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Edit Retailer</title>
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

<h2>Edit Retailer</h2>

<form action="retailer_update.php" method="post">
  <div class="form-grid">

    <div class="field">
      <label>GST No (read only)</label>
      <input type="text" name="GST_no" value="<?= $row['GST_no'] ?>" readonly>
    </div>

    <div class="field">
      <label>Retailer Name</label>
      <input type="text" name="retailer_name" value="<?= $row['retailer_name'] ?>" required>
    </div>

    <div class="field">
      <label>Contact No</label>
      <input type="text" name="contact_no" value="<?= $row['contact_no'] ?>">
    </div>

    <div class="field">
      <label>Email</label>
      <input type="email" name="email" value="<?= $row['email'] ?>">
    </div>

    <div class="field">
      <label>Address</label>
      <input type="text" name="address" value="<?= $row['address'] ?>">
    </div>

    <div class="field">
      <label>FSSAI No</label>
      <input type="text" name="FSSAI_no" value="<?= $row['FSSAI_no'] ?>">
    </div>

  </div>

  <div class="form-actions">
    <button class="btn" type="submit">Update Retailer</button>
    <a class="btn ghost" href="list.php">Cancel</a>
  </div>

</form>

</div>
</main>
</div>
</body>
</html>
