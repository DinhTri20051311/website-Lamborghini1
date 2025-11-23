<?php
include '../admin/config.php';
$conn->set_charset("utf8");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $hoten = trim($_POST['hoten']);
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $gmail = trim($_POST['gmail']);
  $sdt = trim($_POST['sdt']);
  $quyen = 'user';

  // Kiểm tra tên đăng nhập đã tồn tại
  $check = $conn->query("SELECT * FROM nguoidung WHERE ten_dangnhap = '$username'");
  if ($check && $check->num_rows > 0) {
    $message = '<div class="alert">⚠️ Tên đăng nhập đã tồn tại!</div>';
  } else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO nguoidung (ten_dangnhap, mat_khau, ho_ten, email, so_dienthoai, vai_tro)
            VALUES ('$username', '$hashedPassword', '$hoten', '$gmail', '$sdt', '$quyen')";
    if ($conn->query($sql)) {
      echo "<script>alert('Đăng ký thành công!'); window.location='trangdangnhap.php';</script>";
      exit;
    } else {
      $message = '<div class="alert">❌ Lỗi khi đăng ký!</div>';
    }
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký - Lamborghini</title>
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
      width: 420px;
      padding: 40px 45px;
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
    <h2>Đăng ký tài khoản</h2>

    <?= $message ?>

    <form method="POST">
      <div class="form-group">
        <label>Họ tên</label>
        <input type="text" name="hoten" required>
      </div>

      <div class="form-group">
        <label>Tên đăng nhập</label>
        <input type="text" name="username" required>
      </div>

      <div class="form-group">
        <label>Mật khẩu</label>
        <input type="password" name="password" required>
      </div>

      <div class="form-group">
        <label>Gmail</label>
        <input type="email" name="gmail" required>
      </div>

      <div class="form-group">
        <label>Số điện thoại</label>
        <input type="text" name="sdt" required>
      </div>

      <button type="submit" class="btn">Đăng ký</button>

      <div class="text-link">
        Đã có tài khoản? <a href="trangdangnhap.php">Đăng nhập</a>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
