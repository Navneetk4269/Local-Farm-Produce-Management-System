<?php
include __DIR__ . "/includes/db_connect.php";

/* GET KPI COUNTS */
$farmer_count     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM farmer"))[0];
$produce_count    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM produce"))[0];
$retailer_count   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM retailer"))[0];
$customer_count   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM customers"))[0];
$supply_count     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM supplies"))[0];

/* RECENT SUPPLY ACTIVITY */
$recent = mysqli_query($conn, "
    SELECT 
        s.produce_id,
        p.produce_name,
        s.retailer_id,
        r.retailer_name,
        c.customer_name,
        c.payment_amount,
        c.payment_method
    FROM supplies s
    JOIN produce p ON s.produce_id = p.produce_id
    JOIN retailer r ON s.retailer_id = r.GST_no
    LEFT JOIN customers c ON c.GST_no = r.GST_no
    ORDER BY c.payment_date DESC
    LIMIT 5
");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<title>FarmManage Dashboard</title>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<link rel="stylesheet" href="css/style.css"/>
</head>

<body>
<div class="app">

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="brand">
    <div class="logo">FM</div>
    <div>
      <h1>FarmManage</h1>
      <div class="small">Local Produce System</div>
    </div>
  </div>

  <nav class="menu">
    <a href="index.php">🏠 Dashboard</a>
    <a href="farmers/list.php">👨‍🌾 Farmers</a>
    <a href="produce/list.php">🥬 Produce</a>
    <a href="retailers/list.php">🏪 Retailers</a>
    <a href="customers/list.php">🧑‍🤝‍🧑 Customers</a>
    <a href="Supplies/list.php">🚚 Supplies</a>
  </nav>
</div>

<!-- MAIN -->
<main class="main">

  <div class="topbar">
    <h2>Dashboard Overview</h2>
    <div></div>
  </div>

  <!-- KPI CARDS -->
  <div class="grid">
    <div class="card kpi">
      <div class="small">Total Farmers</div>
      <div class="num"><?= $farmer_count ?></div>
    </div>

    <div class="card kpi">
      <div class="small">Produce Items</div>
      <div class="num"><?= $produce_count ?></div>
    </div>

    <div class="card kpi">
      <div class="small">Retailers</div>
      <div class="num"><?= $retailer_count ?></div>
    </div>

    <div class="card kpi">
      <div class="small">Customers</div>
      <div class="num"><?= $customer_count ?></div>
    </div>

    <div class="card kpi">
      <div class="small">Supplies Linked</div>
      <div class="num"><?= $supply_count ?></div>
    </div>
  </div>

  <!-- RECENT ACTIVITY -->
  <div class="card">
    <h2>Recent Supply Activity</h2>

    <table class="table">
      <thead>
        <tr>
          <th>Produce ID</th>
          <th>Produce</th>
          <th>Retailer GST</th>
          <th>Retailer</th>
          <th>Customer</th>
          <th>Payment (₹)</th>
          <th>Method</th>
        </tr>
      </thead>

      <tbody>
      <?php 
      if (mysqli_num_rows($recent) == 0) { 
          echo "<tr><td colspan='7' style='text-align:center;color:#666;'>No supply activity found.</td></tr>";
      } else {
          while ($row = mysqli_fetch_assoc($recent)) { ?>
            <tr>
              <td><?= $row['produce_id'] ?></td>
              <td><?= $row['produce_name'] ?></td>
              <td><?= $row['retailer_id'] ?></td>
              <td><?= $row['retailer_name'] ?></td>
              <td><?= $row['customer_name'] ?: '—' ?></td>
              <td><?= $row['payment_amount'] ?: '—' ?></td>
              <td><?= $row['payment_method'] ?: '—' ?></td>
            </tr>
      <?php } } ?>
      </tbody>

    </table>
  </div>

  <div class="footer">
    FarmManage • Local Farm Produce Management System
  </div>

</main>

</div>
</body>
</html>
