<?php
// Tour section — reads data/tour-dates.json, renders Featured + Accordion.
$tourData = @json_decode(@file_get_contents(__DIR__ . '/../data/tour-dates.json'), true) ?: ['shows' => []];
$shows = $tourData['shows'] ?? [];
$featured = $shows[0] ?? null;
$rest = array_slice($shows, 1);
?>
<section id="tour" class="section" data-screen-label="Tour">
  <header class="section-header">
    <span class="eyebrow">Where we'll be</span>
    <h2 class="section-title">Tour</h2>
    <p class="section-subtitle">Bars, festivals, the odd legion hall. Pull up a chair.</p>
  </header>

  <?php if ($featured): ?>
    <div class="tour-featured">
      <div class="tour-featured-eyebrow"><span class="star">✶</span>&nbsp; Next show &nbsp;<span class="star">✶</span></div>
      <div class="tour-featured-date">
        <div class="tour-featured-day"><?= htmlspecialchars($featured['day']) ?></div>
        <div class="tour-featured-monyear">
          <span class="month"><?= htmlspecialchars($featured['month']) ?></span>
          <span class="year"><?= htmlspecialchars($featured['year']) ?></span>
        </div>
      </div>
      <div class="tour-featured-venue"><?= htmlspecialchars($featured['venue']) ?></div>
      <div class="tour-featured-loc"><?= htmlspecialchars($featured['loc']) ?></div>
      <div class="tour-featured-meta">
        <span><?= htmlspecialchars($featured['doors']) ?></span><span>·</span>
        <span><?= htmlspecialchars($featured['age']) ?></span><span>·</span>
        <span><?= htmlspecialchars($featured['cover']) ?></span>
      </div>
      <?php if (!empty($featured['tickets_url'])): ?>
        <a class="btn btn-primary" href="<?= htmlspecialchars($featured['tickets_url']) ?>" target="_blank" rel="noopener">Get tickets</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <p class="tour-empty">No shows on the books. Check back soon.</p>
  <?php endif; ?>

  <?php if ($rest): ?>
    <div class="tour-accordion">
      <?php foreach ($rest as $i => $s): ?>
        <details class="tour-acc-item" <?= $i === 0 ? 'open' : '' ?>>
          <summary class="tour-acc-head">
            <span class="acc-date"><?= htmlspecialchars($s['month_short']) ?> <?= htmlspecialchars($s['day']) ?></span>
            <span class="acc-venue"><?= htmlspecialchars($s['venue']) ?></span>
            <span class="acc-loc"><?= htmlspecialchars($s['loc']) ?></span>
          </summary>
          <div class="tour-acc-body">
            <div class="acc-detail-row"><span class="label">Doors</span><span class="value"><?= htmlspecialchars($s['doors']) ?></span></div>
            <div class="acc-detail-row"><span class="label">Cover</span><span class="value"><?= htmlspecialchars($s['cover']) ?></span></div>
            <div class="acc-detail-row"><span class="label">Age</span><span class="value"><?= htmlspecialchars($s['age']) ?></span></div>
            <?php if (!empty($s['note'])): ?>
              <div class="acc-detail-row"><span class="label">Notes</span><span class="value"><?= htmlspecialchars($s['note']) ?></span></div>
            <?php endif; ?>
            <div class="acc-cta-row">
              <?php if (!empty($s['tickets_url'])): ?>
                <a class="btn btn-primary" href="<?= htmlspecialchars($s['tickets_url']) ?>" target="_blank" rel="noopener">Tickets</a>
              <?php endif; ?>
              <?php if (!empty($s['map_url'])): ?>
                <a class="btn btn-ghost" href="<?= htmlspecialchars($s['map_url']) ?>" target="_blank" rel="noopener">Map</a>
              <?php endif; ?>
            </div>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
