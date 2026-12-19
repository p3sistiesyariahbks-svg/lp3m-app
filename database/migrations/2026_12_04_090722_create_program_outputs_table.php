<?php

declare(strict_types=1);

use App\Enums\ExpectedOutputType;
use App\Enums\IntellectualPropertyType;
use App\Enums\PublicationMedia;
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
        Schema::create('program_outputs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('program_id')
                ->constrained('programs', 'id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->enum('output_type', ExpectedOutputType::cases())->default(ExpectedOutputType::Journal);
            $table->string('journal_name')->nullable();
            $table->enum('publication_media', PublicationMedia::cases())->nullable();
            $table->string('article_link')->nullable();
            $table->string('book_title')->nullable();
            $table->string('isbn')->nullable();
            $table->string('publisher')->nullable();
            $table->string('ip_name')->nullable();
            $table->enum('ip_type', IntellectualPropertyType::cases())->nullable();
            $table->string('certificate_number')->nullable();
            $table->unsignedInteger('certificate_year')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->userstampsUuid();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_outputs');
    }
};
