<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['ten_khach_hang'];
    $dt = $_POST['dien_thoai'];
    $dc = $_POST['dia_chi'];
    $loai = $_POST['loai_khach_hang'];

    $sql = "UPDATE khach_hang SET ten_khach_hang='$ten', dien_thoai='$dt', dia_chi='$dc', loai_khach_hang='$loai' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Lỗi: " . $conn->error;
    }
}

$rs = $conn->query("SELECT * FROM khach_hang WHERE id = $id");
if($rs->num_rows == 0) {
    echo "Khách hàng không tồn tại"; exit;
}
$row = $rs->fetch_assoc();
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4" style="max-width: 600px; margin: 0 auto;">
    <h4 class="fw-bold mb-4"><i class="fas fa-edit"></i> Sửa Thông Tin Khách Hàng</h4>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Tên khách hàng <span class="text-danger">*</span></label>
            <input type="text" name="ten_khach_hang" class="form-control" required value="<?= htmlspecialchars($row['ten_khach_hang']) ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Điện thoại</label>
            <input type="text" name="dien_thoai" class="form-control" value="<?= htmlspecialchars($row['dien_thoai']) ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="dia_chi" class="form-control" value="<?= htmlspecialchars($row['dia_chi']) ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Loại khách hàng</label>
            <select name="loai_khach_hang" class="form-select">
                <?php 
                $types = ['Cá nhân', 'Doanh nghiệp', 'Đại lý', 'Khác'];
                foreach($types as $t) {
                    $sel = ($row['loai_khach_hang'] == $t) ? "selected" : "";
                    echo "<option value='$t' $sel>$t</option>";
                }
                ?>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Cập Nhật Cấu Hình</button>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
        </div>
    </form>
</div>

</div>
</body>
</html>

