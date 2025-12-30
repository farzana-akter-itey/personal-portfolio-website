<?php
include 'auth.php';
include 'db.php';

$total = $conn->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2>Welcome, <?= $_SESSION['admin'] ?></h2>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card shadow p-3">
        <h4>Total Messages</h4>
        <h1><?= $total ?></h1>
      </div>
    </div>
  </div>

  <a href="contacts.php" class="btn btn-primary mt-4">View Messages</a>
  <a href="logout.php" class="btn btn-danger mt-4">Logout</a>
</div>

</body>
</html>
