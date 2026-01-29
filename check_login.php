<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

// 1. Reset password to 'password' using Model (relying on Cast)
$user = User::where('email', 'admin@pjtki.com')->first();
if ($user) {
    echo "Current Password Hash: " . $user->password . "\n";
    
    // Set plain text, let Cast handle it
    $user->password = 'password'; 
    $user->save();
    
    echo "New Password Hash (after setting 'password'): " . $user->password . "\n";
    
    // 2. Verify manually
    $check = Hash::check('password', $user->password);
    echo "Hash::check('password', \$user->password) => " . ($check ? 'TRUE' : 'FALSE') . "\n";
    
    // 3. Simulate Auth::attempt
    $credentials = ['email' => 'admin@pjtki.com', 'password' => 'password'];
    $attempt = Auth::attempt($credentials);
    echo "Auth::attempt(['email' => 'admin@pjtki.com', 'password' => 'password']) => " . ($attempt ? 'TRUE' : 'FALSE') . "\n";
} else {
    echo "User admin@pjtki.com not found.\n";
}
