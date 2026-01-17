<?php
session_start();
include '../config/database.php';

$error = '';

if (isset($_POST['login'])) {
    $email    = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM users 
         WHERE email='$email' AND password='$password'"
    );

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        $_SESSION['user_id'] = $data['id'];
        $_SESSION['email']   = $data['email'];
        $_SESSION['role']    = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login | Shopee Clone</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
    }
    .login-box {
      width: 350px;
      background: white;
      margin: 100px auto;
      padding: 20px;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,.2);
    }
    .login-box h2 {
      text-align: center;
      color: #ee4d2d;
      margin-bottom: 20px;
    }
    .login-box input {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .login-box button {
      width: 100%;
      padding: 10px;
      background: #ee4d2d;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
    .back {
      text-align: center;
      margin-top: 10px;
    }
    .back a {
      color: #ee4d2d;
      text-decoration: none;
    }
  </style>
</head>

<body>

<div class="login-box">
  <h2>Login Shopee Clone</h2>

  <?php if ($error != ''): ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>

  <div class="back">
    <a href="../index.php">← Kembali ke Home</a>
  </div>
</div>

</body>
</html>
