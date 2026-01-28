<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->date('publication_date')->nullable()->after('description');
            $table->string('isbn', 20)->nullable()->unique()->after('publication_date');
            $table->string('language', 50)->nullable()->after('isbn');
            $table->integer('pages')->nullable()->unsigned()->after('language');
            $table->string('sample_file')->nullable()->after('cover_image');
            $table->string('complete_file')->nullable()->after('sample_file');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'publication_date',
                'isbn',
                'language',
                'pages',
                'sample_file',
                'complete_file'
            ]);
        });
    }
};