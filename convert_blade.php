<?php
$files = glob('resources/views/pages/*.blade.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Replace DB connection and queries with Blade variables
    $content = preg_replace('/<\?php\s*\$conn = OpenConn\(\);\s*\$result = \$conn->prepare\("SELECT \* FROM (.*?)"\);\s*\$result->execute\(\);\s*while \(\$row = \$result->fetch\(PDO::FETCH_ASSOC\)\) \{.*?\?>/s', '@foreach($\1 as $row)', $content);
    $content = preg_replace('/<\?php\s*\$conn = OpenConn\(\);\s*\$sql_portfolio = "SELECT \* FROM portfolio";\s*\$result_portfolio = \$conn->prepare\(\$sql_portfolio\);\s*\$result_portfolio->execute\(\);\s*while \(\$row_portfolio = \$result_portfolio->fetch\(PDO::FETCH_ASSOC\)\) \{.*?\?>/s', '@foreach($portfolios as $row_portfolio)', $content);
    $content = preg_replace('/<\?php\s*\}\s*\?>/s', '@endforeach', $content);
    
    // Convert echos
    $content = preg_replace('/<\?php echo \$row\[\'(.*?)\'\]; \?>/', '{{ $row->\1 }}', $content);
    $content = preg_replace('/<\?php echo \$row_portfolio\[\'(.*?)\'\]; \?>/', '{{ $row_portfolio->\1 }}', $content);
    $content = preg_replace('/<\?php echo \$row_team_members\[\'(.*?)\'\]; \?>/', '{{ $row_team_members->\1 }}', $content);
    $content = preg_replace('/<\?php echo \$row_client_testinomail\[\'(.*?)\'\]; \?>/', '{{ $row_client_testinomail->\1 }}', $content);
    
    // Simple echo conversions
    $content = preg_replace('/<\?=\s*\$(.*?)\s*\?>/', '{{ $\1 }}', $content);
    $content = preg_replace('/<\?php\s*echo\s*\$(.*?);\s*\?>/', '{{ $\1 }}', $content);

    // Fix src attribute for assets
    $content = preg_replace('/src="assets\/(.*?)"/', 'src="{{ asset(\'assets/\1\') }}"', $content);
    $content = preg_replace('/src="upload\/(.*?)"/', 'src="{{ asset(\'upload/\1\') }}"', $content);
    
    // Convert specific queries
    // I will write custom blade conversions per file later if needed

    file_put_contents($file, $content);
}
