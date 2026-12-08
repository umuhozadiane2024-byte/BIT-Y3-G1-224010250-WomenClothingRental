<div class="page-head payment-page-head">
  <div>
    <p class="eyebrow">FINANCE OVERVIEW</p>
    <h1>Payments</h1>
    <p class="payment-page-description">Track collections, outstanding balances, and rental transactions.</p>
  </div>
  <a class="btn" href="index.php?route=payment-create">Record payment</a>
</div>

<section class="cards dashboard-stats payment-stats" aria-label="Payment summary">
  <div class="card">
    <span>Total collected</span>
    <strong><?=e(format_currency_pair($summary['collected']))?></strong>
    <small>Across <?=e($summary['transactions'])?> transactions</small>
  </div>
  <div class="card">
    <span>Outstanding balance</span>
    <strong><?=e(format_currency_pair($summary['outstanding']))?></strong>
    <small>Remaining across all rentals</small>
  </div>
  <div class="card">
    <span>Transactions recorded</span>
    <strong><?=e($summary['transactions'])?></strong>
    <small>Payment records in the system</small>
  </div>
  <div class="card">
    <span>Rentals fully paid</span>
    <strong><?=e($summary['paid_rentals'])?> / <?=e($summary['rentals'])?></strong>
    <small><?=e($summary['rentals'] - $summary['paid_rentals'])?> rental(s) still need payment</small>
  </div>
</section>

<?php if(!$payments): ?>
  <section class="empty-state payment-empty">
    <h2>No rentals to show yet</h2>
    <p>Payment records will appear here after customers create rentals.</p>
    <a class="btn btn-secondary" href="index.php?route=rentals">View rentals</a>
  </section>
<?php else: ?>
  <section class="payment-records" aria-labelledby="payment-records-title">
    <div class="payment-records-heading">
      <div>
        <h2 id="payment-records-title">Rental payment records</h2>
        <p>Payment status reflects the total paid toward each rental.</p>
      </div>
      <div class="payment-tools">
        <label>Search records
          <input id="payment-search" type="search" placeholder="Customer, outfit, rental...">
        </label>
        <label>Payment status
          <select id="payment-status-filter">
            <option value="all">All statuses</option>
            <option value="paid">Paid</option>
            <option value="unpaid">Unpaid</option>
          </select>
        </label>
      </div>
    </div>
    <p class="payment-result-count" id="payment-result-count" role="status" aria-live="polite">Showing <?=e(count($payments))?> payment/rental records</p>

    <div class="table-wrap">
      <table class="payment-table">
        <thead>
          <tr>
            <th scope="col">Payment / rental</th>
            <th scope="col">Customer</th>
            <th scope="col">Rental details</th>
            <th scope="col">Rental total</th>
            <th scope="col">This payment</th>
            <th scope="col">Balance / status</th>
            <th scope="col">Method / date</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($payments as $p): ?>
            <?php
              $isPaid = (float) $p['total_paid'] >= (float) $p['rental_total'];
              $balance = max(0, (float) $p['rental_total'] - (float) $p['total_paid']);
            ?>
            <tr data-payment-row data-payment-status="<?=$isPaid?'paid':'unpaid'?>">
              <td>
                <strong><?=$p['payment_id'] === null ? 'Awaiting payment' : 'Payment #'.e($p['payment_id'])?></strong>
                <small>Rental #<?=e($p['rental_id'])?></small>
              </td>
              <td>
                <strong><?=e($p['username'])?></strong>
                <small><?=e($p['email'])?></small>
              </td>
              <td>
                <strong><?=e($p['outfit_name'])?></strong>
                <small><?=e($p['outfit_size'])?> · <?=e($p['outfit_color'])?></small>
                <small><?=e($p['start_date'])?> to <?=e($p['end_date'])?></small>
              </td>
              <td><?=e(format_currency_pair($p['rental_total']))?></td>
              <td><?=$p['amount'] === null ? '—' : e(format_currency_pair($p['amount']))?></td>
              <td>
                <strong><?=e(format_currency_pair($balance))?></strong>
                <span class="payment-badge <?=$isPaid?'payment-paid':'payment-unpaid'?>"><?=$isPaid?'Paid':'Unpaid'?></span>
              </td>
              <td>
                <strong><?=$p['method'] === null ? '—' : e(ucwords(str_replace('_', ' ', $p['method'])))?></strong>
                <small><?=$p['paid_at'] === null ? 'No transaction yet' : e($p['paid_at'])?></small>
              </td>
              <td>
                <?php if($p['payment_id'] !== null): ?>
                  <div class="payment-actions">
                    <a href="index.php?route=payment-edit&amp;id=<?=(int)$p['payment_id']?>">Edit</a>
                    <form method="post" action="index.php?route=payment-delete">
                      <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
                      <input type="hidden" name="id" value="<?=(int)$p['payment_id']?>">
                      <button class="link danger" data-confirm="Delete this payment?">Delete</button>
                    </form>
                  </div>
                <?php else: ?>
                  <a href="index.php?route=payment-create">Record</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr id="payment-no-results" hidden>
            <td colspan="8">No payment records match these filters.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>
