<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('northsea:admin {email}', function () {
    $email = $this->argument('email');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || User::whereEmail($email)->exists()) {
        return 1;
    }
    $password = $this->secret('Пароль (минимум 12 символов)');
    if (strlen($password) < 12) {
        return 1;
    }
    $user = new User(['name' => 'North Sea', 'email' => $email, 'password' => $password]);
    $user->is_admin = true;
    $user->save();
    $this->info('Администратор создан');
});
