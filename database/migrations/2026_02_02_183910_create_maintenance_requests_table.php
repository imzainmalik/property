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
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_id')
                ->constrained()
                ->cascadeOnDelete()
                ->index();

            $table->foreignId('unit_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->index();

            $table->foreignId('tenant_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->index();

            $table->string('title');
            $table->text('description');

            // Category
            $table->enum('category', [
                'plumbing',
                'electrical',
                'structural',
                'hvac',
                'appliance',
                'other'
            ])->index();

            // Priority
            $table->enum('priority', [
                'low',
                'medium',
                'urgent'
            ])->default('medium')->index();

            // Status
            $table->enum('status', [
                'open',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('open')->index();

            $table->decimal('estimated_cost', 10, 2)->nullable();
            $table->decimal('actual_cost', 10, 2)->nullable();

            $table->date('completed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
