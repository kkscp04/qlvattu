<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<h3>Thêm đơn vị</h3>

<form method="post" class="card p-4 shadow">
    <div class="mb-3">
        <label>Tên đơn vị</label>
        <input type="text" name="ten" class="form-control">
    </div>

    <button name="them" class="btn btn-success">Lưu</button>
</form>

<?php
if(isset($_POST['them'])){
    $conn->query("INSERT INTO don_vi_tinh(ten_don_vi) VALUES('".$_POST['ten']."')");
    header("Location: index.php");
exit();
}
?>

</div>
</body>
</html>
