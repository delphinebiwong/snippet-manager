<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SnipVault — Your Code Snippet Manager</title>
  <meta name="description" content="Save, organize and discover code snippets across any language. Built for developers who value speed.">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="fonts/css/all.css">
</head>
<body>

<!-- ── Navigation ─────────────────────────────────────────────── -->
<nav class="landing-nav" id="mainNav">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">Snip<span>Vault</span></a>

    <div class="nav-links">
      <a href="#features">Features</a>
      <a href="#pricing">Pricing</a>
    </div>

    <div class="nav-cta">
      <a href="login.php" class="btn btn-ghost btn-sm">Log In</a>
      <a href="signup.php" class="btn btn-sm">Get Started →</a>
    </div>

    <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>

  <div class="mobile-menu" id="mobileMenu">
    <a href="#features">Features</a>
    <a href="#pricing">Pricing</a>
    <a href="login.php" class="btn btn-ghost">Log In</a>
    <a href="signup.php" class="btn">Get Started →</a>
  </div>
</nav>

<!-- ── Hero ───────────────────────────────────────────────────── -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="hero-eyebrow">🚀 Developer-first snippet manager</div>
      <h1>Store. Organize.<br><span class="gradient-text">Ship Faster.</span></h1>
      <p>SnipVault is your personal code library. Save reusable snippets, tag them by language, and find exactly what you need — instantly.</p>
      <div class="hero-actions">
        <a href="signup.php" class="btn">Start for Free</a>
        <a href="login.php" class="btn btn-ghost">Log In</a>
      </div>
    </div>
  </div>
</section>

<!-- ── Features ───────────────────────────────────────────────── -->
<section class="section section-alt" id="features">
  <div class="container">
    <div class="section-header">
      <span class="section-eyebrow">Why SnipVault?</span>
      <h2>Everything you need,<br>nothing you don't</h2>
      <p>A clean, focused environment to keep your best code at your fingertips.</p>
    </div>

    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">⚡</div>
        <h3>Lightning Fast Search</h3>
        <p>Find any snippet instantly by title, code content, or language. No more digging through old files.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🏷️</div>
        <h3>Smart Tagging</h3>
        <p>Organize snippets with flexible tags. Filter your library exactly the way your brain works.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🌐</div>
        <h3>Any Language</h3>
        <p>Python, JavaScript, PHP, SQL, Bash — SnipVault handles them all with beautiful syntax display.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🔒</div>
        <h3>Secure & Private</h3>
        <p>Your code is yours. Bcrypt-hashed passwords and session-based auth keep your snippets safe.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">📋</div>
        <h3>One-Click Copy</h3>
        <p>Copy any snippet to your clipboard with a single click. Paste it straight into your editor.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">📊</div>
        <h3>Admin Insights</h3>
        <p>Admins get a full dashboard with language usage charts, user activity, and snippet statistics.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Pricing ────────────────────────────────────────────────── -->
<section class="section" id="pricing">
  <div class="container">
    <div class="section-header">
      <span class="section-eyebrow">Pricing</span>
      <h2>Simple, honest pricing</h2>
      <p>Start free. Upgrade when you need more power.</p>
    </div>

    <div class="pricing-grid">
      <!-- Free -->
      <div class="pricing-card">
        <p class="pricing-plan">Free</p>
        <div class="pricing-price">0 <small style="font-size:1.1rem;font-weight:400;color:var(--text-secondary)">FCFA</small></div>
        <p class="pricing-period">Forever free</p>
        <p class="pricing-desc">Perfect to get started and explore the platform.</p>
        <ul class="pricing-features">
          <li>Up to 20 snippets</li>
          <li>Basic search</li>
          <li>5 tags</li>
          <li>Community support</li>
        </ul>
        <a href="signup.php" class="btn btn-ghost">Get Started Free</a>
      </div>

      <!-- Pro (popular) -->
      <div class="pricing-card popular">
        <div class="popular-badge">Most Popular</div>
        <p class="pricing-plan">Pro</p>
        <div class="pricing-price">1,000 <small style="font-size:1.1rem;font-weight:400;color:var(--text-secondary)">FCFA</small></div>
        <p class="pricing-period">per month</p>
        <p class="pricing-desc">For developers who code every day.</p>
        <ul class="pricing-features">
          <li>Unlimited snippets</li>
          <li>Advanced search + filters</li>
          <li>Unlimited tags</li>
          <li>Priority support</li>
          <li>Export snippets</li>
        </ul>
        <a href="signup.php" class="btn">Start Pro Plan</a>
      </div>

      <!-- Premium -->
      <div class="pricing-card">
        <p class="pricing-plan">Premium</p>
        <div class="pricing-price">3,000 <small style="font-size:1.1rem;font-weight:400;color:var(--text-secondary)">FCFA</small></div>
        <p class="pricing-period">per month</p>
        <p class="pricing-desc">For teams and power users who need it all.</p>
        <ul class="pricing-features">
          <li>Everything in Pro</li>
          <li>Team collaboration</li>
          <li>Admin dashboard</li>
          <li>API access</li>
          <li>Dedicated support</li>
        </ul>
        <a href="signup.php" class="btn btn-amber">Go Premium</a>
      </div>
    </div>
  </div>
</section>

<!-- ── Footer ─────────────────────────────────────────────────── -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand">SnipVault</div>
      <div class="footer-links">
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="login.php">Log In</a>
        <a href="signup.php">Sign Up</a>
      </div>
    </div>
    <p class="footer-copy">© 2025 SnipVault. Built for developers, by developers.</p>
  </div>
</footer>

<script>
  // Sticky nav scroll effect
  const nav = document.getElementById('mainNav');
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 20);
  });

  // Hamburger + mobile menu
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('open');
    mobileMenu.classList.toggle('open');
  });

  // Close mobile menu when link clicked
  mobileMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      hamburger.classList.remove('open');
      mobileMenu.classList.remove('open');
    });
  });
</script>

</body>
</html>