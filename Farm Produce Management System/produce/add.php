<?php 
include "../includes/db_connect.php"; 
$farmerList = mysqli_query($conn, "SELECT farmer_id, farmer_name FROM farmer");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Add Produce</title>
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
    <h2>Add Produce</h2>

    <form action="produce_insert.php" method="post">
      <div class="form-grid">

        <div class="field">
          <label>Produce ID</label>
          <input type="text" name="produce_id" required>
        </div>

        <div class="field">
          <label>Produce Name</label>
          <input type="text" name="produce_name" required>
        </div>

        <div class="field">
          <label>Farmer</label>
          <select name="farmer_id" required>
            <option value="">Select Farmer</option>
            <?php while($f = mysqli_fetch_assoc($farmerList)) { ?>
              <option value="<?= $f['farmer_id'] ?>">
                <?= $f['farmer_id'] ?> – <?= $f['farmer_name'] ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="field">
          <label>Harvest Date</label>
          <input type="date" name="harvest_date">
        </div>

        <div class="field">
          <label>Expiry Date</label>
          <input type="date" name="expiry_date">
        </div>

        <div class="field">
          <label>Quantity</label>
          <input type="number" name="quantity">
        </div>

        <div class="field">
          <label>Price (₹)</label>
          <input type="number" name="price" step="0.01">
        </div>

      </div>

      <div class="form-actions">
        <button class="btn" type="submit">Add Produce</button>
        <a class="btn ghost" href="list.php">Cancel</a>
      </div>
    </form>

  </div>
</main>

</div>
</body>
</html>
