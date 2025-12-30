<?php
include 'auth.php';
include 'db.php';

if(isset($_POST['add'])){
    $title = $_POST['title'];

    $imgName = time().'_'.$_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/portfolio/$imgName");

    $stmt = $conn->prepare(
        "INSERT INTO portfolio (title, image) VALUES (?,?)"
    );
    $stmt->execute([$title, $imgName]);

    header("Location: portfolio_list.php");
}
?>

<form method="POST" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Project title" required>
  <input type="file" name="image" required>
  <button name="add">Add Project</button>
</form>
