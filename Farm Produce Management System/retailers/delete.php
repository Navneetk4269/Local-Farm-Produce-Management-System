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
<html>
<head>
  <meta charset="utf-8"/>
  <title>Delete Retailer</title>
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
  <h2>Delete Retailer</h2>
  <p>Are you sure you want to delete this retailer?</p>

  <div style="padding:12px;background:white;border-radius:8px;border:1px solid var(--border);">
    <strong>GST No:</strong> <?= $row['GST_no'] ?><br>
    <strong>Name:</strong> <?= $row['retailer_name'] ?><br>
    <strong>Contact:</strong> <?= $row['contact_no'] ?><br>
    <strong>Email:</strong> <?= $row['email'] ?><br>
    <strong>Address:</strong> <?= $row['address'] ?><br>
    <strong>FSSAI No:</strong> <?= $row['FSSAI_no'] ?><br>
  </div>

  <form action="retailer_remove.php" method="get" style="margin-top:12px;">
    <input type="hidden" name="GST_no" value="<?= $row['GST_no'] ?>">
    <button class="btn danger" type="submit">Yes, Delete</button>
    <a class="btn ghost" href="list.php">Cancel</a>
  </form>

</div>

</main>
</div>
</body>
</html>
