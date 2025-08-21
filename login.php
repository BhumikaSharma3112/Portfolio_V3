<?php
session_start();
include 'db_portfolio.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $conn_portfolio->prepare("SELECT id, username, password, template FROM users WHERE email=? LIMIT 1");
  $stmt->bind_param("s",$email);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    if (password_verify($password,$row['password'])) {
      $_SESSION['user_id']=$row['id'];
      $_SESSION['username']=$row['username'];
      $_SESSION['template']=$row['template'];
      header('Location: dashboard.php'); exit;
    }
  }
  $error='Invalid email or password';
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm card-hover">
      <div class="card-body p-4">
        <h3 class="mb-3 text-center">Login</h3>
        <?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>
        <div class="text-center mt-3">New user? <a href="register.php">Create account</a></div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
