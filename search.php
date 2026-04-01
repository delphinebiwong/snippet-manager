<?php include 'config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$query     = isset($_GET['query']) ? trim($_GET['query']) : '';
$results   = [];
$searched  = false;

if ($query !== '') {
  $searched  = true;
  $user_id   = $_SESSION['user_id'];
  $safe      = $conn->real_escape_string($query);
  $res       = $conn->query("SELECT * FROM snippets WHERE user_id='$user_id' AND (title LIKE '%$safe%' OR code LIKE '%$safe%') ORDER BY created_at DESC");
  if ($res) {
    while ($row = $res->fetch_assoc()) $results[] = $row;
  }
}

$lang_colors = [
  'javascript'=>'badge-amber','js'=>'badge-amber',
  'python'=>'badge-teal','py'=>'badge-teal',
  'php'=>'badge-purple',
  'sql'=>'badge-blue',
  'html'=>'badge-red',
  'css'=>'badge-blue',
  'bash'=>'badge-emerald','shell'=>'badge-emerald',
  'java'=>'badge-red',
  'typescript'=>'badge-blue','ts'=>'badge-blue',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search — SnipVault</title>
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
      <a href="search.php" class="active">🔍 Search</a>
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
    <h1>🔍 <span>Search</span> Snippets</h1>
  </div>

  <!-- Search Bar -->
  <form method="GET" action="" style="margin-bottom:2rem">
    <div class="search-bar-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" name="query" id="query" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search by title or code content…" autocomplete="off" autocorrect="off" autocapitalize="off">
    </div>
    <button type="submit" name="search" class="btn" style="margin-top:.75rem">Search</button>
  </form>

  <!-- Results -->
  <?php if ($searched): ?>
    <?php if (count($results) > 0): ?>
      <p class="search-results-meta">Found <strong><?php echo count($results); ?></strong> result<?php echo count($results) !== 1 ? 's' : ''; ?> for "<strong><?php echo htmlspecialchars($query); ?></strong>"</p>
      <div class="snippets-grid">
        <?php foreach ($results as $row):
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
              <button class="copy-btn" onclick="copyCode(this)">📋 Copy</button>
              <a href="add_edit.php?snippet_id=<?php echo $row['snippet_id']; ?>" class="btn btn-ghost btn-sm">✏️ Edit</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <div class="empty-state-icon">🔎</div>
        <h3>No results found</h3>
        <p>No snippets match "<strong><?php echo htmlspecialchars($query); ?></strong>". Try a different keyword.</p>
        <a href="add_edit.php" class="btn">Add a Snippet</a>
      </div>
    <?php endif; ?>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-state-icon">💡</div>
      <h3>Search your library</h3>
      <p>Type a keyword above to find snippets by title or code content.</p>
    </div>
  <?php endif; ?>
</main>

<script>
  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const pre = btn.closest('.snippet-card').querySelector('pre');
      navigator.clipboard.writeText(pre.textContent).then(() => {
        btn.textContent = '✓ Copied!';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = '📋 Copy'; btn.classList.remove('copied'); }, 2000);
      });
    });
  });
</script>
</body>
</html>