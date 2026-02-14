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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('file_path');

            $table->enum('category', [
                'agreement',
                'invoice',
                'id',
                'check_in',
                'check_out',
                'maintenance',
                'other'
            ])->index();

            // Polymorphic owner
            $table->nullableMorphs('documentable');

            // Explicit foreign keys (FIX)
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('property_id')->nullable();
            $table->unsignedBigInteger('tenancy_id')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->nullOnDelete();

            $table->foreign('property_id')
                ->references('id')->on('properties')
                ->nullOnDelete();

            $table->foreign('tenancy_id')
                ->references('id')->on('tenancies')
                ->nullOnDelete();

            $table->foreign('uploaded_by')
                ->references('id')->on('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
