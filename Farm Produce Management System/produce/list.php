<?php
include "../includes/db_connect.php";

$search = "";
$result = null;

$search = "";
$result = null;

// Only run search IF search input exists and is not empty
if (isset($_GET['search']) && trim($_GET['search']) !== "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "
        SELECT p.*, f.farmer_name 
        FROM produce p
        JOIN farmer f ON p.farmer_id = f.farmer_id
        WHERE p.produce_id LIKE '%$search%'
           OR p.produce_name LIKE '%$search%'
    ";

    $result = mysqli_query($conn, $sql);
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Produce List</title>
  <link rel="stylesheet" href="../css/style.css"/>

  <style>
    .action-btn { padding:6px 12px; border-radius:6px; font-size:13px; text-decoration:none; color:white; }
    .edit-btn { background:#3b82f6; }
    .delete-btn { background:#ef4444; }
    .edit-btn:hover { background:#2563eb; }
    .delete-btn:hover { background:#dc2626; }
    .row-actions { display:flex; gap:8px; }
  </style>

  <script>
    function confirmDelete(pID) {
        return confirm("Delete Produce ID: " + pID + "?");
    }
  </script>
</head>

<body>
<div class="app">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
      <div class="logo">FM</div>
      <div><h1>FarmManage</h1><div class="small">Local Produce System</div></div>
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

<!-- MAIN -->
<main class="main">

    <div class="topbar">
      <form class="searchbox" method="get" action="list.php">
        <input name="search" placeholder="Search Produce ID..." value="<?= $search ?>"/>
      </form>
      <a class="btn" href="add.php">+ Add Produce</a>
    </div>

    <div class="card">
      <h2>Produce Records</h2>

      <table class="table">
        <thead>
          <tr>
            <th>Produce ID</th>
            <th>Produce Name</th>
            <th>Farmer</th>
            <th>Harvest Date</th>
            <th>Expiry Date</th>
            <th>Quantity</th>
            <th>Price (₹)</th>
            <th>Actions</th>
          </tr>
        </thead>

        
        <tbody>
        <?php
    // If search is empty → do not show anything
        if ($result === null) {
            echo '<tr><td colspan="8" style="text-align:center; color:#666;">Enter a Produce ID or Name to search.</td></tr>';
        }

    // If search returned 0 results
        elseif (mysqli_num_rows($result) == 0) {
            echo '<tr><td colspan="8" style="text-align:center; color:#666;">No matching produce found.</td></tr>';
        }

    // If results exist → display them
        else {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?= $row['produce_id'] ?></td>
                    <td><?= $row['produce_name'] ?></td>
                    <td><?= $row['farmer_name'] ?></td>
                    <td><?= $row['harvest_date'] ?></td>
                    <td><?= $row['expiry_date'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['price'] ?></td>

                    <td class="row-actions">
                    <a class="action-btn edit-btn" href="edit.php?produce_id=<?= $row['produce_id'] ?>">Edit</a>
                    <a class="action-btn delete-btn" onclick="return confirm('Delete Produce ID: <?= $row['produce_id'] ?>?')" href="delete.php?produce_id=<?= $row['produce_id'] ?>">Delete</a>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
        </tbody>

      </table>
    </div>

</main>
</div>
</body>
</html>
