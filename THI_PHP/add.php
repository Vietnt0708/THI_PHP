<?php
require 'db.php';
require 'header.php';

// Hàm validate: không rỗng và không chứa ký tự đặc biệt
function is_valid_text($s){
    // Cho phép chữ, số, khoảng trắng; tiếng Việt cũng được (unicode)
    return preg_match('/^[\p{L}\p{N} ]+$/u', $s);
}

$errors = [];
$old = ['item_code'=>'','item_name'=>'','quantity'=>'','expired_date'=>'','note'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_code = trim($_POST['item_code'] ?? '');
    $item_name = trim($_POST['item_name'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '0');
    $expired_date = trim($_POST['expired_date'] ?? null);
    $note = trim($_POST['note'] ?? '');

    $old = compact('item_code','item_name','quantity','expired_date','note');

    // Validate required and no special chars
    if ($item_code === '') $errors[] = "Mã (item_code) là bắt buộc.";
    elseif (!is_valid_text($item_code)) $errors[] = "Mã (item_code) không được chứa ký tự đặc biệt.";

    if ($item_name === '') $errors[] = "Tên (item_name) là bắt buộc.";
    elseif (!is_valid_text($item_name)) $errors[] = "Tên (item_name) không được chứa ký tự đặc biệt.";

    // Quantity là số (decimal)
    if ($quantity === '') $quantity = 0;
    if (!is_numeric($quantity)) $errors[] = "Quantity phải là số.";

    // expired_date: nếu rỗng -> null, nếu có thì validate format yyyy-mm-dd
    if ($expired_date === '' ) $expired_date = null;
    else {
      $d = DateTime::createFromFormat('Y-m-d', $expired_date);
      if (!$d || $d->format('Y-m-d') !== $expired_date) {
        $errors[] = "Expired date phải có định dạng YYYY-MM-DD.";
      }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO item_sale (item_code, item_name, quantity, expired_date, note) VALUES (:code, :name, :qty, :exp, :note)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':code' => $item_code,
            ':name' => $item_name,
            ':qty'  => $quantity,
            ':exp'  => $expired_date,
            ':note' => $note
        ]);
        // chuyển về index sau khi thêm
        header('Location: index.php');
        exit;
    }
}
?>

<div class="card p-4">
  <h5>Thêm Item mới</h5>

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
      <div class="form-text">Không chứa ký tự đặc biệt. Tối đa 6 ký tự.</div>
    </div>

    <div class="col-md-6">
      <label class="form-label">Item Name *</label>
      <input name="item_name" class="form-control" value="<?=htmlspecialchars($old['item_name'])?>" maxlength="50" required>
    </div>

    <div class="col-md-2">
      <label class="form-label">Quantity</label>
      <input name="quantity" class="form-control" value="<?=htmlspecialchars($old['quantity']?:'100')?>">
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
      <button class="btn btn-success" type="submit">Thêm</button>
      <a class="btn btn-secondary" href="index.php">Hủy</a>
    </div>
  </form>
</div>

<?php require 'footer.php'; ?>
