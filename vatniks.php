<?php
// Edit vatniks.json to change the heading, image order, titles, captions and alt text.
$gallery = json_decode(file_get_contents(__DIR__ . '/vatniks.json'), true, 512, JSON_THROW_ON_ERROR);
function escapeGalleryText(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapeGalleryText($gallery['title']) ?> | INTERTEXTrEVOLUTION</title>
  <link rel="stylesheet" href="/reset.css">
  <link rel="stylesheet" href="/styles.css">
  <link rel="stylesheet" href="/css/vatniks.css">
  <script src="/js/vatniks.js" defer></script>
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  </header>
  <main class="h-entry">
    <div class="collection">
      <div>
        <div class="breadcrumb">
          <a href="/myphotos">Photos</a> / <?= count($gallery['images']) ?> images
        </div>
        <h1 class="p-name"><?= escapeGalleryText($gallery['title']) ?></h1>
        Collection by <a class="u-author h-card" href="/">Greg McVerry</a>
      </div>
      <label class="toggle"><input type="checkbox" id="captions"> Show all captions</label>
    </div>
    <div class="grid-container e-content">
      <?php foreach ($gallery['images'] as $file => $image):
          $src = '/images/vatniks/' . rawurlencode($file);
      ?>
        <figure class="gallery h-entry" data-file="<?= escapeGalleryText($file) ?>">
          <a class="galleryPhoto u-url" href="<?= $src ?>">
            <img class="u-photo" src="<?= $src ?>" loading="lazy" alt="<?= escapeGalleryText($image['alt']) ?>">
          </a>
          <figcaption class="galleryCaption">
            <strong class="picTitle p-name"><?= escapeGalleryText($image['title']) ?></strong>
            <span class="e-content"><?= escapeGalleryText($image['caption']) ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </main>
  <footer>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
