<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$email = 'kellyashley212@gmail.com';
$user = App\Models\User::where('email', $email)->first();

if ($user) {
    $user->is_admin = true;
    $user->save();
    echo "✅ Success! {$user->name} ({$email}) is now an admin!\n";
    echo "You can now access the admin panel at: http://127.0.0.1:8000/admin\n";
} else {
    echo "❌ User with email {$email} not found!\n";
    echo "Please register first at: http://127.0.0.1:8000/register\n";
}
