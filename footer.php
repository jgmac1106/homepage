
        
    
    <div class="Nav_footer">
    	<ul>
          <li class="Navbar__Link_footer" >
          <a href="/aboutme" >About </a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/archive/?type=articles" >Articles </a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="https://quickthoughts.jgregorymcverry.com" >Blog</a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/myphotos" >Photos </a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/resume" class="navLinks">Vita </a>
        </li>
        <li>
          <a href="https://consulting.jgregorymcverry.com/" class="navLinks">Consulting</a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/2toPonder" class="navLinks">Podcasts </a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/following" class="navLinks">Following </a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/mypoetry" class="navLinks">Poetry </a>
        </li>
        <li class="Navbar__Link_footer" >
          <a href="/imagecredits" class="navLinks">Img Credits </a>
        </li>
    </ul>
</div>
<div class="footer_info">
    <a href="/" class="h-card">
    <img style="display:none" src="/photos/assets/thumb.jpg" class="u-photo">
    <span class="p-name">Greg McVerry</span>
  </a>
      <a rel="license" href="http://creativecommons.org/licenses/by-sa/4.0/"><img alt="Creative Commons License" style="border-width:0" src="https://i.creativecommons.org/l/by-sa/4.0/88x31.png" /></a><br />This work is licensed under a <a rel="license" href="http://creativecommons.org/licenses/by-sa/4.0/">Creative Commons Attribution-ShareAlike 4.0 International License</a> 
        <p>Any video or image containing likeness of children is All Rights Reserved.</p>
      <a   href="https://microformats.org"><img class="https://indieweb.org/images/7/72/microformats-button.png"></a><br>
      <a   href="https://indieweb.org"><img src="https://indieweb.org/images/4/4a/indiewebcamp-button.png"></a>
      <a  href="https://indieweb.org/webmention"><img src="https://indieweb.org/images/0/03/webmention-button.png"></a>
      <a href="https://microformats.org"><img src="https://indieweb.org/images/7/72/microformats-button.png"></a>
    </div>
<script>
// Use the table's own headings for mobile cards. Keep complex tables scrollable.
document.querySelectorAll(".longreads article:not(.note) .copy table").forEach(table => {
  if (table.tHead?.rows.length !== 1 || table.tFoot || table.querySelector("table")) return;

  const headings = Array.from(table.tHead.rows[0].cells);
  const simple = cell => cell.rowSpan === 1 && cell.colSpan === 1;
  if (headings.length < 2 || !headings.every(cell =>
    cell.tagName === "TH" && simple(cell) && cell.textContent.trim()
  )) return;

  const rows = Array.from(table.tBodies).flatMap(body => Array.from(body.rows));
  const dataRows = rows.filter(row => !(
    row.cells.length === 1 && row.cells[0].matches('th[scope="rowgroup"]') &&
    row.cells[0].colSpan === headings.length
  ));
  if (!dataRows.length || !dataRows.every(row =>
    row.cells.length === headings.length &&
    Array.from(row.cells).every(cell => cell.tagName === "TD" && simple(cell))
  )) return;

  const labels = headings.map(cell => cell.textContent.trim());
  for (const row of dataRows) {
    for (const cell of row.cells) {
      if (!cell.hasAttribute("data-label")) cell.dataset.label = labels[cell.cellIndex];
    }
  }
  table.classList.add("row-cards");
});
</script>
  </footer>