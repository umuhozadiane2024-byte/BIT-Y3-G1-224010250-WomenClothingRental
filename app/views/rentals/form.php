<section class="form-page"><h1><?=isset($rental)?'Edit':'Create'?> Rental</h1>
<?php foreach($errors as $error): ?><div class="alert error"><?=e($error)?></div><?php endforeach; ?>
<form method="post" data-validate><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<?php if(!isset($rental)): ?><label>Outfit<select name="outfit_id" required><option value="">Choose outfit</option><?php foreach($outfits as $o): ?><option value="<?=(int)$o['outfit_id']?>" <?=(int)$selectedOutfitId===(int)$o['outfit_id']?'selected':''?>><?=e($o['name'])?> - <?=e(format_currency_pair($o['rental_price']))?>/day</option><?php endforeach; ?></select></label><?php endif; ?>
<label>Rental start date<input type="date" name="start_date" value="<?=e($rental['start_date']??'')?>" required></label>
<label>Expected return date<input type="date" name="end_date" value="<?=e($rental['end_date']??'')?>" required></label>
<?php if(isset($rental)&&current_user()['role']==='admin'): ?><label>Status<select name="status"><?php foreach(['pending','approved','returned','cancelled'] as $status): ?><option <?=$rental['status']===$status?'selected':''?>><?=e($status)?></option><?php endforeach; ?></select></label><?php endif; ?>
<button class="btn" type="submit">Save rental</button></form></section>
