<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('murid', function (Blueprint $table) {
            // Tautkan profil murid ke akun user (satu profil per akun).
            $table->unsignedBigInteger('user_id')->nullable()->unique()->after('id');
            // Jenjang pendidikan murid.
            $table->enum('jenjang', ['paud', 'sd', 'smp'])->default('paud')->after('nama');
        });
    }

    public function down(): void
    {
        Schema::table('murid', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'jenjang']);
        });
    }
};
