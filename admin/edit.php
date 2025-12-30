<?php
include 'auth.php';

$conn = new PDO("mysql:host=localhost;dbname=portfolio_db", "root", "");
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM contacts WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){
    $stmt = $conn->prepare(
        "UPDATE contacts SET name=?, message=? WHERE id=?"
    );
    $stmt->execute([$_POST['name'], $_POST['message'], $id]);

    header("Location: dashboard.php");
    exit;

}
?>

<form method="POST">
  <input type="text" name="name" value="<?= $data['name'] ?>">
  <textarea name="message"><?= $data['message'] ?></textarea>
  <button name="update">Update</button>
</form>
