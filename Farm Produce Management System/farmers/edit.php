<?php
include __DIR__ . "/../includes/db_connect.php";

// Validate farmer_id exists
if (!isset($_GET['farmer_id'])) {
    die("Invalid request: Farmer ID missing.");
}

$farmer_id = $_GET['farmer_id'];

// Fetch farmer details
$sql = "SELECT * FROM farmer WHERE farmer_id='$farmer_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Farmer not found!");
}

$row = mysqli_fetch_assoc($result);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Edit Farmer</title>

  <!-- FIX YOUR CSS PATH (same one you used in list.php) -->
  <link rel="stylesheet" href="../css/style.css"/>
</head>

<body>
<div class="app">

  <!-- SIDEBAR (same as list.php) -->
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

  <!-- MAIN CONTENT -->
  <main class="main">
    <div class="card">
      <h2>Edit Farmer</h2>

      <form action="farmer_update.php" method="post">

        <div class="form-grid">

          <div class="field">
            <label>Farmer ID (Read only)</label>
            <input type="text" name="farmer_id" value="<?= $row['farmer_id'] ?>" readonly />
          </div>

          <div class="field">
            <label>Farmer Name</label>
            <input type="text" name="farmer_name" value="<?= $row['farmer_name'] ?>" required />
          </div>

          <div class="field">
            <label>Contact No</label>
            <input type="text" name="contact_no" value="<?= $row['contact_no'] ?>" />
          </div>

          <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="<?= $row['email'] ?>" />
          </div>

          <div class="field">
            <label>Address</label>
            <textarea name="address"><?= $row['address'] ?></textarea>
          </div>

          <div class="field">
            <label>Farm Location</label>
            <input type="text" name="farm_location" value="<?= $row['farm_location'] ?>" />
          </div>

        </div>

        <div class="form-actions">
          <button type="submit" class="btn">Update Farmer</button>
          <a class="btn ghost" href="list.php">Cancel</a>
        </div>

      </form>
    </div>
  </main>

</div>
</body>
</html>
