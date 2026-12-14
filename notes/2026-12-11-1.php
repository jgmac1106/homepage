<!-- publishing:managed -->
<?php include __DIR__.'/../head.php'; ?>
</head>
<?php include __DIR__.'/../header.php'; ?>
</header>
<main class="longreads">
<div class="notewrapper">
<div class="note h-entry">
<a class="u-author" href="/"></a>
<time class="dt-published" datetime="2026-12-11">2026-12-11</time>
<div class="p-name e-content">
<!-- publishing:body --><div style="white-space:pre-wrap">Abstract

In 1967, a horse found dead near Alamosa, Colorado, became the subject of a flying-saucer story that reached the U.S. Congressional Record and turned up in an Italian poem and novel. How did observations about a dead animal become evidence of a visit from another world?

Utilizing content analysis methodologies I combineAmerican newspaper coverage, a congressional reprint, and the University of Colorado’s investigation alongside Italian newspaper coverage and literary retellings by Edoardo Sanguineti and Paolo Volponi and then resurfacing in modern social media. The Colorado investigators considered a severe infection as a possible cause of death.

In the literary retellings, I follow three measurements: holes five centimetres across and ten deep, arranged in a circle twenty-three metres wide. Edoardo Sanguineti carries these details into his poem T.A.T. In Paolo Volponi’s novel Corporale (1974), two characters read the same measurements and joke that the saucer turned the horse into fuel. Their laughter gives way to the idea that extraterrestrials might come to liberate humanity.

Following the measurements shows how a story can retain the precision of a report while changing what those details are taken to mean. It also helps distinguish evidence that a legend travelled from evidence that its claims were true.

Biographical note

J. Gregory McVerry is an associate professor of Curriculum and Learning at Southern Connecticut State University. His research examines literacy and technology. His Disinfolklore project traces how conspiracy narratives circulate across media and how their claims change as people retell them.</div><!-- /publishing:body -->
</div>

<a class="u-url" href="https://jgregorymcverry.com/notes/2026-12-11-1" rel="canonical"><strong>My Notes</strong></a>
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
