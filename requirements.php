<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Requirements — SnipVault</title>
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
      <a href="profile.php">👤 Profile</a>
    </nav>
    <div class="app-nav-right">
      <a href="logout.php" class="btn btn-ghost btn-sm">Log Out</a>
    </div>
  </div>
</header>

<!-- ── Content ──────────────────────────────────────────────── -->
<main class="app-content">
  <div class="page-header">
    <h1>📋 <span>Project</span> Requirements</h1>
    <a href="profile.php" class="btn btn-ghost btn-sm">← Back to Profile</a>
  </div>

  <!-- Assignment Metadata Card -->
  <div class="req-meta-card" style="margin-bottom:2rem">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1.25rem">
      <div>
        <div class="req-meta-label">Assignment</div>
        <div class="req-meta-value">#12</div>
      </div>
      <div>
        <div class="req-meta-label">Student</div>
        <div class="req-meta-value">DELPHINE AWAH BIWONG</div>
      </div>
      <div>
        <div class="req-meta-label">Project</div>
        <div class="req-meta-value req-meta-project">Code Snippet Manager</div>
      </div>
      <div>
        <div class="req-meta-label">Status</div>
        <div class="req-meta-value"><span class="badge badge-emerald">✓ Completed</span></div>
      </div>
    </div>
  </div>

  <!-- Required Screens -->
  <div class="card" style="margin-bottom:1.5rem">
    <h3 style="font-size:.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);margin-bottom:1rem">Required Screens</h3>
    <div style="display:flex;flex-wrap:wrap;gap:.5rem">
      <?php
        $screens = ['Login','Snippets','Add/Edit Code','Tags','Search','Profile','Requirements'];
        foreach ($screens as $s) {
          echo "<span class='badge badge-emerald'>✓ $s</span>";
        }
      ?>
    </div>
  </div>

  <!-- Activities -->
  <div class="req-list">
    <?php
      $items = [
        'Implement Login screen/feature',
        'Implement Snippets screen/feature',
        'Implement Add/Edit Code screen/feature',
        'Implement Tags screen/feature',
        'Implement Search screen/feature',
        'Implement Profile | Requirements screen/feature',
      ];
      foreach ($items as $i => $item):
    ?>
      <div class="req-item fade-in" style="animation-delay:<?php echo $i * 60; ?>ms">
        <div class="req-num"><?php echo $i + 1; ?></div>
        <span style="font-size:.95rem;font-weight:500"><?php echo htmlspecialchars($item); ?></span>
        <span class="req-check">✓</span>
      </div>
    <?php endforeach; ?>
  </div>
</main>
</body>
</html>