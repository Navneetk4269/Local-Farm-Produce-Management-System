<?php
include __DIR__ . "/../includes/db_connect.php";

if (!isset($_GET['produce_id'])) {
    die("Produce ID missing.");
}

$produce_id = mysqli_real_escape_string($conn, $_GET['produce_id']);

// fetch produce
$sql = "SELECT * FROM produce WHERE produce_id = '$produce_id'";
$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
    die("Produce not found.");
}
$prod = mysqli_fetch_assoc($res);

// fetch farmers for dropdown
$farmerList = mysqli_query($conn, "SELECT farmer_id, farmer_name FROM farmer ORDER BY farmer_name");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Edit Produce</title>
  <link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
<div class="app">

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="brand"><div class="logo">FM</div><div><h1>FarmManage</h1><div class="small">Local Produce System</div></div></div>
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
      <h2>Edit Produce</h2>

      <form action="produce_update.php" method="post">
        <div class="form-grid">

          <div class="field">
            <label>Produce ID (read-only)</label>
            <input type="text" name="produce_id" value="<?= htmlspecialchars($prod['produce_id']) ?>" readonly />
          </div>

          <div class="field">
            <label>Produce Name</label>
            <input type="text" name="produce_name" value="<?= htmlspecialchars($prod['produce_name']) ?>" required />
          </div>

          <div class="field">
            <label>Farmer</label>
            <select name="farmer_id" required>
              <option value="">Select Farmer</option>
              <?php
              // Reset pointer and loop farmers
              while ($f = mysqli_fetch_assoc($farmerList)) {
                  $sel = ($f['farmer_id'] === $prod['farmer_id']) ? "selected" : "";
                  echo "<option value=\"" . htmlspecialchars($f['farmer_id']) . "\" $sel>"
                       . htmlspecialchars($f['farmer_id'] . " – " . $f['farmer_name']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="field">
            <label>Harvest Date</label>
            <input type="date" name="harvest_date" value="<?= $prod['harvest_date'] ?: "" ?>" />
          </div>

          <div class="field">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" value="<?= $prod['expiry_date'] ?: "" ?>" />
          </div>

          <div class="field">
            <label>Quantity</label>
            <input type="number" name="quantity" value="<?= $prod['quantity'] !== null ? htmlspecialchars($prod['quantity']) : "" ?>" />
          </div>

          <div class="field">
            <label>Price (₹)</label>
            <input type="number" step="0.01" name="price" value="<?= $prod['price'] !== null ? htmlspecialchars($prod['price']) : "" ?>" />
          </div>

        </div>

        <div class="form-actions">
          <button class="btn" type="submit">Update Produce</button>
          <a class="btn ghost" href="list.php">Cancel</a>
        </div>
      </form>

    </div>
  </main>
</div>
</body>
</html>
