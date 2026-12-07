<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart - Online Electronic Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php
include_once __DIR__.'/db_connect.php';
$cat_nav = $conn->query('SELECT id, name FROM categories ORDER BY name');
?>
<nav style="display:flex;align-items:center;justify-content:space-between;background:var(--nav-bg);color:#fff;padding:0 32px 0 24px;box-shadow:0 2px 8px rgba(55,48,163,0.08);border-radius:0 0 18px 18px;min-height:64px;position:relative;">
    <span style="font-size:1.6em;font-weight:800;letter-spacing:1px;color:#ffe082;text-shadow:0 2px 8px #6366f1;">ElectroMart</span>
    <button class="hamburger" id="hamburgerMenu" aria-label="Toggle navigation" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <div class="nav-links" id="navLinks" style="display:flex;align-items:center;gap:24px;flex:1;justify-content:center;">
        <a href="about.php">🏢 About Us</a>

        <a href="index.php">🏠 Home</a>
        <a href="products.php">🛒 Products</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="policy.php">📃 Policy</a>
        <a href="feedback.php">💬 Feedback</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="orders.php">📦 Orders</a>
        <?php endif; ?>
    </div>
    <div style="display:flex;align-items:center;gap:12px;font-size:1em;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!--<span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>-->
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <span>/</span>
            <a href="register.php">Register</a>
        <?php endif; ?>
        <button class="theme-toggle" id="themeToggle" title="Toggle dark/light mode" style="margin-left:18px;">&#9788;</button>
    </div>
</nav>
<script>
(function(){
  function setTheme(dark) {
    document.body.classList.toggle('dark', dark);
    document.getElementById('themeToggle').innerHTML = dark ? '🌙' : '☀️';
    localStorage.setItem('theme', dark ? 'dark' : 'light');
  }
  var dark = localStorage.getItem('theme') === 'dark';
  setTheme(dark);
  document.getElementById('themeToggle').onclick = function() {
    dark = !dark;
    setTheme(dark);
  };
})();
// Modern dropdown toggle
$(function(){
    var nav = $('nav');
    var catLink = nav.find('a[href="#"]');
    var dropdown = nav.find('.cat-dropdown');
    catLink.on('mouseenter', function(){ dropdown.stop(true).fadeIn(120); });
    catLink.on('mouseleave', function(){ setTimeout(function(){ dropdown.fadeOut(120); }, 200); });
    dropdown.on('mouseenter', function(){ $(this).stop(true).fadeIn(120); });
    dropdown.on('mouseleave', function(){ $(this).fadeOut(120); });
});
// Hamburger menu toggle
document.addEventListener('DOMContentLoaded', function() {
    var hamburger = document.getElementById('hamburgerMenu');
    var navLinks = document.getElementById('navLinks');
    hamburger.addEventListener('click', function() {
        navLinks.classList.toggle('open');
        var expanded = hamburger.getAttribute('aria-expanded') === 'true';
        hamburger.setAttribute('aria-expanded', !expanded);
    });
});
</script>
<hr> 