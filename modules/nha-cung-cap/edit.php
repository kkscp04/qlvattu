<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$rs = $conn->query("SELECT * FROM nha_cung_cap WHERE id = $id");

if (!$rs || $rs->num_rows === 0) {
    echo "Nhà cung cấp không tồn tại";
    exit;
}

$row = $rs->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenNCC = $conn->real_escape_string($_POST['tenNCC']);
    $masothue = $conn->real_escape_string($_POST['masothue']);
    $nguoilienhe = $conn->real_escape_string($_POST['nguoilienhe']);
    $sdt = $conn->real_escape_string($_POST['sdt']);
    $email = $conn->real_escape_string($_POST['email']);
    $diachi = $conn->real_escape_string($_POST['diachi']);
    $stk = $conn->real_escape_string($_POST['stk']);

    $sql = "UPDATE nha_cung_cap
            SET tenNCC='$tenNCC',
                masothue='$masothue',
                nguoilienhe='$nguoilienhe',
                sdt='$sdt',
                email='$email',
                diachi='$diachi',
                stk='$stk'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    }

    $error = "Lỗi: " . $conn->error;
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4" style="max-width: 800px; margin: 0 auto;">
    <h4 class="fw-bold mb-4"><i class="fas fa-edit"></i> Sửa Nhà Cung Cấp</h4>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tên nhà cung cấp <span class="text-danger">*</span></label>
                <input type="text" name="tenNCC" class="form-control" required value="<?= htmlspecialchars($row['tenNCC']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Mã số thuế</label>
                <input type="text" name="masothue" class="form-control" value="<?= htmlspecialchars($row['masothue']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Người liên hệ</label>
                <input type="text" name="nguoilienhe" class="form-control" value="<?= htmlspecialchars($row['nguoilienhe']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="sdt" class="form-control" value="<?= htmlspecialchars($row['sdt']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Số tài khoản</label>
                <input type="text" name="stk" class="form-control" value="<?= htmlspecialchars($row['stk']) ?>">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="diachi" class="form-control" value="<?= htmlspecialchars($row['diachi']) ?>">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
        </div>
    </form>
</div>

</div>
</body>
</html>
