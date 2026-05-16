<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->string('model', 100);
            $table->string('variant', 50)->nullable();
            $table->integer('year');
            $table->string('body_type', 50);
            $table->string('fuel_type', 30)->default('Bensin');
            $table->string('transmission', 30)->default('Automatic');
            $table->integer('engine_cc')->nullable();
            $table->string('color', 50);
            $table->string('plate_number', 20)->unique()->nullable();
            $table->string('chassis_number', 50)->unique();
            $table->string('engine_number', 50)->unique();
            $table->enum('condition', ['baru', 'bekas'])->default('baru');
            $table->decimal('purchase_price', 15, 2);
            $table->decimal('selling_price', 15, 2);
            $table->integer('mileage_km')->default(0);
            $table->enum('status', ['tersedia', 'booking', 'terjual', 'servis'])->default('tersedia');
            $table->text('description')->nullable();
            $table->string('model_3d_path')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
