<?php
require __DIR__ . '/includes/posts.php';
$pageTitle = 'Field Notes | Mwololu & Sons';
$pageDesc  = 'Farm consulting — soil health, crop planning, IPM, and sustainable yield optimization.';
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <span class="eyebrow">Field Activities</span>
    <h1>Articles from the field</h1>
    <p class="lede">Working notes on soil, rotation, weather, and the small decisions that compound into a profitable season.</p>

    <div class="post-grid">
      <?php foreach ($POSTS as $p): ?>
        <article class="post-card">
          <div class="post-thumb"><?= $p['image'] ?></div>
          <div class="post-body">
            <div class="post-meta">
              <time><?= htmlspecialchars(date('M j, Y', strtotime($p['date']))) ?></time>
              <?php foreach ($p['tags'] as $t): ?>
                <span class="tag">#<?= htmlspecialchars($t) ?></span>
              <?php endforeach; ?>
            </div>
            <h2><a href="post.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></h2>
            <p><?= htmlspecialchars($p['excerpt']) ?></p>
            <a class="read-more" href="post.php?id=<?= (int)$p['id'] ?>">Service →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
