<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('address')->nullable()->after('password');
            $table->string('house_number')->nullable()->after('address');
            $table->string('phone_number')->nullable()->after('house_number');
            $table->string('city')->nullable()->after('phone_number');
            $table->string('roles')->default('USER')->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'house_number',
                'phone_number',
                'city',
                'roles',
            ]);
        });
    }
};
