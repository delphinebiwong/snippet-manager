<?php include 'config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Snippets — SnipVault</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="app-page">

<!-- ── Top Bar ──────────────────────────────────────────────── -->
<header class="app-topbar">
  <div class="app-topbar-inner">
    <a href="snippets.php" class="app-logo">SnipVault</a>
    <nav class="app-nav">
      <a href="snippets.php" class="active">📄 Snippets</a>
      <a href="add_edit.php">➕ New</a>
      <a href="tags.php">🏷️ Tags</a>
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
    <h1>My <span>Snippets</span></h1>
    <a href="add_edit.php" class="btn">➕ Add New Snippet</a>
  </div>

  <?php
    $user_id = $_SESSION['user_id'];
    $result  = $conn->query("SELECT * FROM snippets WHERE user_id='$user_id' ORDER BY created_at DESC");
    $count   = $result ? $result->num_rows : 0;

    // Language → badge color map
    $lang_colors = [
      'javascript'=>'badge-amber','js'=>'badge-amber',
      'python'=>'badge-teal','py'=>'badge-teal',
      'php'=>'badge-purple',
      'sql'=>'badge-blue',
      'html'=>'badge-red',
      'css'=>'badge-blue',
      'bash'=>'badge-emerald','shell'=>'badge-emerald',
      'java'=>'badge-red',
      'c'=>'badge-teal','cpp'=>'badge-teal','c++'=>'badge-teal',
      'typescript'=>'badge-blue','ts'=>'badge-blue',
    ];

    if ($count > 0):
  ?>
    <div class="snippets-grid" id="snippetsGrid">
      <?php while ($row = $result->fetch_assoc()):
        $lang = strtolower(trim($row['language']));
        $badge_class = $lang_colors[$lang] ?? 'badge-emerald';
      ?>
        <div class="snippet-card fade-in">
          <div class="snippet-card-header">
            <span class="snippet-card-title"><?php echo htmlspecialchars($row['title']); ?></span>
            <span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($row['language']); ?></span>
          </div>
          <div class="snippet-card-body">
            <pre><?php echo htmlspecialchars($row['code']); ?></pre>
          </div>
          <div class="snippet-card-footer">
            <button class="copy-btn" onclick="copySnippet(this, <?php echo $row['snippet_id']; ?>)">📋 Copy</button>
            <a href="add_edit.php?snippet_id=<?php echo $row['snippet_id']; ?>" class="btn btn-ghost btn-sm">✏️ Edit</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-state-icon">📭</div>
      <h3>No snippets yet</h3>
      <p>Save your first reusable piece of code and start building your personal library.</p>
      <a href="add_edit.php" class="btn">Create First Snippet</a>
    </div>
  <?php endif; ?>
</main>

<script>
  // Store code values for copy
  const snippetData = {};
  document.querySelectorAll('.snippet-card').forEach((card, i) => {
    const pre = card.querySelector('pre');
    const btn = card.querySelector('.copy-btn');
    btn.addEventListener('click', () => {
      navigator.clipboard.writeText(pre.textContent).then(() => {
        btn.textContent = '✓ Copied!';
        btn.classList.add('copied');
        setTimeout(() => {
          btn.textContent = '📋 Copy';
          btn.classList.remove('copied');
        }, 2000);
      });
    });
  });
</script>
</body>
</html>