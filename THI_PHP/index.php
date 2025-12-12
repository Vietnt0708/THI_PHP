<?php
require 'db.php';
require 'header.php';

// Lấy danh sách item
$stmt = $pdo->query("SELECT * FROM item_sale ORDER BY id ASC");
$items = $stmt->fetchAll();
?>

<!-- Nút Add New -->
<div class="mb-3">
  <a href="add.php" class="btn add-btn">Add New</a>
</div>

<!-- Danh sách -->
<div class="table-responsive">
  <table class="table table-bordered align-middle">
      <thead>
          <tr>
              <th>Id</th>
              <th>Item Code</th>
              <th>Item Name</th>
              <th>Quantity</th>
              <th>Expired date</th>
              <th>Note</th>
              <th>Actions</th>
          </tr>
      </thead>

      <tbody>
      <?php if (count($items) === 0): ?>
          <tr>
              <td colspan="7" class="text-center text-muted py-3">
                  Chưa có item nào. Hãy thêm mới.
              </td>
          </tr>
      <?php else: ?>
          <?php foreach ($items as $row): ?>
              <tr>
                  <td><?= htmlspecialchars($row['id']) ?></td>
                  <td><?= htmlspecialchars($row['item_code']) ?></td>
                  <td><?= htmlspecialchars($row['item_name']) ?></td>
                  <td><?= htmlspecialchars($row['quantity']) ?></td>
                  <td><?= htmlspecialchars($row['expired_date']) ?></td>
                  <td><?= htmlspecialchars($row['note']) ?></td>

                  <td>
                      <!-- Icon sửa -->
                      <a href="edit.php?id=<?= urlencode($row['id']) ?>" class="icon-btn">
                          ✏️
                      </a>

                      <!-- Icon xóa -->
                      <a href="delete.php?id=<?= urlencode($row['id']) ?>"
                          onclick="return confirm('Bạn có chắc muốn xóa?');"
                          class="icon-btn">
                          🗑️
                      </a>
                  </td>
              </tr>
          <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
  </table>
</div>

<?php require 'footer.php'; ?>
