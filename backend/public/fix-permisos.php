<?php
// Fix permissions on storage and bootstrap/cache
$dirs = [
    __DIR__ . '/../storage',
    __DIR__ . '/../storage/app',
    __DIR__ . '/../storage/app/public',
    __DIR__ . '/../storage/framework',
    __DIR__ . '/../storage/framework/cache',
    __DIR__ . '/../storage/framework/cache/data',
    __DIR__ . '/../storage/framework/sessions',
    __DIR__ . '/../storage/framework/testing',
    __DIR__ . '/../storage/framework/views',
    __DIR__ . '/../storage/logs',
    __DIR__ . '/../bootstrap/cache',
    __DIR__ . '/../database',
];

echo "<h2>Arreglando permisos...</h2>";
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
        echo "<p>✅ Creado: " . basename($dir) . "</p>";
    }
    chmod($dir, 0775);
    echo "<p>✅ Permisos 775 en: " . str_replace(__DIR__ . '/..', '', $dir) . "</p>";
}

// Also fix the sqlite file
$dbFile = __DIR__ . '/../database/database.sqlite';
if (!file_exists($dbFile)) {
    touch($dbFile);
    echo "<p>✅ Creado database.sqlite</p>";
}
chmod($dbFile, 0664);
echo "<p>✅ Permisos 664 en database.sqlite</p>";

echo "<h2>¡Listo! Ahora ve a /instalar-bd</h2>";
