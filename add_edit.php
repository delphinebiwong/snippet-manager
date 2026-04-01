<?php include 'config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id       = $_GET['snippet_id'] ?? null;
$title    = "";
$code     = "";
$language = "";

if ($id) {
  $result = $conn->query("SELECT * FROM snippets WHERE snippet_id='$id'");
  if ($result->num_rows > 0) {
    $row      = $result->fetch_assoc();
    $title    = $row['title'];
    $code     = $row['code'];
    $language = $row['language'];
  }
}

if (isset($_POST['save'])) {
  $title    = $_POST['title'];
  $code     = $_POST['code'];
  $language = $_POST['language'];
  $user_id  = $_SESSION['user_id'];

  if ($id) {
    $stmt = $conn->prepare("UPDATE snippets SET title=?, code=?, language=? WHERE snippet_id=?");
    $stmt->bind_param("ssss", $title, $code, $language, $id);
  } else {
    $stmt = $conn->prepare("INSERT INTO snippets (user_id, title, code, language) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $user_id, $title, $code, $language);
  }
  $stmt->execute();
  $stmt->close();
  header("Location: snippets.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $id ? 'Edit Snippet' : 'New Snippet'; ?> — SnipVault</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="app-page">

<!-- ── Top Bar ──────────────────────────────────────────────── -->
<header class="app-topbar">
  <div class="app-topbar-inner">
    <a href="snippets.php" class="app-logo">SnipVault</a>
    <nav class="app-nav">
      <a href="snippets.php">📄 Snippets</a>
      <a href="add_edit.php" class="active">➕ New</a>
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
    <h1><?php echo $id ? '✏️ <span>Edit</span> Snippet' : '➕ <span>New</span> Snippet'; ?></h1>
    <a href="snippets.php" class="btn btn-ghost btn-sm">← Back to Snippets</a>
  </div>

  <form method="post" action="" class="editor-section">
    <div class="form-group">
      <label for="title">Snippet Title</label>
      <input type="text" name="title" id="title" placeholder="e.g. Debounce function in JS" value="<?php echo htmlspecialchars($title); ?>" required>
    </div>

    <div class="form-group">
      <label for="language">Programming Language</label>
      <select name="language" id="language" required>
        <option value="" disabled <?php echo !$language ? 'selected' : ''; ?>>Select a language…</option>
        <?php
          $langs = ['Bash','C','C++','CSS','Dart','Go','HTML','Java','JavaScript','Kotlin','PHP','Python','Ruby','Rust','SQL','Swift','TypeScript','Other'];
          foreach ($langs as $l) {
            $selected = (strtolower($language) === strtolower($l)) ? 'selected' : '';
            echo "<option value=\"$l\" $selected>$l</option>";
          }
          // If existing language not in list, add it
          if ($language && !in_array($language, $langs)) {
            echo "<option value=\"$language\" selected>$language</option>";
          }
        ?>
      </select>
    </div>

    <div class="form-group">
      <label for="code">Code</label>
      <textarea name="code" id="code" placeholder="// Paste your code here…" required rows="16"><?php echo htmlspecialchars($code); ?></textarea>
      <div class="editor-footer">
        <span class="char-count" id="charCount">0 chars · 0 lines</span>
        <div style="display:flex;gap:.75rem">
          <button type="button" class="btn btn-ghost btn-sm" onclick="clearCode()">Clear</button>
          <button type="submit" name="save" class="btn"><?php echo $id ? 'Save Changes' : 'Save Snippet'; ?></button>
        </div>
      </div>
    </div>
  </form>
</main>

<script>
  const codeArea = document.getElementById('code');
  const counter  = document.getElementById('charCount');

  function updateCount() {
    const chars = codeArea.value.length;
    const lines = codeArea.value ? codeArea.value.split('\n').length : 0;
    counter.textContent = `${chars.toLocaleString()} chars · ${lines} lines`;
  }
  codeArea.addEventListener('input', updateCount);
  updateCount();

  function clearCode() {
    if (codeArea.value && confirm('Clear the code area?')) {
      codeArea.value = '';
      updateCount();
    }
  }

  // Tab key support in textarea
  codeArea.addEventListener('keydown', (e) => {
    if (e.key === 'Tab') {
      e.preventDefault();
      const s = codeArea.selectionStart;
      const v = codeArea.value;
      codeArea.value = v.substring(0, s) + '  ' + v.substring(codeArea.selectionEnd);
      codeArea.selectionStart = codeArea.selectionEnd = s + 2;
      updateCount();
    }
  });
</script>
</body>
</html>