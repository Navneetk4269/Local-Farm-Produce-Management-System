<?php
include __DIR__ . "/../includes/db_connect.php";

$search = "";
$result = null;

// Only search when input is entered
if (isset($_GET['search']) && trim($_GET['search']) !== "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "
        SELECT *
        FROM retailer
        WHERE GST_no LIKE '%$search%'
           OR retailer_name LIKE '%$search%'
    ";
    $result = mysqli_query($conn, $sql);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Retailers - Search</title>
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
    function confirmDelete(gst) {
        return confirm("Are you sure you want to DELETE retailer with GST: " + gst + "?");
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
      <input name="search" placeholder="Search Retailer by GST or Name..." value="<?= $search ?>"/>
    </form>

    <a class="btn" href="add.php">+ Add Retailer</a>
  </div>

  <div class="card">
    <h2>Retailers</h2>

    <table class="table">
      <thead>
        <tr>
          <th>GST Number</th>
          <th>Retailer Name</th>
          <th>Contact No</th>
          <th>Email</th>
          <th>Address</th>
          <th>FSSAI Number</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php
        if ($result === null) {
            echo '<tr><td colspan="7" style="text-align:center; color:#666;">Enter GST Number or Name to search.</td></tr>';
        }
        elseif (mysqli_num_rows($result) == 0) {
            echo '<tr><td colspan="7" style="text-align:center; color:#666;">No matching retailers found.</td></tr>';
        }
        else {
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td><?= $row['GST_no'] ?></td>
                  <td><?= $row['retailer_name'] ?></td>
                  <td><?= $row['contact_no'] ?></td>
                  <td><?= $row['email'] ?></td>
                  <td><?= $row['address'] ?></td>
                  <td><?= $row['FSSAI_no'] ?></td>

                  <td class="row-actions">
                    <a class="action-btn edit-btn" href="edit.php?GST_no=<?= $row['GST_no'] ?>">Edit</a>
                    <a class="action-btn delete-btn" onclick="return confirmDelete('<?= $row['GST_no'] ?>')" href="delete.php?GST_no=<?= $row['GST_no'] ?>">Delete</a>
                  </td>
                </tr>
        <?php }
        }
        ?>
      </tbody>

    </table>
  </div>

</main>
</div>
</body>
</html>
