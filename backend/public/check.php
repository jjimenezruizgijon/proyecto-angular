<?php
echo "<h2>Diagnóstico Laravel en Hosting</h2>";

// 1. Check PHP version
echo "<p><b>PHP Version:</b> " . phpversion() . "</p>";

// 2. Check .env exists
$envPath = __DIR__ . '/../.env';
echo "<p><b>.env existe:</b> " . (file_exists($envPath) ? '✅ SÍ' : '❌ NO - ESTO ES EL PROBLEMA') . "</p>";

// 3. Check vendor exists
$vendorPath = __DIR__ . '/../vendor/autoload.php';
echo "<p><b>vendor/ existe:</b> " . (file_exists($vendorPath) ? '✅ SÍ' : '❌ NO - Falta subir vendor/') . "</p>";

// 4. Check storage writable
$storagePath = __DIR__ . '/../storage';
echo "<p><b>storage/ escribible:</b> " . (is_writable($storagePath) ? '✅ SÍ' : '❌ NO - Necesita permisos 775') . "</p>";

// 5. Check storage/logs writable
$logsPath = __DIR__ . '/../storage/logs';
echo "<p><b>storage/logs/ escribible:</b> " . (is_writable($logsPath) ? '✅ SÍ' : '❌ NO') . "</p>";

// 6. Check storage/framework dirs
foreach (['cache', 'sessions', 'views'] as $dir) {
    $path = __DIR__ . "/../storage/framework/$dir";
    echo "<p><b>storage/framework/$dir/ escribible:</b> " . (is_writable($path) ? '✅ SÍ' : '❌ NO') . "</p>";
}

// 7. Check bootstrap/cache writable
$cachePath = __DIR__ . '/../bootstrap/cache';
echo "<p><b>bootstrap/cache/ escribible:</b> " . (is_writable($cachePath) ? '✅ SÍ' : '❌ NO') . "</p>";

// 8. Check database dir writable
$dbDir = __DIR__ . '/../database';
echo "<p><b>database/ escribible:</b> " . (is_writable($dbDir) ? '✅ SÍ' : '❌ NO') . "</p>";

// 9. Check SQLite file
$dbFile = __DIR__ . '/../database/database.sqlite';
echo "<p><b>database.sqlite existe:</b> " . (file_exists($dbFile) ? '✅ SÍ' : '⚠️ NO (se creará con migrate)') . "</p>";
if (file_exists($dbFile)) {
    echo "<p><b>database.sqlite escribible:</b> " . (is_writable($dbFile) ? '✅ SÍ' : '❌ NO') . "</p>";
}

// 10. Check SQLite extension
echo "<p><b>Extensión SQLite:</b> " . (extension_loaded('pdo_sqlite') ? '✅ Disponible' : '❌ NO disponible - Necesitas MySQL') . "</p>";

// 11. Show Laravel error log if exists
$logFile = __DIR__ . '/../storage/logs/laravel.log';
if (file_exists($logFile)) {
    $log = file_get_contents($logFile);
    $lastLines = implode("\n", array_slice(explode("\n", $log), -30));
    echo "<h3>Últimas líneas del log de errores:</h3>";
    echo "<pre style='background:#111;color:#0f0;padding:10px;overflow:auto;max-height:400px;'>" . htmlspecialchars($lastLines) . "</pre>";
} else {
    echo "<p><b>Log de errores:</b> No existe aún (puede que storage/logs no tenga permisos)</p>";
}
