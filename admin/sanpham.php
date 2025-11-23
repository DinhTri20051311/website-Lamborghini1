<?php
include "../admin/config.php";

// Xác định loại xe được chọn (ví dụ ?id_loai=1)
$id_loai = isset($_GET['id_loai']) ? (int)$_GET['id_loai'] : 0;

// ================== XỬ LÝ THÊM XE ==================
if (isset($_POST['action']) && $_POST['action'] == 'add') {
  $tenxe = $_POST['tenxe'];
  $gia = $_POST['gia'];
  $anh = $_POST['anh'];
  $id_loai_sp = $_POST['id_loai'];

  // Lấy tên dòng xe từ bảng loaixe
  $getLoai = mysqli_query($conn, "SELECT ten_loai FROM loaixe WHERE id_loai = $id_loai_sp");
  $dongxe = mysqli_fetch_assoc($getLoai)['ten_loai'];

  // Thêm xe mới
  $sql = "INSERT INTO xe (tenxe, gia, anh, id_loai, dongxe) 
          VALUES ('$tenxe', '$gia', '$anh', '$id_loai_sp', '$dongxe')";
  mysqli_query($conn, $sql);
  header("Location: adminpage.php?page=sanpham&id_loai=$id_loai_sp");
exit;
}

// ================== XỬ LÝ SỬA XE ==================
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
  $id = $_POST['id_xe'];
  $tenxe = $_POST['tenxe'];
  $gia = $_POST['gia'];
  $anh = $_POST['anh'];
  $id_loai_sp = $_POST['id_loai'];

  // Lấy tên dòng xe theo id_loai
  $getLoai = mysqli_query($conn, "SELECT ten_loai FROM loaixe WHERE id_loai = $id_loai_sp");
  $dongxe = mysqli_fetch_assoc($getLoai)['ten_loai'];

  // Cập nhật thông tin xe
  $sql = "UPDATE xe 
          SET tenxe='$tenxe', gia='$gia', anh='$anh', id_loai='$id_loai_sp', dongxe='$dongxe' 
          WHERE id_xe=$id";
  mysqli_query($conn, $sql);
 header("Location: adminpage.php?page=sanpham&id_loai=$id_loai_sp");
exit;

}

// ================== XỬ LÝ XÓA XE ==================
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $id_loai = isset($_GET['id_loai']) ? (int)$_GET['id_loai'] : 0;

    $sql = "DELETE FROM xe WHERE id_xe = $id";
    if (mysqli_query($conn, $sql)) {
        // Sau khi xóa xong, trở lại đúng trang danh sách xe
        header("Location: adminpage.php?page=sanpham&id_loai=$id_loai&success=1");
    } else {
        header("Location: adminpage.php?page=sanpham&id_loai=$id_loai&error=1");
    }
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'nguoidung';

// ================== LẤY DANH SÁCH XE ==================
$sql = "SELECT xe.*, loaixe.ten_loai 
        FROM xe 
        JOIN loaixe ON xe.id_loai = loaixe.id_loai";
if ($id_loai > 0) $sql .= " WHERE xe.id_loai = $id_loai";
$result = mysqli_query($conn, $sql);

// ================== LẤY DANH SÁCH LOẠI XE ==================
$ds_loai = mysqli_query($conn, "SELECT * FROM loaixe");
?>

<div class="container mt-4">
  <h3 class="mb-3">
    Danh sách 
    <?php
      if ($id_loai == 1) echo "Urus";
      elseif ($id_loai == 2) echo "Huracán";
      elseif ($id_loai == 3) echo "Concept";
      elseif ($id_loai == 4) echo "Limit Series";
      else echo "các mẫu xe";
    ?>
  </h3>

  <!-- Nút thêm xe (chỉ hiện khi đang xem 1 loại) -->
  <?php if ($id_loai > 0): ?>
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus-circle"></i> Thêm mẫu xe mới
  </button>
  <?php endif; ?>

  <table class="table table-bordered align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Tên xe</th>
        <th>Giá</th>
        <th>Ảnh</th>
        <th>Loại</th>
        <th>Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= $row['id_xe'] ?></td>
          <td><?= htmlspecialchars($row['tenxe']) ?></td>
          <td><?= number_format($row['gia'], 0, ',', '.') ?> ₫</td>
          <td><img src="../images/<?= $row['anh'] ?>" width="100"></td>
          <td><?= htmlspecialchars($row['ten_loai']) ?></td>
          <td>
            <!-- Sửa -->
            <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id_xe'] ?>">
              <i class="bi bi-pencil"></i> Sửa
            </button>

            <!-- Xóa -->
            <a href="adminpage.php?page=sanpham&delete=<?= $row['id_xe'] ?>&id_loai=<?= $id_loai ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Bạn có chắc muốn xóa xe này không?')">
   <i class="bi bi-trash"></i> Xóa
</a>

          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- MODAL THÊM -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Thêm mẫu xe mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id_loai" value="<?= $id_loai ?>">

        <div class="mb-3">
          <label>Tên xe</label>
          <input type="text" name="tenxe" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Giá xe</label>
          <input type="number" name="gia" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Ảnh (tên file hoặc URL)</label>
          <input type="text" name="anh" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Loại xe</label>
          <select name="id_loai" class="form-select">
            <?php mysqli_data_seek($ds_loai, 0);
            while ($l = mysqli_fetch_assoc($ds_loai)) : ?>
              <option value="<?= $l['id_loai'] ?>" <?= $l['id_loai'] == $id_loai ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['ten_loai']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Thêm</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL SỬA -->
<?php
mysqli_data_seek($result, 0);
while ($row = mysqli_fetch_assoc($result)) :
?>
  <div class="modal fade" id="edit<?= $row['id_xe'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <form method="post" class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Sửa thông tin xe</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id_xe" value="<?= $row['id_xe'] ?>">
          <input type="hidden" name="id_loai" value="<?= $id_loai ?>">

          <div class="mb-3">
            <label>Tên xe</label>
            <input type="text" name="tenxe" value="<?= htmlspecialchars($row['tenxe']) ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Giá xe</label>
            <input type="number" name="gia" value="<?= $row['gia'] ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Ảnh</label>
            <input type="text" name="anh" value="<?= htmlspecialchars($row['anh']) ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Loại xe</label>
            <select name="id_loai" class="form-select">
              <?php mysqli_data_seek($ds_loai, 0);
              while ($l = mysqli_fetch_assoc($ds_loai)) : ?>
                <option value="<?= $l['id_loai'] ?>" <?= $l['id_loai'] == $row['id_loai'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($l['ten_loai']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-warning">Lưu</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        </div>
      </form>
    </div>
  </div>
<?php endwhile; ?>
