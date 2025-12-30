<?php
session_start();

$conn = new PDO("mysql:host=localhost;dbname=portfolio_db", "root", "");

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin && password_verify($password, $admin['password'])){
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid login!";
    }
}


?>

<form method="POST">
  <input type="text" name="username" required>
  <input type="password" name="password" required>
  <button name="login">Login</button>
</form>

<?= $error ?? '' ?>

