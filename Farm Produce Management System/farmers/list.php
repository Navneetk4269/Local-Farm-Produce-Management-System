<?php
include "../includes/db_connect.php";

$search = "";
$result = null;

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM farmer WHERE farmer_id LIKE '%$search%'";
    $result = mysqli_query($conn, $sql);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Farmers - Search</title>
  <link rel="stylesheet" href="../css/style.css"/>
</head>
<body>
<div class="app">

<div class="sidebar">
    <div class="brand">
      <div class="logo">FM</div>
      <div>
        <h1>FarmManage</h1>
        <div class="small">Local Produce System</div>
      </div>
    </div>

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
    <div class="topbar">
      <form class="searchbox" method="get" action="list.php">
        <input 
          placeholder="Search Farmer by ID..." 
          name="search"
          value="<?= $search ?>"
        />
      </form>
      <div class="actions">
        <a class="btn" href="add.php">+ Add Farmer</a>
      </div>
    </div>

    <div class="card">
      <h2>Search Farmers</h2>

      <table class="table">
        <thead>
          <tr>
            <th>Farmer ID</th>
            <th>Name</th>
            <th>Contact No</th>
            <th>Email</th>
            <th>Address</th>
            <th>Farm Location</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php if ($result === null || mysqli_num_rows($result) == 0): ?>
              <tr><td colspan="7" style="text-align:center;">No results found</td></tr>
          <?php else: ?>
              <?php while ($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?= $row['farmer_id'] ?></td>
                <td><?= $row['farmer_name'] ?></td>
                <td><?= $row['contact_no'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['address'] ?></td>
                <td><?= $row['farm_location'] ?></td>

                <td class="row-actions">
                  <a href="edit.php?farmer_id=<?= $row['farmer_id'] ?>">Edit</a>
                  <a href="delete.php?farmer_id=<?= $row['farmer_id'] ?>">Delete</a>
                </td>
              </tr>
              <?php } ?>
          <?php endif; ?>
        </tbody>

      </table>
    </div>

    <div class="footer">FarmManage • Farmers Search</div>
  </main>
</div>
</body>
</html>
