<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up — SnipVault</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-page">

  <!-- ── Brand Panel ──────────────────────────────────────────── -->
  <div class="auth-brand">
    <div class="auth-brand-content">
      <a href="index.php" class="auth-brand-logo">SnipVault</a>
      <h2>Join thousands of<br>developers.</h2>
      <p>Create your free account and start building your personal snippet library in under a minute.</p>
      <div class="auth-brand-features">
        <div class="auth-feature-item">Free forever — no credit card needed</div>
        <div class="auth-feature-item">Save snippets in any language</div>
        <div class="auth-feature-item">Tag and search with ease</div>
        <div class="auth-feature-item">Upgrade anytime for more power</div>
      </div>
    </div>
  </div>

  <!-- ── Form Area ────────────────────────────────────────────── -->
  <div class="auth-form-area">
    <div class="auth-form">
      <div class="auth-form-header">
        <h1>Create Account</h1>
        <p>Already have one? <a href="login.php">Log in →</a></p>
      </div>

      <?php
        if ($db_error) {
          echo "<div class='notice'>⚙️ Database not connected locally. Deploy to EC2 to use this form. (<code>" . htmlspecialchars($db_error) . "</code>)</div>";
        } elseif (isset($_POST['signup'])) {
          $username         = trim($_POST['username']);
          $email            = trim($_POST['email']);
          $password         = $_POST['password'];
          $confirm_password = $_POST['confirm_password'];

          if ($password !== $confirm_password) {
            echo '<div class="alert">⚠ Passwords do not match!</div>';
          } else {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
              echo '<div class="alert">⚠ An account with this email already exists.</div>';
            } else {
              $hashed = password_hash($password, PASSWORD_DEFAULT);
              $stmt2  = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
              $stmt2->bind_param("sss", $username, $email, $hashed);
              if ($stmt2->execute()) {
                echo '<div class="success">✓ Account created! <a href="login.php">Log in now →</a></div>';
              } else {
                echo '<div class="alert">⚠ Error: ' . $stmt2->error . '</div>';
              }
            }
          }
        }
      ?>

      <form method="post" action="" id="signupForm">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" name="username" id="username" placeholder="e.g. johndoe" required autocomplete="username">
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" name="email" id="email" placeholder="you@example.com" required autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="new-password" id="pw">
            <button type="button" class="input-eye" id="togglePw" aria-label="Show/hide password">👁</button>
          </div>
          <div class="pw-strength" id="pwStrength">
            <div class="pw-strength-bar"><div class="pw-strength-fill" id="pwFill"></div></div>
            <span class="pw-strength-text" id="pwText">Too short</span>
          </div>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" name="confirm_password" id="confirm_password" placeholder="••••••••" required autocomplete="new-password">
        </div>

        <button type="submit" name="signup" style="width:100%;margin-top:.5rem">Create My Account</button>
      </form>

      <p class="auth-footer-text">Already have an account? <a href="login.php">Log in free</a></p>
    </div>
  </div>
</div>

<script>
  // Show/hide password
  document.getElementById('togglePw').addEventListener('click', function() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
    this.textContent = pw.type === 'password' ? '👁' : '🙈';
  });

  // Password strength meter
  const pwInput  = document.getElementById('password');
  const pwStrength = document.getElementById('pwStrength');
  const pwFill   = document.getElementById('pwFill');
  const pwText   = document.getElementById('pwText');

  const levels = [
    { pct: 0,   label: 'Too short',  color: '#f85149' },
    { pct: 25,  label: 'Weak',       color: '#f85149' },
    { pct: 50,  label: 'Fair',       color: '#f59e0b' },
    { pct: 75,  label: 'Good',       color: '#34d399' },
    { pct: 100, label: 'Strong 💪',  color: '#10b981' },
  ];

  pwInput.addEventListener('input', function() {
    const val = this.value;
    pwStrength.style.display = val ? 'block' : 'none';
    let score = 0;
    if (val.length >= 8)  score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const lvl = levels[score];
    pwFill.style.width     = lvl.pct + '%';
    pwFill.style.background = lvl.color;
    pwText.textContent      = lvl.label;
    pwText.style.color      = lvl.color;
  });
</script>
</body>
</html>