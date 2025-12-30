<?php
include 'auth.php';
include 'db.php';

$stmt = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
<h2>Contact Messages</h2>

<table class="table table-bordered">
<tr>
<th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Action</th>
</tr>

<?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)){ ?>
<tr>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['subject']) ?></td>
<td><?= htmlspecialchars($row['message']) ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
