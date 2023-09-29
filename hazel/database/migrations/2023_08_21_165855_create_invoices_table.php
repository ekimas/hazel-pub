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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('force_id')->constrained();
            $table->timestamp('date');
            $table->string('description', 255);
            $table->string('number', 255)->unique();
            $table->float('due')->nullable();
            $table->float('service_percentage')->nullable();
            $table->float('atm')->nullable();
            $table->float('grant_ko')->nullable();
            $table->float('grant')->nullable();
            $table->float('donation')->nullable();
            $table->float('own_money')->nullable();
            $table->float('carry_over')->nullable();
            $table->float('equipment')->nullable();
            $table->float('material')->nullable();
            $table->float('maintenance')->nullable();
            $table->float('service')->nullable();
            $table->float('transport')->nullable();
            $table->float('delegation')->nullable();
            $table->float('accommodation')->nullable();
            $table->float('salary')->nullable();
            $table->boolean('online');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
