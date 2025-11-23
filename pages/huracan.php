<?php 
session_start();
define('BASE_URL', '/LAMBORGHINI1/');
include '../admin/config.php';   // <- define BASE_URL ở đây
include '../include/header.php'; // <- sử dụng BASE_URL // Kết nối CSDL

// Lấy danh sách xe Huracán
$sql = "SELECT * FROM xe WHERE dongxe = 'Huracán'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Lamborghini Huracán</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/footer.css">
  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/xe.css">
  <style>
    body {
      background-color: #0d0d0d;
      color: #fff;
    }

    .banner-top img {
      max-height: 400px;
      object-fit: cover;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 1.5rem;
    }

    .product-card .card {
      background-color: #0f0f0f;
      border: 1px solid #333;
      color: #fff;
      transition: all 0.3s ease;
    }

    .product-card .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 15px rgba(255, 215, 0, 0.3);
    }

    .product-card img {
      height: 220px;
      object-fit: cover;
    }

    .card-title {
      font-size: 1.1rem;
      text-transform: uppercase;
      color: #ffc107;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .btn-dark {
      background-color: transparent;
      border: 1px solid #ffc107;
      color: #ffc107;
      font-weight: 600;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-dark:hover {
      background-color: #ffc107;
      color: #000;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <main class="container mt-4">
    <div class="banner-top mb-5 text-center">
      <img src="../images/banner_huracan1.webp" alt="Lamborghini Huracán" class="img-fluid rounded-3 shadow-sm">
    </div>

    <h3 class="fw-bold text-uppercase text-center text-warning mb-4">Lamborghini Huracán</h3>

    <div class="product-grid" id="product-list">
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <div class="product-card">
          <div class="card h-100">
            <img src="../images/<?= htmlspecialchars($row['anh']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['tenxe']) ?>">
            <div class="card-body text-center">
              <h6 class="card-title mb-2"><?= htmlspecialchars($row['tenxe']) ?></h6>
              <p class="text-danger fw-bold mb-3"><?= number_format($row['gia'], 0, ',', '.') ?> USD</p>
              <button class="btn btn-dark w-100 btn-dat-coc" data-id="<?= $row['id_xe'] ?>">
                <i class="bi bi-cart-plus"></i> Đặt cọc trước
              </button>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </main>
      
  <!-- Modal Đặt Cọc -->
  <div class="modal fade" id="datCocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-light border border-warning">
        <form id="formDatCoc" method="POST">
          <div class="modal-header border-warning">
            <h5 class="modal-title text-warning">💰 Đặt cọc xe Lamborghini</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id_xe" id="id_xe">

            <div class="mb-3">
              <label class="form-label">Họ và tên</label>
              <input type="text" name="ho_ten" class="form-control bg-dark text-light border-secondary"
                value="<?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['fullname']) : '' ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Số điện thoại</label>
              <input type="text" name="so_dienthoai" class="form-control bg-dark text-light border-secondary" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Số tiền đặt cọc (VNĐ)</label>
              <input type="number" name="so_tien" class="form-control bg-dark text-light border-secondary" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Ghi chú</label>
              <textarea name="ghi_chu" rows="2" class="form-control bg-dark text-light border-secondary"></textarea>
            </div>
          </div>

          <div class="modal-footer border-warning">
            <button type="submit" class="btn btn-warning fw-bold text-dark">
              <i class="bi bi-check2-circle"></i> Xác nhận đặt cọc
            </button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.addEventListener("DOMContentLoaded", function () {
    const datCocButtons = document.querySelectorAll(".btn-dat-coc");
    const idXeInput = document.getElementById("id_xe");
    const formDatCoc = document.getElementById("formDatCoc");

    datCocButtons.forEach(btn => {
      btn.addEventListener("click", () => {
        <?php if (!isset($_SESSION['user'])): ?>
          window.location.href = '../pages/trangdangnhap.php';
          return;
        <?php endif; ?>

        const idXe = btn.getAttribute("data-id");
        idXeInput.value = idXe;
        new bootstrap.Modal(document.getElementById("datCocModal")).show();
      });
    });

    formDatCoc.addEventListener("submit", function (e) {
      e.preventDefault();
      fetch("../pages/xuly_datcoc.php", {
        method: "POST",
        body: new FormData(formDatCoc)
      })
      .then(res => res.text())
      .then(data => {
        alert(data);
        bootstrap.Modal.getInstance(document.getElementById("datCocModal")).hide();
      })
      .catch(() => alert("Có lỗi xảy ra, vui lòng thử lại!"));
    });
  });
  </script>

  <?php include '../include/footer.php'; ?>
</body>
</html>
