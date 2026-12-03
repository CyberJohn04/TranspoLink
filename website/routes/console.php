<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

Artisan::command('transpolink:create-admin', function () {
    $name = $this->ask('Admin full name');
    $email = strtolower(trim((string)$this->ask('Admin email')));
    $password = $this->secret('Password (8+ characters, letters and numbers)');
    $confirmation = $this->secret('Confirm password');
    $v = Validator::make(['name' => $name,'email' => $email,'password' => $password,'password_confirmation' => $confirmation], ['name' => 'required|string|max:255','email' => 'required|email|max:255|unique:users','password' => ['required','confirmed','max:72',Password::min(8)->letters()->numbers()]]);
    if ($v->fails()) {
        foreach ($v->errors()->all() as $e) {
            $this->error($e);
        }return 1;
    }$u = new User(['name' => $name,'email' => $email,'password' => $password]);
    $u->role = 'admin';
    $u->status = 'active';
    $u->save();
    $this->info('Admin created. Sign in with your chosen credentials.');
    return 0;
})->purpose('Create a private admin account without default passwords');
