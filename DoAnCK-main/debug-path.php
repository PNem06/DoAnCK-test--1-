<?php
// find-config.php - Đặt trong ROOT DoAnCK-main
echo "<h2>🔍 TÌM CONFIG TRONG PROJECT</h2>";

$files = ['config.php', 'Database.php', 'database.php'];
$dirs = [__DIR__, __DIR__.'/App', __DIR__.'/app', __DIR__.'/Core', __DIR__.'/core', __DIR__.'/Includes', __DIR__.'/includes'];

foreach ($dirs as $dir) {
    echo "<h4>📁 $dir</h4>";
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        if (file_exists($path)) {
            echo "✅ Tìm thấy: <strong>$path</strong><br>";
        }
    }
    echo "<br>";
}
?>