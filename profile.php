<?php include 'config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->bind_param("i", $id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$stmt2 = $conn->prepare("SELECT COUNT(*) AS cnt FROM snippets WHERE user_id=?");
$stmt2->bind_param("i", $id); $stmt2->execute();
$snippet_count = $stmt2->get_result()->fetch_assoc()['cnt'];

$stmt3 = $conn->prepare("SELECT COUNT(*) AS cnt FROM tags");
$stmt3->execute();
$tag_count = $stmt3->get_result()->fetch_assoc()['cnt'];

$stmt4 = $conn->prepare("SELECT language, COUNT(*) AS cnt FROM snippets WHERE user_id=? GROUP BY language ORDER BY cnt DESC LIMIT 1");
$stmt4->bind_param("i", $id); $stmt4->execute();
$fav_row = $stmt4->get_result()->fetch_assoc();
$fav_lang = $fav_row ? $fav_row['language'] : '—';

$initial = strtoupper(substr($user['username'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile — SnipVault</title>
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
    <h1>👤 <span>Profile</span></h1>
    <a href="profile_edit.php" class="btn">✏️ Edit Profile</a>
  </div>

  <!-- Profile Hero -->
  <div class="profile-hero">
    <div class="profile-avatar-wrap">
      <?php if (!empty($user['avatar']) && $user['avatar'] !== 'avatar.png' && file_exists('image/' . $user['avatar'])): ?>
        <img src="image/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" class="profile-avatar">
      <?php else: ?>
        <div class="profile-avatar-initials"><?php echo $initial; ?></div>
      <?php endif; ?>
    </div>
    <div class="profile-info">
      <h2><?php echo htmlspecialchars($user['username'] ?? 'User'); ?></h2>
      <p style="margin-bottom:.5rem"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
      <?php if (isset($user['role'])): ?>
        <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-admin' : 'badge-emerald'; ?>">
          <?php echo ucfirst($user['role']); ?>
        </span>
      <?php endif; ?>
      <?php if (!empty($user['bio'])): ?>
        <p style="margin-top:1rem;color:var(--text-secondary);font-size:.9rem;max-width:500px;"><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Stats Row -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-number"><?php echo $snippet_count; ?></div>
      <div class="stat-label">Total Snippets</div>
    </div>
    <div class="stat-card">
      <div class="stat-number"><?php echo $tag_count; ?></div>
      <div class="stat-label">Total Tags</div>
    </div>
    <div class="stat-card">
      <div class="stat-number" style="font-size:1.4rem;padding-top:.35rem"><?php echo htmlspecialchars($fav_lang); ?></div>
      <div class="stat-label">Top Language</div>
    </div>
  </div>

  <!-- Actions -->
  <div class="profile-actions">
    <a href="snippets.php" class="btn btn-ghost">📄 My Snippets</a>
    <a href="requirements.php" class="btn btn-ghost">📋 Requirements</a>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
      <a href="admin.php" class="btn btn-amber">⚙️ Admin Dashboard</a>
    <?php endif; ?>
  </div>
</main>
</body>
</html>