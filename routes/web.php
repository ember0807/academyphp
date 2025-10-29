<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// --- 1. Основные роуты Inertia (уже были в вашем коде) ---

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::prefix('crm')->group(function () {

    // 1. Dashboard (Панель управления)
    Route::get('main', function () {
        return 'Роут: ' . Route::currentRouteName() . ' (Панель управления CRM)';
    })->name('crm.main'); 

    // 2. Users (Пользователи)
    Route::get('users', function () {
        return 'Роут: ' . Route::currentRouteName() . ' (Список пользователей)';
    })->name('crm.users.index');

    // 3. Clients (Клиенты)
    Route::get('clients', function () {
        return 'Роут: ' . Route::currentRouteName() . ' (Список клиентов)';
    })->name('crm.clients.index');

    // 4. Deals (Сделки)
    Route::get('deals', function () {
        return 'Роут: ' . Route::currentRouteName() . ' (Список сделок)';
    })->name('crm.deals.index');

    // 5. Tasks (Задачи)
    Route::get('tasks', function () {
        return 'Роут: ' . Route::currentRouteName() . ' (Список задач)';
    })->name('crm.tasks.index');

}); 

require __DIR__.'/settings.php';