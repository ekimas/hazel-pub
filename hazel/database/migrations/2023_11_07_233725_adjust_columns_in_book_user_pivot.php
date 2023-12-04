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
        Schema::table('books_users', function (Blueprint $table) {
            $table->renameColumn('books_users_id', 'user_id');
            $table->dropColumn('books_users_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books_users', function (Blueprint $table) {
            $table->renameColumn('user_id', 'books_users_id');
            $table->integer('books_users_type');
        });
    }
};
