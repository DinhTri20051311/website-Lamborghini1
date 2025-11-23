<?php
session_start();
include "../admin/config.php";

if (!isset($_SESSION['user'])) {
  echo "<em>Bạn chưa đăng nhập.</em>";
  exit;
}

$id_user = $_SESSION['user']['id'];

$sql = "SELECT d.*, x.tenxe 
        FROM datcoc d 
        JOIN xe x ON d.id_xe = x.id_xe
        WHERE d.id_nguoidung = $id_user
        ORDER BY d.ngay_dat DESC";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
  echo "<em>Chưa có đơn đặt cọc nào.</em>";
} else {
  echo "<ul class='list-unstyled mb-0'>";
  while ($row = mysqli_fetch_assoc($result)) {
    echo "<li class='mb-2 border-bottom border-secondary pb-2'>
            <strong class='text-warning'>{$row['tenxe']}</strong><br>
            <span class='text-light'>Số tiền: " . number_format($row['so_tien'], 0, ',', '.') . " VNĐ</span><br>
            <small class='text-muted'>Trạng thái: {$row['trang_thai']}</small>
          </li>";
  }
  echo "</ul>";
}
?>
