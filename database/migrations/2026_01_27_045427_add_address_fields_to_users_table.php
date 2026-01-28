<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('house_street')->nullable()->after('name');
        $table->string('landmark')->nullable()->after('house_street');
        $table->string('city')->nullable()->after('landmark');
        $table->string('state')->nullable()->after('city');
        $table->string('zip_code', 20)->nullable()->after('state');
        $table->string('country')->nullable()->default('India')->after('zip_code');
        $table->text('full_address')->nullable()->after('country');
        $table->string('profile_picture')->nullable()->after('full_address');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
