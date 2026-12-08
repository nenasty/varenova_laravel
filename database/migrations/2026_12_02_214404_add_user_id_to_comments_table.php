<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable() //разрешаем оставлять поле пустым
                ->constrained('users')//связь комм с табл пользователей
                ->nullOnDelete();//комм сохр пользоват удален
        });
    }
//при откате миграции таблица comments возвращается к прежней структуре
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
