<?php include 'head.php'; ?>
<link rel="alternate" type="application/rss+xml" href="https://granary.io/url?input=html&output=rss&url=https%3A%2F%2Fjgregorymcverry.com%2F" title="Latest articles">
<link rel="alternate" type="application/rss+xml" href="/archive/feed.php?type=articles" title="All Articles">
<link rel="alternate" type="application/rss+xml" href="/archive/feed.php?type=notes" title="Notes">
<link rel="alternate" type="application/rss+xml" href="https://quickthoughts.jgregorymcverry.com/tag/smallpoems?_t=rss" title="poetry">
<link rel="alternate" type="application/rss+xml" href="https://granary.iourl?input=html&output=rss&url=https%3A%2F%2Fjgregorymcverry.com%2Fmyphotos" title="photos">
</head>
<body>
<?php include 'header.php'; ?>
</header>
<main class="homepage">
  <div class="item1">
    
    <p >
      Four words capture the spirit I bring to my work as a digitally networked scholar: Make. Hack. Play. Learn. I believe learning works best when it is interest driven and production based. We must design and redesign our possible futures. Make tomorrow happen. We also have to iterate on our past. Where we have been shapes our trajectories. We need to take what has come before and try to make it a little bit better. You can not succeed without failure. Hack away at what you tried yesterday. Learning is an embodied experience that cuts across the affordances of tools and meaning. We need to play with words and the tools that allow us to decode and encode meaning on the world. Students need the opportunity to try different professional identities. Play in the moment.
    </p>

  </div>
  <?php
  // The publisher writes escaped, newest-first cards to the local Articles index.
  $articleIndex = __DIR__ . '/articles/index.html';
  $articleGrid = is_readable($articleIndex) ? file_get_contents($articleIndex) : '';
  preg_match_all('~<li><article class="article-card h-entry">.*?</article></li>~s', $articleGrid, $cards);
  ?>
  <section class="latest-articles" aria-labelledby="latest-title">
    <div class="section-title">
      <h1 id="latest-title">Latest articles</h1>
      <a href="/articles/">All articles <span aria-hidden="true">→</span></a>
    </div>
    <?php if (!empty($cards[0])): ?>
      <ol class="article-grid h-feed">
        <?= implode("\n", array_slice($cards[0], 0, 3)) ?>
      </ol>
      <script src="/articles/images.js" defer></script>
    <?php endif; ?>
  </section>
  <aside class="item2" aria-label="About Greg McVerry">
    <div class="h-card">
      <img class="u-photo" src="/photos/assets/thumb.jpg" alt="me as an elf"><br>
      <a class="p-name u-url" href="http://jgregorymcverry.com" rel="me">Greg McVerry</a><br>
      <a class="u-email" href="mailto:jgregmcverry@gmail.com">Email</a> <br>
      
      <span class="p-locality">East Haddam, CT</span>
      <span class="p-country-name">USA</span><br>
      <span>Cov</span>
      <a href="https://github.com/jgmac1106" rel="me"><i class="fa fab-github fa-2x"></i></a>
      <a rel="me" class="u-url" href="https://masadon.social/@jgamc1106"><i class="fab fa-mastodon fa-2x"></i></a>
      <a rel="me" class="u-url" href="https://twitter.com/jgmac1106"><i class="fab fa-twitter fa-2x"></i></a>
      <a rel="me" class="u-url" href="https://orcid.org/0000-0003-1035-389X"> ORCID ID</a>
      <div class="p-category">
        <p style="text-align: center">
          My Feeds
        </p>
        <ul  class="myfeeds" >
          <li><a rel="feed" href="/archive/?type=articles">Articles</a></li>
          <li><a   rel="feed"  href="https://jgmac1106.me">Blog</a></li>
          <li><a   rel="feed"  href="/archive/">Social Stream</a></li>
          
          <li> <a  rel="feed"  href="/archive/?type=bookmarks">Bookmarks</a></li>
          
          <li><a  rel="feed"  href="/smallpoems/">Poetry</a></li>
        </ul>
      </div>
    </div>
  </aside>
</main>
<footer>
<?php include 'footer.php'; ?>
</body>

</html>