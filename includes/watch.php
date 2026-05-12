<?php
$videos = [
  ['title'=>'Live at Live on Elgin','tag'=>'Apr 2025','thumb'=>'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=1200&q=80&auto=format&fit=crop'],
  ['title'=>'Whiskey Sundown','tag'=>'Studio · 2025','thumb'=>'https://images.unsplash.com/photo-1471478331149-c72f17e33c73?w=600&q=80&auto=format&fit=crop'],
  ['title'=>'Patio Session #3','tag'=>'Aug 2025','thumb'=>'https://images.unsplash.com/photo-1485579149621-3123dd979885?w=600&q=80&auto=format&fit=crop'],
  ['title'=>'Whisky Bar Encore','tag'=>'Sep 2025','thumb'=>'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=600&q=80&auto=format&fit=crop'],
];
?>
<section id="watch" class="section section-tobacco" data-screen-label="Watch">
  <div class="section-tobacco-inner">
    <header class="section-header">
      <span class="eyebrow">Live from the swamp</span>
      <h2 class="section-title">Watch</h2>
      <p class="section-subtitle">A few clips off the road. The rest live on YouTube.</p>
    </header>
    <div class="watch-frame" id="js-watch-frame">
      <img id="js-watch-img" src="<?= htmlspecialchars($videos[0]['thumb']) ?>" alt="<?= htmlspecialchars($videos[0]['title']) ?>" loading="lazy"/>
      <div class="watch-play" aria-hidden="true">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
      </div>
      <div class="watch-meta">
        <div class="watch-title" id="js-watch-title"><?= htmlspecialchars($videos[0]['title']) ?></div>
        <div class="watch-stamp" id="js-watch-stamp"><?= htmlspecialchars($videos[0]['tag']) ?></div>
      </div>
    </div>
    <div class="watch-thumbs">
      <?php foreach ($videos as $i => $v): ?>
      <button class="watch-thumb<?= $i === 0 ? ' is-active' : '' ?>"
              data-thumb="<?= htmlspecialchars($v['thumb']) ?>"
              data-title="<?= htmlspecialchars($v['title']) ?>"
              data-stamp="<?= htmlspecialchars($v['tag']) ?>">
        <img src="<?= htmlspecialchars($v['thumb']) ?>" alt="<?= htmlspecialchars($v['title']) ?>" loading="lazy"/>
        <span class="watch-thumb-label"><?= htmlspecialchars($v['title']) ?></span>
      </button>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:28px;">
      <a class="btn btn-outline" href="https://youtube.com" target="_blank" rel="noopener">Full playlist on YouTube</a>
    </div>
  </div>
</section>
