<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../admin/config.php';
 // Thêm kết nối DB để lấy danh sách đặt cọc
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lamborghini Việt Nam</title>

  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/LAMBORGHINI1/css/header.css"> -->
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="/LAMBORGHINI1/index.php">
        <img src="/LAMBORGHINI1/images/lamborghini.png" alt="Logo" height="40">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarMenu">
        <!-- MENU CHÍNH -->
        <ul class="navbar-nav mb-2 mb-lg-0 me-auto">
          <li class="nav-item"><a class="nav-link" href="/LAMBORGHINI1/index.php">Trang chủ</a></li>
          <li class="nav-item"><a class="nav-link" href="/LAMBORGHINI1/pages/limitseries.php">Limit Series</a></li>
          <li class="nav-item"><a class="nav-link" href="/LAMBORGHINI1/pages/urus.php">Urus</a></li>
          <li class="nav-item"><a class="nav-link" href="/LAMBORGHINI1/pages/huracan.php">Huracán</a></li>
          <li class="nav-item"><a class="nav-link" href="/LAMBORGHINI1/pages/concept.php">Concept</a></li>
          <li class="nav-item"><a class="nav-link" href="/LAMBORGHINI1/pages/trungtam.php">Trung tâm</a></li>
        </ul>

        <!-- MENU TÀI KHOẢN -->
        <ul class="navbar-nav ms-auto align-items-center">
          <!-- 👜 ICON VÍ -->
          <li class="nav-item me-3">
            <a class="nav-link text-warning fs-5" id="walletIcon" href="#">
              <i class="bi bi-wallet2"></i>
            </a>
          </li>

          <?php if (isset($_SESSION['user'])): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-fill text-warning me-1"></i>
                <?= htmlspecialchars($_SESSION['user']['fullname']) ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                  <li><a class="dropdown-item" href="/LAMBORGHINI1/admin/adminpage.php"><i class="bi bi-speedometer2 me-2"></i>Trang quản trị</a></li>
                  <li><hr class="dropdown-divider"></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="/LAMBORGHINI1/pages/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle text-warning me-1"></i> Tài khoản
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/trangdangnhap.php">Đăng nhập</a></a></li>
                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/trangdangky.php'; ?>"">Đăng ký</a></li>
              </ul>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Popup danh sách đặt cọc -->
  <div id="popupDatCoc" class="position-absolute bg-dark text-light border border-warning rounded-3 shadow-lg p-3" style="display:none; right:30px; top:70px; width:350px; z-index:2000;">
    <h6 class="text-warning mb-3">💰 Thông tin đặt cọc</h6>
    <div id="datCocList">
      <?php if (isset($_SESSION['user'])): ?>
        <?php
          $id_user = $_SESSION['user']['id'];
          $sql_dc = "SELECT d.id_datcoc, x.tenxe, d.so_tien, d.trang_thai
                     FROM datcoc d
                     JOIN xe x ON d.id_xe = x.id_xe
                     WHERE d.id_nguoidung = $id_user
                     ORDER BY d.ngay_dat DESC";
          $result_dc = mysqli_query($conn, $sql_dc);
          if (mysqli_num_rows($result_dc) > 0):
            while ($row = mysqli_fetch_assoc($result_dc)):
        ?>
              <div class="mb-3 pb-2 border-bottom border-secondary">
                <strong class="text-warning"><?= htmlspecialchars($row['tenxe']) ?></strong><br>
                💵 <?= number_format($row['so_tien'], 0, ',', '.') ?> VND<br>
                <?php if ($row['trang_thai'] === 'Chờ xác nhận'): ?>
                  <span class="badge bg-warning text-dark mt-1">⏳ Chờ xác nhận</span>
                <?php elseif ($row['trang_thai'] === 'Đã xác nhận'): ?>
                  <span class="badge bg-success mt-1">✅ Đã xác nhận</span>
                <?php else: ?>
                  <span class="badge bg-danger mt-1">❌ Đã hủy</span>
                <?php endif; ?>
              </div>
        <?php
            endwhile;
          else:
            echo '<em class="text-muted">Bạn chưa có đơn đặt cọc nào</em>';
          endif;
        ?>
      <?php else: ?>
        <em class="text-muted">Vui lòng đăng nhập để xem thông tin đặt cọc</em>
      <?php endif; ?>
    </div>
  </div>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const walletIcon = document.getElementById('walletIcon');
    const popup = document.getElementById('popupDatCoc');

    walletIcon.addEventListener('click', (e) => {
      e.preventDefault();
      popup.style.display = (popup.style.display === 'block') ? 'none' : 'block';
    });

    // Ẩn popup khi click ra ngoài
    document.addEventListener('click', (e) => {
      if (!popup.contains(e.target) && !walletIcon.contains(e.target)) {
        popup.style.display = 'none';
      }
    });
  });
  </script>
</body>
</html>
