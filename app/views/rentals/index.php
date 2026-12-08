<div class="page-head"><h1>Rentals</h1><a class="btn" href="index.php?route=rental-create">Create rental</a></div>
<div class="table-wrap"><table><thead><tr><th>Rental ID</th><th>Outfit details</th><th>Customer</th><th>Rental and return dates</th><th>Daily rate</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php if (!$rentals): ?><tr><td colspan="8">No rentals found.</td></tr><?php endif; ?>
<?php foreach($rentals as $r): ?>
<tr>
  <td>#<?=e($r['rental_id'])?></td>
  <td><?=e($r['outfit_name'])?><br>Size: <?=e($r['outfit_size'])?><br>Color: <?=e($r['outfit_color'])?></td>
  <td><?=e($r['username'])?><br><?=e($r['email'])?></td>
  <td>Rented: <?=e($r['start_date'])?><br>Return by: <?=e($r['end_date'])?></td>
  <td><?=e(format_currency_pair($r['daily_rate']))?> / day</td>
  <td><?=e(format_currency_pair($r['total']))?></td>
  <td><?=e(ucfirst($r['status']))?></td>
  <td><a href="index.php?route=rental-edit&amp;id=<?=(int)$r['rental_id']?>">Edit</a><?php if(current_user()['role']==='admin'): ?><form class="inline" method="post" action="index.php?route=rental-delete"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$r['rental_id']?>"><button class="link danger" data-confirm="Delete this rental?">Delete</button></form><?php endif; ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
