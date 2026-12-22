<?php
// Use the files on this host, including artwork added after the last JSON edit.
$directory = __DIR__ . '/images/vatniks';
$settings = __DIR__ . '/vatniks.json';
$saved = is_readable($settings) ? json_decode(file_get_contents($settings), true) : null;
$metadata = is_array($saved['images'] ?? null) ? $saved['images'] : [];
$files = is_readable($directory) ? scandir($directory) : [];
natcasesort($files);

$available = [];
foreach ($files as $file) {
    $path = $directory . '/' . $file;
    if ($file[0] === '.' || !preg_match('/\.(?:jpe?g|png|gif|webp|avif)$/iD', $file)
        || is_link($path) || !is_file($path) || !is_readable($path)) {
        continue;
    }
    $name = str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME));
    $available[$file] = ['title' => $name, 'caption' => '', 'alt' => $name];
}

// Keep the curated order first. Append new files in natural filename order.
return [
    'title' => is_string($saved['title'] ?? null) ? $saved['title'] : 'Vatniks',
    'images' => array_intersect_key($metadata, $available) + $available,
];
