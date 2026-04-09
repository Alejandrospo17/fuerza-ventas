<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('external_id')->nullable()->unique();
            $table->string('name', 150);
            $table->string('username', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 100)->nullable();
            $table->string('website', 150)->nullable();

            $table->foreignId('lot_id')
                ->constrained('lots')
                ->restrictOnDelete();

            $table->timestamp('imported_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
