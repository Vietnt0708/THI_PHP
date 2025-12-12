<?php
require 'db.php';
require 'header.php';

function is_valid_text($s){
    return preg_match('/^[\p{L}\p{N} ]+$/u', $s);
}

$errors = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<div class='alert alert-danger'>Id không hợp lệ.</div>";
    require 'footer.php';
    exit;
}

// Lấy item hiện tại
$stmt = $pdo->prepare("SELECT * FROM item_sale WHERE id = :id");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch();
if (!$item) {
    echo "<div class='alert alert-danger'>Không tìm thấy item.</div>";
    require 'footer.php';
    exit;
}

$old = $item;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_code = trim($_POST['item_code'] ?? '');
    $item_name = trim($_POST['item_name'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '0');
    $expired_date = trim($_POST['expired_date'] ?? null);
    $note = trim($_POST['note'] ?? '');

    $old = compact('id','item_code','item_name','quantity','expired_date','note');

    if ($item_code === '') $errors[] = "Mã (item_code) là bắt buộc.";
    elseif (!is_valid_text($item_code)) $errors[] = "Mã (item_code) không được chứa ký tự đặc biệt.";

    if ($item_name === '') $errors[] = "Tên (item_name) là bắt buộc.";
    elseif (!is_valid_text($item_name)) $errors[] = "Tên (item_name) không được chứa ký tự đặc biệt.";

    if ($quantity === '') $quantity = 0;
    if (!is_numeric($quantity)) $errors[] = "Quantity phải là số.";

    if ($expired_date === '') $expired_date = null;
    else {
      $d = DateTime::createFromFormat('Y-m-d', $expired_date);
      if (!$d || $d->format('Y-m-d') !== $expired_date) {
        $errors[] = "Expired date phải có định dạng YYYY-MM-DD.";
      }
    }

    if (empty($errors)) {
        $sql = "UPDATE item_sale SET item_code=:code, item_name=:name, quantity=:qty, expired_date=:exp, note=:note WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':code' => $item_code,
            ':name' => $item_name,
            ':qty'  => $quantity,
            ':exp'  => $expired_date,
            ':note' => $note,
            ':id'   => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>

<div class="card p-4">
  <h5>Sửa Item (ID: <?=htmlspecialchars($id)?>)</h5>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach($errors as $e): ?>
          <li><?=htmlspecialchars($e)?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Item Code *</label>
      <input name="item_code" class="form-control" value="<?=htmlspecialchars($old['item_code'])?>" maxlength="6" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Item Name *</label>
      <input name="item_name" class="form-control" value="<?=htmlspecialchars($old['item_name'])?>" maxlength="50" required>
    </div>

    <div class="col-md-2">
      <label class="form-label">Quantity</label>
      <input name="quantity" class="form-control" value="<?=htmlspecialchars($old['quantity'])?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Expired Date</label>
      <input name="expired_date" type="date" class="form-control" value="<?=htmlspecialchars($old['expired_date'])?>">
    </div>

    <div class="col-md-8">
      <label class="form-label">Note</label>
      <input name="note" class="form-control" value="<?=htmlspecialchars($old['note'])?>" maxlength="60">
    </div>

    <div class="col-12">
      <button class="btn btn-primary" type="submit">Lưu</button>
      <a class="btn btn-secondary" href="index.php">Hủy</a>
    </div>
  </form>
</div>

<?php require 'footer.php'; ?>
<?php   