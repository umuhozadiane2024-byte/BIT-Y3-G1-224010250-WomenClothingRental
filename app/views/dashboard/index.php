<section class="dashboard-heading">
  <p class="eyebrow"><?= $isAdmin ? 'ADMINISTRATION' : 'YOUR ACCOUNT' ?></p>
  <h1><?= $isAdmin ? 'Admin dashboard' : 'Welcome, ' . e(current_user()['username']) ?></h1>
  <p><?= $isAdmin ? 'A quick view of your inventory and rental activity.' : 'Track your outfit requests and rental dates.' ?></p>
</section>

<?php if($isAdmin): ?>
<section class="cards dashboard-stats">
  <div class="card"><span>Outfit styles</span><strong><?=e($stats['outfits'])?></strong></div>
  <div class="card"><span>In stock</span><strong><?=e($stats['in_stock'])?></strong></div>
  <div class="card"><span>All rentals</span><strong><?=e($stats['rentals'])?></strong></div>
  <div class="card"><span>Pending requests</span><strong><?=e($stats['pending'])?></strong></div>
  <div class="card"><span>Payments received</span><strong><?=e(format_currency_pair($stats['payments']))?></strong></div>
</section>
<div class="dashboard-actions">
  <a class="btn" href="index.php?route=outfit-create">Add outfit</a>
  <a class="btn btn-secondary" href="index.php?route=rentals">Manage rentals</a>
  <a class="btn btn-secondary" href="index.php?route=users">Manage users</a>
</div>
<h2>Recent rental activity</h2>
<?php else: ?>
<section class="cards dashboard-stats">
  <div class="card"><span>My rentals</span><strong><?=e($stats['rentals'])?></strong></div>
  <div class="card"><span>Active requests</span><strong><?=e($stats['active'])?></strong></div>
</section>
<div class="dashboard-actions">
  <a class="btn" href="index.php?route=outfits">Browse outfits</a>
  <a class="btn btn-secondary" href="index.php?route=rental-create">Request a rental</a>
</div>
<h2>My recent rentals</h2>
<?php endif; ?>

<?php if($recent): ?>
<div class="table-wrap"><table>
  <thead><tr>
    <th>Outfit</th>
    <?php if($isAdmin): ?><th>Customer</th><?php endif; ?>
    <th>Rental dates</th><th>Total</th><th>Status</th>
  </tr></thead>
  <tbody>
  <?php foreach($recent as $rental): ?>
    <tr>
      <td><?=e($rental['outfit_name'])?></td>
      <?php if($isAdmin): ?><td><?=e($rental['username'])?></td><?php endif; ?>
      <td><?=e($rental['start_date'])?> to <?=e($rental['end_date'])?></td>
      <td><?=e(format_currency_pair($rental['total']))?></td>
      <td><?=e(ucfirst($rental['status']))?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php else: ?>
<div class="empty-state">
  <h2><?= $isAdmin ? 'No rentals yet' : 'Your rental list is empty' ?></h2>
  <p><?= $isAdmin ? 'New customer requests will appear here.' : 'Browse the catalog to find an outfit for your next event.' ?></p>
  <?php if(!$isAdmin): ?><a class="btn" href="index.php?route=outfits">Browse outfits</a><?php endif; ?>
</div>
<?php endif; ?>
