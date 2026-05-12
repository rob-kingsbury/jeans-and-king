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
    <?php
      $fDate = htmlspecialchars($featured['day'] . ' ' . $featured['month'] . ' ' . $featured['year']);
    ?>
    <div class="tour-featured">
      <div class="tour-featured-eyebrow"><span class="star">&#10022;</span>&nbsp; Next show &nbsp;<span class="star">&#10022;</span></div>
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
        <span><?= htmlspecialchars($featured['doors']) ?></span><span>&middot;</span>
        <span><?= htmlspecialchars($featured['age']) ?></span><span>&middot;</span>
        <span><?= htmlspecialchars($featured['cover']) ?></span>
      </div>
      <button class="btn btn-primary js-ticket-open"
              data-date="<?= $fDate ?>"
              data-venue="<?= htmlspecialchars($featured['venue']) ?>"
              data-loc="<?= htmlspecialchars($featured['loc']) ?>"
              data-doors="<?= htmlspecialchars($featured['doors']) ?>"
              data-cover="<?= htmlspecialchars($featured['cover']) ?>"
              data-age="<?= htmlspecialchars($featured['age']) ?>"
              data-tickets="<?= htmlspecialchars($featured['tickets_url'] ?? '') ?>">Get tickets</button>
    </div>
  <?php else: ?>
    <p class="tour-empty">No shows on the books. Check back soon.</p>
  <?php endif; ?>

  <?php if ($rest): ?>
    <div class="tour-accordion">
      <?php foreach ($rest as $i => $s):
        $sDate = htmlspecialchars($s['day'] . ' ' . ($s['month'] ?? $s['month_short']) . ' ' . $s['year']);
      ?>
        <div class="tour-acc-item<?= $i === 0 ? ' is-open' : '' ?>">
          <button class="tour-acc-head" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
            <span class="acc-date"><?= htmlspecialchars($s['month_short']) ?> <?= htmlspecialchars($s['day']) ?></span>
            <span class="acc-venue"><?= htmlspecialchars($s['venue']) ?></span>
            <span class="acc-loc"><?= htmlspecialchars($s['loc']) ?></span>
            <span class="acc-icon">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="1" x2="5" y2="9"/><line x1="1" y1="5" x2="9" y2="5"/></svg>
            </span>
          </button>
          <div class="tour-acc-body">
            <div class="tour-acc-body-inner">
              <div class="acc-detail-row"><span class="label">Doors</span><span class="value"><?= htmlspecialchars($s['doors']) ?></span></div>
              <div class="acc-detail-row"><span class="label">Cover</span><span class="value"><?= htmlspecialchars($s['cover']) ?></span></div>
              <div class="acc-detail-row"><span class="label">Age</span><span class="value"><?= htmlspecialchars($s['age']) ?></span></div>
              <?php if (!empty($s['note'])): ?>
                <div class="acc-detail-row"><span class="label">Notes</span><span class="value"><?= htmlspecialchars($s['note']) ?></span></div>
              <?php endif; ?>
              <div class="acc-cta-row">
                <button class="btn btn-primary js-ticket-open"
                        data-date="<?= $sDate ?>"
                        data-venue="<?= htmlspecialchars($s['venue']) ?>"
                        data-loc="<?= htmlspecialchars($s['loc']) ?>"
                        data-doors="<?= htmlspecialchars($s['doors']) ?>"
                        data-cover="<?= htmlspecialchars($s['cover']) ?>"
                        data-age="<?= htmlspecialchars($s['age']) ?>"
                        data-tickets="<?= htmlspecialchars($s['tickets_url'] ?? '') ?>">Tickets</button>
                <?php if (!empty($s['map_url'])): ?>
                  <a class="btn btn-ghost" href="<?= htmlspecialchars($s['map_url']) ?>" target="_blank" rel="noopener">Map</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
