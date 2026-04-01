<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In — SnipVault</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-page">

  <!-- ── Brand Panel ──────────────────────────────────────────── -->
  <div class="auth-brand">
    <div class="auth-brand-content">
      <a href="index.php" class="auth-brand-logo">SnipVault</a>
      <h2>Welcome back,<br>developer.</h2>
      <p>Log back in to access your personal code library, manage snippets, and keep shipping faster.</p>
      <div class="auth-brand-features">
        <div class="auth-feature-item">Instant search across all your snippets</div>
        <div class="auth-feature-item">Organize with smart tags</div>
        <div class="auth-feature-item">Profile stats &amp; language insights</div>
        <div class="auth-feature-item">Admin dashboard for power users</div>
      </div>
    </div>
  </div>

  <!-- ── Form Area ────────────────────────────────────────────── -->
  <div class="auth-form-area">
    <div class="auth-form">
      <div class="auth-form-header">
        <h1>Log In</h1>
        <p>New here? <a href="signup.php">Create a free account →</a></p>
      </div>

      <?php
        if ($db_error) {
          echo "<div class='notice'>⚙️ Database not connected locally. Deploy to EC2 to use this form. (<code>" . htmlspecialchars($db_error) . "</code>)</div>";
        } elseif (isset($_POST['login'])) {
          $email    = $_POST['email'];
          $password = $_POST['password'];
          $sql    = "SELECT * FROM users WHERE email='$email'";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
              $_SESSION['user_id'] = $user['user_id'];
              $_SESSION['role']    = $user['role'];
              if ($user['role'] === 'admin') {
                header("Location: admin.php"); exit();
              }
              header("Location: snippets.php"); exit();
            } else {
              echo "<div class='alert'>⚠ Invalid email or password.</div>";
            }
          } else {
            echo "<div class='alert'>⚠ No account found. <a href='signup.php'>Sign up</a></div>";
          }
        }
      ?>

      <form method="post" action="">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" name="email" id="email" placeholder="you@example.com" required autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
            <button type="button" class="input-eye" id="togglePw" aria-label="Show/hide password">👁</button>
          </div>
        </div>

        <button type="submit" name="login" style="width:100%;margin-top:.5rem">Log In to SnipVault</button>
      </form>

      <p class="auth-footer-text">Don't have an account? <a href="signup.php">Sign up free</a></p>
    </div>
  </div>

</div>

<script>
  document.getElementById('togglePw').addEventListener('click', function() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
    this.textContent = pw.type === 'password' ? '👁' : '🙈';
  });
</script>
</body>
</html>