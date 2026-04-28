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
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();
            $table->string('correlative', 4);
            $table->string('client_name', 50);
            $table->string('phone', 15);
            $table->string('phone_model', 50);
            $table->string('to_do', 100);
            $table->text('observations');
            $table->string('technician', 50);
            $table->decimal('price', 8, 2);
            $table->boolean('state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
