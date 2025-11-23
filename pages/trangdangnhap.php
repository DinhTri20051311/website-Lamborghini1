<?php
session_start();
include '../admin/config.php';

$conn->set_charset("utf8");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  $sql = "SELECT * FROM nguoidung WHERE ten_dangnhap = '$username'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // ✅ kiểm tra mật khẩu mã hóa
    if (password_verify($password, $user['mat_khau'])) {
      $_SESSION['user'] = [
        'id' => $user['id_nguoidung'],
        'username' => $user['ten_dangnhap'],
        'fullname' => $user['ho_ten'],
        'role' => $user['vai_tro']
      ];

      if ($user['vai_tro'] === 'admin') {
        $_SESSION['admin'] = true;
        header("Location: ../admin/adminpage.php");
      } else {
        header("Location: ../index.php");
      }
      exit;
    } else {
      $message = '<div class="alert alert-danger mt-2">Sai mật khẩu!</div>';
    }
  } else {
    $message = '<div class="alert alert-danger mt-2">Tài khoản không tồn tại!</div>';
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập - Lamborghini</title>
  <style>
    * {
      margin: 0; padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #000;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: white;
    }

    .form-container {
      background: #111;
      width: 400px;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
      text-align: center;
    }

    .form-container img {
      width: 90px;
      margin-bottom: 15px;
      filter: drop-shadow(0 0 10px gold);
    }

    .form-container h2 {
      color: gold;
      margin-bottom: 25px;
      font-weight: 600;
    }

    .form-group {
      text-align: left;
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      color: #ccc;
      margin-bottom: 5px;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 8px;
      background: #222;
      color: white;
      font-size: 14px;
    }

    .form-group input:focus {
      outline: 1px solid gold;
      background: #1a1a1a;
    }

    .btn {
      width: 100%;
      background: gold;
      border: none;
      color: black;
      font-size: 16px;
      font-weight: bold;
      border-radius: 8px;
      padding: 12px;
      cursor: pointer;
      margin-top: 5px;
      transition: 0.3s;
    }

    .btn:hover {
      background: #ffcc00;
      box-shadow: 0 0 15px gold;
    }

    .alert {
      background: rgba(255, 0, 0, 0.2);
      border: 1px solid #ff4d4d;
      color: #ff8080;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .text-link {
      margin-top: 15px;
      font-size: 14px;
    }

    .text-link a {
      color: gold;
      text-decoration: none;
      font-weight: bold;
    }

    .text-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="form-container">
    <img src="../images/lamborghini.png" alt="Lamborghini Logo">
    <h2>Đăng nhập tài khoản</h2>

    <?= $message ?>

    <form method="POST">
      <div class="form-group">
        <label>Tên đăng nhập</label>
        <input type="text" name="username" required>
      </div>

      <div class="form-group">
        <label>Mật khẩu</label>
        <input type="password" name="password" required>
      </div>

      <button type="submit" class="btn">Đăng nhập</button>

      <div class="text-link">
        Chưa có tài khoản? <a href="trangdangky.php">Đăng ký</a>
      </div>
    </form>
  </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
