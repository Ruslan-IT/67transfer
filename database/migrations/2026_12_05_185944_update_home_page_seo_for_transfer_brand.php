<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pages')->where('slug', 'home')->update([
            'meta_title' => 'Transfer.',
            'meta_description' => 'Transfer. — сервис заказа трансферов. Комфортные поездки в аэропорты, между городами и по Европе. Надёжный трансфер под ваши задачи.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'home')->update([
            'meta_title' => 'TRANSFER POINT: ЕВРОПА',
            'meta_description' => 'Связываем путешественников с местными перевозчиками по всей Европе.',
            'updated_at' => now(),
        ]);
    }
};
