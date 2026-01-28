<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->decimal('average_rating', 3, 1)->default(0.0)->after('price');
            $table->unsignedInteger('review_count')->default(0)->after('average_rating'); 
            $table->text('reviews_json')->nullable()->after('review_count'); 
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['average_rating', 'review_count', 'reviews_json']);
        });
    }
};