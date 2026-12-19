<?php

declare(strict_types=1);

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
        Schema::create('program_reports', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('program_id')
                ->constrained('programs', 'id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->decimal('similarity', 5, 2)->nullable();
            $table->userstampsUuid();
            $table->timestamps();

            $table->unique(['program_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_reports');
    }
};
