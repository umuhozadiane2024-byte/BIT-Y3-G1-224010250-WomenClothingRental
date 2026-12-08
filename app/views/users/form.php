<section class="form-page"><h1><?=isset($user)?'Edit':'Create'?> User</h1><?php foreach($errors as $error): ?><div class="alert error"><?=e($error)?></div><?php endforeach; ?>
<form method="post" data-validate><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Username<input name="username" pattern="[A-Za-z0-9_]+" maxlength="50" value="<?=e($user['username']??'')?>" required></label>
<label>Email<input type="email" name="email" value="<?=e($user['email']??'')?>" required></label>
<?php if(!isset($user)): ?><label>Password<input type="password" name="password" minlength="8" required></label><?php endif; ?>
<label>Role<select name="role"><option value="customer" <?=isset($user)&&$user['role']==='customer'?'selected':''?>>customer</option><option value="admin" <?=isset($user)&&$user['role']==='admin'?'selected':''?>>admin</option></select></label>
<button class="btn" type="submit">Save user</button></form></section>
