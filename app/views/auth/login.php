<section class="auth-card auth-card-login" aria-labelledby="login-title">
  <div class="auth-heading">
    <span class="login-eyebrow">WELCOME BACK</span>
    <h1 id="login-title">Sign in</h1>
    <p>Enter your email or username and password.</p>
  </div>

  <?php if($accountNotFound): ?>
    <div class="alert error">No account was found. Please <a href="index.php?route=register">create an account</a>.</div>
  <?php endif; ?>
  <?php foreach($errors as $error): ?><div class="alert error"><?=e($error)?></div><?php endforeach; ?>

  <div class="auth-options">
    <?php if($googleEnabled): ?>
      <a class="auth-google" href="index.php?route=google-auth"><?php require __DIR__ . '/google-icon.php'; ?>Continue with Google</a>
      <div class="auth-divider"><span>or</span></div>
    <?php else: ?>
      <a class="auth-google" href="index.php?route=google-auth"><?php require __DIR__ . '/google-icon.php'; ?>Continue with Google</a>
      <p class="auth-setup-note">Google sign-in needs setup by the site administrator.</p>
    <?php endif; ?>
  </div>

  <form class="auth-login-form" method="post" data-validate>
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <label>Email or username
      <input type="text" name="identifier" value="<?=e($identifier)?>" autocomplete="username" placeholder="you@example.com or username" required>
    </label>
    <label>Password
      <input type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
    </label>
    <button class="btn auth-submit" type="submit">Sign in</button>
  </form>

  <p class="login-register">New to Diane Rentals? <a href="index.php?route=register">Create an account</a></p>
</section>
