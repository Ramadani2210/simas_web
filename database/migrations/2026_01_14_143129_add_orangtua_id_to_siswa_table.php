<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->unsignedBigInteger('orangtua_id')->nullable()->after('kelas_id');
            
            // Tambahkan foreign key jika tabel users ada
            $table->foreign('orangtua_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['orangtua_id']);
            $table->dropColumn('orangtua_id');
        });
    }
};