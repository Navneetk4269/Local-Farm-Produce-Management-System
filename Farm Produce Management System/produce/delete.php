<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['produce_id'])) {
    die("Produce ID missing.");
}

$produce_id = mysqli_real_escape_string($conn, $_GET['produce_id']);

$sql = "
    SELECT p.*, f.farmer_name
    FROM produce p
    LEFT JOIN farmer f ON p.farmer_id = f.farmer_id
    WHERE p.produce_id = '$produce_id'
";
$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
    die("Produce not found.");
}
$row = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Delete Produce</title>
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
      <h2>Delete Produce</h2>
      <p>Are you sure you want to delete this produce record?</p>

      <div style="padding:12px;background:#fff;border-radius:8px;border:1px solid var(--border);">
        <strong>Produce ID:</strong> <?= htmlspecialchars($row['produce_id']) ?><br>
        <strong>Name:</strong> <?= htmlspecialchars($row['produce_name']) ?><br>
        <strong>Farmer:</strong> <?= htmlspecialchars($row['farmer_name']) ?> (<?= htmlspecialchars($row['farmer_id']) ?>)<br>
        <strong>Harvest Date:</strong> <?= htmlspecialchars($row['harvest_date']) ?><br>
        <strong>Expiry Date:</strong> <?= htmlspecialchars($row['expiry_date']) ?><br>
        <strong>Quantity:</strong> <?= htmlspecialchars($row['quantity']) ?><br>
        <strong>Price:</strong> <?= htmlspecialchars($row['price']) ?>
      </div>

      <form action="produce_remove.php" method="get" style="margin-top:12px;">
        <input type="hidden" name="produce_id" value="<?= htmlspecialchars($row['produce_id']) ?>">
        <button class="btn danger" type="submit">Yes, Delete Produce</button>
        <a class="btn ghost" href="list.php">Cancel</a>
      </form>

    </div>
  </main>
</div>
</body>
</html>
