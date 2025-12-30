<?php
include 'auth.php';
include 'db.php';

$data = $conn->query("SELECT * FROM portfolio ORDER BY id DESC");
?>

<h2>Portfolio Projects</h2>

<a href="portfolio_add.php">+ Add New</a>

<table border="1">
<tr>
  <th>Image</th>
  <th>Title</th>
  <th>Action</th>
</tr>

<?php while($row = $data->fetch(PDO::FETCH_ASSOC)){ ?>
<tr>
  <td>
    <img src="../uploads/portfolio/<?= $row['image'] ?>" width="100">
  </td>
  <td><?= htmlspecialchars($row['title']) ?></td>
  <td>
    <a href="portfolio_delete.php?id=<?= $row['id'] ?>">Delete</a>
  </td>
</tr>
<?php } ?>
</table>
