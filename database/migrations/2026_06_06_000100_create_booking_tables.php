<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('owner_name');
            $table->string('phone');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('specialists', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('profession');
            $table->unsignedSmallInteger('appointment_interval_minutes')->default(60);
            $table->timestamps();
        });

        Schema::create('work_days', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('specialist_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['specialist_id', 'day_of_week']);
        });

        Schema::create('appointments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialist_id')->constrained()->cascadeOnDelete();
            $table->string('client_name');
            $table->string('client_phone');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->string('status')->default('booked');
            $table->timestamps();

            $table->unique(['specialist_id', 'appointment_date', 'appointment_time'], 'appointments_unique_slot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('work_days');
        Schema::dropIfExists('specialists');
        Schema::dropIfExists('businesses');
    }
};
