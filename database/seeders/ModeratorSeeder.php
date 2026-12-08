<?php
//создать пользователя и назгначить роль модера
namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'moderator')->firstOrFail();//ищем в таблице roles роль с названием moderator
//получаем найденную роль иначе ошибка
        $user = User::firstOrCreate(
            ['email' => 'moderator@example.com'],//ищем с таким имаил
            [
                'name' => 'Moderator', //если нету то создай
                'password' => 'Moderator123!',
            ]
        );

        $user->role()->associate($role);//присваиваем роль пользователю
        $user->save();
    }
}
