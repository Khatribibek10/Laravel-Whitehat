<?php
$files = glob('resources/views/*.blade.php');
foreach ($files as $file) {
    if (basename($file) == 'index.blade.php') continue;
    
    $content = file_get_contents($file);
    // Remove navbar and footer includes
    $content = preg_replace('/<\?php\s*include \'include\/navbar\.php\';\s*\?>/is', '', $content);
    $content = preg_replace('/<\?php\s*include \'include\/footer\.php\';\s*\?>/is', '', $content);
    
    // Replace included files with @include
    $content = preg_replace('/<\?php\s*include \'include\/(.*?)\.php\';\s*\?>/is', '@include(\'pages.\1\')', $content);
    
    // Add layout wrapper
    $content = "@extends('layouts.app')\n@section('content')\n" . $content . "\n@endsection";
    
    file_put_contents($file, $content);
}
