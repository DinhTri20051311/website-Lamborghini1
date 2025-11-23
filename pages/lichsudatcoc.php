<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include "../admin/config.php";

// Nếu chưa đăng nhập
if (!isset($_SESSION['user'])) {
  header("Location: trangdangnhap.php");
  exit;
}

$id_user = $_SESSION['user']['id'];

// Lấy danh sách đặt cọc của user
$sql = "SELECT d.id_datcoc, x.tenxe, d.so_tien, d.ngay_dat, d.trang_thai
        FROM datcoc d
        JOIN xe x ON d.id_xe = x.id_xe
        WHERE d.id_nguoidung = $id_user
        ORDER BY d.ngay_dat DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đơn đặt cọc của tôi</title>
  <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #0d0d0d;
      color: white;
      font-family: 'Orbitron', sans-serif;
    }
    h3 {
      color: #ffc107;
      text-align: center;
      margin-top: 30px;
      margin-bottom: 20px;
      text-transform: uppercase;
    }
    table {
      background-color: #1a1a1a;
    }
    th {
      background-color: #ffc107;
      color: black;
      text-transform: uppercase;
    }
    td {
      vertical-align: middle;
    }
    .badge-status {
      font-size: 0.9rem;
      padding: 6px 10px;
      border-radius: 8px;
    }
    .pending {
      background-color: #ffc107;
      color: #000;
    }
    .confirmed {
      background-color: #28a745;
    }
    .cancelled {
      background-color: #dc3545;
    }
  </style>
</head>
<body>

<div class="container">
  <h3>💰 Lịch sử đặt cọc của bạn</h3>

  <table class="table table-bordered table-hover text-center align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Tên xe</th>
        <th>Số tiền (USD)</th>
        <th>Ngày đặt</th>
        <th>Trạng thái</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['id_datcoc'] ?></td>
            <td><?= htmlspecialchars($row['tenxe']) ?></td>
            <td><?= number_format($row['so_tien'], 0, ',', '.') ?> USD</td>
            <td><?= date("d/m/Y H:i", strtotime($row['ngay_dat'])) ?></td>
            <td>
              <?php if ($row['trang_thai'] === 'Chờ xác nhận'): ?>
                <span class="badge-status pending">⏳ Chờ xác nhận</span>
              <?php elseif ($row['trang_thai'] === 'Đã xác nhận'): ?>
                <span class="badge-status confirmed">✅ Đã xác nhận</span>
              <?php else: ?>
                <span class="badge-status cancelled">❌ Đã hủy</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-muted">Bạn chưa có đơn đặt cọc nào</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
