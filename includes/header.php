<?php
if (!isset($pageTitle)) { $pageTitle = 'Mwololu & Sons | Agricultural Solutions'; }
if (!isset($pageDesc))  { $pageDesc  = 'Farm consulting — soil health, crop planning, IPM, and sustainable yield optimization.'; }
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php">
      <span class="brand-mark">🌿</span>
      <span class="brand-name">Mwololu & Sons<small>Agricultural &amp; Solutions</small></span>
    </a>
    <button class="nav-toggle" aria-label="Toggle navigation" onclick="document.getElementById('primary-nav').classList.toggle('open')">☰</button>
    <nav id="primary-nav" class="primary-nav">
      <a href="index.php"      class="<?= $current==='index.php'?'active':'' ?>">Home</a>
      <a href="blog.php"       class="<?= ($current==='blog.php'||$current==='post.php')?'active':'' ?>">Services</a>
      <a href="calculator.php" class="<?= $current==='calculator.php'?'active':'' ?>">Calculator</a>
      <a href="contact.php"    class="<?= $current==='contact.php'?'active':'' ?>">Contact</a>
    </nav>
  </div>
</header>
<main>
