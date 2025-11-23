<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php
if (!isset($_SESSION)) session_start();
require_once "../admin/config.php";

// Truy vấn đơn đặt cọc mới nhất
$sql = "SELECT dc.*, xe.tenxe 
        FROM datcoc dc 
        JOIN xe ON dc.id_xe = xe.id_xe 
        WHERE dc.id_nguoidung = ? 
        ORDER BY dc.ngay_dat DESC LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id_nguoidung']);
$stmt->execute();
$result = $stmt->get_result();
$latest = $result->fetch_assoc();
?>

<!-- Nút mở modal -->
<button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalDatCoc">
  📄 Xem đơn đặt cọc mới nhất
</button>

<!-- Modal -->
<div class="modal fade" id="modalDatCoc" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header border-0">
        <h5 class="modal-title text-warning" id="modalLabel">Trạng thái đơn hàng của bạn</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <?php if ($latest): ?>
          <table class="table table-bordered table-dark">
            <tr>
              <th>Xe</th>
              <td><?= htmlspecialchars($latest['tenxe']) ?></td>
            </tr>
            <tr>
              <th>Ngày đặt</th>
              <td><?= $latest['ngay_dat'] ?></td>
            </tr>
            <tr>
              <th>Số tiền</th>
              <td><?= number_format($latest['so_tien'], 0, ',', '.') ?>₫</td>
            </tr>
            <tr>
              <th>Trạng thái</th>
              <td><?= $latest['trang_thai'] ?></td>
            </tr>
          </table>
        <?php else: ?>
          <p class="text-muted">Bạn chưa có đơn đặt cọc nào.</p>
        <?php endif; ?>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>
