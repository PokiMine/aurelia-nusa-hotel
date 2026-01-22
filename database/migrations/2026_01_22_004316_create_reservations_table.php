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
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('room');
        $table->date('check_in');
        $table->date('check_out');
        $table->integer('guests');
        $table->string('status')->default('pending'); // pending | approved | rejected
        $table->timestamps();
    });
}

};
