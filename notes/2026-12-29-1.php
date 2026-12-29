<!-- publishing:managed -->
<?php include __DIR__.'/../head.php'; ?>
</head>
<?php include __DIR__.'/../header.php'; ?>
</header>
<main class="longreads">
<div class="notewrapper">
<div class="note h-entry">
<a class="u-author" href="/"></a>
<time class="dt-published" datetime="2026-12-29">2026-12-29</time>
<div class="p-name e-content">
<!-- publishing:body --><p>I added 17 new readings to <a href="https://jgregorymcverry.com/readings/">my reading collection</a>. Two are English translations, listed alongside the Hungarian and Polish originals.</p>
<p>Please note:These files are for personal use only and not meant for redistribution. They are published only to model to my students how I maintain a Commonplace Book.</p>
<h3>Disinformation and democracy</h3>
<ul>
  <li><a href="https://jgregorymcverry.com/readings/Wyzan-2024-Economics-of-Dis-and-Misinformation.pdf">The Economics of Dis- and Misinformation</a> by Michael Wyzan (2024)</li>
  <li><a href="https://jgregorymcverry.com/readings/Chatelet-2026-Poisoning-the-Mind.pdf">Poisoning the Mind: Following ad revenue from deceptive websites to Russia’s ruling party</a> by Valentin Châtelet (2026)</li>
  <li><a href="https://jgregorymcverry.com/readings/Schroeder-et-al-2026-Malicious-AI-Swarms.pdf">How malicious AI swarms can threaten democracy</a> by Daniel Thilo Schroeder et al. (2026)</li>
  <li><a href="https://jgregorymcverry.com/readings/Pamment-Tsurtsumia-2025-Beyond-Operation-Doppelganger.pdf">Beyond Operation Doppelgänger: A Capability Assessment of the Social Design Agency</a> by James Pamment and Darejan Tsurtsumia (2025)</li>
  <li><a href="https://jgregorymcverry.com/readings/Volans-Kalensky-2026-Heads-of-the-Hydra.pdf">The Heads of the Hydra: Inside Russia’s propaganda and disinformation ecosystem</a> by Eginhards Volāns and Jakub Kalenský (2026)</li>
</ul>
<h3>Cyber conflict and the war in Ukraine</h3>
<ul>
  <li><a href="https://jgregorymcverry.com/readings/Thales-2023-Cyber-Conflict-in-Ukraine.pdf">2022–2023: A Year of Cyber Conflict in Ukraine</a> by Thales Cyber Threat Intelligence Team (2023)</li>
  <li><a href="https://jgregorymcverry.com/readings/Stoddart-2024-Russias-Cyber-Campaigns.pdf">Russia’s Cyber Campaigns and the Ukraine War: From the ‘Gray Zone’ to the ‘Red Zone’</a> by Kristan Stoddart (2024)</li>
  <li><a href="https://jgregorymcverry.com/readings/Hakmeh-et-al-2026-Holding-Cyber-Proxies-to-Account.pdf">Holding state-sponsored hackers and other cyber proxies to account: Lessons from tackling proxies in Russia’s war on Ukraine</a> by Joyce Hakmeh, Harriet Moynihan, and Nayana Prakash (2026)</li>
  <li><a href="https://jgregorymcverry.com/readings/Villalon-Huerta-et-al-2024-Cyberspace-Operations.pdf">Provisioning the external infrastructure for Cyberspace Operations. A spotlight on Russian APT groups</a> by Antonio Villalón-Huerta, Ismael Ripoll-Ripoll, and Hector Marco-Gisbert (2024)</li>
  <li><a href="https://jgregorymcverry.com/readings/Devai-2023-Nemzeti-Kiberhadviselesi-Strategiak-HU.pdf">Nemzeti kiberhadviselési stratégiák, végrehajtó szervezetek</a> by Dóra Dévai (2023) · Hungarian original</li>
  <li><a href="https://jgregorymcverry.com/readings/Devai-2023-National-Cyberwarfare-Strategies-EN.pdf">National Cyberwarfare Strategies and the Organizations That Implement Them</a> by Dóra Dévai (2023) · English translation</li>
</ul>
<h3>Information operations and hybrid warfare</h3>
<ul>
  <li><a href="https://jgregorymcverry.com/readings/Thomas-2001-Information-Security-Thinking.pdf">Information Security Thinking: A Comparison of U.S., Russian, and Chinese Concepts</a> by Timothy L. Thomas (2001)</li>
  <li><a href="https://jgregorymcverry.com/readings/Cheravitch-2021-Russias-Military-in-Information-Confrontation.pdf">The Role of Russia’s Military in Information Confrontation</a> by Joe Cheravitch (2021)</li>
  <li><a href="https://jgregorymcverry.com/readings/Dewey-2024-Hydra-Warfare.pdf">Hydra Warfare: The GRU in Russia’s Shadow War Against the West</a> by O. Barratt Dewey (2024)</li>
  <li><a href="https://jgregorymcverry.com/readings/CheckFirst-2026-OSINT-and-Phaleristics.pdf">OSINT &amp; Phaleristics: Unveiling GRU’s Information Operations Troops (VIO)</a> by CheckFirst (2026)</li>
  <li><a href="https://jgregorymcverry.com/readings/Nowak-2024-Dzialania-Hybrydowe-Rosji-PL.pdf">Działania hybrydowe Rosji wobec Finlandii w czasie akcesji do Sojuszu Północnoatlantyckiego</a> by Tomasz Nowak (2024) · Polish original</li>
  <li><a href="https://jgregorymcverry.com/readings/Nowak-2024-Russia-Finland-NATO-EN.pdf">Russia’s Hybrid Activities Against Finland During Its Accession to the North Atlantic Alliance</a> by Tomasz Nowak (2024) · English translation</li>
</ul>
<!-- /publishing:body -->
</div>

<a class="u-url" href="https://jgregorymcverry.com/notes/2026-12-29-1" rel="canonical"><strong>My Notes</strong></a>
<nav aria-label="Note navigation">
<?php
$noteFiles = glob(__DIR__ . '/*.php');
$noteFiles = array_values(array_filter($noteFiles, function ($file) {
    return preg_match('/^\d{4}-\d{2}-\d{2}-\d+\.php$/', basename($file));
}));
usort($noteFiles, function ($a, $b) { return strnatcmp(basename($a), basename($b)); });
$notePosition = array_search(__FILE__, $noteFiles, true);
if ($notePosition !== false) {
    foreach ([-1 => ['prev', 'Previous Note'], 1 => ['next', 'Next Note']] as $offset => $label) {
        if (isset($noteFiles[$notePosition + $offset])) {
            $noteUrl = 'https://jgregorymcverry.com/notes/' . basename($noteFiles[$notePosition + $offset], '.php');
            echo '<a href="' . htmlspecialchars($noteUrl, ENT_QUOTES) . '" rel="' . $label[0] . '">' . $label[1] . '</a> ';
        }
    }
}
?>
</nav>
</div>
</div>
<div id="webmentions"></div>
</main>
<footer>
<?php include __DIR__.'/../footer.php'; ?>
</body>
</html>
