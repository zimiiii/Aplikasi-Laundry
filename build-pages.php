<?php
/**
 * Render seluruh halaman PHP menjadi file HTML statis di folder docs/
 * agar siap di-deploy ke GitHub Pages.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Script ini hanya dijalankan melalui CLI: php build-pages.php\n");
}

$rootDir = __DIR__;
$outDir = $rootDir . DIRECTORY_SEPARATOR . 'docs';

$pages = [
    'index.php',
    'PesanLaundry.php',
    'PesananSaya.php',
    'Aktivitas.php',
    'Profil.php',
];

function ensureDir(string $dir): void
{
    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException("Gagal membuat direktori: {$dir}");
    }
}

function renderPhpFile(string $filePath): string
{
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $process = proc_open([PHP_BINARY, $filePath], $descriptors, $pipes, dirname($filePath));
    if (!is_resource($process)) {
        throw new RuntimeException("Gagal menjalankan PHP untuk: {$filePath}");
    }

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    $exitCode = proc_close($process);
    if ($exitCode !== 0) {
        throw new RuntimeException("Error saat render {$filePath} (exit {$exitCode}):\n{$stderr}");
    }

    return $stdout;
}

ensureDir($outDir);

$pageNamesPattern = implode('|', array_map(
    static fn(string $p): string => preg_quote(pathinfo($p, PATHINFO_FILENAME), '/'),
    $pages
));

foreach ($pages as $page) {
    $srcPath = $rootDir . DIRECTORY_SEPARATOR . $page;
    if (!is_file($srcPath)) {
        throw new RuntimeException("File tidak ditemukan: {$srcPath}");
    }

    $html = renderPhpFile($srcPath);
    $html = preg_replace('/\b(' . $pageNamesPattern . ')\.php\b/', '$1.html', $html);

    $targetName = pathinfo($page, PATHINFO_FILENAME) . '.html';
    $targetPath = $outDir . DIRECTORY_SEPARATOR . $targetName;

    if (file_put_contents($targetPath, $html) === false) {
        throw new RuntimeException("Gagal menulis file: {$targetPath}");
    }

    echo "Rendered: {$page} -> docs/{$targetName}\n";
}

// Salin avatar.js
$avatarSrc = $rootDir . DIRECTORY_SEPARATOR . 'avatar.js';
if (is_file($avatarSrc)) {
    copy($avatarSrc, $outDir . DIRECTORY_SEPARATOR . 'avatar.js');
    echo "Copied: avatar.js -> docs/avatar.js\n";
}

// Salin folder Foto/
$fotoSrcDir = $rootDir . DIRECTORY_SEPARATOR . 'Foto';
$fotoOutDir = $outDir . DIRECTORY_SEPARATOR . 'Foto';
if (is_dir($fotoSrcDir)) {
    ensureDir($fotoOutDir);
    $items = scandir($fotoSrcDir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $srcItem = $fotoSrcDir . DIRECTORY_SEPARATOR . $item;
        if (is_file($srcItem)) {
            copy($srcItem, $fotoOutDir . DIRECTORY_SEPARATOR . $item);
            echo "Copied: Foto/{$item} -> docs/Foto/{$item}\n";
        }
    }
}

// Nonaktifkan proses Jekyll di GitHub Pages
file_put_contents($outDir . DIRECTORY_SEPARATOR . '.nojekyll', '');
echo "Created: docs/.nojekyll\n";
echo "Selesai! Semua halaman statis siap di folder docs/.\n";
