<?php
$files = glob('database/migrations/2026_03_15_*.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    $content = str_replace("Schema::dropIfExists('google_users')", "Schema::dropIfExists('google_user')", $content);
    $content = str_replace("Schema::dropIfExists('portfolios')", "Schema::dropIfExists('portfolio')", $content);
    $content = str_replace("Schema::dropIfExists('projects')", "Schema::dropIfExists('project')", $content);
    $content = str_replace("Schema::dropIfExists('menus')", "Schema::dropIfExists('menu')", $content);
    $content = str_replace("Schema::dropIfExists('admins')", "Schema::dropIfExists('admin')", $content);
    file_put_contents($file, $content);
}
