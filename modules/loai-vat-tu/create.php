<?php 
require_once __DIR__ . '/../../bootstrap.php'; 
require_once APP_ROOT . '/shared/layout.php'; 

$dm = $conn->query("SELECT * FROM danh_muc");
?>

<form method="post" class="card p-4">

<h4>Thêm loại vật tư</h4>

<input type="text" name="ten" class="form-control mb-2" placeholder="Tên loại">

<select name="dm" class="form-control mb-2">
<?php while($r = $dm->fetch_assoc()){ ?>
<option value="<?= $r['id'] ?>"><?= $r['ten_danh_muc'] ?></option>
<?php } ?>
</select>

<button name="them" class="btn btn-success">Lưu</button>

</form>

<?php
if(isset($_POST['them'])){
$conn->query("INSERT INTO loai_vat_tu(ten_loai, danh_muc_id)
VALUES('".$_POST['ten']."','".$_POST['dm']."')");

header("Location: index.php");
exit();
}
?>

</div>
</body>
</html>
