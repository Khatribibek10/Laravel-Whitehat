<?php
$files = glob('database/migrations/2026_03_15_*.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    if (strpos($file, 'google_users') !== false) {
        $schema = '$table->id(); $table->string("google_email")->unique(); $table->string("fullname")->nullable(); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'google_users\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('google_user', function (Blueprint \$table) { $schema });", $content);
    } elseif (strpos($file, 'client_testinomials') !== false) {
        $schema = '$table->id(); $table->string("client_name"); $table->string("client_image")->nullable(); $table->string("client_degisnation")->nullable(); $table->text("client_say")->nullable(); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'client_testinomials\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('client_testinomials', function (Blueprint \$table) { $schema });", $content);
    } elseif (strpos($file, 'team_members') !== false) {
        $schema = '$table->id(); $table->string("name"); $table->string("image")->nullable(); $table->string("degisnation")->nullable(); $table->date("joined_date")->nullable(); $table->string("facebook_link")->nullable(); $table->string("twitter_link")->nullable(); $table->string("instagram_link")->nullable(); $table->string("linkdin_link")->nullable(); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'team_members\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('team_members', function (Blueprint \$table) { $schema });", $content);
    } elseif (strpos($file, 'portfolios') !== false) {
        $schema = '$table->id(); $table->string("portfolio_name"); $table->string("portfolio_logo")->nullable(); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'portfolios\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('portfolio', function (Blueprint \$table) { $schema });", $content);
    } elseif (strpos($file, 'projects') !== false) {
        $schema = '$table->id(); $table->foreignId("portfolio_id")->constrained("portfolio")->onDelete("cascade"); $table->string("project_title"); $table->string("project_category")->nullable(); $table->string("img_name")->nullable(); $table->string("video_link")->nullable(); $table->string("project_status")->nullable(); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'projects\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('project', function (Blueprint \$table) { $schema });", $content);
    } elseif (strpos($file, 'menus') !== false) {
        $schema = '$table->id(); $table->string("title"); $table->string("url"); $table->string("image")->nullable(); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'menus\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('menu', function (Blueprint \$table) { $schema });", $content);
    } elseif (strpos($file, 'admins') !== false) {
        $schema = '$table->id(); $table->string("username")->unique(); $table->string("password"); $table->timestamps();';
        $content = preg_replace('/Schema::create\(\'admins\', function \(Blueprint \$table\) \{\s*(.*?)\s*\}\);/s', "Schema::create('admin', function (Blueprint \$table) { $schema });", $content);
    }
    file_put_contents($file, $content);
}
