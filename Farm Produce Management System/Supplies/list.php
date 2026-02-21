<?php
include __DIR__ . "/../includes/db_connect.php";

$search = "";
$result = null;

// Only search when user enters text
if (isset($_GET['search']) && trim($_GET['search']) !== "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "
        SELECT s.produce_id, s.retailer_id,
               p.produce_name,
               r.retailer_name
        FROM supplies s
        JOIN produce p ON s.produce_id = p.produce_id
        JOIN retailer r ON s.retailer_id = r.GST_no
        WHERE s.produce_id LIKE '%$search%'
           OR p.produce_name LIKE '%$search%'
           OR r.retailer_name LIKE '%$search%'
           OR s.retailer_id LIKE '%$search%'
    ";

    $result = mysqli_query($conn, $sql);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title>Supplies - Search</title>
<link rel="stylesheet" href="../css/style.css"/>
<style>
  .row-actions {
    color: #888;
    font-style: italic;
  }
</style>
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

<div class="topbar">
  <form class="searchbox" method="get" action="list.php">
    <input name="search" placeholder="Search by Produce / Retailer..." value="<?= $search ?>"/>
  </form>
  <a class="btn" href="add.php">+ Add Supply</a>
</div>

<div class="card">
  <h2>Supplies (Produce → Retailer)</h2>

  <table class="table">
    <thead>
      <tr>
        <th>Produce ID</th>
        <th>Produce Name</th>
        <th>Retailer GST</th>
        <th>Retailer Name</th>
        <th>Action</th>
      </tr>
    </thead>

    <tbody>
    <?php
    if ($result === null) {
        echo '<tr><td colspan="5" style="text-align:center;color:#666;">Enter a produce ID or retailer name to search.</td></tr>';
    }
    elseif (mysqli_num_rows($result) === 0) {
        echo '<tr><td colspan="5" style="text-align:center;color:#666;">No records found.</td></tr>';
    }
    else {
        while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['produce_id'] ?></td>
            <td><?= $row['produce_name'] ?></td>
            <td><?= $row['retailer_id'] ?></td>
            <td><?= $row['retailer_name'] ?></td>
            <td class="row-actions">No actions allowed</td>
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
