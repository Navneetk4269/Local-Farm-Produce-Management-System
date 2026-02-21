<?php
include __DIR__ . "/../includes/db_connect.php";

$search = "";
$result = null;

// Only search when input entered
if (isset($_GET['search']) && trim($_GET['search']) !== "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "
        SELECT c.*, r.retailer_name
        FROM customers c
        LEFT JOIN retailer r ON c.GST_no = r.GST_no
        WHERE c.customer_id LIKE '%$search%'
           OR c.customer_name LIKE '%$search%'
           OR c.GST_no LIKE '%$search%'
    ";
    $result = mysqli_query($conn, $sql);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Customers - Search</title>
<link rel="stylesheet" href="../css/style.css"/>

<style>
  .action-btn { padding:6px 12px;border-radius:6px;font-size:13px;text-decoration:none;color:white; }
  .edit-btn { background:#3b82f6; }
  .delete-btn { background:#ef4444; }
  .edit-btn:hover { background:#2563eb; }
  .delete-btn:hover { background:#dc2626; }
  .row-actions { display:flex; gap:8px; }
</style>

<script>
  function confirmDelete(cid) {
    return confirm("Are you sure you want to DELETE Customer ID: " + cid + "?");
  }
</script>
</head>

<body>
<div class="app">

<!-- SIDEBAR -->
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

<!-- MAIN -->
<main class="main">

<div class="topbar">
  <form class="searchbox" method="get" action="list.php">
    <input name="search" placeholder="Search Customer by ID, GST, or Name..." value="<?= $search ?>"/>
  </form>
  <a class="btn" href="add.php">+ Add Customer</a>
</div>

<div class="card">
  <h2>Customers</h2>

  <table class="table">
    <thead>
      <tr>
        <th>Customer ID</th>
        <th>Name</th>
        <th>GST (Retailer)</th>
        <th>Business Type</th>
        <th>Payment Amount</th>
        <th>Payment Method</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
    <?php
    if ($result === null) {
        echo '<tr><td colspan="7" style="text-align:center;color:#666;">Enter Customer ID or Name to search.</td></tr>';
    }
    elseif (mysqli_num_rows($result) === 0) {
        echo '<tr><td colspan="7" style="text-align:center;color:#666;">No matching customers found.</td></tr>';
    }
    else {
        while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['customer_id'] ?></td>
            <td><?= $row['customer_name'] ?></td>
            <td><?= $row['GST_no'] ?> (<?= $row['retailer_name'] ?>)</td>
            <td><?= $row['business_type'] ?></td>
            <td><?= $row['payment_amount'] ?></td>
            <td><?= $row['payment_method'] ?></td>

            <td class="row-actions">
              <a class="action-btn edit-btn" href="edit.php?customer_id=<?= $row['customer_id'] ?>">Edit</a>
              <a class="action-btn delete-btn" onclick="return confirmDelete('<?= $row['customer_id'] ?>')" href="delete.php?customer_id=<?= $row['customer_id'] ?>">Delete</a>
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
