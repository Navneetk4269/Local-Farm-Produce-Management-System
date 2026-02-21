<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['farmer_id'])) {
    die("Error: Farmer ID missing.");
}

$farmer_id = $_GET['farmer_id'];

$sql = "SELECT * FROM farmer WHERE farmer_id='$farmer_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Error: Farmer not found.");
}

$row = mysqli_fetch_assoc($result);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Delete Farmer</title>
  <link rel="stylesheet" href="../css/style.css"/>
</head>

<body>
<div class="app">

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="brand">
      <div class="logo">FM</div>
      <div>
        <h1>FarmManage</h1>
        <div class="small">Local Produce System</div>
      </div>
    </div>

    <nav class="menu">
      <a href="/index.html">🏠 Dashboard</a>
      <a href="../farmers/list.php">👨‍🌾 Farmers</a>
      <a href="/produce/list.php">🥬 Produce</a>
      <a href="/retailers/list.php">🏪 Retailers</a>
      <a href="/customers/list.php">🧑‍🤝‍🧑 Customers</a>
      <a href="/Supplies/list.php">🚚 Supplies</a>
    </nav>
  </div>

  <!-- Main -->
  <main class="main">

    <div class="card">
      <h2>Delete Farmer</h2>
      <p>Are you sure you want to delete this farmer?</p>

      <div class="card" style="background:white;border:1px solid var(--border)">
        <strong>Farmer ID:</strong> <?= $row['farmer_id'] ?><br>
        <strong>Name:</strong> <?= $row['farmer_name'] ?><br>
        <strong>Contact:</strong> <?= $row['contact_no'] ?><br>
        <strong>Email:</strong> <?= $row['email'] ?><br>
        <strong>Address:</strong> <?= $row['address'] ?><br>
        <strong>Farm Location:</strong> <?= $row['farm_location'] ?><br>
      </div>

      <form action="farmer_remove.php" method="get">
        <input type="hidden" name="farmer_id" value="<?= $row['farmer_id'] ?>">

        <div class="form-actions">
          <button class="btn danger" type="submit">Yes, Delete Farmer</button>
          <a href="list.php" class="btn ghost">Cancel</a>
        </div>
      </form>

    </div>

  </main>
</div>
</body>
</html>
