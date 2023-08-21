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
            // @TODO add FK to forces
            //$table->id();
            $table->timestamp('date');
            $table->string('description', 255);
            $table->string('number', 255);
            $table->float('due');
            $table->float('service_percentage');
            $table->float('atm');
            $table->float('grant_ko');
            $table->float('grant');
            $table->float('donation');
            $table->float('own_money');
            $table->float('carry_over');
            $table->float('equipment');
            $table->float('material');
            $table->float('maintenance');
            $table->float('service');
            $table->float('transport');
            $table->float('delegation');
            $table->float('accommodation');
            $table->float('salary');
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
