<?php include 'head.php'; ?>
<link rel="alternate" type="application/rss+xml" href="https://granary.io/url?input=html&output=rss&url=https%3A%2F%2Fjgregorymcverry.com%2Fmyphotos">
</head>
<?php include 'header.php'; ?>
</header>
  <main class="h-feed">
     <h3 class="p-name">My Photos</h3>
     <div class="h-card">
  <a class="p-name u-url" href="http://jgregorymcverry.com" rel="me">Greg McVerry</a><br>
    </div>
<section class="card-container">
     <?php
     $vatniksFile = __DIR__ . '/vatniks.json';
     $vatniks = is_readable($vatniksFile) ? json_decode(file_get_contents($vatniksFile), true) : null;
     if (is_string($vatniks['title'] ?? null) && is_array($vatniks['images'] ?? null)):
     ?>
     <article class="h-entry card">
        <header class="card__title">
           <h3 class="p-name"><?= htmlspecialchars($vatniks['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        </header>
        <figure class="card__thumbnail">
            <img class="u-featured" src="/images/vatniks/fieldguide.jpg" alt="How to Spot a Vatnik" style="object-fit: contain">
        </figure>
        <div class="p-summary card__description">
          <p>A collection of <?= count($vatniks['images']) ?> political cartoons.</p>
        </div>
        <a href="/vatniks" class="u-url button">View</a>
     </article>
     <?php endif; ?>
     <article class="h-entry card">
        <header class="card__title">
           <h3 class="p-name">IndieWebCamp NYC Photos</h3>
        </header>
      <span class="authorInfo">
         <span class="h-card"> 
           <p>Published by <a class="u-author h-card" href="https://jgregorymcverry.com">J. Gregroy McVerry</a></p> 
         </span>
        
         <time class="dt-published" datetime="2019-10-09 20:28:00">2019-10-08 </time>
      </span>
        <figure class="card__thumbnail">
            <img class="u-featured" src="/photos/iwcnyc2019/iwcstickersnyc2019.jpg" alt="iwc stickers" >
         
        </figure>
        <div class="p-summary card__description">
          <p>
           photos from IWC NYC 2019
          </p>
        </div>
        <a  href="/iwcnyc2019" class="u-url button">View</a>

    </article> 
   <article class="h-entry card">
        <header class="card__title">
           <h3 class="p-name">Mixed Media Art Show</h3>
        </header>
      <span class="authorInfo">
         <span class="h-card"> 
           <p>Published by <a class="u-author h-card" href="https://jgregorymcverry.com">J. Gregroy McVerry</a></p> 
         </span>
        
         <time class="dt-published" datetime="2019-10-08 4:20:00">2019-10-08 </time>
      </span>
        <figure class="card__thumbnail">
            <img class="u-featured" src="/photos/mixedmediaartshow/digitalbeing.gif" alt="digital being logo" >
         
        </figure>
        <div class="p-summary card__description">
          <p>
            Mixed media Art Show
          </p>
        </div>
        <a  href="/mixedmediaartsshow" class="u-url button">View</a>

    </article> 
    <article class="h-entry card">
        <header class="card__title">
           <h3 class="p-name">Playing with Fire</h3>
        </header>
      <span class="authorInfo">
         <span class="h-card"> 
           <p>Published by <a class="u-author h-card" href="https://jgregorymcverry.com">J. Gregroy McVerry</a></p> 
         </span>
        
         <time class="dt-published" datetime="2019-09-07 9:31:00">2019-09-07 </time>
      </span>
        <figure class="card__thumbnail">
            <img class="u-featured" src="/photos/fire/00000IMG_00000_BURST20190901200600174_COVER.jpg" alt="fireburning a uniform" >
         
        </figure>
        <div class="p-summary card__description">
          <p>
            Trying to Learn Photos and Fire
          </p>
        </div>
        <a  href="/firephotos" class="u-url button">View</a>

    </article> 
  <article class="h-entry card">
        <header class="card__title">
           <h3 class="p-name">Final Scramble</h3>
        </header>
      <span class="authorInfo">
         <span class="h-card"> 
           <p>Published by <a class="u-author h-card" href="https://jgregorymcverry.com">J. Gregroy McVerry</a></p> 
         </span>
        
         <time class="dt-published" datetime="2019-09-01 10:41:00">2019-09-01 </time>
      </span>
        <figure class="card__thumbnail">
            <img class="u-featured" src="http://jgregorymcverry.com/photos/2019-08-21/MVIMG_20190820_184049.jpg" alt="three boys on a golf course" >
         
        </figure>
        <div class="p-summary card__description">
          <p>
            Final Scramble of the 2019 Season
          </p>
        </div>
        <a  href="/finalscramble" class="u-url button">View</a>

    </article> 
     <article class="h-entry card">
        <header class="card__title">
            <h3 class="p-name">Ocean City 2019</h3>
        </header>
      <span class="authorInfo">
         <span class="h-card"> 
           <p>Published by <a class="u-author h-card" href="https://jgregorymcverry.com">J. Gregroy McVerry</a></p> 
         </span>
        
         <time class="dt-published" datetime="2019-09-07 5:16:00">2019-09-013 </time>
      </span>
        <figure class="card__thumbnail">
            <img class="u-featured" src="/photos/oceancity2019/billowonbrigatine.jpg" alt="sign that Says McVerry on Brigatine established 2018" >
         
        </figure>
        <div class="p-summary card__description">
          <data class="p-category" value="oceancity">Ocean City</data> 2019 
        </div>
        from localssummer
        </div>
        <a  href="/edcampct" class="u-url button">View</a>

    </article> 
    <article class="h-entry card">
        <header class="card__title">
            <h3 class="p-name">Yankees 2019</h3>
        </header>
      <span class="authorInfo">
         <span class="h-card"> 
           <p>Published by <a class="u-author h-card" href="https://jgregorymcverry.com">J. Gregroy McVerry</a></p> 
         </span>
        
         <time class="dt-published" datetime="2019-09-29 5:16:00">2019-09-29 </time>
      </span>
        <figure class="card__thumbnail">
            <img class="u-featured" src="/photos/yankees2019/housethatruthbuilt.jpg" alt="shot from road of Yankees Gate 4 entrance" >
         
        </figure>
        <div class="p-summary card__description">
          Hitting Yankees Staidum
        </div>
        <a  href="/yankees2019" class="u-url button">View</a>

    </article>
</section>
    </main>
    <footer>
<?php include 'footer.php'; ?>
  </body>
  
</html>
