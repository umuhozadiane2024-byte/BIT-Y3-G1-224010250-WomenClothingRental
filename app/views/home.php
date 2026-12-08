<section class="hero">
  <p class="hero-eyebrow">A BETTER WAY TO DRESS UP</p>
  <h1>Make every occasion feel like your own.</h1>
  <p>Discover a look you love, rent it for your moment, and make room for what comes next.</p>
  <div class="hero-actions">
  <a class="btn" href="#outfit-catalog">Explore the collection</a>
  <?php if(current_user()): ?>
    <a class="btn btn-secondary" href="index.php?route=dashboard">My dashboard</a>
  <?php else: ?>
    <a class="btn btn-secondary" href="index.php?route=register">Create an account</a>
  <?php endif; ?>
  </div>
</section>
<section class="cards home-features">
  <div class="card"><strong><span class="step-number">01</span> Discover</strong><span>Explore occasion-ready styles, sizes, and colors.</span></div>
  <div class="card"><strong><span class="step-number">02</span> Find your fit</strong><span>Check live availability and clear daily prices.</span></div>
  <div class="card"><strong><span class="step-number">03</span> Make it yours</strong><span>Request your dates and track your rental in one place.</span></div>
</section>
