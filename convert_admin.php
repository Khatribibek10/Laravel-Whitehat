<?php
$files = glob('resources/views/admin/pages/*.php');
foreach ($files as $file) {
    $newFile = str_replace('.php', '.blade.php', $file);
    rename($file, $newFile);
    
    $content = file_get_contents($newFile);
    $content = preg_replace('/<\?php\s*include \'component\/(.*?)\.php\';\s*\?>/is', '@include(\'admin.components.\1\')', $content);
    $content = str_replace('admin_css', "{{ asset('admin_css') }}", $content);
    $content = str_replace('js/', "{{ asset('admin_js/') }}", $content);
    $content = str_replace('assets/', "{{ asset('admin_assets/') }}", $content);
    
    file_put_contents($newFile, $content);
}

$components = glob('resources/views/admin/components/*.php');
foreach ($components as $component) {
    $newFile = str_replace('.php', '.blade.php', $component);
    rename($component, $newFile);
    $content = file_get_contents($newFile);
    $content = str_replace('admin_css', "{{ asset('admin_css') }}", $content);
    $content = str_replace('js/', "{{ asset('admin_js/') }}", $content);
    $content = str_replace('assets/', "{{ asset('admin_assets/') }}", $content);
    file_put_contents($newFile, $content);
}
