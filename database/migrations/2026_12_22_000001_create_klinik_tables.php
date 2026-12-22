<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->increments('doctor_id');
            $table->unsignedInteger('user_id')->unique();
            $table->string('doctor_name');
            $table->string('specialization', 100);
            $table->string('license_number', 50)->unique();
            $table->string('phone', 30)->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->restrictOnDelete();
        });

        Schema::create('patients', function (Blueprint $table) {
            $table->increments('patient_id');
            $table->string('nik', 16)->unique();
            $table->string('name');
            $table->date('birth_date')->nullable();
            $table->string('gender', 10)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamps();

            $table->index('name');
        });

        Schema::create('services', function (Blueprint $table) {
            $table->increments('service_id');
            $table->string('service_name')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->timestamps();
        });

        Schema::create('medicines', function (Blueprint $table) {
            $table->increments('medicine_id');
            $table->string('medicine_name');
            $table->string('unit', 50);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->timestamps();

            $table->index('medicine_name');
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->increments('visit_id');
            $table->string('visit_number', 30)->unique();
            $table->unsignedInteger('patient_id');
            $table->unsignedInteger('doctor_id');
            $table->unsignedInteger('service_id');
            $table->unsignedInteger('user_id');
            $table->date('visit_date');
            $table->string('visit_status', 40)->default('Menunggu Pemeriksaan');
            $table->timestamps();

            $table->foreign('patient_id')->references('patient_id')->on('patients')->restrictOnDelete();
            $table->foreign('doctor_id')->references('doctor_id')->on('doctors')->restrictOnDelete();
            $table->foreign('service_id')->references('service_id')->on('services')->restrictOnDelete();
            $table->foreign('user_id')->references('user_id')->on('users')->restrictOnDelete();
            $table->index(['visit_date', 'visit_status']);
        });

        Schema::create('examinations', function (Blueprint $table) {
            $table->increments('examination_id');
            $table->unsignedInteger('visit_id')->unique();
            $table->text('complaint')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('examination_result')->nullable();
            $table->text('treatment')->nullable();
            $table->timestamps();

            $table->foreign('visit_id')->references('visit_id')->on('visits')->cascadeOnDelete();
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            $table->increments('prescription_id');
            $table->unsignedInteger('visit_id')->unique();
            $table->unsignedInteger('doctor_id');
            $table->date('prescription_date');
            $table->timestamps();

            $table->foreign('visit_id')->references('visit_id')->on('visits')->cascadeOnDelete();
            $table->foreign('doctor_id')->references('doctor_id')->on('doctors')->restrictOnDelete();
        });

        Schema::create('prescription_details', function (Blueprint $table) {
            $table->increments('detail_id');
            $table->unsignedInteger('prescription_id');
            $table->unsignedInteger('medicine_id');
            $table->unsignedInteger('quantity');
            $table->string('dosage', 100);
            $table->timestamps();

            $table->foreign('prescription_id')->references('prescription_id')->on('prescriptions')->cascadeOnDelete();
            $table->foreign('medicine_id')->references('medicine_id')->on('medicines')->restrictOnDelete();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('transaction_id');
            $table->string('transaction_number', 30)->unique();
            $table->unsignedInteger('visit_id')->unique();
            $table->unsignedInteger('user_id');
            $table->date('transaction_date');
            $table->decimal('total', 12, 2);
            $table->decimal('amount_paid', 12, 2);
            $table->decimal('change_amount', 12, 2)->default(0);
            $table->string('payment_method', 20);
            $table->string('payment_status', 20)->default('Lunas');
            $table->timestamps();

            $table->foreign('visit_id')->references('visit_id')->on('visits')->restrictOnDelete();
            $table->foreign('user_id')->references('user_id')->on('users')->restrictOnDelete();
            $table->index(['transaction_date', 'payment_status']);
        });

        Schema::create('transaction_details', function (Blueprint $table) {
            $table->increments('detail_id');
            $table->unsignedInteger('transaction_id');
            $table->string('item_type', 20);
            $table->unsignedInteger('item_id');
            $table->string('item_name');
            $table->string('unit', 50)->nullable();
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->foreign('transaction_id')->references('transaction_id')->on('transactions')->cascadeOnDelete();
            $table->index(['item_type', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('prescription_details');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('examinations');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('services');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('doctors');
    }
};
