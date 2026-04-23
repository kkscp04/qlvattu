<?php 
require_once __DIR__ . '/../../bootstrap.php'; 
require_once APP_ROOT . '/shared/layout.php'; 

$id = $_GET['id'];

// lấy dữ liệu cũ
$rs = $conn->query("SELECT * FROM danh_muc WHERE id = $id");
$row = $rs->fetch_assoc();
?>

<div class="card p-4">
<h4>Sửa danh mục</h4>

<form method="post">

<label>Tên danh mục</label>
<input type="text" name="ten" 
       value="<?= $row['ten_danh_muc'] ?>" 
       class="form-control mb-3" required>

<label>Mô tả</label>
<textarea name="mo_ta" class="form-control mb-3"><?= $row['mo_ta'] ?></textarea>

<button name="sua" class="btn btn-warning">Cập nhật</button>

</form>
</div>

<?php
if(isset($_POST['sua'])){
    $ten = $_POST['ten'];
    $mo_ta = $_POST['mo_ta'];

    $conn->query("UPDATE danh_muc 
                  SET ten_danh_muc = '$ten',
                      mo_ta = '$mo_ta'
                  WHERE id = $id");

    header("Location: index.php");
    exit();
}
?>

</div>
</body>
</html>
