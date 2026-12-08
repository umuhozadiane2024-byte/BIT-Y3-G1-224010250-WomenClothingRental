<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Diane Clothing Rental</title>
  <link rel="stylesheet" href="assets/css/style.css?v=<?=filemtime(__DIR__ . '/../../../public/assets/css/style.css')?>">
</head>
<body data-role="<?=current_user()?e(current_user()['role']):'guest'?>" data-page="<?=e($_GET['route'] ?? 'home')?>" data-usd-to-rwf-rate="<?=e(USD_TO_RWF_RATE)?>">
<nav class="navbar">
  <a class="brand" href="index.php?route=home">Diane Rentals</a>
  <button class="nav-toggle" type="button" aria-label="Toggle navigation">Menu</button>
  <div class="nav-links">
    <a href="index.php?route=home">Home</a>
    <a href="index.php?route=outfits">Browse outfits</a>
    <a href="index.php?route=contact">Contact us</a>
    <?php if(current_user()): ?>
      <a href="index.php?route=dashboard">Dashboard</a>
      <a href="index.php?route=rentals">Rentals</a>
      <?php if(current_user()['role']==='admin'): ?>
        <a href="index.php?route=payments">Payments</a>
        <a href="index.php?route=users">Users</a>
      <?php endif; ?>
      <span>Hello, <?=e(current_user()['username'])?></span>
      <a href="index.php?route=logout">Logout</a>
    <?php else: ?>
      <a href="index.php?route=login">Login</a>
      <a href="index.php?route=register">Register</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container">
<?php if($success=flash('success')): ?><div class="alert success"><?=e($success)?></div><?php endif; ?>
<?php if($error=flash('error')): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
