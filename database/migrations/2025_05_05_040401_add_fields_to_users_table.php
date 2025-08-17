<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->string('alamat')->after('email');
            }
            if (!Schema::hasColumn('users', 'no_telp')) {
                $table->string('no_telp')->after('alamat');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'petugas'])->after('no_telp');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'no_telp', 'role']);
        });
    }
};
