<?php include 'config.php'; 
  if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
  }

  $admin_id = $_SESSION['user_id'];
  $stmt = $conn->prepare("SELECT username, email, avatar, role FROM users WHERE user_id=?");
  $stmt->bind_param("i", $admin_id); $stmt->execute();
  $admin_user = $stmt->get_result()->fetch_assoc();

  // Stats
  $total_users    = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
  $total_snippets = $conn->query("SELECT COUNT(*) AS c FROM snippets")->fetch_assoc()['c'];
  $total_tags     = $conn->query("SELECT COUNT(*) AS c FROM tags")->fetch_assoc()['c'];

  // Language chart data
  $lang_res    = $conn->query("SELECT language, COUNT(*) AS cnt FROM snippets GROUP BY language ORDER BY cnt DESC");
  $lang_data   = [];
  $colors      = ['#10b981','#f59e0b','#14b8a6','#58a6ff','#a78bfa','#f85149','#fb923c','#84cc16'];
  $ci          = 0;
  while ($row = $lang_res->fetch_assoc()) {
    $lang_data[] = ['language'=>$row['language'],'count'=>$row['cnt'],'color'=>$colors[$ci % count($colors)]];
    $ci++;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — SnipVault</title>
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
      <a href="admin.php" class="active">⚙️ Admin</a>
    </nav>
    <div class="app-nav-right">
      <a href="logout.php" class="btn btn-ghost btn-sm">Log Out</a>
    </div>
  </div>
</header>

<!-- ── Content ──────────────────────────────────────────────── -->
<main class="app-content">
  <div class="page-header">
    <h1>⚙️ <span>Admin</span> Dashboard</h1>
  </div>

  <!-- Admin Profile Header -->
  <div class="admin-profile-header">
    <?php if (!empty($admin_user['avatar']) && $admin_user['avatar'] !== 'avatar.png' && file_exists('image/'.$admin_user['avatar'])): ?>
      <img src="image/<?php echo htmlspecialchars($admin_user['avatar']); ?>" class="admin-avatar-img" alt="Admin">
    <?php else: ?>
      <div style="width:56px;height:56px;border-radius:50%;background:var(--grad-brand);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;color:#000;border:2px solid var(--emerald-500)">
        <?php echo strtoupper(substr($admin_user['username'], 0, 1)); ?>
      </div>
    <?php endif; ?>
    <div class="admin-info">
      <h3><?php echo htmlspecialchars($admin_user['username']); ?></h3>
      <p class="admin-email"><?php echo htmlspecialchars($admin_user['email']); ?></p>
    </div>
    <span class="badge badge-admin" style="margin-left:auto"><?php echo ucfirst($admin_user['role']); ?></span>
  </div>

  <!-- Stats Row -->
  <div class="admin-stats-row">
    <div class="admin-stat">
      <div class="admin-stat-label">Total Users</div>
      <div class="admin-stat-value"><?php echo $total_users; ?></div>
    </div>
    <div class="admin-stat">
      <div class="admin-stat-label">Total Snippets</div>
      <div class="admin-stat-value"><?php echo $total_snippets; ?></div>
    </div>
    <div class="admin-stat">
      <div class="admin-stat-label">Total Tags</div>
      <div class="admin-stat-value"><?php echo $total_tags; ?></div>
    </div>
    <div class="admin-stat">
      <div class="admin-stat-label">Languages Used</div>
      <div class="admin-stat-value"><?php echo count($lang_data); ?></div>
    </div>
  </div>

  <!-- Language Chart -->
  <?php if (count($lang_data) > 0): ?>
  <section class="chart-section">
    <div class="chart-card">
      <h3>Language Distribution</h3>
      <div class="chart-container">
        <canvas id="languageChart" width="320" height="320"></canvas>
      </div>
      <div class="chart-legend">
        <?php foreach ($lang_data as $d): ?>
          <div class="legend-item">
            <div class="legend-color" style="background:<?php echo $d['color']; ?>"></div>
            <span class="legend-text"><?php echo htmlspecialchars($d['language']); ?> (<?php echo $d['count']; ?>)</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- All Snippets Table -->
  <div class="card" style="padding:0;overflow:hidden">
    <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border)">
      <h3 style="font-size:.9rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-secondary);margin:0">All User Snippets</h3>
    </div>
    <div class="table-wrap" style="border:none;border-radius:0">
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Language</th>
            <th>User</th>
            <th>Email</th>
            <th>Role</th>
            <th>Code</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $q = "SELECT s.snippet_id, s.title, s.language, s.code, u.username, u.email, u.role
                  FROM snippets s JOIN users u ON s.user_id=u.user_id ORDER BY u.username, s.title";
            $res = $conn->query($q);
            while ($row = $res->fetch_assoc()):
          ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
              <td><span class="badge badge-emerald" style="font-size:.72rem"><?php echo htmlspecialchars($row['language']); ?></span></td>
              <td><?php echo htmlspecialchars($row['username']); ?></td>
              <td style="color:var(--text-secondary);font-size:.85rem"><?php echo htmlspecialchars($row['email']); ?></td>
              <td><span class="badge <?php echo $row['role']==='admin'?'badge-amber':'badge-teal'; ?>" style="font-size:.7rem"><?php echo ucfirst($row['role']); ?></span></td>
              <td>
                <button class="toggle-btn" onclick="toggleRow(this)">Show Code</button>
                <pre style="display:none;margin-top:.75rem;font-size:.8rem"><?php echo htmlspecialchars($row['code']); ?></pre>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<script>
  const langData = <?php echo json_encode($lang_data); ?>;

  function toggleRow(btn) {
    const pre = btn.nextElementSibling;
    const show = pre.style.display === 'none';
    pre.style.display = show ? 'block' : 'none';
    btn.textContent   = show ? 'Hide Code' : 'Show Code';
  }

  function drawChart() {
    if (!langData.length) return;
    const canvas = document.getElementById('languageChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const total = langData.reduce((s, d) => s + d.count, 0);
    const cx = canvas.width / 2, cy = canvas.height / 2;
    const outerR = Math.min(cx, cy) - 10;
    const innerR = outerR * 0.52;
    let angle = -Math.PI / 2;

    langData.forEach(d => {
      const slice = (d.count / total) * Math.PI * 2;
      ctx.beginPath();
      ctx.moveTo(cx, cy);
      ctx.arc(cx, cy, outerR, angle, angle + slice);
      ctx.closePath();
      ctx.fillStyle = d.color;
      ctx.fill();
      ctx.strokeStyle = '#0d1117';
      ctx.lineWidth = 3;
      ctx.stroke();

      const pct = Math.round((d.count / total) * 100);
      if (pct > 5) {
        const mid = angle + slice / 2;
        const tx  = cx + Math.cos(mid) * (outerR * .72);
        const ty  = cy + Math.sin(mid) * (outerR * .72);
        ctx.fillStyle  = '#fff';
        ctx.font       = 'bold 13px "Space Grotesk", sans-serif';
        ctx.textAlign  = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(pct + '%', tx, ty);
      }
      angle += slice;
    });

    // Donut hole
    ctx.beginPath();
    ctx.arc(cx, cy, innerR, 0, Math.PI * 2);
    ctx.fillStyle = '#161b22';
    ctx.fill();

    // Center text
    ctx.fillStyle = '#e6edf3';
    ctx.font = `bold 22px "Space Grotesk", sans-serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(total, cx, cy - 10);
    ctx.fillStyle = '#8b949e';
    ctx.font = `12px "Space Grotesk", sans-serif`;
    ctx.fillText('snippets', cx, cy + 12);
  }

  window.addEventListener('load', drawChart);
</script>
</body>
</html>