<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['ten_khach_hang'];
    $dt = $_POST['dien_thoai'];
    $dc = $_POST['dia_chi'];
    $loai = $_POST['loai_khach_hang'];

    $sql = "INSERT INTO khach_hang (ten_khach_hang, dien_thoai, dia_chi, loai_khach_hang) VALUES ('$ten', '$dt', '$dc', '$loai')";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Lỗi: " . $conn->error;
    }
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4" style="max-width: 600px; margin: 0 auto;">
    <h4 class="fw-bold mb-4"><i class="fas fa-user-plus"></i> Thêm Khách Hàng</h4>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Tên khách hàng <span class="text-danger">*</span></label>
            <input type="text" name="ten_khach_hang" class="form-control" required placeholder="Nhập tên khách hàng...">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Điện thoại</label>
            <input type="text" name="dien_thoai" class="form-control" placeholder="09xxxx...">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="dia_chi" class="form-control" placeholder="Số nhà, đường...">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Loại khách hàng</label>
            <select name="loai_khach_hang" class="form-select">
                <option value="Cá nhân">Cá nhân</option>
                <option value="Doanh nghiệp">Doanh nghiệp</option>
                <option value="Đại lý">Đại lý</option>
                <option value="Khác">Khác</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Lưu Dữ Liệu</button>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
        </div>
    </form>
</div>

</div>
</body>
</html>

