<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Add Retailer</title>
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
    <h2>Add Retailer</h2>

    <form action="retailer_insert.php" method="post">
      <div class="form-grid">

        <div class="field">
          <label>GST Number (PK)</label>
          <input type="text" name="GST_no" required>
        </div>

        <div class="field">
          <label>Retailer Name</label>
          <input type="text" name="retailer_name" required>
        </div>

        <div class="field">
          <label>Contact No</label>
          <input type="text" name="contact_no">
        </div>

        <div class="field">
          <label>Email</label>
          <input type="email" name="email">
        </div>

        <div class="field">
          <label>Address</label>
          <input type="text" name="address">
        </div>

        <div class="field">
          <label>FSSAI Number</label>
          <input type="text" name="FSSAI_no">
        </div>

      </div>

      <div class="form-actions">
        <button class="btn" type="submit">Add Retailer</button>
        <a class="btn ghost" href="list.php">Cancel</a>
      </div>

    </form>
  </div>
</main>

</div>
</body>
</html>
