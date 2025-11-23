<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "config.php";

// ✅ Chỉ admin được truy cập
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
  header("Location: ../pages/trangdangnhap.php");
  exit;
}

$message = "";

// ✅ Xử lý xác nhận hoặc hủy đơn đặt cọc
if (isset($_GET['action']) && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $action = $_GET['action'];

  if ($action === 'confirm') {
    $sql = "UPDATE datcoc SET trang_thai = 'Đã xác nhận' WHERE id_datcoc = $id";
  } elseif ($action === 'cancel') {
    $sql = "UPDATE datcoc SET trang_thai = 'Đã hủy' WHERE id_datcoc = $id";
  }

  if (mysqli_query($conn, $sql)) {
    $message = '<div class="alert alert-success text-center mt-3">✅ Cập nhật thành công!</div>';
  } else {
    $message = '<div class="alert alert-danger text-center mt-3">❌ Lỗi: ' . mysqli_error($conn) . '</div>';
  }
}

// ✅ Truy vấn danh sách đặt cọc
$sql = "SELECT d.id_datcoc, u.ho_ten, x.tenxe, d.so_tien, d.ngay_dat, d.trang_thai
        FROM datcoc d
        JOIN nguoidung u ON d.id_nguoidung = u.id_nguoidung
        JOIN xe x ON d.id_xe = x.id_xe
        ORDER BY d.ngay_dat DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container-fluid">
  <h3 class="text-warning mb-4 text-center mt-2">💰 Quản lý đặt cọc xe Lamborghini</h3>
  <?= $message ?>

  <table class="table table-bordered table-hover align-middle text-center shadow-sm">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Khách hàng</th>
        <th>Tên xe</th>
        <th>Số tiền (VNĐ)</th>
        <th>Ngày đặt</th>
        <th>Trạng thái</th>
        <th>Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['id_datcoc'] ?></td>
            <td><?= htmlspecialchars($row['ho_ten']) ?></td>
            <td><?= htmlspecialchars($row['tenxe']) ?></td>
            <td><?= number_format($row['so_tien'], 0, ',', '.') ?></td>
            <td><?= date('d/m/Y H:i', strtotime($row['ngay_dat'])) ?></td>
            <td>
              <?php
                $status = $row['trang_thai'];
                $badgeClass = match($status) {
                  'Chờ xác nhận' => 'bg-warning text-dark',
                  'Đã xác nhận' => 'bg-success',
                  'Đã hủy' => 'bg-danger',
                  default => 'bg-secondary'
                };
              ?>
              <span class="badge <?= $badgeClass ?>"><?= $status ?></span>
            </td>
            <td>
              <?php if ($status === 'Chờ xác nhận'): ?>
                <a href="?page=datcoc&action=confirm&id=<?= $row['id_datcoc'] ?>" class="btn btn-success btn-sm me-1">
                  <i class="bi bi-check-circle"></i> Xác nhận
                </a>
                <a href="?page=datcoc&action=cancel&id=<?= $row['id_datcoc'] ?>" class="btn btn-danger btn-sm">
                  <i class="bi bi-x-circle"></i> Hủy
                </a>
              <?php else: ?>
                <span class="text-muted">Đã xử lý</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-secondary">Chưa có đơn đặt cọc nào</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
