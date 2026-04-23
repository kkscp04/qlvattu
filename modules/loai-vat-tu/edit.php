<?php 
    require_once __DIR__ . '/../../bootstrap.php'; 
    require_once APP_ROOT . '/shared/layout.php'; 

    $id = $_GET['id'];

    // lấy dữ liệu cũ
    $sql = "SELECT * FROM loai_vat_tu WHERE id = $id";
    $rs = $conn->query($sql);
    $row = $rs->fetch_assoc();

    // lấy danh mục
    $danhmuc = $conn->query("SELECT * FROM danh_muc");
    ?>

    <div class="card p-4 shadow">
    <h4 class="fw-bold mb-3">Sửa loại vật tư</h4>

    <form method="post">

    <label>Tên loại</label>
    <input type="text" name="ten" 
    value="<?= $row['ten_loai'] ?>" 
    class="form-control mb-3" required>

    <label>Danh mục</label>
    <select name="danhmuc" class="form-control mb-3">

    <?php while($dm = $danhmuc->fetch_assoc()){ ?>
        <option value="<?= $dm['id'] ?>" 
        <?= ($dm['id'] == $row['danh_muc_id']) ? 'selected' : '' ?>>
        <?= $dm['ten_danh_muc'] ?>
        </option>
    <?php } ?>

    </select>

    <button name="sua" class="btn btn-warning">Cập nhật</button>

    </form>
    </div>

    <?php
    if(isset($_POST['sua'])){
        $ten = $_POST['ten'];
        $dm = $_POST['danhmuc'];

        $sql = "UPDATE loai_vat_tu SET
                ten_loai = '$ten',
                danh_muc_id = '$dm'
                WHERE id = $id";

        $conn->query($sql);

        header("Location: index.php");
        exit();
    }
    ?>

</div>
</body>
</html>
