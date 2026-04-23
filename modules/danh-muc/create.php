<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<h3>Thêm danh mục</h3>

<form method="post" class="card p-4 shadow">
    <div class="mb-3">
        <label>Tên danh mục</label>
        <input type="text" name="ten" class="form-control">
    </div>

    <div class="mb-3">
        <label>Mô tả</label>
        <input type="text" name="mota" class="form-control">
    </div>

    <button name="them" class="btn btn-success">Lưu</button>
</form>

<?php
if(isset($_POST['them'])){
    $ten = $_POST['ten'];
    $mota = $_POST['mota'];

    $conn->query("INSERT INTO danh_muc(ten_danh_muc, mo_ta) VALUES('$ten','$mota')");
    header("Location: index.php");
}
?>

</div>
</body>
</html>
