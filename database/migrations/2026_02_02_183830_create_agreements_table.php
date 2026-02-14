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
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');

            $table->string('file_path')->nullable();

            $table->enum('status', [
                'draft',
                'sent',
                'signed',
                'terminated',
                'expired'
            ])->default('draft')->index();

            $table->date('signed_at')->nullable();
            $table->unsignedInteger('version')->default(1);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
