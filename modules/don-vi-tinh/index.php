<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card p-4">

<h4>Đơn vị tính</h4>
<a href="create.php" class="btn btn-success mb-2">+ Thêm</a>

<table class="table table-bordered text-center">

<?php
$rs = $conn->query("SELECT * FROM don_vi_tinh");

while($r = $rs->fetch_assoc()){
?>

<tr>
<td><?= $r['ten_don_vi'] ?></td>
<td>
<a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-danger">Xoá</a>
</td>
</tr>

<?php } ?>

</table>
</div>

</div>
</body>
</html>
