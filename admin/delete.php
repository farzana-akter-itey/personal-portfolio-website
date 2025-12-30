<?php
include 'auth.php';

$conn = new PDO("mysql:host=localhost;dbname=portfolio_db", "root", "");
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM contacts WHERE id=?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit;


