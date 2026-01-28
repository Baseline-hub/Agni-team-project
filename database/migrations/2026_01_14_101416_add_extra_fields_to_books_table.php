<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->nullable()->after('available');     // e.g. 999999.99
            $table->unsignedTinyInteger('discount')->default(0)->after('price'); // 0–100
            $table->text('description')->nullable()->after('discount');
            $table->string('cover_image')->nullable()->after('description');     // path to image
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['price', 'discount', 'description', 'cover_image']);
        });
    }
};