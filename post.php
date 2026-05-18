<?php
require __DIR__ . '/includes/posts.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = $POSTS[$id] ?? null;

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Article not found';
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><h1>Article not found</h1><p>That post doesn\'t exist. <a href="blog.php">Back to all articles</a>.</p></div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $post['title'] . ' | Dr. Green Agronomy';
$pageDesc  = $post['excerpt'];
include __DIR__ . '/includes/header.php';
?>
<article class="section">
  <div class="container narrow">
    <a class="back-link" href="blog.php">← All articles</a>
    <div class="post-hero"><?= $post['image'] ?></div>
    <div class="post-meta">
      <time><?= htmlspecialchars(date('F j, Y', strtotime($post['date']))) ?></time>
      <span>·</span>
      <span>By <?= htmlspecialchars($post['author']) ?></span>
    </div>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <p class="lede"><?= htmlspecialchars($post['excerpt']) ?></p>
    <div class="post-content">
      <?= $post['content'] /* trusted, hardcoded */ ?>
    </div>
    <div class="post-tags">
      <?php foreach ($post['tags'] as $t): ?>
        <span class="tag">#<?= htmlspecialchars($t) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</article>
<?php include __DIR__ . '/includes/footer.php'; ?>
