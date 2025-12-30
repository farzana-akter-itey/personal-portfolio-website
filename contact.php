<?php
include 'admin/db.php';

if(
 empty($_POST['name']) ||
 empty($_POST['email']) ||
 empty($_POST['message'])
){
 echo 'error';
 exit;
}

$stmt = $conn->prepare(
 "INSERT INTO contacts (name,email,subject,message) VALUES (?,?,?,?)"
);

$stmt->execute([
 $_POST['name'],
 $_POST['email'],
 $_POST['subject'],
 $_POST['message']
]);

echo 'success';
