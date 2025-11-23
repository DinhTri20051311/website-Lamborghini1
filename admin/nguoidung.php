<?php
include "config.php";
$message = "";

// =====================
// 🔹 1️⃣ Thêm người dùng
// =====================
if (isset($_POST['action']) && $_POST['action'] === 'add') {
  $tendn = trim($_POST['tendangnhap']);
  $matkhau = trim($_POST['matkhau']);
  $hoten = trim($_POST['hoten']);
  $email = trim($_POST['email']);
  $sdt = trim($_POST['sdt']);
  $vaitro = trim($_POST['vaitro']);

  // Kiểm tra trùng tên đăng nhập
  $check = $conn->query("SELECT * FROM nguoidung WHERE ten_dangnhap='$tendn'");
  if ($check->num_rows > 0) {
    $message = '<div class="alert alert-danger">❌ Tên đăng nhập đã tồn tại!</div>';
  } else {
    $matkhau_hash = password_hash($matkhau, PASSWORD_DEFAULT);
    $sql_add = "INSERT INTO nguoidung (ten_dangnhap, mat_khau, ho_ten, email, so_dienthoai, vai_tro)
                VALUES ('$tendn', '$matkhau_hash', '$hoten', '$email', '$sdt', '$vaitro')";
    if (mysqli_query($conn, $sql_add)) {
      $message = '<div class="alert alert-success">✅ Thêm người dùng thành công!</div>';
    } else {
      $message = '<div class="alert alert-danger">❌ Lỗi thêm: ' . mysqli_error($conn) . '</div>';
    }
  }
}
// =====================
// 🔹 2️⃣ Sửa người dùng
// =====================
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
  $id = (int)$_POST['id'];
  $hoten = trim($_POST['hoten']);
  $email = trim($_POST['email']);
  $sdt = trim($_POST['sdt']);
  $vaitro = trim($_POST['vaitro']);

  $sql_edit = "UPDATE nguoidung 
               SET ho_ten='$hoten', email='$email', so_dienthoai='$sdt', vai_tro='$vaitro'
               WHERE id_nguoidung=$id";
  if (mysqli_query($conn, $sql_edit)) {
    $message = '<div class="alert alert-success">✅ Cập nhật người dùng thành công!</div>';
  } else {
    $message = '<div class="alert alert-danger">❌ Lỗi cập nhật: ' . mysqli_error($conn) . '</div>';
  }
}

// =====================
// 🔹 3️⃣ Xóa người dùng
// =====================
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $sql_delete = "DELETE FROM nguoidung WHERE id_nguoidung=$id";
  if (mysqli_query($conn, $sql_delete)) {
    $message = '<div class="alert alert-success">🗑️ Đã xóa người dùng!</div>';
  } else {
    $message = '<div class="alert alert-danger">❌ Lỗi xóa: ' . mysqli_error($conn) . '</div>';
  }
}

// =====================
// 🔹 4️⃣ Lấy danh sách người dùng
// =====================
$sql = "SELECT id_nguoidung, ten_dangnhap, ho_ten, email, so_dienthoai, vai_tro, ngay_tao FROM nguoidung";
$result = mysqli_query($conn, $sql);

if (!$result) {
  die("<div class='alert alert-danger'>Lỗi truy vấn: " . mysqli_error($conn) . "</div>");
}
?>

<h2 class="mb-3">👤 Danh sách người dùng</h2>
<?= $message ?>

<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
  ➕ Thêm người dùng
</button>

<table class="table table-bordered table-hover align-middle">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Tên đăng nhập</th>
      <th>Họ tên</th>
      <th>Email</th>
      <th>SĐT</th>
      <th>Vai trò</th>
      <th>Ngày tạo</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id_nguoidung'] ?></td>
          <td><?= htmlspecialchars($row['ten_dangnhap']) ?></td>
          <td><?= htmlspecialchars($row['ho_ten']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['so_dienthoai']) ?></td>
          <td>
            <span class="badge <?= $row['vai_tro'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
              <?= htmlspecialchars($row['vai_tro']) ?>
            </span>
          </td>
          <td><?= $row['ngay_tao'] ?></td>
          <td>
            <button class="btn btn-warning btn-sm editBtn"
              data-id="<?= $row['id_nguoidung'] ?>"
              data-ten="<?= htmlspecialchars($row['ten_dangnhap']) ?>"
              data-hoten="<?= htmlspecialchars($row['ho_ten']) ?>"
              data-email="<?= htmlspecialchars($row['email']) ?>"
              data-sdt="<?= htmlspecialchars($row['so_dienthoai']) ?>"
              data-vaitro="<?= htmlspecialchars($row['vai_tro']) ?>"
              data-bs-toggle="modal" data-bs-target="#editModal">
              ✏️ Sửa
            </button>
            <a href="?page=nguoidung&delete=<?= $row['id_nguoidung'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Bạn có chắc muốn xóa người dùng này không?')">
               🗑️ Xóa
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="8" class="text-center text-muted">Không có dữ liệu người dùng</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<!-- Modal Thêm -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">➕ Thêm người dùng mới</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="add">
          <div class="mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="tendangnhap" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="matkhau" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="hoten" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="sdt" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Vai trò</label>
            <select name="vaitro" class="form-select">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Lưu</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Sửa -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
      <form method="POST">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">✏️ Sửa thông tin người dùng</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_id">
          <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" id="edit_tendangnhap" class="form-control" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="hoten" id="edit_hoten" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="edit_email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="sdt" id="edit_sdt" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Vai trò</label>
            <select name="vaitro" id="edit_vaitro" class="form-select">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.editBtn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('edit_id').value = btn.dataset.id;
    document.getElementById('edit_tendangnhap').value = btn.dataset.ten;
    document.getElementById('edit_hoten').value = btn.dataset.hoten;
    document.getElementById('edit_email').value = btn.dataset.email;
    document.getElementById('edit_sdt').value = btn.dataset.sdt;
    document.getElementById('edit_vaitro').value = btn.dataset.vaitro;
  });
});
</script>
