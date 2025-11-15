<?php
require 'auth_check.php';

$userId = $_SESSION['user_id'];

$statusFilter = $_GET['status'] ?? '';
$order        = $_GET['order'] ?? 'asc';

$query = "SELECT * FROM tasks WHERE user_id = :uid";
$params = [':uid' => $userId];

if ($statusFilter !== '') {
    if ($statusFilter === 'no_due') {
        $query .= " AND (due_date IS NULL OR due_date = '')";
    } else {
        $query .= " AND status = :status";
        $params[':status'] = $statusFilter;
    }
}

$query .= " ORDER BY due_date " . ($order === 'desc' ? 'DESC' : 'ASC');

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Danh sách công việc";
require '../partials/head.php';
?>

<style>
body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background-image: url('https://ict-imgs.vgcloud.vn/2022/06/27/15/hinh-nen-co-4-la-may-man-cho-may-tinh-moi-nhat.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}
.truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.table td {
    vertical-align: middle;
}
.d-flex.gap-1 a {
    white-space: nowrap;
}
.task-title {
    color: white;
    text-shadow: 1px 1px 2px black;
}
</style>

<div class="row">

  <div class="col-12 mb-3">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTaskModal">
      + Thêm công việc
    </button>
  </div>

  <div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="addTaskModalLabel">Thêm công việc mới</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <form method="post" action="add_task.php">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Tiêu đề công việc</label>
              <input name="title" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Mô tả công việc</label>
              <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Ngày hết hạn</label>
              <input type="date" name="due_date" class="form-control">
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
            <button class="btn btn-success">Thêm</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <div class="col-12">
    <h4 class="task-title">Công việc của bạn</h4>

    <form class="d-flex mb-3 gap-2">
      <select name="status" class="form-select" style="flex: 1 1 0;">    
        <option value="">Tất cả trạng thái</option>
        <option value="pending"      <?= $statusFilter==='pending'?'selected':'' ?>>Pending</option>
        <option value="in_progress"  <?= $statusFilter==='in_progress'?'selected':'' ?>>In progress</option>
        <option value="completed"    <?= $statusFilter==='completed'?'selected':'' ?>>Completed</option>
        <option value="no_due"       <?= $statusFilter==='no_due'?'selected':'' ?>>Chưa gán ngày</option>
      </select>

      <select name="order" class="form-select" style="flex: 1 1 0;">    
        <option value="asc"  <?= $order==='asc'?'selected':'' ?>>Hạn gần trước</option>
        <option value="desc" <?= $order==='desc'?'selected':'' ?>>Hạn xa trước</option>
      </select>

      <button class="btn btn-primary btn-sm" style="flex: 0 0 auto;">Lọc / Sắp xếp</button>
    </form>

    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th style="width: 25%;">Tiêu đề</th>
          <th style="width: 35%;">Mô tả</th>
          <th style="width: 10%;">Hết hạn</th>
          <th style="width: 10%;">Trạng thái</th>
          <th style="width: 20%;">Hành động</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($tasks as $task): ?>
          <tr>
            <td class="truncate" style="max-width: 200px;">
              <?= htmlspecialchars($task['title']) ?>
            </td>

            <td class="truncate" style="max-width: 300px;">
              <?= htmlspecialchars($task['description']) ?>
            </td>

            <td class="truncate" style="max-width: 120px;">
              <?= htmlspecialchars($task['due_date'] ?? '-') ?>
            </td>

            <td class="truncate" style="max-width: 120px;">
              <?= htmlspecialchars($task['status']) ?>
            </td>

            <td class="d-flex gap-1">
              <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewTaskModal<?= $task['id'] ?>">Xem</a>
              <a class="btn btn-sm btn-primary" href="edit_task.php?id=<?= $task['id'] ?>">Sửa</a>
              <a class="btn btn-sm btn-danger" href="delete_task.php?id=<?= $task['id'] ?>" onclick="return confirm('Xóa công việc này?');">Xóa</a>
            </td>
          </tr>

          <div class="modal fade" id="viewTaskModal<?= $task['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
              <div class="modal-content">

                <div class="modal-header">
                  <h5 class="modal-title">Chi tiết công việc</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                  <p><strong>Tiêu đề:</strong><br> <?= htmlspecialchars($task['title']) ?></p>
                  <p><strong>Mô tả:</strong><br> <?= nl2br(htmlspecialchars($task['description'] ?: 'Không có mô tả')) ?></p>
                  <p><strong>Ngày hết hạn:</strong><br> <?= htmlspecialchars($task['due_date'] ?: '—') ?></p>
                  <p><strong>Trạng thái:</strong><br> <?= htmlspecialchars($task['status']) ?></p>
                </div>
              </div>
            </div>
          </div>

        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require '../partials/footer.php'; ?>
