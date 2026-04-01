<?php include 'config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Handle tag deletion
if (isset($_POST['delete']) && isset($_POST['tag_id'])) {
  $tag_id = $conn->real_escape_string($_POST['tag_id']);
  $conn->query("DELETE FROM snippet_tags WHERE tag_id='$tag_id'");
  $conn->query("DELETE FROM tags WHERE tag_id='$tag_id'");
  header("Location: tags.php"); exit();
}

// Handle tag creation
if (isset($_POST['add'])) {
  $tag = $conn->real_escape_string(trim($_POST['tag']));
  if ($tag) {
    $conn->query("INSERT INTO tags (name) VALUES ('$tag')");
  }
  header("Location: tags.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tags — SnipVault</title>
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
      <a href="tags.php" class="active">🏷️ Tags</a>
      <a href="search.php">🔍 Search</a>
      <a href="profile.php">👤 Profile</a>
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
    <h1>🏷️ <span>Tags</span></h1>
  </div>

  <!-- Add Tag Form -->
  <div class="card" style="margin-bottom:2rem">
    <h3 style="margin-bottom:1rem;font-size:1rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.06em;font-size:.82rem;font-weight:600;">Add New Tag</h3>
    <form method="post" action="" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:flex-end">
      <div style="flex:1;min-width:200px">
        <input type="text" name="tag" id="tag" placeholder="e.g. authentication, loops, regex…" required style="margin:0">
      </div>
      <button type="submit" name="add" class="btn" style="margin:0">Add Tag</button>
    </form>
  </div>

  <!-- Tags List -->
  <?php
    $result = $conn->query("SELECT * FROM tags ORDER BY name ASC");
    $tag_count = $result ? $result->num_rows : 0;

    // Chip color palette
    $chip_colors = [
      'rgba(16,185,129,.12)',  // emerald
      'rgba(245,158,11,.12)',  // amber
      'rgba(20,184,166,.12)',  // teal
      'rgba(88,166,255,.12)',  // blue
      'rgba(139,92,246,.12)',  // purple
      'rgba(248,81,73,.12)',   // red
    ];
    $chip_borders = [
      'rgba(16,185,129,.25)',
      'rgba(245,158,11,.25)',
      'rgba(20,184,166,.25)',
      'rgba(88,166,255,.25)',
      'rgba(139,92,246,.25)',
      'rgba(248,81,73,.25)',
    ];
    $chip_text = ['#34d399','#fbbf24','#2dd4bf','#58a6ff','#a78bfa','#f85149'];

    if ($tag_count > 0):
  ?>
    <p style="color:var(--text-muted);font-size:.875rem;margin-bottom:1rem;"><?php echo $tag_count; ?> tag<?php echo $tag_count !== 1 ? 's' : ''; ?></p>
    <div class="tags-container" id="tagsContainer">
      <?php $i = 0; while ($row = $result->fetch_assoc()):
        $ci = $i % 6;
      ?>
        <div class="tag-chip" id="chip-<?php echo $row['tag_id']; ?>" style="background:<?php echo $chip_colors[$ci]; ?>;border-color:<?php echo $chip_borders[$ci]; ?>;color:<?php echo $chip_text[$ci]; ?>">
          <?php echo htmlspecialchars($row['name']); ?>
          <form method="post" action="" style="display:inline" class="delete-form" data-id="<?php echo $row['tag_id']; ?>">
            <input type="hidden" name="tag_id" value="<?php echo $row['tag_id']; ?>">
            <button type="submit" name="delete" class="tag-delete-btn" title="Delete tag">✕</button>
          </form>
        </div>
      <?php $i++; endwhile; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-state-icon">🏷️</div>
      <h3>No tags yet</h3>
      <p>Add your first tag to start organizing your snippets.</p>
    </div>
  <?php endif; ?>
</main>

<script>
  document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const id   = this.dataset.id;
      const chip = document.getElementById('chip-' + id);
      if (!confirm('Delete this tag? This cannot be undone.')) return;
      chip.style.transition = 'all .3s ease';
      chip.style.opacity    = '0';
      chip.style.transform  = 'scale(.8)';
      setTimeout(() => this.submit(), 300);
    });
  });
</script>
</body>
</html>