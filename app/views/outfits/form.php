<section class="form-page"><h1><?=isset($outfit)?'Edit':'Add'?> Outfit</h1>
<?php foreach($errors as $error): ?><div class="alert error"><?=e($error)?></div><?php endforeach; ?>
<form method="post" data-validate>
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Name<input name="name" maxlength="150" value="<?=e($outfit['name']??'')?>" required></label>
<label>Size<select name="size" required><?php foreach(['XS','S','M','L','XL','XXL'] as $size): ?><option <?=isset($outfit)&&$outfit['size']===$size?'selected':''?>><?=e($size)?></option><?php endforeach; ?></select></label>
<label>Color<input name="color" maxlength="50" value="<?=e($outfit['color']??'')?>" required></label>
<label>Rental price (USD per day)<input name="rental_price" type="number" min="0" step="0.01" value="<?=e($outfit['rental_price']??'')?>" required></label>
<label>Image path or URL<input name="image_url" maxlength="500" value="<?=e($outfit['image_url']??'assets/images/outfit-placeholder.svg')?>" placeholder="assets/images/outfit-1.jpg" required></label>
<label><input type="checkbox" name="available" <?=!isset($outfit)||$outfit['available']?'checked':''?>> Available</label>
<button class="btn" type="submit">Save outfit</button>
</form></section>
