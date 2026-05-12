<?php
$members = [
  ['num'=>1,'name'=>'Rob',  'role'=>'Guitar / Vocals','img'=>'img/member-rob.jpg',
   'bio'=>'Tone wizard. Pedal hoarder. Spent a decade studying the greats before finding his own voice. Will spend 45 minutes getting his sound right, then play a solo that makes you forget your own name.',
   'quote'=>"If it doesn't make you feel something, we're not doing it right."],
  ['num'=>2,'name'=>'Jeans','role'=>'Guitar / Vocals','img'=>'img/member-jeans.jpg',
   'bio'=>'Country roots, blues soul. Grew up on Merle and Waylon, then fell headfirst into blues rock. Always has a Telecaster in hand, basically a fifth limb at this point.',
   'quote'=>'A Tele through a dirty amp. That\'s all you need.'],
  ['num'=>3,'name'=>'Kurt', 'role'=>'Bass / Vocals','img'=>'img/member-kurt.jpg',
   'bio'=>"Eyes closed, hands draped over the neck like a piano player, that's Kurt. He doesn't watch the fretboard, he feels it. Holds down the low end with a groove you can't fake.",
   'quote'=>"You don't find the groove. You let it find you."],
  ['num'=>4,'name'=>'Matt', 'role'=>'Drums','img'=>'img/member-matt.jpg',
   'bio'=>"Jazz-trained, rock-unleashed. Matt keeps things steady in the pocket, until he doesn't. When \"Mad Matt\" goes off the rails with a solo, the rest of us hang on and enjoy the ride.",
   'quote'=>"Stay in the pocket. Unless the pocket gets boring."],
];
?>
<section id="band" class="section" data-screen-label="Band">
  <header class="section-header">
    <span class="eyebrow">The lineup</span>
    <h2 class="section-title">The Band</h2>
    <p class="section-subtitle">Four faces. One sound. Built on a swamp.</p>
  </header>
  <div class="band-grid">
    <?php foreach ($members as $m): ?>
    <article class="member-card">
      <div class="member-card-img"><img src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>" loading="lazy"/></div>
      <div class="member-card-body">
        <div class="member-card-num">Member &middot; 0<?= $m['num'] ?></div>
        <div class="member-card-name"><?= htmlspecialchars($m['name']) ?></div>
        <div class="member-card-role"><?= htmlspecialchars($m['role']) ?></div>
        <div class="member-card-bio"><?= htmlspecialchars($m['bio']) ?></div>
        <div class="member-card-quote">"<?= htmlspecialchars($m['quote']) ?>"</div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
