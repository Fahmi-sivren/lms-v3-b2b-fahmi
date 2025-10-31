<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check if there are any users
echo "Users in database: " . App\Models\User::count() . "\n";

$users = App\Models\User::all(['id', 'name', 'email']);
foreach ($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}\n";
}

// Check if there are any personal access tokens
echo "\nPersonal Access Tokens: " . App\Models\PersonalAccessToken::count() . "\n";
