<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void //метод, который выполняется при запуске сидера.
    {
        Role::firstOrCreate(['name' => 'reader']);//начала попытаться найти запись, а если её нет — создать

        Role::firstOrCreate(['name' => 'moderator']);
    }
}


//php artisan db:seed --class=RoleSeeder