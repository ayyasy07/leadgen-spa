<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            // 1. Bikin ulang kolom user_id dengan tipe INT (sesuai tabel users)
            $table->integer('user_id')->unsigned()->nullable()->after('id');

            // 2. Langsung pasang relasi (FK) ke tabel users
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            // 3. Pastiin status ada (kalau tadi kehapus)
            if (!Schema::hasColumn('testimonials', 'status')) {
                $table->string('status')->default('approved')->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};