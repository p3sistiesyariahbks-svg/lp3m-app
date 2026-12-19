<?php

declare(strict_types=1);

use App\Enums\FundingSource;
use App\Enums\MbkmProgram;
use App\Enums\MembershipType;
use App\Enums\ProgramStatus;
use App\Enums\ProgramType;
use App\Enums\RecognitionCategory;
use App\Enums\RegionLevel;
use App\Enums\Semester;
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
        Schema::create('programs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')
                ->constrained('users', 'id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignUuid('registration_id')
                ->nullable()
                ->constrained('registrations', 'id')
                ->nullOnUpdate()
                ->nullOnDelete();
            $table->enum('program_type', ProgramType::cases())->default(ProgramType::Research);
            $table->enum('recognition_category', RecognitionCategory::cases())->nullable();
            $table->enum('mbkm_program', MbkmProgram::cases())->nullable();
            $table->string('theme');
            $table->enum('funding_source', FundingSource::cases())->nullable();
            $table->string('other_funding_source')->nullable();
            $table->text('remarks')->nullable();
            $table->string('location_name')->nullable();
            $table->enum('location_level', RegionLevel::cases())->nullable();
            $table->string('academic_year')->nullable();
            $table->enum('semester', Semester::cases())->nullable();
            $table->date('program_starts_at')->nullable();
            $table->date('program_ends_at')->nullable();
            $table->string('sk_number')->nullable();
            $table->date('sk_date')->nullable();
            $table->enum('membership_type', MembershipType::cases())->default(MembershipType::Individual);
            $table->string('video_link')->nullable();
            $table->string('news_link')->nullable();
            $table->enum('status', ProgramStatus::cases())->default(ProgramStatus::Draft);
            $table->timestamp('submitted_at')->nullable();
            $table->text('note')->nullable();
            $table->foreignUuid('reviewed_by')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnUpdate()
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignUuid('graded_by')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnUpdate()
                ->nullOnDelete();
            $table->timestamp('graded_at')->nullable();
            $table->userstampsUuid();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
