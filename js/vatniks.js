// The optional editor exports a local copy. It never writes to the server.
if (new URLSearchParams(location.search).has('edit')) {
  const heading = document.querySelector('h1');
  const photos = document.querySelectorAll('.gallery');
  const download = document.createElement('button');
  download.textContent = 'Download vatniks.json';
  document.querySelector('.toggle').replaceWith(download);

  const help = document.createElement('p');
  help.className = 'editor-help';
  help.textContent = 'Edit the text below, then download and replace vatniks.json in the homepage project. Changes stay in this tab until you download them.';
  document.querySelector('main').prepend(help);

  const compare = document.createElement('details');
  compare.className = 'compare';
  compare.innerHTML = `
    <summary>Compare a local folder</summary>
    <label>Choose the vatniks folder or its parent images folder.
      Only filenames are compared in this browser. Nothing is uploaded.
      <input type="file" webkitdirectory multiple>
    </label>
    <output></output>`;
  help.after(compare);
  compare.querySelector('input').addEventListener('change', event => {
    const output = compare.querySelector('output');
    const names = Array.from(event.target.files)
      .filter(file => /^(?:images\/)?vatniks\/[^./][^/]*\.(?:jpe?g|png|gif|webp|avif)$/i.test(file.webkitRelativePath))
      .map(file => file.name);
    if (!names.length) {
      output.textContent = 'No images found. Choose the vatniks folder or its parent images folder.';
      return;
    }
    const gallery = new Set(Array.from(photos, photo => photo.dataset.file));
    const extra = names.filter(name => !gallery.has(name)).sort();
    const absent = [...gallery].filter(name => !names.includes(name)).sort();
    output.textContent = [
      names.length + ' local images compared with ' + gallery.size + ' in the gallery.',
      extra.length && 'Only in the local folder — ' + extra.join(', '),
      absent.length && 'Only in the gallery — ' + absent.join(', '),
      !extra.length && !absent.length && 'All filenames match.'
    ].filter(Boolean).join('\n');
  });

  function field(element, label, multiline = false) {
    const input = document.createElement(multiline ? 'textarea' : 'input');
    input.value = element.textContent;
    input.setAttribute('aria-label', label);
    input.placeholder = label;
    element.replaceChildren(input);
    return input;
  }

  const title = field(heading, 'Gallery title');
  photos.forEach(photo => {
    const filename = document.createElement('small');
    filename.textContent = photo.dataset.file;
    photo.querySelector('figcaption').prepend(filename);
    field(photo.querySelector('.picTitle'), 'Title for ' + photo.dataset.file);
    field(photo.querySelector('figcaption span'), 'Caption for ' + photo.dataset.file, true);
  });

  download.addEventListener('click', () => {
    const images = {};
    photos.forEach(photo => {
      images[photo.dataset.file] = {
        title: photo.querySelector('input').value,
        caption: photo.querySelector('textarea').value,
        alt: photo.querySelector('img').alt
      };
    });
    const json = JSON.stringify({title: title.value, images}, null, 2) + '\n';
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob([json], {type: 'application/json'}));
    link.download = 'vatniks.json';
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 1000);
  });
}
