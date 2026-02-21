<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Add Farmer</title>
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
      <h2>Add Farmer</h2>

      <form action="farmer_insert.php" method="post">
        <div class="form-grid">

          <div class="field">
            <label>Farmer ID</label>
            <input type="text" name="farmer_id" required>
          </div>

          <div class="field">
            <label>Farmer Name</label>
            <input type="text" name="farmer_name" required>
          </div>

          <div class="field">
            <label>Contact No</label>
            <input type="text" name="contact_no" required>
          </div>

          <div class="field">
            <label>Email</label>
            <input type="email" name="email">
          </div>

          <div class="field">
            <label>Address</label>
            <textarea name="address"></textarea>
          </div>

          <div class="field">
            <label>Farm Location</label>
            <input type="text" name="farm_location">
          </div>

        </div>

        <div class="form-actions">
          <button class="btn" type="submit">Add Farmer</button>
          <a class="btn ghost" href="list.php">Cancel</a>
        </div>
      </form>

    </div>
  </main>

</div>
</body>
</html>
