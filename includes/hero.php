<section id="home" class="hero">
  <div class="hero-glow" aria-hidden="true"></div>
  <img class="hero-stamp" src="img/sleazy-rock-stamp.png" alt=""/>
  <div class="hero-inner">
    <div class="hero-meta">
      <span>Est. 2025</span>
      <span class="meta-divider">/</span>
      <span>Ottawa, ON &middot; CA</span>
    </div>
    <img class="hero-logo" src="img/logo-jeansking.png" alt="Jeans &amp; King"/>
    <p class="hero-tagline">Southern Rock &middot; Blues &middot; Soul &middot; Outlaw Country</p>
    <div class="hero-cta-row">
      <a class="btn btn-primary" href="#tour">See tour dates</a>
      <a class="btn btn-outline" href="#contact">Book the band</a>
    </div>
  </div>
  <div class="hero-scroll-cue">
    <span>Scroll</span>
    <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
  </div>
</section>

<div class="hero-marquee" aria-hidden="true">
  <div class="hero-marquee-track">
    <?php
    $venues = ['The Rainbow Bistro','Live on Elgin','Bluesfest Mainstage','The Whisky Bar','Festival du Voyageur','Legion 593','House of Targ','The Brass Monkey','Petit Chicago','Black Sheep Inn'];
    $all = array_merge($venues, $venues);
    foreach ($all as $v): ?>
      <span class="hero-marquee-item"><span><?= htmlspecialchars($v) ?></span><span class="star">&#10022;</span></span>
    <?php endforeach; ?>
  </div>
</div>
