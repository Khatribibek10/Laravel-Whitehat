<?php
$models = [
    'GoogleUser' => 'google_user',
    'ClientTestinomial' => 'client_testinomials',
    'TeamMember' => 'team_members',
    'Portfolio' => 'portfolio',
    'Project' => 'project',
    'Menu' => 'menu',
    'Admin' => 'admin',
];
foreach ($models as $class => $table) {
    $file = "app/Models/$class.php";
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $insert = "    protected \$table = '$table';\n    protected \$guarded = [];\n";
        $content = preg_replace('/\{/', "{\n" . $insert, $content, 1);
        file_put_contents($file, $content);
    }
}
