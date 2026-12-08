<section class="form-page"><h1><?=isset($payment)?'Edit':'Record'?> Payment</h1>
<?php foreach($errors as $error): ?><div class="alert error"><?=e($error)?></div><?php endforeach; ?>
<form method="post" data-validate><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Rental<select name="rental_id" required><option value="">Choose rental</option><?php foreach($rentals as $r): ?><option value="<?=(int)$r['rental_id']?>" <?=isset($payment)&&$payment['rental_id']==$r['rental_id']?'selected':''?>>#<?=e($r['rental_id'])?> - <?=e(format_currency_pair($r['total']))?><?=isset($r['username'])?' - '.e($r['username']):''?></option><?php endforeach; ?></select></label>
<label>Amount (USD)<input id="payment-amount" type="number" name="amount" min="0" step="0.01" value="<?=e($payment['amount']??'')?>" required></label>
<small id="payment-amount-conversion" class="currency-note">Payment amounts are entered in US dollars; the equivalent Rwandan francs are shown after entry.</small>
<label>Method<select name="method"><?php foreach(['cash','mobile_money','card','bank'] as $method): ?><option <?=isset($payment)&&$payment['method']===$method?'selected':''?>><?=e($method)?></option><?php endforeach; ?></select></label>
<button class="btn" type="submit">Save payment</button></form></section>
