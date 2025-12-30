<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT image FROM portfolio WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();

unlink("../uploads/portfolio/".$row['image']);

$conn->prepare("DELETE FROM portfolio WHERE id=?")->execute([$id]);

header("Location: portfolio_list.php");
