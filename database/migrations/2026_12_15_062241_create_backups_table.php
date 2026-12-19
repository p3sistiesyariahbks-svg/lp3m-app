<?php

declare(strict_types=1);

use App\Enums\BackupStatus;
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
        Schema::create('backups', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('disk')->default('local');
            $table->string('path')->nullable()->unique();
            $table->unsignedBigInteger('size')->nullable();
            $table->enum('status', BackupStatus::cases())->default(BackupStatus::Running);
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backups');
    }
};
