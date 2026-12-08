<section class="outfit-catalog" id="outfit-catalog">
<div class="page-head catalog-heading">
  <div><p class="eyebrow">FIND YOUR NEXT LOOK</p><h1>The collection</h1></div>
  <?php if(current_user() && current_user()['role']==='admin'): ?><a class="btn" href="index.php?route=outfit-create">Add outfit</a><?php endif; ?>
</div>
<label>Live search<input id="outfit-search" type="search" placeholder="Search name, size, or color"></label>
<div class="stock-summary" id="stock-summary" aria-live="polite">
  <div class="stock-count"><span>Outfits in stock</span><strong id="in-stock-count"><?=e($inventory['in_stock'])?></strong></div>
  <div class="stock-count rented-count"><span>Currently rented</span><strong id="rented-count"><?=e($inventory['rented'])?></strong></div>
</div>
<p class="catalog-note">Rented outfits and their photos remain visible so you can browse the full collection.</p>
<div class="outfit-grid" id="outfit-results"
     data-admin="<?=current_user() && current_user()['role']==='admin'?'1':'0'?>"
     data-logged-in="<?=current_user()?'1':'0'?>"
     data-csrf-token="<?=e(csrf_token())?>">
<?php foreach($outfits as $outfit): ?>
<article class="outfit-card">
  <img class="outfit-photo" src="<?=e($outfit['image_url'])?>" alt="<?=e($outfit['name'])?>" loading="lazy">
  <div class="outfit-info">
    <div class="outfit-meta"><span><?=e($outfit['size'])?></span><span><?=e($outfit['color'])?></span></div>
    <h2><?=e($outfit['name'])?></h2>
    <p class="outfit-price"><?=e(format_currency_pair($outfit['rental_price']))?><span> / day</span></p>
    <span class="availability <?=$outfit['available']?'available':'unavailable'?>"><?=e($outfit['available']?'Available':'Currently rented')?></span>
    <?php if(current_user() && current_user()['role']==='admin'): ?>
      <div class="outfit-actions"><a href="index.php?route=outfit-edit&amp;id=<?=(int)$outfit['outfit_id']?>">Edit</a><form method="post" action="index.php?route=outfit-delete"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$outfit['outfit_id']?>"><button class="link danger" data-confirm="Delete this outfit?">Delete</button></form></div>
    <?php elseif($outfit['available']): ?>
      <a class="btn rent-button" href="index.php?route=<?=current_user()?'rental-create':'login'?><?=current_user()?'&amp;outfit_id='.(int)$outfit['outfit_id']:''?>"><?=current_user()?'Rent this outfit':'Login to rent'?></a>
    <?php endif; ?>
  </div>
</article>
<?php endforeach; ?>
</div>
</section>
