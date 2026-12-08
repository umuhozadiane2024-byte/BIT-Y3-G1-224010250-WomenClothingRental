<section class="auth-card" aria-labelledby="register-title">
  <div class="auth-heading">
    <span class="login-eyebrow">JOIN DIANE RENTALS</span>
    <h1 id="register-title">Create your account</h1>
    <p>Save your favorite looks and make renting easy.</p>
  </div>

  <div class="auth-options">
    <?php if($googleEnabled): ?>
      <a class="auth-google" href="index.php?route=google-auth"><?php require __DIR__ . '/google-icon.php'; ?>Continue with Google</a>
    <?php else: ?>
      <a class="auth-google" href="index.php?route=google-auth"><?php require __DIR__ . '/google-icon.php'; ?>Continue with Google</a>
      <p class="auth-setup-note">Google sign-in needs setup by the site administrator. Email sign-up is ready.</p>
    <?php endif; ?>

    <div class="auth-divider"><span>or</span></div>

    <details class="auth-email" <?=!empty($errors)?'open':''?>>
      <summary>Continue with email</summary>
      <?php foreach($errors as $error): ?><div class="alert error"><?=e($error)?></div><?php endforeach; ?>
      <form method="post" data-validate>
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
        <label>Username
          <input type="text" name="username" value="<?=e($username)?>" minlength="3" maxlength="50" pattern="[A-Za-z0-9_]+" autocomplete="username" required>
        </label>
        <label>Email
          <input type="email" name="email" value="<?=e($email)?>" autocomplete="email" required>
        </label>
        <label>Password
          <input type="password" name="password" minlength="8" autocomplete="new-password" required>
        </label>
        <button class="btn auth-submit" type="submit">Create account</button>
      </form>
    </details>
  </div>

  <p class="login-register">Already have an account? <a href="index.php?route=login">Sign in</a></p>
</section>
