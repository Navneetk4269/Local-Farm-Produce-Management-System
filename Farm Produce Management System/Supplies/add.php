<?php
include __DIR__ . "/../includes/db_connect.php";

$produce = mysqli_query($conn, "SELECT produce_id, produce_name FROM produce ORDER BY produce_name");
$retailers = mysqli_query($conn, "SELECT GST_no, retailer_name FROM retailer ORDER BY retailer_name");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title>Add Supply</title>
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

<h2>Add Supply</h2>

<form action="supply_insert.php" method="post">

<div class="form-grid">

  <div class="field">
    <label>Produce</label>
    <select name="produce_id" required>
      <option value="">Select Produce</option>
      <?php while ($p = mysqli_fetch_assoc($produce)) { ?>
        <option value="<?= $p['produce_id'] ?>">
          <?= $p['produce_id'] ?> – <?= $p['produce_name'] ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="field">
    <label>Retailer</label>
    <select name="retailer_id" required>
      <option value="">Select Retailer</option>
      <?php while ($r = mysqli_fetch_assoc($retailers)) { ?>
        <option value="<?= $r['GST_no'] ?>">
          <?= $r['GST_no'] ?> – <?= $r['retailer_name'] ?>
        </option>
      <?php } ?>
    </select>
  </div>

</div>

<div class="form-actions">
  <button class="btn" type="submit">Add Supply</button>
  <a class="btn ghost" href="list.php">Cancel</a>
</div>

</form>

</div>
</main>

</div>

</body>
</html>
