<?php include 'config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT username, bio, avatar FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (isset($_POST['save'])) {
  $username = trim($_POST['username']);
  $bio      = trim($_POST['bio']);
  $avatar   = $_FILES['avatar']['name'] ?? '';

  if ($avatar && $_FILES['avatar']['error'] === 0) {
    move_uploaded_file($_FILES['avatar']['tmp_name'], "image/" . $avatar);
    $stmt2 = $conn->prepare("UPDATE users SET username=?, bio=?, avatar=? WHERE user_id=?");
    $stmt2->bind_param("sssi", $username, $bio, $avatar, $user_id);
  } else {
    $stmt2 = $conn->prepare("UPDATE users SET username=?, bio=? WHERE user_id=?");
    $stmt2->bind_param("ssi", $username, $bio, $user_id);
  }
  $stmt2->execute();
  header("Location: profile.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile — SnipVault</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="app-page">

<!-- ── Top Bar ──────────────────────────────────────────────── -->
<header class="app-topbar">
  <div class="app-topbar-inner">
    <a href="snippets.php" class="app-logo">SnipVault</a>
    <nav class="app-nav">
      <a href="snippets.php">📄 Snippets</a>
      <a href="add_edit.php">➕ New</a>
      <a href="tags.php">🏷️ Tags</a>
      <a href="search.php">🔍 Search</a>
      <a href="profile.php" class="active">👤 Profile</a>
      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="admin.php">⚙️ Admin</a>
      <?php endif; ?>
    </nav>
    <div class="app-nav-right">
      <a href="logout.php" class="btn btn-ghost btn-sm">Log Out</a>
    </div>
  </div>
</header>

<!-- ── Content ──────────────────────────────────────────────── -->
<main class="app-content">
  <div class="page-header">
    <h1>✏️ <span>Edit</span> Profile</h1>
    <a href="profile.php" class="btn btn-ghost btn-sm">← Back to Profile</a>
  </div>

  <div class="card" style="max-width:600px">
    <form method="POST" action="" enctype="multipart/form-data">

      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" placeholder="Your username" required>
      </div>

      <div class="form-group">
        <label for="bio">Bio</label>
        <textarea name="bio" id="bio" placeholder="Tell the world about yourself…" rows="4" style="font-family:'Space Grotesk',sans-serif"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
      </div>

      <div class="form-group">
        <label for="avatar">Profile Picture</label>

        <!-- Avatar preview -->
        <div style="display:flex;align-items:center;gap:1.25rem;margin-bottom:1rem">
          <?php if (!empty($user['avatar']) && $user['avatar'] !== 'avatar.png' && file_exists('image/' . $user['avatar'])): ?>
            <img src="image/<?php echo htmlspecialchars($user['avatar']); ?>" id="avatarPreview" alt="Avatar" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid var(--emerald-500)">
          <?php else: ?>
            <div id="avatarPreview" style="width:72px;height:72px;border-radius:50%;background:var(--grad-brand);display:flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:700;color:#000;border:2px solid var(--emerald-500)">
              <?php echo strtoupper(substr($user['username'] ?? 'U', 0, 1)); ?>
            </div>
          <?php endif; ?>
          <div>
            <p style="font-size:.875rem;color:var(--text-secondary)">Upload a new photo</p>
            <p style="font-size:.8rem;color:var(--text-muted)">PNG, JPG, GIF — max 2 MB</p>
          </div>
        </div>

        <input type="file" name="avatar" id="avatar" accept="image/*">
      </div>

      <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:1rem">
        <button type="submit" name="save" class="btn">Save Changes</button>
        <a href="profile.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</main>

<script>
  document.getElementById('avatar').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (e) => {
      const preview = document.getElementById('avatarPreview');
      // Replace div with img or update img src
      if (preview.tagName === 'IMG') {
        preview.src = e.target.result;
      } else {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.id  = 'avatarPreview';
        img.alt = 'Avatar';
        img.style.cssText = 'width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid var(--emerald-500)';
        preview.replaceWith(img);
      }
    };
    reader.readAsDataURL(file);
  });
</script>
</body>
</html>