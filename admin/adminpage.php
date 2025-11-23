<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../admin/config.php";


$page = isset($_GET['page']) ? $_GET['page'] : 'nguoidung';

// ✅ Kiểm tra quyền admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
  header("Location: ../pages/trangdangnhap.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang quản trị Lamborghini</title>
  <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <style>
    body { overflow-x: hidden; }
    .sidebar {
      width: 250px;
      min-height: 100vh;
    }
    .nav-link.active {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <div class="d-flex">
    <!-- Sidebar -->
<div class="bg-dark text-white vh-100 p-3" style="width: 250px;">
  <h4 class="mb-4 text-warning text-center">Trang quản trị</h4>
  <ul class="nav flex-column">
    <li class="nav-item mb-2">
      <a href="?page=nguoidung" class="nav-link text-white">👤 Người dùng</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-white dropdown-toggle" data-bs-toggle="collapse" href="#collapseLoai" role="button">
        🚗 Loại xe
      </a>
      <ul class="collapse ps-3" id="collapseLoai">
        <li><a href="?page=sanpham&id_loai=1" class="nav-link text-white">Urus</a></li>
        <li><a href="?page=sanpham&id_loai=2" class="nav-link text-white">Huracán</a></li>
        <li><a href="?page=sanpham&id_loai=3" class="nav-link text-white">Concept</a></li>
        <li><a href="?page=sanpham&id_loai=4" class="nav-link text-white">Limit Serier</a></li>
      </ul>
    </li>
    <li class="nav-item mb-2 mt-2">
      <a href="?page=datcoc" class="nav-link text-white">📦 Đặt cọc</a>
    </li>
  </ul>
</div>

    <!-- Nội dung -->
    <div class="flex-grow-1 p-4 bg-light">
      <?php
        $file = $page . ".php";
        if (file_exists($file)) {
          include $file;
        } else {
          echo "<h4>⚠️ Trang không tồn tại</h4>";
        }
      ?>
    </div>
  </div>

  <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
