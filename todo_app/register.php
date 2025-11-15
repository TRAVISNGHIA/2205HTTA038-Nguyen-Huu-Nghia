<?php
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = "Vui lòng nhập đủ username, email và mật khẩu.";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if ($password !== $confirm) {
        $errors[] = "Mật khẩu nhập lại không khớp.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u OR email = :e");
        $stmt->execute([':u' => $username, ':e' => $email]);
        if ($stmt->fetch()) {
            $errors[] = "Username hoặc email đã tồn tại.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email) 
                                   VALUES (:u, :p, :e)");
            $stmt->execute([
                ':u' => $username,
                ':p' => $hash,
                ':e' => $email
            ]);
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = "Đăng ký";
require '../partials/head.php';
?>

<style>
  body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background-image: url('https://i.pinimg.com/originals/0b/ba/15/0bba15392decda38135e0ba1465dac2b.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.login-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.col-md-5 {
    background-color: rgba(255, 255, 255, 0.85);
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
</style>

<div class="row justify-content-center">
  <div class="col-md-5">
    <h2 class="mb-3">Đăng ký</h2>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nhập lại mật khẩu</label>
        <input name="confirm_password" type="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <?php if ($errors): ?>
          <div class="mb-2" style="color: red; font-size: 0.875rem; text-decoration: underline;">
            <?= htmlspecialchars($errors[0]) ?>
          </div>
        <?php endif; ?>
        <button class="btn btn-primary">Đăng ký</button>
      </div>
      <a href="login.php" class="btn btn-link">Đã có tài khoản? Đăng nhập</a>
    </form>
  </div>
</div>

<?php require '../partials/footer.php'; ?>
